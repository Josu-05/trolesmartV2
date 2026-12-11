<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;

/**
 * Seguimiento de la flota por cálculo de tiempo (sin GPS ni procesos en segundo plano).
 *
 * Un recorrido guarda tres datos en `unidades`: la hora de salida (inicio_viaje), la estación
 * donde termina (estacion_destino_id) y, solo en expresos enviados por congestión, la estación
 * congestionada (estacion_congestion_id). La posición se deduce del tiempo transcurrido:
 *
 *     minutos por tramo = tiempo estimado de la ruta ÷ (estaciones de la ruta - 1)
 *
 * Cuando se cumple el tiempo total del trayecto, la unidad queda Disponible en su destino y
 * esa estación pasa a ser su base. Esto se aplica al consultar (ver sincronizar()), por lo que
 * el resultado es correcto aunque nadie abra la aplicación durante horas.
 */
class FlotaService
{
    /** Multiplicador del tiempo por tramo de un expreso (1.0 = igual que una unidad regular). */
    public const FACTOR_EXPRESO = 1.0;

    private BaseConnection $db;

    /** @var array<int, array>|null Rutas con sus paradas, cargadas una sola vez por instancia. */
    private ?array $rutas = null;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // ------------------------------------------------------------------
    // Datos base
    // ------------------------------------------------------------------

    /**
     * @return array<int, array{id:int, nombre:string, tiempo:int, sentido:?string, paradas:array}>
     *         Cada parada: estacion_id, orden, nombre, es_terminal
     */
    private function rutas(): array
    {
        if ($this->rutas !== null) {
            return $this->rutas;
        }

        $filas = $this->db->table('ruta_estacion re')
            ->select('re.ruta_id, re.estacion_id, re.orden, e.nombre, e.es_terminal, r.nombre AS ruta_nombre, r.tiempo_estimado, r.sentido')
            ->join('estaciones e', 'e.id = re.estacion_id')
            ->join('rutas r', 'r.id = re.ruta_id')
            ->orderBy('re.ruta_id', 'ASC')
            ->orderBy('re.orden', 'ASC')
            ->get()
            ->getResultArray();

        $this->rutas = [];

        foreach ($filas as $fila) {
            $id = (int) $fila['ruta_id'];

            $this->rutas[$id] ??= [
                'id'      => $id,
                'nombre'  => $fila['ruta_nombre'],
                'tiempo'  => (int) $fila['tiempo_estimado'],
                'sentido' => $fila['sentido'],
                'paradas' => [],
            ];

            $this->rutas[$id]['paradas'][] = [
                'estacion_id' => (int) $fila['estacion_id'],
                'orden'       => (int) $fila['orden'],
                'nombre'      => $fila['nombre'],
                'es_terminal' => (bool) $fila['es_terminal'],
            ];
        }

        return $this->rutas;
    }

    /** Estaciones que recorre la unidad en su viaje actual, de origen a destino. */
    private function trayecto(array $unidad, array $ruta): array
    {
        $ids = array_column($ruta['paradas'], 'estacion_id');
        $i   = array_search((int) $unidad['estacion_actual_id'], $ids, true);
        $j   = array_search((int) $unidad['estacion_destino_id'], $ids, true);

        if ($i === false || $j === false || $j <= $i) {
            return [];
        }

        return array_slice($ruta['paradas'], $i, $j - $i + 1);
    }

    private function minutosPorTramo(array $unidad, array $ruta): float
    {
        $tramos  = max(1, count($ruta['paradas']) - 1);
        $minutos = $ruta['tiempo'] / $tramos;

        if ($minutos <= 0) {
            $minutos = 1.0;
        }

        return ($unidad['tipo'] ?? '') === 'Expreso' ? $minutos * self::FACTOR_EXPRESO : $minutos;
    }

    // ------------------------------------------------------------------
    // Cálculo de posición
    // ------------------------------------------------------------------

    /**
     * @return array{llego:bool, trayecto:array, indice:int, progreso:float, restante:float}
     *         indice = posición (dentro del trayecto) de la última estación por la que pasó
     */
    private function calcular(array $unidad): array
    {
        $ruta     = $this->rutas()[(int) $unidad['ruta_id']] ?? null;
        $trayecto = $ruta ? $this->trayecto($unidad, $ruta) : [];
        $tramos   = count($trayecto) - 1;
        $salida   = empty($unidad['inicio_viaje']) ? false : strtotime((string) $unidad['inicio_viaje']);

        // Dato inconsistente (ruta editada a mitad de viaje, fecha inválida): se da por terminado
        if ($ruta === null || $tramos < 1 || $salida === false) {
            return ['llego' => true, 'trayecto' => $trayecto, 'indice' => max(0, $tramos), 'progreso' => 100.0, 'restante' => 0.0];
        }

        $minTramo = $this->minutosPorTramo($unidad, $ruta);
        $total    = $tramos * $minTramo;
        $minutos  = max(0.0, (time() - $salida) / 60);
        $llego    = $minutos >= $total;

        return [
            'llego'    => $llego,
            'trayecto' => $trayecto,
            'indice'   => $llego ? $tramos : (int) floor($minutos / $minTramo),
            'progreso' => $llego ? 100.0 : $minutos / $total * 100,
            'restante' => $llego ? 0.0 : $total - $minutos,
        ];
    }

    /**
     * Datos para mostrar en pantalla. null si la unidad no está en recorrido.
     *
     * @return array{ultima:string, siguiente:?string, destino:string, directo:bool, congestion:?string, progreso:int, restante:int}|null
     */
    public function infoViaje(array $unidad): ?array
    {
        if (($unidad['estado'] ?? '') !== 'En servicio' || empty($unidad['inicio_viaje'])) {
            return null;
        }

        $calculo  = $this->calcular($unidad);
        $trayecto = $calculo['trayecto'];

        if ($trayecto === []) {
            return null;
        }

        $i       = $calculo['indice'];
        $idxCong = null;

        if (! empty($unidad['estacion_congestion_id'])) {
            foreach ($trayecto as $k => $parada) {
                if ($parada['estacion_id'] === (int) $unidad['estacion_congestion_id']) {
                    $idxCong = $k;
                }
            }
        }

        // Un expreso va directo hasta la estación congestionada; después sigue parando con normalidad
        $directo = $idxCong !== null && $i < $idxCong;

        if ($calculo['llego']) {
            $siguiente = null;
        } elseif ($directo) {
            $siguiente = $trayecto[$idxCong]['nombre'];
        } else {
            $siguiente = $trayecto[min($i + 1, count($trayecto) - 1)]['nombre'];
        }

        return [
            'ultima'     => $trayecto[$i]['nombre'],
            'siguiente'  => $siguiente,
            'destino'    => $trayecto[count($trayecto) - 1]['nombre'],
            'directo'    => $directo,
            'congestion' => $idxCong !== null ? $trayecto[$idxCong]['nombre'] : null,
            'progreso'   => (int) round($calculo['progreso']),
            'restante'   => (int) ceil($calculo['restante']),
        ];
    }

    /**
     * Cierra los recorridos cuyo tiempo ya se cumplió: la unidad queda Disponible en su destino
     * y esa estación pasa a ser su base. Devuelve cuántas unidades llegaron.
     */
    public function sincronizar(): int
    {
        $enRuta = $this->db->table('unidades')
            ->where('estado', 'En servicio')
            ->where('inicio_viaje IS NOT NULL', null, false)
            ->get()
            ->getResultArray();

        $llegadas = 0;

        foreach ($enRuta as $unidad) {
            if (! $this->calcular($unidad)['llego']) {
                continue;
            }

            $destino = (int) ($unidad['estacion_destino_id'] ?: $unidad['estacion_actual_id']);

            $this->db->table('unidades')
                ->where('id', (int) $unidad['id'])
                ->where('estado', 'En servicio')
                ->update([
                    'estado'                 => 'Disponible',
                    'estacion_actual_id'     => $destino,
                    'estacion_base_id'       => $destino,
                    'ruta_id'                => null,
                    'inicio_viaje'           => null,
                    'estacion_destino_id'    => null,
                    'estacion_congestion_id' => null,
                ]);

            $llegadas++;
        }

        return $llegadas;
    }

    /** Cancela el recorrido y devuelve la estación en la que la unidad se detiene (la última que pasó). */
    public function cancelarViaje(array $unidad): int
    {
        $calculo = $this->calcular($unidad);

        return $calculo['trayecto'] !== []
            ? (int) $calculo['trayecto'][$calculo['indice']]['estacion_id']
            : (int) $unidad['estacion_actual_id'];
    }

    // ------------------------------------------------------------------
    // Recorridos normales
    // ------------------------------------------------------------------

    /** Rutas que arrancan en cada estación: [estacion_id => [['id' =>, 'nombre' =>], ...]] */
    public function rutasQueSalenDe(): array
    {
        $mapa = [];

        foreach ($this->rutas() as $ruta) {
            if (count($ruta['paradas']) < 2) {
                continue;
            }

            $mapa[$ruta['paradas'][0]['estacion_id']][] = ['id' => $ruta['id'], 'nombre' => $ruta['nombre']];
        }

        return $mapa;
    }

    /** @return array{ok:bool, mensaje:string} */
    public function iniciarRecorrido(int $unidadId, int $rutaId): array
    {
        $unidad = $this->db->table('unidades')->where('id', $unidadId)->get()->getRowArray();

        if (! $unidad) {
            return ['ok' => false, 'mensaje' => 'La unidad ya no existe.'];
        }

        if ($unidad['tipo'] === 'Expreso') {
            return ['ok' => false, 'mensaje' => 'Los expresos se envían desde el módulo Expresos o desde el Panel por congestión.'];
        }

        if ($unidad['estado'] !== 'Disponible' || ! empty($unidad['inicio_viaje'])) {
            return ['ok' => false, 'mensaje' => 'La unidad ' . $unidad['codigo'] . ' no está disponible para salir.'];
        }

        $ruta = $this->rutas()[$rutaId] ?? null;

        if ($ruta === null || count($ruta['paradas']) < 2) {
            return ['ok' => false, 'mensaje' => 'Esa ruta no tiene estaciones suficientes para un recorrido.'];
        }

        if ($ruta['paradas'][0]['estacion_id'] !== (int) $unidad['estacion_actual_id']) {
            return ['ok' => false, 'mensaje' => 'Esa ruta no sale de la estación donde está la unidad.'];
        }

        $ultima = $ruta['paradas'][count($ruta['paradas']) - 1];

        $this->db->table('unidades')
            ->where('id', $unidadId)
            ->where('estado', 'Disponible')
            ->update([
                'estado'                 => 'En servicio',
                'ruta_id'                => $rutaId,
                'inicio_viaje'           => date('Y-m-d H:i:s'),
                'estacion_destino_id'    => $ultima['estacion_id'],
                'estacion_congestion_id' => null,
            ]);

        if ($this->db->affectedRows() < 1) {
            return ['ok' => false, 'mensaje' => 'La unidad ya salió en otro recorrido.'];
        }

        $duracion = max(1, (int) round((count($ruta['paradas']) - 1) * $this->minutosPorTramo($unidad, $ruta)));

        return [
            'ok'      => true,
            'mensaje' => $unidad['codigo'] . ' salió por «' . $this->nombreCorto($ruta['nombre']) . '» y llegará a «'
                . $ultima['nombre'] . '» en unos ' . $duracion . ' min.',
        ];
    }

    // ------------------------------------------------------------------
    // Expresos (enviados por congestión o a mano)
    // ------------------------------------------------------------------

    /** Expresos que están Disponibles y no tienen un recorrido en curso. */
    public function expresosDisponibles(): array
    {
        return $this->db->table('unidades')
            ->where('tipo', 'Expreso')
            ->where('estado', 'Disponible')
            ->where('inicio_viaje', null)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Expresos disponibles que sí pueden llegar a la estación (en el sentido indicado, si se da),
     * del más rápido al más lento. Puede llegar si una ruta pasa por su estación actual y, más
     * adelante, por la congestionada.
     *
     * @return array<int, array{unidad:array, ruta_id:int, pasos:int, destino_id:int}>
     */
    public function opcionesExpreso(int $estacionId, ?string $sentido = null): array
    {
        $opciones = [];

        foreach ($this->expresosDisponibles() as $unidad) {
            $mejor = $this->mejorRuta($unidad, $estacionId, $sentido);

            if ($mejor !== null) {
                $opciones[] = $mejor;
            }
        }

        usort($opciones, static fn (array $a, array $b): int => [$a['pasos'], $a['unidad']['id']] <=> [$b['pasos'], $b['unidad']['id']]);

        return $opciones;
    }

    /** Ruta con menos paradas desde donde está el expreso hasta la estación; null si ninguna llega. */
    private function mejorRuta(array $unidad, int $estacionId, ?string $sentido): ?array
    {
        $mejor = null;

        foreach ($this->rutas() as $ruta) {
            if ($sentido !== null && $ruta['sentido'] !== $sentido) {
                continue;
            }

            $ids = array_column($ruta['paradas'], 'estacion_id');
            $i   = array_search((int) $unidad['estacion_actual_id'], $ids, true);
            $x   = array_search($estacionId, $ids, true);

            if ($i === false || $x === false || $x <= $i) {
                continue;
            }

            if ($mejor === null || ($x - $i) < $mejor['pasos']) {
                $mejor = [
                    'unidad'     => $unidad,
                    'ruta_id'    => $ruta['id'],
                    'pasos'      => $x - $i,
                    'destino_id' => $this->destinoTrasCongestion($ruta['paradas'], $x),
                ];
            }
        }

        return $mejor;
    }

    /** Terminal más cercana desde la estación objetivo, en el mismo sentido; si no hay, el final de la ruta. */
    private function destinoTrasCongestion(array $paradas, int $idxObjetivo): int
    {
        for ($k = $idxObjetivo; $k < count($paradas); $k++) {
            if ($paradas[$k]['es_terminal']) {
                return $paradas[$k]['estacion_id'];
            }
        }

        return $paradas[count($paradas) - 1]['estacion_id'];
    }

    /** Expresos que todavía van rumbo a esa estación (los que ya pasaron por ella no cuentan). */
    public function expresosEnCamino(int $estacionId, ?string $sentido = null): int
    {
        $expresos = $this->db->table('unidades')
            ->where('tipo', 'Expreso')
            ->where('estado', 'En servicio')
            ->where('estacion_congestion_id', $estacionId)
            ->where('inicio_viaje IS NOT NULL', null, false)
            ->get()
            ->getResultArray();

        $total = 0;

        foreach ($expresos as $unidad) {
            $ruta = $this->rutas()[(int) $unidad['ruta_id']] ?? null;

            if ($sentido !== null && ($ruta['sentido'] ?? null) !== $sentido) {
                continue;
            }

            $calculo = $this->calcular($unidad);

            if ($calculo['llego']) {
                continue;
            }

            foreach ($calculo['trayecto'] as $k => $parada) {
                if ($parada['estacion_id'] === $estacionId && $calculo['indice'] < $k) {
                    $total++;
                }
            }
        }

        return $total;
    }

    /**
     * Envía hasta $cantidad expresos a la estación congestionada, por rutas del sentido indicado.
     *
     * @return array{ok:bool, enviados:int, mensaje:string}
     */
    public function enviarExpresos(int $estacionId, ?string $sentido, int $cantidad): array
    {
        $this->sincronizar();

        $nombre = $this->nombreEstacion($estacionId);

        if ($nombre === '') {
            return ['ok' => false, 'enviados' => 0, 'mensaje' => 'La estación ya no existe.'];
        }

        $disponibles = count($this->expresosDisponibles());
        $opciones    = $this->opcionesExpreso($estacionId, $sentido);

        if ($opciones === []) {
            return [
                'ok'       => false,
                'enviados' => 0,
                'mensaje'  => $disponibles === 0
                    ? 'No hay expresos disponibles.'
                    : 'Hay ' . $disponibles . ($disponibles === 1 ? ' expreso disponible' : ' expresos disponibles')
                        . ', pero ninguno puede llegar a «' . $nombre . '»' . ($sentido ? ' en sentido ' . $sentido : '')
                        . '. Reubica uno en una terminal con acceso desde el módulo Expresos.',
            ];
        }

        $detalle  = [];
        $enviados = 0;

        foreach (array_slice($opciones, 0, max(1, $cantidad)) as $opcion) {
            if ($this->despachar($opcion, $estacionId)) {
                $enviados++;
                $detalle[] = $opcion['unidad']['codigo'] . $this->describirDestino($opcion, $estacionId);
            }
        }

        if ($enviados === 0) {
            return ['ok' => false, 'enviados' => 0, 'mensaje' => 'Los expresos ya fueron asignados a otro recorrido.'];
        }

        $mensaje = 'En camino directo a «' . $nombre . '»' . ($sentido ? ' (sentido ' . $sentido . ')' : '') . ': ' . implode(', ', $detalle) . '.';

        if ($enviados < $cantidad) {
            $mensaje .= ' No hay más expresos que puedan llegar.';
        }

        return ['ok' => true, 'enviados' => $enviados, 'mensaje' => $mensaje];
    }

    /**
     * Envía un expreso concreto a cualquier estación, en el sentido elegido (envío manual del admin).
     *
     * @return array{ok:bool, mensaje:string}
     */
    public function enviarExpresoA(int $unidadId, int $estacionId, string $sentido): array
    {
        $this->sincronizar();

        $unidad = $this->db->table('unidades')->where('id', $unidadId)->get()->getRowArray();

        if (! $unidad || $unidad['tipo'] !== 'Expreso') {
            return ['ok' => false, 'mensaje' => 'El expreso ya no existe.'];
        }

        if ($unidad['estado'] !== 'Disponible' || ! empty($unidad['inicio_viaje'])) {
            return ['ok' => false, 'mensaje' => $unidad['codigo'] . ' no está disponible para salir.'];
        }

        $nombre = $this->nombreEstacion($estacionId);

        if ($nombre === '') {
            return ['ok' => false, 'mensaje' => 'La estación elegida no existe.'];
        }

        if ((int) $unidad['estacion_actual_id'] === $estacionId) {
            return ['ok' => false, 'mensaje' => $unidad['codigo'] . ' ya está en «' . $nombre . '».'];
        }

        $opcion = $this->mejorRuta($unidad, $estacionId, $sentido);

        if ($opcion === null) {
            return [
                'ok'      => false,
                'mensaje' => 'Desde «' . $this->nombreEstacion((int) $unidad['estacion_actual_id']) . '» no hay una ruta en sentido '
                    . $sentido . ' que llegue a «' . $nombre . '». Reubica el expreso en otra terminal o cambia el sentido.',
            ];
        }

        if (! $this->despachar($opcion, $estacionId)) {
            return ['ok' => false, 'mensaje' => $unidad['codigo'] . ' ya salió en otro recorrido.'];
        }

        return [
            'ok'      => true,
            'mensaje' => $unidad['codigo'] . ' en camino directo a «' . $nombre . '» (sentido ' . $sentido . ')'
                . $this->describirDestino($opcion, $estacionId) . '.',
        ];
    }

    /** Pone el expreso en servicio con su recorrido; false si otro proceso lo tomó antes. */
    private function despachar(array $opcion, int $estacionId): bool
    {
        $this->db->table('unidades')
            ->where('id', (int) $opcion['unidad']['id'])
            ->where('estado', 'Disponible')
            ->update([
                'estado'                 => 'En servicio',
                'ruta_id'                => $opcion['ruta_id'],
                'inicio_viaje'           => date('Y-m-d H:i:s'),
                'estacion_destino_id'    => $opcion['destino_id'],
                'estacion_congestion_id' => $estacionId,
            ]);

        return $this->db->affectedRows() > 0;
    }

    /** " (luego seguirá hasta «X»)" o " (termina allí)". */
    private function describirDestino(array $opcion, int $estacionId): string
    {
        if ($opcion['destino_id'] === $estacionId) {
            return ' (termina allí)';
        }

        return ' (luego seguirá hasta «' . $this->nombreEstacion($opcion['destino_id']) . '»)';
    }

    private function nombreEstacion(int $id): string
    {
        $fila = $this->db->table('estaciones')->select('nombre')->where('id', $id)->get()->getRowArray();

        return $fila['nombre'] ?? '';
    }

    private function nombreCorto(string $nombre): string
    {
        return trim(explode('|', $nombre, 2)[0]);
    }
}

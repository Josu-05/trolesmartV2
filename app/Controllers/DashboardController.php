<?php

namespace App\Controllers;

use App\Libraries\FlotaService;
use App\Models\EstacionModel;
use App\Models\ReporteModel;
use App\Models\RutaModel;
use App\Models\UnidadModel;
use App\Models\UsuarioModel;

class DashboardController extends BaseController
{
    /** Estados que cuentan como incidencia abierta. */
    private const ACTIVOS = ['Pendiente', 'En Proceso'];

    public function index()
    {
        return esAdmin() ? $this->panelAdmin() : $this->panelUsuario();
    }

    private function panelAdmin()
    {
        $flota = new FlotaService();
        $flota->sincronizar(); // registra las llegadas pendientes antes de contar

        $reportes = new ReporteModel();
        $unidades = new UnidadModel();

        $data = [
            'totalRutas'      => (new RutaModel())->countAll(),
            'totalEstaciones' => (new EstacionModel())->countAll(),
            'totalUsuarios'   => (new UsuarioModel())->countAll(),
            'conteo'          => $reportes->conteoPorEstado(),
            'totalUnidades'   => $unidades->countAll(),
            'enServicio'      => $unidades->where('estado', 'En servicio')->countAllResults(),
        ];

        // Incidencias abiertas por estación (de mayor a menor)
        $data['reportesPorEstacion'] = $reportes
            ->select('estaciones.nombre, COUNT(reportes.id) AS total_reportes')
            ->join('estaciones', 'estaciones.id = reportes.estacion_id')
            ->whereIn('reportes.estado', self::ACTIVOS)
            ->groupBy('estaciones.id, estaciones.nombre')
            ->orderBy('total_reportes', 'DESC')
            ->findAll();

        $data['estacionCritica'] = $data['reportesPorEstacion'][0] ?? null;

        // Estación y sentido con más congestión abierta
        $filasCongestion = $reportes
            ->select('estaciones.id AS estacion_id, estaciones.nombre, reportes.sentido, COUNT(reportes.id) AS total')
            ->join('estaciones', 'estaciones.id = reportes.estacion_id')
            ->where('reportes.tipo', 'Congestión')
            ->whereIn('reportes.estado', self::ACTIVOS)
            ->groupBy('estaciones.id, estaciones.nombre, reportes.sentido')
            ->findAll();

        $data['congestionCritica'] = $this->congestionCritica($filasCongestion);

        $data['despacho'] = $data['congestionCritica']
            ? $this->despacho(
                $flota,
                (int) $data['congestionCritica']['estacion_id'],
                $data['congestionCritica']['sentido'],
                (int) $data['congestionCritica']['total_congestion']
            )
            : null;

        $data['ultimosReportes'] = $reportes
            ->select('reportes.*, usuarios.nombre AS usuario_nombre, estaciones.nombre AS estacion_nombre')
            ->join('usuarios', 'usuarios.id = reportes.usuario_id')
            ->join('estaciones', 'estaciones.id = reportes.estacion_id')
            ->orderBy('reportes.id', 'DESC')
            ->limit(5)
            ->findAll();

        // Flota en recorrido, con su avance calculado
        $enRuta = $unidades
            ->select('unidades.*, rutas.nombre AS ruta_nombre')
            ->join('rutas', 'rutas.id = unidades.ruta_id')
            ->where('unidades.estado', 'En servicio')
            ->where('unidades.inicio_viaje IS NOT NULL', null, false)
            ->orderBy('unidades.id', 'ASC')
            ->findAll();

        foreach ($enRuta as &$unidad) {
            $unidad['viaje'] = $flota->infoViaje($unidad);
        }
        unset($unidad);

        $data['flotaEnRuta'] = array_values(array_filter($enRuta, static fn (array $u): bool => $u['viaje'] !== null));

        $data['expresosDisponibles'] = $unidades
            ->select('unidades.*, ea.nombre AS estacion_actual_nombre')
            ->join('estaciones ea', 'ea.id = unidades.estacion_actual_id')
            ->where('unidades.tipo', 'Expreso')
            ->where('unidades.estado', 'Disponible')
            ->orderBy('unidades.id', 'ASC')
            ->findAll();

        return view('dashboard', $data);
    }

    private function panelUsuario()
    {
        $reportes = new ReporteModel();

        $data = [
            'conteo'          => $reportes->conteoPorEstado(usuarioId()),
            'ultimosReportes' => $reportes
                ->select('reportes.*, estaciones.nombre AS estacion_nombre')
                ->join('estaciones', 'estaciones.id = reportes.estacion_id')
                ->where('reportes.usuario_id', usuarioId())
                ->orderBy('reportes.id', 'DESC')
                ->limit(3)
                ->findAll(),
        ];

        return view('dashboard', $data);
    }

    /**
     * Envía a la estación congestionada los expresos que faltan según la recomendación
     * (solo admin, por POST). La cantidad se recalcula aquí; no se toma del formulario.
     */
    public function enviarExpresos()
    {
        $estacionId = (int) $this->request->getPost('estacion_id');
        $sentido    = (string) $this->request->getPost('sentido');

        if (! in_array($sentido, RutaModel::SENTIDOS, true)) {
            return redirect()->to('/')->with('error', 'Sentido no válido.');
        }

        // Reportes de esa estación en ese sentido; los que no tienen sentido cuentan para ambos
        $totalCongestion = (new ReporteModel())
            ->where('estacion_id', $estacionId)
            ->where('tipo', 'Congestión')
            ->whereIn('estado', self::ACTIVOS)
            ->groupStart()
                ->where('sentido', $sentido)
                ->orWhere('sentido', null)
            ->groupEnd()
            ->countAllResults();

        $flota    = new FlotaService();
        $despacho = $this->despacho($flota, $estacionId, $sentido, $totalCongestion);

        if ($despacho['faltan'] < 1) {
            return redirect()->to('/')->with('error', 'No hace falta enviar más expresos a esa estación.');
        }

        $resultado = $flota->enviarExpresos($estacionId, $sentido, $despacho['faltan']);

        return redirect()->to('/')->with($resultado['ok'] ? 'success' : 'error', $resultado['mensaje']);
    }

    /**
     * Estación y sentido con más reportes de congestión activos. Los reportes sin sentido
     * (anteriores a este campo) cuentan para los dos sentidos.
     *
     * @return array{estacion_id:int, nombre:string, sentido:string, total_congestion:int, sin_sentido:int}|null
     */
    private function congestionCritica(array $filas): ?array
    {
        $porEstacion = [];

        foreach ($filas as $fila) {
            $id    = (int) $fila['estacion_id'];
            $clave = $fila['sentido'] ?? 'sin';

            $porEstacion[$id]['nombre'] = $fila['nombre'];
            $porEstacion[$id][$clave]   = ($porEstacion[$id][$clave] ?? 0) + (int) $fila['total'];
        }

        $mejor = null;

        foreach ($porEstacion as $id => $datos) {
            $sin = $datos['sin'] ?? 0;

            foreach (RutaModel::SENTIDOS as $sentido) {
                $total = ($datos[$sentido] ?? 0) + $sin;

                if ($total > 0 && ($mejor === null || $total > $mejor['total_congestion'])) {
                    $mejor = [
                        'estacion_id'      => $id,
                        'nombre'           => $datos['nombre'],
                        'sentido'          => $sentido,
                        'total_congestion' => $total,
                        'sin_sentido'      => $sin,
                    ];
                }
            }
        }

        return $mejor;
    }

    /**
     * Estado del despacho de expresos para una estación congestionada en un sentido.
     * Recomendación: 5 o más reportes activos = 1 expreso; 10 o más = 2 expresos.
     */
    private function despacho(FlotaService $flota, int $estacionId, string $sentido, int $totalCongestion): array
    {
        $recomendados = $totalCongestion >= 10 ? 2 : ($totalCongestion >= 5 ? 1 : 0);
        $enCamino     = $recomendados > 0 ? $flota->expresosEnCamino($estacionId, $sentido) : 0;

        return [
            'recomendados' => $recomendados,
            'enCamino'     => $enCamino,
            'faltan'       => max(0, $recomendados - $enCamino),
            'puedenLlegar' => $recomendados > 0 ? count($flota->opcionesExpreso($estacionId, $sentido)) : 0,
            'disponibles'  => count($flota->expresosDisponibles()),
        ];
    }
}

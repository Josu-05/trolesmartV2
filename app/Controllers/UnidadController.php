<?php

namespace App\Controllers;

use App\Libraries\FlotaService;
use App\Models\EstacionModel;
use App\Models\RutaModel;
use App\Models\UnidadModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class UnidadController extends BaseController
{
    public function index()
    {
        $flota = new FlotaService();
        $flota->sincronizar(); // cierra los recorridos cuyo tiempo ya se cumplió

        $unidades = (new UnidadModel())
            ->select('unidades.*, rutas.nombre AS ruta_nombre, eb.nombre AS estacion_base_nombre, ea.nombre AS estacion_actual_nombre')
            ->join('rutas', 'rutas.id = unidades.ruta_id')
            ->join('estaciones eb', 'eb.id = unidades.estacion_base_id')
            ->join('estaciones ea', 'ea.id = unidades.estacion_actual_id')
            ->orderBy('unidades.id', 'ASC')
            ->findAll();

        foreach ($unidades as &$unidad) {
            $unidad['viaje'] = $flota->infoViaje($unidad);
        }
        unset($unidad);

        return view('unidades/index', [
            'unidades' => $unidades,
            'salidas'  => $flota->rutasQueSalenDe(),
        ]);
    }

    /** JSON con el avance de las unidades en recorrido (lo consulta la pantalla cada 30 s). */
    public function estado()
    {
        $flota = new FlotaService();
        $flota->sincronizar();

        $enRuta = (new UnidadModel())
            ->where('estado', 'En servicio')
            ->where('inicio_viaje IS NOT NULL', null, false)
            ->findAll();

        $salida = [];

        foreach ($enRuta as $unidad) {
            $info = $flota->infoViaje($unidad);

            if ($info !== null) {
                $salida[] = ['id' => (int) $unidad['id']] + $info;
            }
        }

        return $this->response->setJSON($salida);
    }

    /** Inicia el recorrido de una unidad disponible por una ruta que arranque donde está. */
    public function iniciar($id)
    {
        $resultado = (new FlotaService())->iniciarRecorrido((int) $id, (int) $this->request->getPost('ruta_id'));

        return redirect()->to('/unidades')->with($resultado['ok'] ? 'success' : 'error', $resultado['mensaje']);
    }

    public function create()
    {
        return view('unidades/create', $this->catalogos());
    }

    public function store()
    {
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, $this->reglas(), $this->mensajes())) {
            return $this->volverConErrores();
        }

        if ($datos['estado'] === 'En servicio') {
            return $this->volverConErrores(['estado' => 'Para poner una unidad en servicio usa «Iniciar» en el listado.']);
        }

        (new UnidadModel())->insert($datos);

        return redirect()->to('/unidades')->with('success', 'Unidad registrada correctamente.');
    }

    public function edit($id)
    {
        $flota = new FlotaService();
        $flota->sincronizar();

        $unidad = $this->buscar($id);

        $data           = $this->catalogos();
        $data['unidad'] = $unidad;
        $data['viaje']  = $flota->infoViaje($unidad);
        $data['enViaje'] = $data['viaje'] !== null;

        return view('unidades/edit', $data);
    }

    public function update($id)
    {
        $flota = new FlotaService();
        $flota->sincronizar();

        $unidad  = $this->buscar($id);
        $enViaje = $flota->infoViaje($unidad) !== null;
        $datos   = $this->datosFormulario();
        $modelo  = new UnidadModel();

        if ($enViaje) {
            // En recorrido: la ruta y las estaciones las maneja el sistema; solo se editan los datos de la unidad
            $reglas = array_intersect_key($this->reglas((int) $unidad['id']), array_flip(['codigo', 'placa', 'tipo', 'capacidad', 'estado']));

            if (! $this->validateData($datos, $reglas, $this->mensajes())) {
                return $this->volverConErrores();
            }

            $cambios = [
                'codigo'    => $datos['codigo'],
                'placa'     => $datos['placa'],
                'tipo'      => $datos['tipo'],
                'capacidad' => $datos['capacidad'],
            ];

            if ($datos['estado'] !== 'En servicio') {
                // Sacarla de servicio cancela el recorrido: queda en la última estación por la que pasó
                $cambios['estado']                 = $datos['estado'];
                $cambios['estacion_actual_id']     = $flota->cancelarViaje($unidad);
                $cambios['inicio_viaje']           = null;
                $cambios['estacion_destino_id']    = null;
                $cambios['estacion_congestion_id'] = null;
            }

            $modelo->update((int) $unidad['id'], $cambios);

            return redirect()->to('/unidades')->with('success', 'Unidad actualizada correctamente.');
        }

        if (! $this->validateData($datos, $this->reglas((int) $unidad['id']), $this->mensajes())) {
            return $this->volverConErrores();
        }

        if ($datos['estado'] === 'En servicio') {
            return $this->volverConErrores(['estado' => 'Para poner una unidad en servicio usa «Iniciar» en el listado.']);
        }

        $modelo->update((int) $unidad['id'], $datos);

        return redirect()->to('/unidades')->with('success', 'Unidad actualizada correctamente.');
    }

    public function delete($id)
    {
        $modelo = new UnidadModel();
        $unidad = $modelo->find((int) $id);

        if (! $unidad) {
            return redirect()->to('/unidades')->with('error', 'La unidad ya no existe.');
        }

        if (! empty($unidad['inicio_viaje'])) {
            return redirect()->to('/unidades')->with('error', 'La unidad ' . $unidad['codigo'] . ' está en recorrido. Espera a que llegue o cámbiale el estado antes de eliminarla.');
        }

        $modelo->delete((int) $id);

        return redirect()->to('/unidades')->with('success', 'Unidad ' . $unidad['codigo'] . ' eliminada.');
    }

    // ------------------------------------------------------------------

    private function catalogos(): array
    {
        return [
            'rutas'      => (new RutaModel())->orderBy('id', 'ASC')->findAll(),
            'estaciones' => (new EstacionModel())->orderBy('nombre', 'ASC')->findAll(),
        ];
    }

    /** $id > 0 ignora la propia unidad al comprobar código y placa únicos. */
    private function reglas(int $id = 0): array
    {
        $unico = static fn (string $campo): string => $id > 0
            ? "is_unique[unidades.{$campo},id,{$id}]"
            : "is_unique[unidades.{$campo}]";

        return [
            'codigo'             => ['label' => 'Código', 'rules' => 'required|max_length[20]|' . $unico('codigo')],
            'placa'              => ['label' => 'Placa', 'rules' => 'required|max_length[10]|' . $unico('placa')],
            'tipo'               => ['label' => 'Tipo', 'rules' => 'required|in_list[' . implode(',', UnidadModel::TIPOS) . ']'],
            'capacidad'          => ['label' => 'Capacidad', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[300]'],
            'estado'             => ['label' => 'Estado', 'rules' => 'required|in_list[' . implode(',', UnidadModel::ESTADOS) . ']'],
            'ruta_id'            => ['label' => 'Ruta', 'rules' => 'required|is_natural_no_zero|is_not_unique[rutas.id]'],
            'estacion_base_id'   => ['label' => 'Estación base', 'rules' => 'required|is_natural_no_zero|is_not_unique[estaciones.id]'],
            'estacion_actual_id' => ['label' => 'Estación actual', 'rules' => 'required|is_natural_no_zero|is_not_unique[estaciones.id]'],
        ];
    }

    private function mensajes(): array
    {
        return [
            'codigo' => ['is_unique' => 'Ya existe una unidad con ese código.'],
            'placa'  => ['is_unique' => 'Ya existe una unidad con esa placa.'],
        ];
    }

    private function datosFormulario(): array
    {
        $post = $this->request;

        return [
            'codigo'             => strtoupper(trim((string) $post->getPost('codigo'))),
            'placa'              => strtoupper(trim((string) $post->getPost('placa'))),
            'tipo'               => trim((string) $post->getPost('tipo')),
            'capacidad'          => trim((string) $post->getPost('capacidad')),
            'estado'             => trim((string) $post->getPost('estado')),
            'ruta_id'            => trim((string) $post->getPost('ruta_id')),
            'estacion_base_id'   => trim((string) $post->getPost('estacion_base_id')),
            'estacion_actual_id' => trim((string) $post->getPost('estacion_actual_id')),
        ];
    }

    private function buscar($id): array
    {
        $unidad = (new UnidadModel())->find((int) $id);

        if (! $unidad) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $unidad;
    }
}

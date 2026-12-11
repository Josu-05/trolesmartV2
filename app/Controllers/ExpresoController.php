<?php

namespace App\Controllers;

use App\Libraries\FlotaService;
use App\Models\EstacionModel;
use App\Models\RutaModel;
use App\Models\UnidadModel;

/** Módulo de expresos: no tienen ruta fija; se reubican en terminales y se envían a una estación. */
class ExpresoController extends BaseController
{
    public function index()
    {
        $flota = new FlotaService();
        $flota->sincronizar();

        $expresos = (new UnidadModel())
            ->select('unidades.*, rutas.nombre AS ruta_nombre, ea.nombre AS estacion_actual_nombre')
            ->join('rutas', 'rutas.id = unidades.ruta_id', 'left')
            ->join('estaciones ea', 'ea.id = unidades.estacion_actual_id')
            ->where('unidades.tipo', 'Expreso')
            ->orderBy('unidades.id', 'ASC')
            ->findAll();

        foreach ($expresos as &$expreso) {
            $expreso['viaje'] = $flota->infoViaje($expreso);
        }
        unset($expreso);

        $estaciones = new EstacionModel();

        return view('expresos/index', [
            'expresos'   => $expresos,
            'terminales' => $estaciones->where('es_terminal', 1)->orderBy('nombre', 'ASC')->findAll(),
            'estaciones' => $estaciones->orderBy('nombre', 'ASC')->findAll(),
            'sentidos'   => RutaModel::SENTIDOS,
        ]);
    }

    /** Deja el expreso estacionado en una terminal (solo si no está en recorrido). */
    public function reubicar($id)
    {
        (new FlotaService())->sincronizar();

        $expreso = $this->buscarExpreso($id);

        if ($expreso === null) {
            return redirect()->to('/expresos')->with('error', 'El expreso ya no existe.');
        }

        if (! empty($expreso['inicio_viaje'])) {
            return redirect()->to('/expresos')->with('error', $expreso['codigo'] . ' está en recorrido; espera a que llegue.');
        }

        $terminal = (new EstacionModel())
            ->where('id', (int) $this->request->getPost('estacion_id'))
            ->where('es_terminal', 1)
            ->first();

        if (! $terminal) {
            return redirect()->to('/expresos')->with('error', 'Elige una terminal válida.');
        }

        (new UnidadModel())->update((int) $expreso['id'], [
            'estacion_actual_id' => (int) $terminal['id'],
            'estacion_base_id'   => (int) $terminal['id'],
        ]);

        return redirect()->to('/expresos')->with('success', $expreso['codigo'] . ' reubicado en ' . $terminal['nombre'] . '.');
    }

    /** Envío manual: va directo a la estación elegida y sigue hasta la terminal más cercana. */
    public function enviar($id)
    {
        $datos = [
            'estacion_id' => trim((string) $this->request->getPost('estacion_id')),
            'sentido'     => trim((string) $this->request->getPost('sentido')),
        ];

        $reglas = [
            'estacion_id' => ['label' => 'Estación', 'rules' => 'required|is_natural_no_zero|is_not_unique[estaciones.id]'],
            'sentido'     => ['label' => 'Sentido', 'rules' => 'required|in_list[' . implode(',', RutaModel::SENTIDOS) . ']'],
        ];

        if (! $this->validateData($datos, $reglas)) {
            return redirect()->to('/expresos')->with('error', 'Elige la estación y el sentido para enviar el expreso.');
        }

        $resultado = (new FlotaService())->enviarExpresoA((int) $id, (int) $datos['estacion_id'], $datos['sentido']);

        return redirect()->to('/expresos')->with($resultado['ok'] ? 'success' : 'error', $resultado['mensaje']);
    }

    private function buscarExpreso($id): ?array
    {
        $expreso = (new UnidadModel())->find((int) $id);

        return $expreso && $expreso['tipo'] === 'Expreso' ? $expreso : null;
    }
}

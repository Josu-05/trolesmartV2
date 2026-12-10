<?php

namespace App\Controllers;

use App\Models\EstacionModel;
use App\Models\RutaEstacionModel;
use App\Models\RutaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ConsultaController extends BaseController
{
    public function rutas()
    {
        $data['rutas'] = (new RutaModel())
            ->select(
                'rutas.*, (SELECT COUNT(*) FROM ruta_estacion re WHERE re.ruta_id = rutas.id) AS total_estaciones',
                false
            )
            ->orderBy('rutas.id', 'ASC')
            ->findAll();

        return view('consultas/rutas', $data);
    }

    public function recorrido($rutaId)
    {
        $ruta = (new RutaModel())->find((int) $rutaId);

        if (! $ruta) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = [
            'ruta'    => $ruta,
            'paradas' => (new RutaEstacionModel())
                ->select('ruta_estacion.orden, estaciones.nombre AS estacion_nombre, estaciones.ubicacion AS estacion_ubicacion')
                ->join('estaciones', 'estaciones.id = ruta_estacion.estacion_id')
                ->where('ruta_estacion.ruta_id', (int) $rutaId)
                ->orderBy('ruta_estacion.orden', 'ASC')
                ->findAll(),
        ];

        return view('consultas/recorrido', $data);
    }

    public function estaciones()
    {
        $data['estaciones'] = (new EstacionModel())
            ->select(
                'estaciones.*, (SELECT COUNT(*) FROM ruta_estacion re WHERE re.estacion_id = estaciones.id) AS total_rutas',
                false
            )
            ->orderBy('estaciones.nombre', 'ASC')
            ->findAll();

        return view('consultas/estaciones', $data);
    }
}

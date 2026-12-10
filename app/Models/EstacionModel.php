<?php

namespace App\Models;

use CodeIgniter\Model;

class EstacionModel extends Model
{
    protected $table      = 'estaciones';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nombre',
        'ubicacion',
        'es_terminal',
    ];

    /** Registros que impiden eliminar la estación. */
    public function dependencias(int $id): array
    {
        return [
            'rutas'    => $this->db->table('ruta_estacion')->where('estacion_id', $id)->countAllResults(),
            'reportes' => $this->db->table('reportes')->where('estacion_id', $id)->countAllResults(),
            'unidades' => $this->db->table('unidades')
                ->groupStart()
                    ->where('estacion_base_id', $id)
                    ->orWhere('estacion_actual_id', $id)
                    ->orWhere('estacion_destino_id', $id)
                    ->orWhere('estacion_congestion_id', $id)
                ->groupEnd()
                ->countAllResults(),
        ];
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class RutaModel extends Model
{
    public const SENTIDOS = ['Norte-Sur', 'Sur-Norte'];

    protected $table      = 'rutas';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nombre',
        'sentido',
        'tiempo_estimado',
    ];

    /** Registros que impiden eliminar la ruta. */
    public function dependencias(int $id): array
    {
        return [
            'estaciones' => $this->db->table('ruta_estacion')->where('ruta_id', $id)->countAllResults(),
            'unidades'   => $this->db->table('unidades')->where('ruta_id', $id)->countAllResults(),
        ];
    }
}

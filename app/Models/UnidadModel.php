<?php

namespace App\Models;

use CodeIgniter\Model;

class UnidadModel extends Model
{
    public const TIPOS = ['Regular', 'Expreso'];

    public const ESTADOS = ['Disponible', 'En servicio', 'Descanso', 'Mantenimiento', 'Fuera de servicio'];

    /** "En servicio" no se elige a mano: lo asigna el sistema al iniciar un recorrido. */
    public const ESTADOS_MANUALES = ['Disponible', 'Descanso', 'Mantenimiento', 'Fuera de servicio'];

    protected $table      = 'unidades';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'codigo',
        'placa',
        'tipo',
        'capacidad',
        'estado',
        'ruta_id',
        'estacion_base_id',
        'estacion_actual_id',
        'inicio_viaje',
        'estacion_destino_id',
        'estacion_congestion_id',
    ];
}

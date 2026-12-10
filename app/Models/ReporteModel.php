<?php

namespace App\Models;

use CodeIgniter\Model;

class ReporteModel extends Model
{
    public const ESTADOS = ['Pendiente', 'En Proceso', 'Resuelto'];

    public const TIPOS = [
        'Congestión',
        'Retraso',
        'Daño en estación',
        'Daño en unidad',
        'Inseguridad',
        'Limpieza',
        'Otro',
    ];

    protected $table      = 'reportes';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'usuario_id',
        'estacion_id',
        'tipo',
        'descripcion',
        'estado',
    ];

    /**
     * Cantidad de reportes por estado (y total). Si se indica un usuario, solo cuenta los suyos.
     *
     * @return array{Pendiente:int, 'En Proceso':int, Resuelto:int, total:int}
     */
    public function conteoPorEstado(?int $usuarioId = null): array
    {
        $conteo = array_fill_keys(self::ESTADOS, 0);
        $total  = 0;

        $this->select('estado, COUNT(*) AS total');

        if ($usuarioId !== null) {
            $this->where('usuario_id', $usuarioId);
        }

        foreach ($this->groupBy('estado')->findAll() as $fila) {
            $total += (int) $fila['total'];

            if (isset($conteo[$fila['estado']])) {
                $conteo[$fila['estado']] = (int) $fila['total'];
            }
        }

        $conteo['total'] = $total;

        return $conteo;
    }
}

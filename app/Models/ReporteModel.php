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

    /** Sentido de la estación al que se refiere el reporte. */
    public const SENTIDOS = RutaModel::SENTIDOS;

    /** Tipos de reporte que dependen de la dirección y, por tanto, exigen sentido. */
    public const TIPOS_CON_SENTIDO = ['Congestión', 'Retraso'];

    protected $table      = 'reportes';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'usuario_id',
        'estacion_id',
        'tipo',
        'sentido',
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

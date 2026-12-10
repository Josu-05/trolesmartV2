<?php

namespace App\Controllers;

use App\Models\EstacionModel;
use App\Models\ReporteModel;

class ReporteController extends BaseController
{
    /** Gestión de incidencias (solo admin). Admite ?estado=Pendiente|En Proceso|Resuelto */
    public function index()
    {
        $modelo = new ReporteModel();
        $estado = (string) $this->request->getGet('estado');
        $estado = in_array($estado, ReporteModel::ESTADOS, true) ? $estado : '';

        $conteo = $modelo->conteoPorEstado();

        $modelo
            ->select('reportes.*, usuarios.nombre AS usuario_nombre, estaciones.nombre AS estacion_nombre')
            ->join('usuarios', 'usuarios.id = reportes.usuario_id')
            ->join('estaciones', 'estaciones.id = reportes.estacion_id');

        if ($estado !== '') {
            $modelo->where('reportes.estado', $estado);
        }

        $data = [
            'reportes'     => $modelo->orderBy('reportes.id', 'DESC')->findAll(),
            'estados'      => ReporteModel::ESTADOS,
            'estadoActual' => $estado,
            'conteo'       => $conteo,
        ];

        return view('reportes/index', $data);
    }

    public function create()
    {
        $data['estaciones'] = (new EstacionModel())->orderBy('nombre', 'ASC')->findAll();

        return view('reportes/create', $data);
    }

    public function store()
    {
        $datos = [
            'estacion_id' => trim((string) $this->request->getPost('estacion_id')),
            'tipo'        => trim((string) $this->request->getPost('tipo')),
            'descripcion' => trim((string) $this->request->getPost('descripcion')),
        ];

        $reglas = [
            'estacion_id' => ['label' => 'Estación', 'rules' => 'required|is_natural_no_zero|is_not_unique[estaciones.id]'],
            'tipo'        => ['label' => 'Tipo de reporte', 'rules' => 'required|in_list[' . implode(',', ReporteModel::TIPOS) . ']'],
            'descripcion' => ['label' => 'Descripción', 'rules' => 'required|min_length[10]|max_length[1000]'],
        ];

        if (! $this->validateData($datos, $reglas)) {
            return $this->volverConErrores();
        }

        (new ReporteModel())->insert([
            'usuario_id'  => usuarioId(),
            'estacion_id' => (int) $datos['estacion_id'],
            'tipo'        => $datos['tipo'],
            'descripcion' => $datos['descripcion'],
            'estado'      => 'Pendiente',
        ]);

        return redirect()->to('/mis-reportes')->with('success', 'Reporte enviado. Gracias por avisarnos.');
    }

    public function misReportes()
    {
        $data['reportes'] = (new ReporteModel())
            ->select('reportes.*, estaciones.nombre AS estacion_nombre')
            ->join('estaciones', 'estaciones.id = reportes.estacion_id')
            ->where('reportes.usuario_id', usuarioId())
            ->orderBy('reportes.id', 'DESC')
            ->findAll();

        return view('reportes/mis_reportes', $data);
    }

    /** Cambia el estado de una incidencia (solo admin, por POST). */
    public function cambiarEstado($id)
    {
        $modelo  = new ReporteModel();
        $reporte = $modelo->find((int) $id);
        $estado  = (string) $this->request->getPost('estado');

        if (! $reporte) {
            return redirect()->to('/reportes')->with('error', 'El reporte ya no existe.');
        }

        if (! in_array($estado, ReporteModel::ESTADOS, true)) {
            return redirect()->back()->with('error', 'Estado no válido.');
        }

        $modelo->update((int) $id, ['estado' => $estado]);

        return redirect()->back()->with('success', 'Reporte #' . (int) $id . ' marcado como ' . $estado . '.');
    }
}

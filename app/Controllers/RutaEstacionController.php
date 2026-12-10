<?php

namespace App\Controllers;

use App\Models\EstacionModel;
use App\Models\RutaEstacionModel;
use App\Models\RutaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class RutaEstacionController extends BaseController
{
    public function index()
    {
        $rutaId = (int) $this->request->getGet('ruta_id');

        $modelo = (new RutaEstacionModel())
            ->select('ruta_estacion.id, ruta_estacion.ruta_id, ruta_estacion.orden, rutas.nombre AS ruta_nombre, estaciones.nombre AS estacion_nombre')
            ->join('rutas', 'rutas.id = ruta_estacion.ruta_id')
            ->join('estaciones', 'estaciones.id = ruta_estacion.estacion_id');

        if ($rutaId > 0) {
            $modelo->where('ruta_estacion.ruta_id', $rutaId);
        }

        $data = [
            'asignaciones' => $modelo->orderBy('ruta_estacion.ruta_id', 'ASC')->orderBy('ruta_estacion.orden', 'ASC')->findAll(),
            'rutas'        => (new RutaModel())->orderBy('id', 'ASC')->findAll(),
            'rutaSel'      => $rutaId,
        ];

        return view('ruta_estacion/index', $data);
    }

    public function create()
    {
        $rutaSel = (int) $this->request->getGet('ruta_id');
        $sugerido = 1;

        if ($rutaSel > 0) {
            $max = \Config\Database::connect()
                ->table('ruta_estacion')
                ->selectMax('orden')
                ->where('ruta_id', $rutaSel)
                ->get()
                ->getRowArray();

            $sugerido = ((int) ($max['orden'] ?? 0)) + 1;
        }

        $data = [
            'rutas'          => (new RutaModel())->orderBy('id', 'ASC')->findAll(),
            'estaciones'     => (new EstacionModel())->orderBy('nombre', 'ASC')->findAll(),
            'rutaSel'        => $rutaSel,
            'ordenSugerido'  => $sugerido,
        ];

        return view('ruta_estacion/create', $data);
    }

    public function store()
    {
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, $this->reglas())) {
            return $this->volverConErrores();
        }

        $conflictos = $this->conflictos((int) $datos['ruta_id'], (int) $datos['estacion_id'], (int) $datos['orden']);

        if ($conflictos !== []) {
            return $this->volverConErrores($conflictos);
        }

        (new RutaEstacionModel())->insert($datos);

        return redirect()->to('/ruta-estacion?ruta_id=' . (int) $datos['ruta_id'])
            ->with('success', 'Parada agregada a la ruta.');
    }

    public function edit($id)
    {
        $data = [
            'asignacion' => $this->buscar($id),
            'rutas'      => (new RutaModel())->orderBy('id', 'ASC')->findAll(),
            'estaciones' => (new EstacionModel())->orderBy('nombre', 'ASC')->findAll(),
        ];

        return view('ruta_estacion/edit', $data);
    }

    public function update($id)
    {
        $asignacion = $this->buscar($id);
        $datos      = $this->datosFormulario();

        if (! $this->validateData($datos, $this->reglas())) {
            return $this->volverConErrores();
        }

        $conflictos = $this->conflictos(
            (int) $datos['ruta_id'],
            (int) $datos['estacion_id'],
            (int) $datos['orden'],
            (int) $asignacion['id']
        );

        if ($conflictos !== []) {
            return $this->volverConErrores($conflictos);
        }

        (new RutaEstacionModel())->update((int) $asignacion['id'], $datos);

        return redirect()->to('/ruta-estacion?ruta_id=' . (int) $datos['ruta_id'])
            ->with('success', 'Asignación actualizada correctamente.');
    }

    public function delete($id)
    {
        $modelo     = new RutaEstacionModel();
        $asignacion = $modelo->find((int) $id);

        if (! $asignacion) {
            return redirect()->to('/ruta-estacion')->with('error', 'La asignación ya no existe.');
        }

        $modelo->delete((int) $id);

        return redirect()->to('/ruta-estacion?ruta_id=' . (int) $asignacion['ruta_id'])
            ->with('success', 'Parada quitada de la ruta.');
    }

    // ------------------------------------------------------------------

    private function reglas(): array
    {
        return [
            'ruta_id'     => ['label' => 'Ruta', 'rules' => 'required|is_natural_no_zero|is_not_unique[rutas.id]'],
            'estacion_id' => ['label' => 'Estación', 'rules' => 'required|is_natural_no_zero|is_not_unique[estaciones.id]'],
            'orden'       => ['label' => 'Orden', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[200]'],
        ];
    }

    private function datosFormulario(): array
    {
        return [
            'ruta_id'     => trim((string) $this->request->getPost('ruta_id')),
            'estacion_id' => trim((string) $this->request->getPost('estacion_id')),
            'orden'       => trim((string) $this->request->getPost('orden')),
        ];
    }

    /** Una estación no se repite en la ruta y el orden no se comparte. Devuelve errores por campo. */
    private function conflictos(int $rutaId, int $estacionId, int $orden, int $ignorarId = 0): array
    {
        $errores = [];
        $modelo  = new RutaEstacionModel();

        $modelo->where('ruta_id', $rutaId)->where('estacion_id', $estacionId);
        if ($ignorarId > 0) {
            $modelo->where('id !=', $ignorarId);
        }
        if ($modelo->first() !== null) {
            $errores['estacion_id'] = 'Esa estación ya pertenece a la ruta.';
        }

        $modelo->where('ruta_id', $rutaId)->where('orden', $orden);
        if ($ignorarId > 0) {
            $modelo->where('id !=', $ignorarId);
        }
        if ($modelo->first() !== null) {
            $errores['orden'] = 'El orden ' . $orden . ' ya está ocupado en esta ruta.';
        }

        return $errores;
    }

    private function buscar($id): array
    {
        $asignacion = (new RutaEstacionModel())->find((int) $id);

        if (! $asignacion) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $asignacion;
    }
}

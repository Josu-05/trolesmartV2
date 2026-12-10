<?php

namespace App\Controllers;

use App\Models\EstacionModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class EstacionController extends BaseController
{
    public function index()
    {
        $data['estaciones'] = (new EstacionModel())
            ->select(
                'estaciones.*,
                (SELECT COUNT(*) FROM ruta_estacion re WHERE re.estacion_id = estaciones.id) AS total_rutas',
                false
            )
            ->orderBy('estaciones.id', 'ASC')
            ->findAll();

        return view('estaciones/index', $data);
    }

    public function create()
    {
        return view('estaciones/create');
    }

    public function store()
    {
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, $this->reglas())) {
            return $this->volverConErrores();
        }

        if ($this->nombreDuplicado($datos['nombre'])) {
            return $this->volverConErrores(['nombre' => 'Ya existe una estación con ese nombre.']);
        }

        (new EstacionModel())->insert($datos);

        return redirect()->to('/estaciones')->with('success', 'Estación registrada correctamente.');
    }

    public function edit($id)
    {
        $data['estacion'] = $this->buscar($id);

        return view('estaciones/edit', $data);
    }

    public function update($id)
    {
        $estacion = $this->buscar($id);
        $datos    = $this->datosFormulario();

        if (! $this->validateData($datos, $this->reglas())) {
            return $this->volverConErrores();
        }

        if ($this->nombreDuplicado($datos['nombre'], (int) $estacion['id'])) {
            return $this->volverConErrores(['nombre' => 'Ya existe otra estación con ese nombre.']);
        }

        (new EstacionModel())->update((int) $estacion['id'], $datos);

        return redirect()->to('/estaciones')->with('success', 'Estación actualizada correctamente.');
    }

    /** Se bloquea si la estación está en rutas, tiene reportes o es base/actual de una unidad. */
    public function delete($id)
    {
        $modelo   = new EstacionModel();
        $estacion = $modelo->find((int) $id);

        if (! $estacion) {
            return redirect()->to('/estaciones')->with('error', 'La estación ya no existe.');
        }

        $dep    = $modelo->dependencias((int) $id);
        $partes = [];

        if ($dep['rutas'] > 0) {
            $partes[] = pluralizar($dep['rutas'], 'ruta', 'rutas');
        }

        if ($dep['reportes'] > 0) {
            $partes[] = pluralizar($dep['reportes'], 'reporte', 'reportes');
        }

        if ($dep['unidades'] > 0) {
            $partes[] = pluralizar($dep['unidades'], 'unidad', 'unidades');
        }

        if ($partes !== []) {
            return redirect()->to('/estaciones')->with(
                'error',
                'No se puede eliminar «' . $estacion['nombre'] . '»: está vinculada a ' . implode(', ', $partes) . '.'
            );
        }

        $modelo->delete((int) $id);

        return redirect()->to('/estaciones')->with('success', 'Estación eliminada correctamente.');
    }

    // ------------------------------------------------------------------

    private function reglas(): array
    {
        return [
            'nombre'    => ['label' => 'Nombre', 'rules' => 'required|min_length[3]|max_length[100]'],
            'ubicacion' => ['label' => 'Ubicación', 'rules' => 'required|min_length[3]|max_length[255]'],
        ];
    }

    private function datosFormulario(): array
    {
        return [
            'nombre'      => trim((string) $this->request->getPost('nombre')),
            'ubicacion'   => trim((string) $this->request->getPost('ubicacion')),
            'es_terminal' => $this->request->getPost('es_terminal') ? 1 : 0,
        ];
    }

    private function nombreDuplicado(string $nombre, int $ignorarId = 0): bool
    {
        $modelo = new EstacionModel();
        $modelo->where('nombre', $nombre);

        if ($ignorarId > 0) {
            $modelo->where('id !=', $ignorarId);
        }

        return $modelo->first() !== null;
    }

    private function buscar($id): array
    {
        $estacion = (new EstacionModel())->find((int) $id);

        if (! $estacion) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $estacion;
    }
}

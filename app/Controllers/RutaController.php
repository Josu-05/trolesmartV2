<?php

namespace App\Controllers;

use App\Models\RutaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class RutaController extends BaseController
{
    public function index()
    {
        $data['rutas'] = (new RutaModel())
            ->select(
                'rutas.*,
                (SELECT COUNT(*) FROM ruta_estacion re WHERE re.ruta_id = rutas.id) AS total_estaciones,
                (SELECT COUNT(*) FROM unidades u WHERE u.ruta_id = rutas.id) AS total_unidades',
                false
            )
            ->orderBy('rutas.id', 'ASC')
            ->findAll();

        return view('rutas/index', $data);
    }

    public function create()
    {
        return view('rutas/create');
    }

    public function store()
    {
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, $this->reglas())) {
            return $this->volverConErrores();
        }

        if ($this->nombreDuplicado($datos['nombre'])) {
            return $this->volverConErrores(['nombre' => 'Ya existe una ruta con ese nombre.']);
        }

        (new RutaModel())->insert($datos);

        return redirect()->to('/rutas')->with('success', 'Ruta registrada correctamente.');
    }

    public function edit($id)
    {
        $data['ruta'] = $this->buscar($id);

        return view('rutas/edit', $data);
    }

    public function update($id)
    {
        $ruta  = $this->buscar($id);
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, $this->reglas())) {
            return $this->volverConErrores();
        }

        if ($this->nombreDuplicado($datos['nombre'], (int) $ruta['id'])) {
            return $this->volverConErrores(['nombre' => 'Ya existe otra ruta con ese nombre.']);
        }

        (new RutaModel())->update((int) $ruta['id'], $datos);

        return redirect()->to('/rutas')->with('success', 'Ruta actualizada correctamente.');
    }

    /** Se bloquea si la ruta tiene estaciones asignadas o unidades. */
    public function delete($id)
    {
        $modelo = new RutaModel();
        $ruta   = $modelo->find((int) $id);

        if (! $ruta) {
            return redirect()->to('/rutas')->with('error', 'La ruta ya no existe.');
        }

        $dep    = $modelo->dependencias((int) $id);
        $partes = [];

        if ($dep['estaciones'] > 0) {
            $partes[] = pluralizar($dep['estaciones'], 'estación asignada', 'estaciones asignadas');
        }

        if ($dep['unidades'] > 0) {
            $partes[] = pluralizar($dep['unidades'], 'unidad', 'unidades');
        }

        if ($partes !== []) {
            return redirect()->to('/rutas')->with(
                'error',
                'No se puede eliminar «' . $ruta['nombre'] . '»: tiene ' . implode(' y ', $partes) . '. Quítalas primero.'
            );
        }

        $modelo->delete((int) $id);

        return redirect()->to('/rutas')->with('success', 'Ruta eliminada correctamente.');
    }

    // ------------------------------------------------------------------

    private function reglas(): array
    {
        return [
            'nombre'          => ['label' => 'Nombre', 'rules' => 'required|min_length[3]|max_length[100]'],
            'sentido'         => ['label' => 'Sentido', 'rules' => 'required|in_list[' . implode(',', RutaModel::SENTIDOS) . ']'],
            'tiempo_estimado' => ['label' => 'Tiempo estimado', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[600]'],
        ];
    }

    private function datosFormulario(): array
    {
        return [
            'nombre'          => trim((string) $this->request->getPost('nombre')),
            'sentido'         => trim((string) $this->request->getPost('sentido')),
            'tiempo_estimado' => trim((string) $this->request->getPost('tiempo_estimado')),
        ];
    }

    private function nombreDuplicado(string $nombre, int $ignorarId = 0): bool
    {
        $modelo = new RutaModel();
        $modelo->where('nombre', $nombre);

        if ($ignorarId > 0) {
            $modelo->where('id !=', $ignorarId);
        }

        return $modelo->first() !== null;
    }

    private function buscar($id): array
    {
        $ruta = (new RutaModel())->find((int) $id);

        if (! $ruta) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $ruta;
    }
}

<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function index()
    {
        if (estaLogueado()) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function login(): RedirectResponse
    {
        $datos = [
            'correo'   => strtolower(trim((string) $this->request->getPost('correo'))),
            'password' => (string) $this->request->getPost('password'),
        ];

        $reglas = [
            'correo'   => ['label' => 'Correo', 'rules' => 'required|valid_email|max_length[100]'],
            'password' => ['label' => 'Contraseña', 'rules' => 'required|max_length[72]'],
        ];

        if (! $this->validateData($datos, $reglas)) {
            return redirect()->back()
                ->with('error', 'Ingresa un correo y una contraseña válidos.')
                ->with('viejo', ['correo' => $datos['correo']]);
        }

        // Máximo 5 intentos por minuto para cada combinación IP + correo
        $clave = md5($this->request->getIPAddress() . '|' . $datos['correo']);

        if (service('throttler')->check($clave, 5, MINUTE) === false) {
            return redirect()->back()
                ->with('error', 'Demasiados intentos. Espera un minuto e inténtalo de nuevo.')
                ->with('viejo', ['correo' => $datos['correo']]);
        }

        $usuario = (new UsuarioModel())->where('correo', $datos['correo'])->first();

        // Mismo mensaje para correo inexistente o contraseña errónea (no revela cuál falló)
        if (! $usuario || ! password_verify($datos['password'], $usuario['password'])) {
            return redirect()->back()
                ->with('error', 'Correo o contraseña incorrectos.')
                ->with('viejo', ['correo' => $datos['correo']]);
        }

        session()->regenerate(true); // evita fijación de sesión

        session()->set([
            'id'        => (int) $usuario['id'],
            'nombre'    => $usuario['nombre'],
            'correo'    => $usuario['correo'],
            'rol'       => $usuario['rol'],
            'logged_in' => true,
        ]);

        return redirect()->to('/');
    }

    public function registro()
    {
        if (estaLogueado()) {
            return redirect()->to('/');
        }

        return view('auth/registro');
    }

    public function guardarRegistro(): RedirectResponse
    {
        $datos = [
            'nombre'           => trim((string) $this->request->getPost('nombre')),
            'correo'           => strtolower(trim((string) $this->request->getPost('correo'))),
            'password'         => (string) $this->request->getPost('password'),
            'password_confirm' => (string) $this->request->getPost('password_confirm'),
        ];

        $reglas = [
            'nombre'           => ['label' => 'Nombre', 'rules' => 'required|min_length[3]|max_length[100]'],
            'correo'           => ['label' => 'Correo', 'rules' => 'required|valid_email|max_length[100]|is_unique[usuarios.correo]'],
            'password'         => ['label' => 'Contraseña', 'rules' => 'required|min_length[8]|max_length[72]'],
            'password_confirm' => ['label' => 'Confirmación', 'rules' => 'required|matches[password]'],
        ];

        $mensajes = [
            'correo'           => ['is_unique' => 'Ese correo ya está registrado.'],
            'password_confirm' => [
                'required' => 'Repite la contraseña.',
                'matches'  => 'Las contraseñas no coinciden.',
            ],
        ];

        if (! $this->validateData($datos, $reglas, $mensajes)) {
            return redirect()->back()
                ->with('error', 'Revisa los campos marcados.')
                ->with('errors', $this->validator->getErrors())
                ->with('viejo', ['nombre' => $datos['nombre'], 'correo' => $datos['correo']]);
        }

        try {
            (new UsuarioModel())->insert([
                'nombre'   => $datos['nombre'],
                'correo'   => $datos['correo'],
                'password' => password_hash($datos['password'], PASSWORD_DEFAULT),
                'rol'      => 'usuario', // siempre ciudadano; el rol nunca viene del formulario
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Registro de usuario fallido: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'No se pudo crear la cuenta. Inténtalo de nuevo.')
                ->with('viejo', ['nombre' => $datos['nombre'], 'correo' => $datos['correo']]);
        }

        return redirect()->to('/login')->with('success', 'Cuenta creada. Ya puedes iniciar sesión.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}

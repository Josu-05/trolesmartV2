<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Vuelve al formulario con lo escrito y los errores por campo.
     * Sin argumentos usa los errores del último validate()/validateData().
     */
    protected function volverConErrores(?array $errores = null): RedirectResponse
    {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Revisa los campos marcados.')
            ->with('errors', $errores ?? $this->validator->getErrors());
    }
}

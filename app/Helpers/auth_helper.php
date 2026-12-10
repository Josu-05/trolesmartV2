<?php

if (! function_exists('esAdmin')) {
    function esAdmin(): bool
    {
        return session()->get('rol') === 'admin';
    }
}

if (! function_exists('estaLogueado')) {
    function estaLogueado(): bool
    {
        return session()->get('logged_in') === true;
    }
}

if (! function_exists('usuarioId')) {
    function usuarioId(): int
    {
        return (int) session()->get('id');
    }
}

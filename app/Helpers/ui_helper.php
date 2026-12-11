<?php

/**
 * Utilidades de presentación: fechas, insignias, formularios y navegación.
 * Se carga automáticamente desde Config/Autoload.php.
 */

/**
 * Zona horaria en la que el servidor de BD guarda los TIMESTAMP.
 * Si en pantalla las fechas salen desfasadas 5 horas, cambia 'UTC' por 'America/Guayaquil'.
 */
if (! defined('DB_TIMEZONE')) {
    define('DB_TIMEZONE', 'UTC');
}

// ---------------------------------------------------------------------
// Fechas y textos
// ---------------------------------------------------------------------
if (! function_exists('fecha_local')) {
    /** Convierte una fecha de la BD a hora de Ecuador para mostrarla. */
    function fecha_local(?string $fecha, string $formato = 'd/m/Y H:i'): string
    {
        if (empty($fecha)) {
            return '—';
        }

        try {
            $dt = new DateTime($fecha, new DateTimeZone(DB_TIMEZONE));
            $dt->setTimezone(new DateTimeZone('America/Guayaquil'));

            return $dt->format($formato);
        } catch (Throwable $e) {
            return esc($fecha);
        }
    }
}

if (! function_exists('pluralizar')) {
    function pluralizar(int $n, string $singular, string $plural): string
    {
        return $n . ' ' . ($n === 1 ? $singular : $plural);
    }
}

if (! function_exists('ruta_partes')) {
    /** "C1 Norte-Sur | El Labrador - El Recreo" => ['C1 Norte-Sur', 'El Labrador - El Recreo'] */
    function ruta_partes(string $nombre): array
    {
        $partes = explode('|', $nombre, 2);

        return [trim($partes[0]), trim($partes[1] ?? '')];
    }
}

// ---------------------------------------------------------------------
// Insignias de estado
// ---------------------------------------------------------------------
if (! function_exists('badge_reporte')) {
    function badge_reporte(string $estado): string
    {
        $mapa  = ['Pendiente' => 'warning', 'En Proceso' => 'info', 'Resuelto' => 'success'];
        $color = $mapa[$estado] ?? 'secondary';

        return '<span class="badge text-bg-' . $color . '">' . esc($estado) . '</span>';
    }
}

if (! function_exists('badge_unidad')) {
    function badge_unidad(string $estado): string
    {
        $mapa = [
            'Disponible'        => 'success',
            'En servicio'       => 'primary',
            'Descanso'          => 'secondary',
            'Mantenimiento'     => 'warning',
            'Fuera de servicio' => 'danger',
        ];
        $color = $mapa[$estado] ?? 'secondary';

        return '<span class="badge text-bg-' . $color . '">' . esc($estado) . '</span>';
    }
}

if (! function_exists('badge_sentido')) {
    /** Sentido de una ruta o reporte; vacío = sin especificar. */
    function badge_sentido(?string $sentido): string
    {
        if ($sentido === null || $sentido === '') {
            return '<span class="text-muted">—</span>';
        }

        $icono = $sentido === 'Norte-Sur' ? 'bi-arrow-down' : 'bi-arrow-up';

        return '<span class="badge text-bg-light border"><i class="bi ' . $icono . ' me-1"></i>' . esc($sentido) . '</span>';
    }
}

// ---------------------------------------------------------------------
// Navegación y encabezados
// ---------------------------------------------------------------------
if (! function_exists('nav_activa')) {
    /** Devuelve ' active' si la URL actual empieza por alguno de los prefijos dados. */
    function nav_activa(string ...$prefijos): string
    {
        $actual = trim(service('request')->getPath(), '/');

        foreach ($prefijos as $prefijo) {
            $prefijo = trim($prefijo, '/');

            if ($prefijo === '' ? $actual === '' : ($actual === $prefijo || str_starts_with($actual, $prefijo . '/'))) {
                return ' active';
            }
        }

        return '';
    }
}

if (! function_exists('page_head')) {
    /** $acciones es HTML de confianza (botones armados por la propia vista). */
    function page_head(string $titulo, string $subtitulo = '', string $acciones = ''): string
    {
        $html = '<div class="page-head"><div><h1>' . esc($titulo) . '</h1>';

        if ($subtitulo !== '') {
            $html .= '<p>' . esc($subtitulo) . '</p>';
        }

        $html .= '</div>';

        if ($acciones !== '') {
            $html .= '<div class="page-actions">' . $acciones . '</div>';
        }

        return $html . '</div>';
    }
}

// ---------------------------------------------------------------------
// Formularios
// ---------------------------------------------------------------------
if (! function_exists('error_campo')) {
    /** Mensaje de error (ya escapado) del campo, enviado por el controlador en la sesión flash. */
    function error_campo(string $campo): string
    {
        $errores = session('errors');

        return is_array($errores) && isset($errores[$campo]) ? esc((string) $errores[$campo]) : '';
    }
}

if (! function_exists('ui_old')) {
    /** Valor previo del formulario (sin escapar; los helpers de campo escapan al imprimir). */
    function ui_old(string $campo, $defecto = ''): string
    {
        return (string) old($campo, $defecto, false);
    }
}

if (! function_exists('previo')) {
    /** Valor previo de login/registro: se guarda aparte para no dejar contraseñas en la sesión. */
    function previo(string $campo, string $defecto = ''): string
    {
        $viejo = session('viejo');

        return is_array($viejo) && isset($viejo[$campo]) ? (string) $viejo[$campo] : $defecto;
    }
}

if (! function_exists('ui_lista')) {
    /** ['A', 'B'] => ['A' => 'A', 'B' => 'B'], útil para ui_select. */
    function ui_lista(array $items): array
    {
        return array_combine($items, $items);
    }
}

if (! function_exists('ui_atributos')) {
    function ui_atributos(array $attrs): string
    {
        $salida = '';

        foreach ($attrs as $clave => $valor) {
            if ($valor === false || $valor === null) {
                continue;
            }

            $salida .= $valor === true
                ? ' ' . $clave
                : ' ' . $clave . '="' . esc((string) $valor, 'attr') . '"';
        }

        return $salida;
    }
}

if (! function_exists('ui_campo')) {
    /** Campo de texto, número, correo, contraseña o textarea (type => 'textarea'). */
    function ui_campo(string $name, string $label, $valor = '', array $attrs = [], string $ayuda = ''): string
    {
        $id    = 'f_' . $name;
        $error = error_campo($name);
        $clase = 'form-control' . ($error !== '' ? ' is-invalid' : '');
        $attrs = array_merge(['type' => 'text'], $attrs);

        $html = '<div class="mb-3"><label class="form-label" for="' . $id . '">' . esc($label) . '</label>';

        if ($attrs['type'] === 'textarea') {
            unset($attrs['type']);
            $html .= '<textarea class="' . $clase . '" id="' . $id . '" name="' . $name . '"'
                . ui_atributos($attrs) . '>' . esc((string) $valor) . '</textarea>';
        } else {
            $html .= '<input class="' . $clase . '" id="' . $id . '" name="' . $name . '" value="'
                . esc((string) $valor, 'attr') . '"' . ui_atributos($attrs) . '>';
        }

        $html .= '<div class="invalid-feedback">' . $error . '</div>';

        if ($ayuda !== '') {
            $html .= '<div class="form-text">' . esc($ayuda) . '</div>';
        }

        return $html . '</div>';
    }
}

if (! function_exists('ui_check')) {
    /** Casilla de verificación; envía el valor 1 cuando está marcada. */
    function ui_check(string $name, string $label, bool $marcado = false, string $ayuda = ''): string
    {
        $id = 'f_' . $name;

        $html = '<div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="' . $id . '" name="' . $name
            . '" value="1"' . ($marcado ? ' checked' : '') . '><label class="form-check-label" for="' . $id . '">'
            . esc($label) . '</label>';

        if ($ayuda !== '') {
            $html .= '<div class="form-text">' . esc($ayuda) . '</div>';
        }

        return $html . '</div>';
    }
}

if (! function_exists('ui_select')) {
    /** $opciones: [valor => texto]. */
    function ui_select(string $name, string $label, array $opciones, $valor = '', array $attrs = [], string $placeholder = ''): string
    {
        $id    = 'f_' . $name;
        $error = error_campo($name);
        $clase = 'form-select' . ($error !== '' ? ' is-invalid' : '');

        $html = '<div class="mb-3"><label class="form-label" for="' . $id . '">' . esc($label) . '</label>'
            . '<select class="' . $clase . '" id="' . $id . '" name="' . $name . '"' . ui_atributos($attrs) . '>';

        if ($placeholder !== '') {
            $html .= '<option value="">' . esc($placeholder) . '</option>';
        }

        foreach ($opciones as $v => $texto) {
            $sel   = (string) $v === (string) $valor ? ' selected' : '';
            $html .= '<option value="' . esc((string) $v, 'attr') . '"' . $sel . '>' . esc((string) $texto) . '</option>';
        }

        return $html . '</select><div class="invalid-feedback">' . $error . '</div></div>';
    }
}

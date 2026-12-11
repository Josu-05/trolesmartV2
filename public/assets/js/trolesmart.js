/* TroleSmart V2 — comportamiento de la interfaz */
(function () {
    'use strict';

    // Menú lateral en pantallas pequeñas
    var sidebar = document.getElementById('sidebar');
    var scrim = document.getElementById('scrim');
    var menuBtn = document.getElementById('menuBtn');

    function abrirMenu(abrir) {
        if (!sidebar) { return; }
        sidebar.classList.toggle('open', abrir);
        if (scrim) { scrim.classList.toggle('show', abrir); }
        if (menuBtn) { menuBtn.setAttribute('aria-expanded', abrir ? 'true' : 'false'); }
    }

    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            abrirMenu(!sidebar.classList.contains('open'));
        });
    }
    if (scrim) { scrim.addEventListener('click', function () { abrirMenu(false); }); }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { abrirMenu(false); }
    });

    // Confirmación de borrado: <button data-eliminar="URL" data-mensaje="texto">
    var modalEl = document.getElementById('modalEliminar');
    if (modalEl && window.bootstrap) {
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        var formEliminar = document.getElementById('formEliminar');
        var textoEliminar = document.getElementById('modalEliminarTexto');

        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-eliminar]');
            if (!btn) { return; }
            formEliminar.action = btn.getAttribute('data-eliminar');
            textoEliminar.textContent = btn.getAttribute('data-mensaje') || '¿Eliminar este registro?';
            modal.show();
        });
    }

    // Filtro de tablas en el navegador: <input data-filtro="#idTabla">
    document.querySelectorAll('[data-filtro]').forEach(function (input) {
        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            document.querySelectorAll(input.getAttribute('data-filtro') + ' tbody tr').forEach(function (tr) {
                tr.hidden = q !== '' && tr.textContent.toLowerCase().indexOf(q) === -1;
            });
        });
    });

    // Validación en el navegador (Bootstrap). El servidor valida siempre de nuevo.
    document.querySelectorAll('form.needs-validation').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
                form.querySelectorAll(':invalid').forEach(function (campo) {
                    var aviso = campo.parentElement.querySelector('.invalid-feedback');
                    if (aviso && aviso.textContent.trim() === '') { aviso.textContent = campo.validationMessage; }
                });
            }
            form.classList.add('was-validated');
        });
    });

    // Registro: la confirmación debe coincidir con la contraseña
    var pass = document.getElementById('f_password');
    var confirmar = document.getElementById('f_password_confirm');
    if (pass && confirmar) {
        var comparar = function () {
            confirmar.setCustomValidity(confirmar.value !== pass.value ? 'Las contraseñas no coinciden.' : '');
        };
        pass.addEventListener('input', comparar);
        confirmar.addEventListener('input', comparar);
    }

    // Filtro por ruta en asignaciones: <select data-autoenviar>
    document.querySelectorAll('select[data-autoenviar]').forEach(function (sel) {
        sel.addEventListener('change', function () { sel.form.submit(); });
    });

    // Reporte: el campo Sentido solo aplica a los tipos indicados en data-con-sentido del selector de tipo
    var selTipo = document.getElementById('f_tipo');
    var grupoSentido = document.getElementById('grupoSentido');
    var campoSentido = document.getElementById('f_sentido');
    if (selTipo && grupoSentido && campoSentido) {
        var tiposConSentido = (selTipo.getAttribute('data-con-sentido') || '').split(',');
        var actualizarSentido = function () {
            var aplica = tiposConSentido.indexOf(selTipo.value) !== -1;
            grupoSentido.hidden = !aplica;
            campoSentido.required = aplica;
            campoSentido.disabled = !aplica;
        };
        selTipo.addEventListener('change', actualizarSentido);
        actualizarSentido();
    }

    // Seguimiento de flota: refresca el avance de las unidades en recorrido cada 30 s, sin recargar.
    // Contenedor: [data-flota-url]; cada unidad: [data-viaje-id] con hijos [data-campo].
    var flota = document.querySelector('[data-flota-url]');
    if (flota) {
        var urlFlota = flota.getAttribute('data-flota-url');
        var idsEnRuta = Array.prototype.map.call(document.querySelectorAll('[data-viaje-id]'), function (el) {
            return el.getAttribute('data-viaje-id');
        });

        var pintar = function (contenedor, info) {
            contenedor.querySelectorAll('[data-campo]').forEach(function (el) {
                var campo = el.getAttribute('data-campo');

                if (campo === 'barra') {
                    el.style.width = info.progreso + '%';
                    if (el.parentElement) { el.parentElement.setAttribute('aria-valuenow', info.progreso); }
                } else if (campo === 'directo') {
                    el.hidden = !info.directo;
                    if (info.congestion) { el.textContent = 'Directo a ' + info.congestion; }
                } else if (info[campo] !== undefined && info[campo] !== null) {
                    el.textContent = info[campo];
                }
            });
        };

        var consultarFlota = function () {
            if (document.hidden) { return; }

            fetch(urlFlota, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (lista) {
                    if (!Array.isArray(lista)) { return; }

                    var vivos = {};
                    lista.forEach(function (info) {
                        vivos[String(info.id)] = true;
                        var el = document.querySelector('[data-viaje-id="' + info.id + '"]');
                        if (el) { pintar(el, info); }
                    });

                    // Si alguna unidad ya llegó, se recarga para mostrar su nuevo estado y posición
                    if (idsEnRuta.some(function (id) { return !vivos[id]; })) { window.location.reload(); }
                })
                .catch(function () { /* sin conexión o sesión caducada: se reintenta en el próximo ciclo */ });
        };

        if (idsEnRuta.length > 0) { window.setInterval(consultarFlota, 30000); }
    }
})();

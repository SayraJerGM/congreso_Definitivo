/**
 * validacion.js
 * Validación del lado del cliente para todos los formularios del proyecto.
 * Requisito: vacío + expresión regular
 */

// ─── Utilidades ────────────────────────────────────────────────────────────────
function mostrarError(campo, mensaje) {
  limpiarError(campo);
  campo.classList.add('campo-error');
  var span = document.createElement('span');
  span.className = 'msg-error';
  span.textContent = mensaje;
  campo.parentNode.appendChild(span);
}

function limpiarError(campo) {
  campo.classList.remove('campo-error');
  var prev = campo.parentNode.querySelector('.msg-error');
  if (prev) prev.remove();
}

function limpiarTodosErrores(form) {
  form.querySelectorAll('.campo-error').forEach(function(c){ c.classList.remove('campo-error'); });
  form.querySelectorAll('.msg-error').forEach(function(s){ s.remove(); });
  var alerta = form.querySelector('.alerta-cliente');
  if (alerta) alerta.remove();
}

// Expresiones regulares
var REGEX = {
  nombre    : /^[a-zA-ZáéíóúÁÉÍÓÚüÜñÑ\s]{3,80}$/,
  correo    : /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/,
  telefono  : /^[\d\s\-()+]{7,20}$/,
  institucion: /^.{3,100}$/,
  usuario   : /^[a-zA-Z0-9_]{3,30}$/,
  password  : /^.{6,}$/
};

// ─── Formulario de Registro ────────────────────────────────────────────────────
function validarRegistro(e) {
  var form   = document.getElementById('regForm');
  if (!form) return;
  limpiarTodosErrores(form);
  var ok = true;

  var nombre       = form.querySelector('[name="nombre"]');
  var correo       = form.querySelector('[name="correo"]');
  var telefono     = form.querySelector('[name="telefono"]');
  var institucion  = form.querySelector('[name="institucion"]');
  var tipo         = form.querySelector('[name="tipo"]');
  var tipo_envio   = form.querySelector('[name="tipo_envio"]');
  var archivo      = form.querySelector('[name="archivo"]');

  if (!nombre.value.trim()) {
    mostrarError(nombre, 'El nombre es obligatorio.'); ok = false;
  } else if (!REGEX.nombre.test(nombre.value.trim())) {
    mostrarError(nombre, 'Solo letras y espacios, mínimo 3 caracteres.'); ok = false;
  }

  if (!correo.value.trim()) {
    mostrarError(correo, 'El correo es obligatorio.'); ok = false;
  } else if (!REGEX.correo.test(correo.value.trim())) {
    mostrarError(correo, 'Escribe un correo válido (ej: nombre@dominio.com).'); ok = false;
  }

  if (!telefono.value.trim()) {
    mostrarError(telefono, 'El teléfono es obligatorio.'); ok = false;
  } else if (!REGEX.telefono.test(telefono.value.trim())) {
    mostrarError(telefono, 'Teléfono inválido. Solo dígitos, espacios, guiones y paréntesis.'); ok = false;
  }

  if (!institucion.value.trim()) {
    mostrarError(institucion, 'La institución es obligatoria.'); ok = false;
  } else if (!REGEX.institucion.test(institucion.value.trim())) {
    mostrarError(institucion, 'Mínimo 3 caracteres.'); ok = false;
  }

  if (!tipo.value) {
    mostrarError(tipo, 'Selecciona un tipo de registro.'); ok = false;
  }

  if (tipo && tipo.value === 'ponente') {
    if (tipo_envio && !tipo_envio.value) {
      mostrarError(tipo_envio, 'Selecciona el tipo de presentación.'); ok = false;
    }
    if (archivo && !archivo.value) {
      mostrarError(archivo, 'Debes subir un archivo.'); ok = false;
    }
  }

  if (!ok) {
    e.preventDefault();
    // DOM uso #1 → insertar banner de error arriba del formulario
    var banner = document.createElement('div');
    banner.className = 'alerta-error alerta-cliente';
    banner.innerHTML = '⚠️ Corrige los errores marcados antes de continuar.';
    form.insertBefore(banner, form.firstChild);
    banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
  return ok;
}

// ─── Formulario de Login Admin ─────────────────────────────────────────────────
function validarLogin(e) {
  var form = document.querySelector('form');
  if (!form) return;
  limpiarTodosErrores(form);
  var ok = true;

  var usuario  = form.querySelector('[name="usuario"]');
  var password = form.querySelector('[name="password"]');

  if (!usuario.value.trim()) {
    mostrarError(usuario, 'El usuario es obligatorio.'); ok = false;
  } else if (!REGEX.usuario.test(usuario.value.trim())) {
    mostrarError(usuario, 'Solo letras, números y guion bajo (3-30 caracteres).'); ok = false;
  }

  if (!password.value) {
    mostrarError(password, 'La contraseña es obligatoria.'); ok = false;
  } else if (!REGEX.password.test(password.value)) {
    mostrarError(password, 'La contraseña debe tener al menos 6 caracteres.'); ok = false;
  }

  if (!ok) e.preventDefault();
  return ok;
}

// ─── Inicialización ────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
  var regForm   = document.getElementById('regForm');
  var loginForm = document.querySelector('.card form');

  if (regForm)   regForm.addEventListener('submit', validarRegistro);
  if (loginForm) loginForm.addEventListener('submit', validarLogin);

  // Validación en tiempo real (blur)
  document.querySelectorAll('input, select').forEach(function(el) {
    el.addEventListener('blur', function() {
      if (this.value.trim()) limpiarError(this);
    });
  });
});

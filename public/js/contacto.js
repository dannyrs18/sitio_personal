const form = document.getElementById('form-contacto');
const btnEnviar = document.getElementById('btn-enviar');
const iconBoton = document.getElementById('icono-boton');
const txtBoton = document.getElementById('texto-boton');

form.addEventListener('submit', () => {
    btnEnviar.disabled = true;
    iconBoton.className = 'spinner-border spinner-border-sm me-2';
    txtBoton.textContent = 'Enviando...';
});

const btnRecargarCaptcha = document.getElementById('btn-recargar-captcha');
const imgCaptcha = document.getElementById('imagen-captcha');

btnRecargarCaptcha.addEventListener('click', () => {
    // Con la fecha obligamos a recargar la pantalla y no devuelva una cacheada
    imgCaptcha.src = '../actions/captcha.php?' + Date.now(); 
});
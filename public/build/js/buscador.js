document.addEventListener('DOMContentLoaded', function() {
    iniciarapp();
});

function iniciarapp() {
    buscarPorFecha();
}

function buscarPorFecha() {
    const fechaInput = document.querySelector('#fecha');
    fechaInput.addEventListener('input', function(e) {
        const fecha = e.target.value;
        
        window.location = `?fecha=${fecha}`;
        console.log('Buscando citas para la fecha:', fecha);
        
    });
}

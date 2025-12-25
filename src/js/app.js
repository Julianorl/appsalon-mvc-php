let paso = 1;
const pasoInicial = 1;
const pasoFinal = 3;

const cita = {
    id: '',
    nombre: '',
    fecha: '',
    hora: '',
    servicios: []
}

document.addEventListener('DOMContentLoaded', function () {
    iniciarApp(); //Cambia la seccion cuando preciona el tab

});

function iniciarApp() {
    mostrarSeccion(); //Muestra la seccion del paso 1
    tabs(); //Cambia la seccion cuando se precionen los tabs
    botonespaginador(); //Agrega o quita los botones del paginador
    paginaSiguiente(); //Pasa a la siguiente pagina
    paginaAnterior(); //Pasa a la pagina anterior  

    consultarAPI(); //Consulta la API de servicios

    idCliente(); //Agrega el id del cliente
    nombreCliente(); //Agrega el nombre del cliente
    seleccionarFecha(); //Agrega la fecha del cliente
    seleccionarHora(); //Agrega la hora del cliente

    mostrarResumen(); //Muestra el resumen de la cita

}

function mostrarSeccion() {
    //Ocultar la seccion con la clase mostrar
    const seccionAnterior = document.querySelector('.mostrar');
    if (seccionAnterior) {
        seccionAnterior.classList.remove('mostrar');
    }
    //seleccionar la seccion con el pasa
    const pasoSelecctor = `#paso-${paso}`;
    const seccion = document.querySelector(pasoSelecctor);
    seccion.classList.add('mostrar');

    //Quita la clase actual al tab anterior
    const tabAnterior = document.querySelector('.actual');
    if (tabAnterior) {
        tabAnterior.classList.remove('actual');
    }

    //Resalta el tab actual
    const tab = document.querySelector(`[data-paso="${paso}"]`);
    tab.classList.add('actual');

}

function tabs() {
    const botones = document.querySelectorAll('.tabs button');

    botones.forEach(boton => {
        boton.addEventListener('click', function (e) {
            paso = parseInt(e.target.dataset.paso)

            mostrarSeccion(); //Muestra la seccion del paso 
            botonespaginador(); //Agrega o quita los botones del paginador

        });
    })

}
function botonespaginador() {
    const botonsiguiente = document.querySelector('#siguiente');
    const botonAnterior = document.querySelector('#anterior');

    if (paso === 1) {
        botonAnterior.classList.add('ocultar');
        botonsiguiente.classList.remove('ocultar');
    }
    else if (paso === 3) {
        botonAnterior.classList.remove('ocultar');
        botonsiguiente.classList.add('ocultar');

        mostrarResumen(); //Muestra el resumen de la cita
    } else {
        botonAnterior.classList.remove('ocultar');
        botonsiguiente.classList.remove('ocultar');
    }
}

function paginaAnterior() {
    const paginaAnterior = document.querySelector('#anterior');
    paginaAnterior.addEventListener('click', function () {
        if (paso <= pasoInicial) return;
        paso--;
        botonespaginador();
        mostrarSeccion();

        if (paso === 3) {
            mostrarResumen(); //Muestra el resumen de la cita
        }
    })
}

function paginaSiguiente() {
    const paginaSiguiente = document.querySelector('#siguiente');
    paginaSiguiente.addEventListener('click', function () {
        if (paso >= pasoFinal) return;
        paso++;
        botonespaginador();
        mostrarSeccion();
    })
}

async function consultarAPI() {

    try {
        const url = `${location.origin}/api/servicios`;//`${location.origin}/api/servicios`;
        const resultado = await fetch(url);
        const servicios = await resultado.json();
        mostrarservicios(servicios);

    } catch (error) {
        console.log(error);
    }
}

function mostrarservicios(servicios) {
    servicios.forEach(servicio => {
        const { id, nombre, precio } = servicio;
        //Crear el elemento
        const nombreServicio = document.createElement('P');
        nombreServicio.classList.add('nombre-servicio');
        nombreServicio.textContent = nombre;

        const precioServicio = document.createElement('P');
        precioServicio.classList.add('precio-servicio');
        precioServicio.textContent = `$ ${precio}`;

        const servicioDiv = document.createElement('DIV');
        servicioDiv.classList.add('servicio');
        servicioDiv.dataset.idServicio = id;
        servicioDiv.onclick = function () {
            seleccionarServicio(servicio);
        }

        servicioDiv.appendChild(nombreServicio);
        servicioDiv.appendChild(precioServicio);

        //Seleccionar el div de servicios
        const serviciosDiv = document.querySelector('#servicios');
        serviciosDiv.appendChild(servicioDiv);


    });
}

function seleccionarServicio(servicio) {
    const { id } = servicio;
    const { servicios } = cita;

    const divServicio = document.querySelector(`[data-id-servicio="${id}"]`);
    //Comprobar servicio seleccionados
    if (servicios.some(agregado => agregado.id === id)) {
        // Eliminarlo
        cita.servicios = servicios.filter(agregado => agregado.id !== id)
        divServicio.classList.remove('seleccionado');
    } else {
        cita.servicios = [...servicios, servicio];
        divServicio.classList.add('seleccionado');
    }

}

function idCliente() {
    cita.id = document.querySelector('#id').value;
}

function nombreCliente() {
    const nombre = document.querySelector('#nombre').value;
    cita.nombre = nombre;
}

function seleccionarFecha() {
    const inputfecha = document.querySelector('#fecha');
    inputfecha.addEventListener('input', function (e) {
        const dia = new Date(e.target.value).getUTCDay();

        if ([6, 0].includes(dia)) {
            e.target.value = '';
            mostrarAlertas('fines de semana no permitidos', 'error', '.formulario');
        } else {
            cita.fecha = e.target.value;
        }
    });
}

function seleccionarHora() {
    const inputHora = document.querySelector('#hora');
    inputHora.addEventListener('input', function (e) {
        //Validar hora
        const horaSeleccionada = e.target.value;
        const hora = horaSeleccionada.split(':')[0];
        if (hora < 10 || hora > 18) {
            e.target.value = '';
            mostrarAlertas('Hora no valida, selecciona una hora entre las 10:00 y las 18:00', 'error', '.formulario');
        } else {
            cita.hora = horaSeleccionada;
        }
    });

}

function mostrarAlertas(mensaje, tipo, elemento, desaparece = true) {
    //Previene que se creen varias alertas
    const alertaPrevia = document.querySelector('.alertas');
    if (alertaPrevia) {
        alertaPrevia.remove();
    }

    //Crear alerta
    const alerta = document.createElement('DIV');
    alerta.textContent = mensaje;
    alerta.classList.add('alertas');
    alerta.classList.add(tipo);

    const referencia = document.querySelector(elemento);
    referencia.appendChild(alerta);
    if (desaparece) {
        //Eliminar alerta despues de 3 segundos
        setTimeout(() => {
            alerta.remove();
        }, 3000);

    }
}

function mostrarResumen() {
    const resumen = document.querySelector('.contenido-resumen');

    //Limpiar el contenido previo
    while (resumen.firstChild) {
        resumen.removeChild(resumen.firstChild);
    }

    if (Object.values(cita).includes('') || cita.servicios.length === 0) {
        mostrarAlertas
            ('Faltan datos de la cita', 'error', '.contenido-resumen');

        return;
    }

    //Formatear el div de resumen
    const { nombre, fecha, hora, servicios } = cita;

    //Heading para Servicios en resumen
    const HeadingServicios = document.createElement('h3');
    HeadingServicios.textContent = 'Resumen de servicios';
    resumen.appendChild(HeadingServicios);

    //Interando y mostrando los servicios
    servicios.forEach(servicio => {
        const { nombre, precio } = servicio;
        const contenedorServicio = document.createElement('DIV');
        contenedorServicio.classList.add('contenedor-servicio');

        const textoServicio = document.createElement('P');
        textoServicio.textContent = nombre;

        const precioServicio = document.createElement('P');
        precioServicio.innerHTML = `<span>Precio:</span> $ ${precio}`;

        contenedorServicio.appendChild(textoServicio);
        contenedorServicio.appendChild(precioServicio);

        resumen.appendChild(contenedorServicio);
    })

    //Heading para Servicios en resumen
    const Headingcita = document.createElement('h3');
    Headingcita.textContent = 'Resumen de cita';
    resumen.appendChild(Headingcita);


    const nombreCliente = document.createElement('P');
    nombreCliente.innerHTML = `<span>Nombre:</span> ${nombre}`;

    //Formatear la fecha
    const fechaObj = new Date(fecha);
    const mes = fechaObj.getMonth();
    const dia = fechaObj.getDate() + 2;
    const year = fechaObj.getFullYear();

    const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const fechaUTC = new Date(Date.UTC(year, mes, dia));
    const fechaformateada = fechaUTC.toLocaleDateString('es-CO', opciones);

    const fechaCliente = document.createElement('P');
    fechaCliente.innerHTML = `<span>fecha:</span> ${fechaformateada}`;

    const horaCliente = document.createElement('P');
    horaCliente.innerHTML = `<span>hora:</span> ${hora} horas`;

    //Boton para crear una cita
    const botonReservar = document.createElement('BUTTON');
    botonReservar.classList.add('boton');
    botonReservar.textContent = 'Reservar cita';
    botonReservar.onclick = reservarCita;

    resumen.appendChild(nombreCliente);
    resumen.appendChild(fechaCliente);
    resumen.appendChild(horaCliente);

    resumen.appendChild(botonReservar);

}

async function reservarCita() {

    const { nombre, fecha, hora, servicios, id } = cita;
    const idServicios = servicios.map(servicio => servicio.id);

    // console.log(idServicios);

    const datos = new FormData();
    datos.append('fecha', fecha);
    datos.append('hora', hora);
    datos.append('usuarioid', id);
    datos.append('servicios', idServicios);

    // console.log([...datos]);
    // return;

    try { //peticion hacia la api
        const url = '/api/citas';
        const respuesta = await fetch(url, {
            method: 'POST',
            body: datos
        });

        const resultado = await respuesta.json();


        if (resultado.resultado) {
            Swal.fire({
                icon: 'success',
                title: 'Cita creada',
                text: 'Tu cita fue creada correctamente',
                button: 'OK'
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Hubo un error al crear la cita',
                button: 'OK'
            }).theme(() => {
                setTimeout(() => {
                    window.location.reload();
                }, 3000);
            });
        }

    } catch (error) {

        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Error al asignar la cita, intenta de nuevo"
        });
    }



}



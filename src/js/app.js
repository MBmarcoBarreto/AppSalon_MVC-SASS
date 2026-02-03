let paso = 1;
const pasoInicial = 1;
const pasoFinal= 3;

const cita = {
    id : '',
    nombre: '',
    fecha: '',
    hora: '',
    servicios: []
}

document.addEventListener('DOMContentLoaded', function() {
    iniciarApp();
});

function iniciarApp() {
    mostrarSeccion(); // muestra y oculta las secciones
    tabs();           // cambia la sección al presionar los tabs
    botonesPaginador(); //agrega o quita los botones del paginador
    paginaSiguiente();
    paginaAnterior();

    consultarAPI(); //consulta la api en el backend de php
    idCliente();

    nombreCliente(); //añade el nombre del cliente al objeto de la cita
    seleccionarFecha(); //añade la fecha de la cita en el objeto
    seleccionarHora(); //añade la hora de la cita en el objeto

    mostrarResumen(); //Muestra el resumen de la cita
}

function mostrarSeccion() {
    const seccionAnterior = document.querySelector('.mostrar');
    if (seccionAnterior) {
        seccionAnterior.classList.remove('mostrar');
    }

    const seccion = document.querySelector(`#paso-${paso}`);
    if (seccion) {
        seccion.classList.add('mostrar');
    }

    const tabAnterior = document.querySelector('.actual');
    if (tabAnterior) {
        tabAnterior.classList.remove('actual');
    }

    const tab = document.querySelector(`[data-paso="${paso}"]`);
    if (tab) {
        tab.classList.add('actual');
    }
}

function tabs() {
    const botones = document.querySelectorAll('.tabs button');

    botones.forEach(boton => {
        boton.addEventListener('click', function(e) {
            paso = parseInt(e.target.dataset.paso);
            mostrarSeccion();

            botonesPaginador();
        });
    });
}

function botonesPaginador() {
    const paginaSiguiente = document.querySelector('#siguiente');
    const paginaAnterior = document.querySelector('#anterior');

    if (paso === 1) {
        paginaAnterior.classList.add('ocultar');
        paginaSiguiente.classList.remove('ocultar');
    }else if (paso === 3) {
        paginaAnterior.classList.remove('ocultar');
        paginaSiguiente.classList.add('ocultar');

        mostrarResumen();
    }else{
         paginaSiguiente.classList.remove('ocultar');
         paginaAnterior.classList.remove('ocultar');
    }

    mostrarSeccion();
}

function paginaAnterior() {
    const paginaAnterior = document.querySelector('#anterior');
    paginaAnterior.addEventListener('click', function () {
        
        if (paso <= pasoInicial) return;

        paso --;

        botonesPaginador();
    });
}
function paginaSiguiente() {
     const paginaSiguiente = document.querySelector('#siguiente');
    paginaSiguiente.addEventListener('click', function () {
        
        if (paso >= pasoFinal) return;

        paso ++;

        botonesPaginador();
    });
}

async function consultarAPI(){
    try {
        const url=  'http://localhost:3000/api/servicios';
        const resultado = await fetch(url);
        const servicios = await resultado.json();
        mostrarServicios(servicios);

    } catch (error) {
        console.log(error);
    }
}

function mostrarServicios(servicios) {
    servicios.forEach( servicio => {
        const {id, nombre , precio} = servicio;

        const nombreServicio = document.createElement('p');
        nombreServicio.classList.add('nombre-servicio');
        nombreServicio.textContent = nombre;

        const precioServicio = document.createElement('p');
        precioServicio.classList.add('precio-servicio');
        precioServicio.textContent = `$${precio}`;

        const servicioDiv = document.createElement('DIV');
        servicioDiv.classList.add('servicio');
        servicioDiv.dataset.idServicio = id;
        servicioDiv.onclick = function () {
            seleccionarServicio(servicio);
        }

        servicioDiv.appendChild(nombreServicio);
        servicioDiv.appendChild(precioServicio);

        document.querySelector('#servicios').appendChild(servicioDiv);

    });
}
function seleccionarServicio(servicio) {
    const { id } = servicio;
    const { servicios} = cita;

    //identificar el elemento al que sele da click
    const divServicio = document.querySelector(`[data-id-servicio="${id}"]`); 

    //comprobar si el servicio ya fue agregado
    if (servicios.some(agregado => agregado.id === id)) {
        //eliminarlo
        cita.servicios = servicios.filter( agregado => agregado.id !== id);
        divServicio.classList.remove('seleccionado');
        
    } else {
        //agregarlo
        cita.servicios = [...servicios , servicio];
        divServicio.classList.add('seleccionado');
    }
}
function idCliente() {
     cita.id = document.querySelector('#id').value;
}

function nombreCliente() {
    cita.nombre = document.querySelector('#nombre').value;
}

function seleccionarFecha() {
    const inputFecha = document.querySelector('#fecha');
    inputFecha.addEventListener('input', function (e) {

        const dia = new Date(e.target.value).getUTCDay();

        if ([6,0].includes(dia) ) {
            e.target.value = '';
            mostrarAlerta('Fines de semana no permitidos', 'error', '.formulario');
        }else{
            cita.fecha = e.target.value;
        }
    });
}

function seleccionarHora() {
    const inputHora = document.querySelector('#hora');
    inputHora.addEventListener('input', function (e) {
        
        const horaCita = e.target.value;
        const hora = horaCita.split(":") [0];
        if (hora < 10 || hora > 18) {
            e.target.value = '';
            mostrarAlerta('Hora no Valida', 'error','.formulario');
        } else {
            cita.hora = e.target.value;

        }
    });
}

function mostrarAlerta(mensaje,tipo , elemento , desaparece = true) {
    //previene que se genere mas de una alerta
    const alertaPrevia = document.querySelector('.alerta');
    if(alertaPrevia) {
        alertaPrevia.remove();
    };

    //scripting para crear la alerta
    const alerta = document.createElement('DIV');
    alerta.textContent = mensaje;
    alerta.classList.add('alerta');
    alerta.classList.add(tipo);


    const formulario = document.querySelector(elemento);
    formulario.appendChild(alerta);

    if (desaparece) {
        //elimina la alerta
        setTimeout(() => {
        alerta.remove();
        }, 3000 );
    }
   
}

function mostrarResumen() {
    const resumen = document.querySelector('.contenido-resumen');

    //limpiar el contenido al resumen
    while (resumen.firstChild) {
        resumen.removeChild(resumen.firstChild);
    }

    if (Object.values(cita).includes('') || cita.servicios.length=== 0) {
        mostrarAlerta('Faltan datos de servicio: Fecha u Hora', 'error' , '.contenido-resumen', false);
        return;
    } 

    //formatear el div de resumen
    const {nombre , fecha , hora , servicios } = cita;

    //heading para servicios en resumen
    const hedingServicios = document.createElement('H3');
    hedingServicios.textContent= 'Resumen de servicio';
    resumen.appendChild(hedingServicios);

    //iterando y mostrando los servicios
    servicios.forEach( servicio => {
        const {id , nombre , precio }= servicio;
        const contenedorServicio = document.createElement('DIV');
        contenedorServicio.classList.add('contenedor-servicio');

        const textoServicio = document.createElement('P');
        textoServicio.textContent = nombre;

        const precioServicio = document.createElement('P');
        precioServicio.innerHTML = `<span>Precio:</span> $${precio}`;

        contenedorServicio.appendChild(textoServicio);
        contenedorServicio.appendChild(precioServicio);

        resumen.appendChild(contenedorServicio);

    });

    //heading para cita en resumen
    const hedingCita = document.createElement('H3');
    hedingCita.textContent= 'Resumen de Cita';
    resumen.appendChild(hedingCita);

    const nombreCliente = document.createElement('p');
    nombreCliente.innerHTML = `<span>Nombre:</span> ${nombre}`;

    //formatear la fecha en español
    const fechaObj = new Date(fecha);
    const mes = fechaObj.getMonth();
    const dia = fechaObj.getDate() + 2;
    const year = fechaObj.getFullYear();

    const fechaUTC = new Date( Date.UTC(year, mes , dia));

    const opciones = { weekday: 'long' , year: 'numeric' , month: 'long', day: 'numeric' };
    const fechaFormateada = fechaUTC.toLocaleDateString('es-MX' , opciones);

    const fechaCita = document.createElement('p');
    fechaCita.innerHTML = `<span>Fecha:</span> ${fechaFormateada}`;

    const horaCita = document.createElement('p');
    horaCita.innerHTML = `<span>Hora:</span> ${hora} Horas`;

    //boton para crear una cita
    const botonReservar = document.createElement('BUTTON');
    botonReservar.classList.add('boton');
    botonReservar.textContent = 'Reservar Cita';
    botonReservar.onclick = reservarCita;

    resumen.appendChild(nombreCliente);
    resumen.appendChild(fechaCita);
    resumen.appendChild(horaCita);

    resumen.appendChild(botonReservar);
}

async function reservarCita() {
    const { nombre, fecha , hora , servicios ,id} = cita;

    const idServicios = servicios.map( servicio => servicio.id);

   const datos = new FormData();
  
   datos.append('fecha', fecha);
   datos.append('hora', hora);
    datos.append('usuarioId', id);
   datos.append('servicios', idServicios);
   

   //peticio hacia la api
   const url=  'http://localhost:3000/api/citas';
    
   const respuesta = await fetch(url , {
        method : 'POST', 
        body : datos
    });

   const resultado = await respuesta.json();
}
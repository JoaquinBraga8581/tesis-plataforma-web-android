@include('header')

<body>


    <div class="tacenter container pt1">
        <div class="jccenter row width100 mb-5">
            <div class="col-12">
                <div class="fdcolumn tacenter mb-4 dflex">
                    <h2 class="bold negrofont mb-3">Mis Cursos</h2>
                    <div class="underline-custom w60px"></div>
                </div>
                
                <div class="width100 jccenter  row">
                    @foreach($cursos as $curso)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="positionrelative ohidden mleft0 mright0 card displayflex product-card fdcolumn card-modern h-100">
                            <div class="ohidden jccenter aicenter h250px bgblanco ofcoverwidth100 displayflex product-img-container ohidden positionrelative">
<img src="{{ $curso->producto->imagen ?? '' }}"  alt="{{ $curso->producto->nombre }}" class="product-img ofcover h100p">
                            </div>
                              <div class="fdcolumn dflex card-body jccenter">
                                <h5 class="card-title fs1p1rem bold negrofont">{{$curso->producto->nombre }}</h5>
                                <p class="fs1p1rem card-text text-muted">{{ $curso->descripcion }}</p>
                                <button 
                                    class="cursorpointer cursoLink btn-seleccionar w-100 mt-auto"
                                    data-nombre="{{$curso->producto->nombre }}"
                                    data-precio="{{ $curso->precio }}"
                                    data-descripcion="{{ $curso->descripcion }}"
                                    data-imagen="{{ $curso->imagen }}"
                                    data-clases='@json($curso->clases)'
                                >
                                    <i class="fas fa-check-circle marr"></i>Seleccionar Curso
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Panel de Control Elegante -->
        <div class="width100  jccenter mb-5">
            <div class="col-12">
                <div class="campus-control-panel bgwhite">
                    <div class="jccenter row width100">
                        <!-- Siguiente Clase -->
                        <div class="col-lg-6 mb-3">
                            <div class="cursorpointer aicenter bgblanco control-card dflex" id="btnSiguienteClase">
                                <div class="colorwhite br50p fs20px w50px h50px control-icon jccenter aicenter dflex">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="control-content">
                                    <h5 class="bold negrofont mb-1">Siguiente Clase</h5>
                                    <small class="text-muted">Ver próxima sesión programada</small>
                                </div>
                                <div class="control-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Mis Clases -->
                        <div class="col-lg-6 mb-3">
                            <div class=" cursorpointer aicenter bgblanco control-card dflex control-disabled bgblanco" id="btnMisClases">
                                <div class="colorwhite br50p fs20px jccenter h50px w50px control-icon1 aicenter dflex">
                                    <i class="fas fa-chalkboard"></i>
                                </div>
                                <div class="control-content">
                                    <h5 class="bold negrofont mb-1">Mis Clases</h5>
                                    <small class="text-muted">Acceder a contenido del curso</small>
                                </div>
                                <div class="control-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información de Siguiente Clase -->
        <div id="claseRectangular" class="width100 row mb-5 jccenter displaynone" >
            <div class="col-12">
                <div class="siguiente-clase-card bgwhite">
                    <div class="fdcolumn dflex card-body jccenter tacenter p20px">
                        <i class="fas fa-calendar-alt dosem mb-3" style="color: #fcbd939c;"></i>
                        <h4 class="bold negrofont mb-3">Próxima Clase</h4>
                        <div id="siguienteClaseInfo"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenedor de Clases -->
        <div id="contenedorClases" class="mb-5" style="display:none;">
            <div class="clases-container ohidden bgwhite">
                <div class="p20px tacenter clases-header preview-card-left p20px ohidden">
                    <h4 class="bold negrofont mb-0">
                        <i class="fas fa-video marr"></i>Clases del Curso
                    </h4>
                </div>
                <div class="clases-body p20px">
                    <div id="clasesGrid" class="width100 row jccenter"></div>
                </div>
            </div>
        </div>

        <!-- Visor de PDF -->
        <div id="pdfViewerContainer" class="mb-5" style="display:none;">
            <div class="pdf-container ohidden bgwhite">
                <div class="p20px tacenter preview-card-left pdf-header p20px ohidden">
                    <div class="width100 row align-items-center jccenter">
                        <div class="col">
                            <h5 class="bold negrofont mb-0">
                                <i class="fas fa-file-pdf marr rojo1"></i>Material de Estudio
                            </h5>
                        </div>
                        <div class="col-auto">
                            <button class="bordernone cursorpointer aicenter colorwhite br50p jccenter dflex btn-close-pdf" onclick="document.getElementById('pdfViewerContainer').style.display='none'">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="pdf-body">
                    <iframe id="pdfViewer" src="" width="100%" height="700px" style="border: none;"></iframe>
                </div>
            </div>
        </div>


        </div>
    </div>

 
    <!-- Scripts -->
    <script>
        window.CSRF_TOKEN = "{{ csrf_token() }}";
        window.USER_LOGGED = "{{ Auth::check() ? 'true' : 'false' }}";
        window.LOGIN_URL = "{{ route('login') }}";

        let clasesSeleccionadas = [];

        // Seleccionar curso
        document.querySelectorAll('.btn-seleccionar').forEach(function(btn) {
            btn.addEventListener('click', function() {
                clasesSeleccionadas = JSON.parse(this.dataset.clases);

                // Habilitar botón "Mis Clases"
                let misClases = document.getElementById('btnMisClases');
                misClases.classList.remove('control-disabled');
                misClases.classList.add('cursorpointer control-enabled bgwhite');

                // Mostrar feedback visual
                showNotification('✅ Curso seleccionado correctamente', 'success');
            });
        });

        // Mostrar clases
        document.getElementById('btnMisClases').addEventListener('click', function(e) {
            e.preventDefault();
            if (!this.classList.contains('control-disabled')) {
                mostrarClases();
            }
        });

       // Cambiar la función mostrarClases() por esta:

// Actualizar la función mostrarClases() para agregar el evento al botón de Zoom:

function mostrarClases() {
    let contenedor = document.getElementById('contenedorClases');
    let grid = document.getElementById('clasesGrid');
    grid.innerHTML = '';

    if (clasesSeleccionadas.length === 0) {
        grid.innerHTML = `
            <div class="col-12 tacenter dflex p20px">
                <i class="fas fa-inbox tresem text-muted mb-3"></i>
                <h5 class="text-muted">No hay clases disponibles</h5>
                <p class="text-muted">Selecciona un curso para ver sus clases</p>
            </div>
        `;
    } else {
        clasesSeleccionadas.forEach(function(clase, idx) {
            grid.innerHTML += `
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="positionrelative ohidden clase-card-modern h-100 bgwhite">
                        <div class="clase-header bgblanco">
                            <div class="d-flex align-items-center">
                                <div class="colorwhite br50p fs20px h50px w50px jccenter control-icon aicenter dflex me-3" style="width: 35px; height: 35px; font-size: 14px;">
                                    <i class="fas fa-play"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 bold negrofont">${clase.curso_nombre || 'Curso'}</h6>
                                    <small class="text-muted">Clase ${clase.nro}: ${clase.nombre} </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="clase-actions">
                            <div class="d-grid gap-2">
                                <button class="bordernone btn btn-calendar-custom btn-agendar-calendario" 
                                        data-clase-id="${clase.id}"
                                        data-nombre="Clase ${clase.nombre}"
                                        data-fecha="${clase.fechaClase}"
                                        data-zoom="${clase.zoom_url || ''}"
                                        data-descripcion="Clase ${clase.nombre} del curso: ${clase.curso_nombre || 'Curso'}">
                                    <img src="{{ asset('img/Google_Calendar_icon_(2020).svg.png') }}" alt="Calendario" style="width:18px; height:18px; vertical-align:middle;" class="marr">Agregar a calendario
                                </button>
                                
                                <button class="bg00abff bordernone colorwhite btn btn-zoom-custom btn-mostrar-clase" 
                                        data-clase-id="${clase.id}"
                                        data-nombre="${clase.nombre}"
                                        data-fecha="${clase.fechaClase}"
                                        data-zoom="${clase.zoom_url || ''}"
                                        data-curso="${clase.curso_nombre || 'Curso'}">
                                    <img src="{{ asset('img/zoom.svg') }}" alt="Zoom" style="width:18px; height:18px; vertical-align:middle;" class="marr">Link de Zoom
                                </button>
                                
                                <button class="btn btn-outline-custom">
                                    <img src="{{ asset('img/images.png') }}" alt="Clase grabada" style="width:18px; height:18px; vertical-align:middle;" class="marr">Clase grabada
                                </button>
                                
                                <button class="btn btn-outline-custom btn-ver-pdf" 
                                        data-pdf="${clase.pdf_url ?? ''}" 
                                        data-nombre="Clase ${clase.nombre}">
                                    <img src="{{ asset('img/PDF_file_icon.svg.png') }}" alt="PDF" style="width:18px; height:18px; vertical-align:middle;" class="marr">Ver PDF
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
    }
    
    contenedor.style.display = 'block';
    contenedor.scrollIntoView({ behavior: 'smooth' });
}

// Agregar este nuevo evento para el botón "Link de Zoom"
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-mostrar-clase')) {
        const button = e.target;
        const claseData = {
            id: button.getAttribute('data-clase-id'),
            nombre: button.getAttribute('data-nombre'),
            fecha: button.getAttribute('data-fecha'),
            zoom_url: button.getAttribute('data-zoom'),
            curso_nombre: button.getAttribute('data-curso')
        };

        mostrarClaseEspecifica(claseData);
    }
});

// Nueva función para mostrar información de clase específica
function mostrarClaseEspecifica(clase) {
    // Mostrar el contenedor de clase rectangular
    document.getElementById('claseRectangular').style.display = 'block';
    
    // Verificar si la clase tiene fecha válida
    if (clase.fecha && clase.fecha !== 'null' && clase.fecha !== '') {
        const fechaClase = new Date(clase.fecha);
        const ahora = new Date();
        
        // Determinar si la clase es futura, actual o pasada
        const esFutura = fechaClase > ahora;
        const esHoy = fechaClase.toDateString() === ahora.toDateString();
        
        let estadoClase = '';
        let colorEstado = '';
        let iconoEstado = '';
        
        if (esHoy) {
            estadoClase = 'Clase de hoy';
            colorEstado = '#28a745'; // Verde
            iconoEstado = 'fas fa-play-circle';
        } else if (esFutura) {
            estadoClase = 'Clase programada';
            colorEstado = '#007bff'; // Azul
            iconoEstado = 'fas fa-calendar-check';
        } else {
            estadoClase = 'Clase pasada';
            colorEstado = '#6c757d'; // Gris
            iconoEstado = 'fas fa-history';
        }
        
        document.getElementById('siguienteClaseInfo').innerHTML = `
            <div class="fdcolumn tacenter dflex">
                <div class="mb-3">
                    <span class="badge" style="background-color: ${colorEstado}; color: white; padding: 8px 16px; border-radius: 20px; font-size: 14px;">
                        <i class="${iconoEstado} marr"></i>${estadoClase}
                    </span>
                </div>
                <h5 class="bold negrofont mb-2">${clase.curso_nombre}</h5>
                <h6 class="text-muted mb-3">Clase ${clase.nombre}</h6>
                <p class="mb-3">
                    <i class="fas fa-calendar marr"></i>
                    ${fechaClase.toLocaleString('es-ES', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })}
                </p>
                ${clase.zoom_url && clase.zoom_url !== '' ? `
                    <a href="${clase.zoom_url}" target="_blank" class="cursorpointer cursoLink">
                        <i class="fas fa-video marr"></i>Entrar al Zoom
                    </a>
                ` : `
                    <div class="alert alert-warning border-0" style="background: #fff3cd; border-radius: 10px; display: inline-block;">
                        <i class="fas fa-exclamation-triangle marr amarillo"></i>
                        <strong>Link de Zoom no disponible</strong>
                    </div>
                `}
            </div>
        `;
    } else {
        // Si no hay fecha programada
        document.getElementById('siguienteClaseInfo').innerHTML = `
            <div class="fdcolumn tacenter dflex">
                <h5 class="bold negrofont mb-2">${clase.curso_nombre}</h5>
                <h6 class="text-muted mb-3">Clase ${clase.nombre}</h6>
                <div class="alert alert-info border-0" style="background: #d1ecf1; border-radius: 10px; display: inline-block;">
                    <i class="fas fa-info-circle marr celeste"></i>
                    <strong>Fecha por confirmar</strong><br>
                    <small>La fecha de esta clase será anunciada próximamente</small>
                </div>
                ${clase.zoom_url && clase.zoom_url !== '' ? `
                    <div class="mt-3">
                        <a href="${clase.zoom_url}" target="_blank" class="cursorpointer cursoLink">
                            <i class="fas fa-video marr"></i>Entrar al Zoom
                        </a>
                    </div>
                ` : ''}
            </div>
        `;
    }
    
    // Hacer scroll suave hacia la información de la clase
    document.getElementById('claseRectangular').scrollIntoView({ behavior: 'smooth' });
    
    // Mostrar notificación
    showNotification(`📚 Mostrando información de Clase ${clase.nombre}`, 'success');
}

// Mantener la función original de "Siguiente Clase" sin cambios
document.getElementById('btnSiguienteClase').addEventListener('click', function() {
    if (!clasesSeleccionadas.length) {
        document.getElementById('claseRectangular').style.display = 'block';
        document.getElementById('siguienteClaseInfo').innerHTML = `
            <div class="alert alert-warning border-0" style="background: #fff3cd; border-radius: 10px;">
                <i class="fas fa-exclamation-triangle marr amarillo"></i>
                <strong>No tienes clases asignadas</strong><br>
                <small>Selecciona un curso para ver tus próximas clases</small>
            </div>
        `;
        return;
    }

    const ahora = new Date();
    const futuras = clasesSeleccionadas
        .filter(c => c.fechaClase && new Date(c.fechaClase) > ahora)
        .sort((a, b) => new Date(a.fechaClase) - new Date(b.fechaClase));

    document.getElementById('claseRectangular').style.display = 'block';
    
    if (futuras.length) {
        const siguiente = futuras[0];
        document.getElementById('siguienteClaseInfo').innerHTML = `
            <div class="fdcolumn tacenter dflex">
                <h5 class="bold negrofont mb-3">Clase ${siguiente.nombre}</h5>
                <p class="mb-3">
                    <i class="fas fa-calendar marr"></i>
                    ${new Date(siguiente.fechaClase).toLocaleString('es-ES', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })}
                </p>
                <a href="${siguiente.zoom_url}" target="_blank" class="cursorpointer cursoLink">
                    <i class="fas fa-video marr"></i>Entrar al Zoom
                </a>
            </div>
        `;
    } else {
        document.getElementById('siguienteClaseInfo').innerHTML = `
            <div class="alert alert-info border-0" style="background: #d1ecf1; border-radius: 10px;">
                <i class="fas fa-info-circle marr celeste"></i>
                <strong>No hay próximas clases agendadas</strong><br>
                <small>Todas las clases han sido completadas</small>
            </div>
        `;
    }
    
    document.getElementById('claseRectangular').scrollIntoView({ behavior: 'smooth' });
});

// ... resto del código JavaScript permanece igual

        // Ver PDF
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-ver-pdf')) {
                const pdfUrl = e.target.getAttribute('data-pdf');
                const pdfViewer = document.getElementById('pdfViewer');
                const pdfContainer = document.getElementById('pdfViewerContainer');
                
                if (pdfUrl) {
                    pdfViewer.src = pdfUrl;
                    pdfContainer.style.display = 'block';
                    pdfContainer.scrollIntoView({ behavior: 'smooth' });
                } else {
                    showNotification('❌ No hay PDF disponible para esta clase', 'error');
                }
            }
        });

        // Siguiente clase
        document.getElementById('btnSiguienteClase').addEventListener('click', function() {
            if (!clasesSeleccionadas.length) {
                document.getElementById('claseRectangular').style.display = 'block';
                document.getElementById('siguienteClaseInfo').innerHTML = `
                    <div class="alert alert-warning border-0" style="background: #fff3cd; border-radius: 10px;">
                        <i class="fas fa-exclamation-triangle marr amarillo"></i>
                        <strong>No tienes clases asignadas</strong><br>
                        <small>Selecciona un curso para ver tus próximas clases</small>
                    </div>
                `;
                return;
            }

            const ahora = new Date();
            const futuras = clasesSeleccionadas
                .filter(c => c.fechaClase && new Date(c.fechaClase) > ahora)
                .sort((a, b) => new Date(a.fechaClase) - new Date(b.fechaClase));

            document.getElementById('claseRectangular').style.display = 'block';
            
            if (futuras.length) {
                const siguiente = futuras[0];
                document.getElementById('siguienteClaseInfo').innerHTML = `
                    <div class="fdcolumn tacenter dflex">
                        <h5 class="bold negrofont mb-3">${siguiente.nombre}</h5>
                        <p class="mb-3">
                            <i class="fas fa-calendar marr"></i>
                            ${new Date(siguiente.fechaClase).toLocaleString('es-ES', {
                                weekday: 'long',
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            })}
                        </p>
                        <a href="${siguiente.zoom_url}" target="_blank" class=cursorpointer cursoLink">
                            <i class="fas fa-video marr"></i>Entrar al Zoom
                        </a>
                    </div>
                `;
            } else {
                document.getElementById('siguienteClaseInfo').innerHTML = `
                    <div class="alert alert-info border-0" style="background: #d1ecf1; border-radius: 10px;">
                        <i class="fas fa-info-circle marr celeste"></i>
                        <strong>No hay próximas clases agendadas</strong><br>
                        <small>Todas las clases han sido completadas</small>
                    </div>
                `;
            }
            
            document.getElementById('claseRectangular').scrollIntoView({ behavior: 'smooth' });
        });

        // ... resto del código JavaScript para Google Calendar (mantener igual)
        // Función para agendar en el calendario personal del usuario
        document.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-agendar-calendario')) {
        const button = e.target;
        const claseData = {
            nombre: button.getAttribute('data-nombre'),
            fecha: button.getAttribute('data-fecha'),
            zoom_url: button.getAttribute('data-zoom'),
            descripcion: button.getAttribute('data-descripcion')
        };

        agregarAMiCalendario(claseData, button);
    }
});

function agregarAMiCalendario(claseData, button) {
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin marr"></i>Agregando...';
    button.disabled = true;

    const fechaInicio = new Date(claseData.fecha);
    const fechaFin = new Date(fechaInicio.getTime() + (60 * 60 * 1000)); // 1 hora después

    const eventData = {
        titulo: `📚 ${claseData.nombre}`,
        descripcion: `${claseData.descripcion}\n\n⏰ Recordatorio: Tienes una clase programada`,
        fecha_inicio: fechaInicio.toISOString(),
        fecha_fin: fechaFin.toISOString(),
        zoom_url: claseData.zoom_url
    };

    console.log('Enviando datos del evento:', eventData);

    fetch('/calendar/create-event', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.CSRF_TOKEN
        },
        body: JSON.stringify(eventData)
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.text(); // USAR text() primero
    })
    .then(text => {
        console.log('Response text:', text);
        try {
            const data = JSON.parse(text); // Parsear manualmente
            console.log('Parsed data:', data);
            
            if (data.success) {
                button.innerHTML = '<i class="fas fa-check marr"></i>Agregado';
                button.classList.remove('btn-calendar-custom');
                button.classList.add('bg00abff colorwhite btn-zoom-custom bordernone');
                
                showNotification('✅ Evento agregado a tu calendario personal', 'success');
                
                setTimeout(() => {
                    if (data.event_link && confirm('¿Quieres ver el evento en tu Google Calendar?')) {
                        window.open(data.event_link, '_blank');
                    }
                }, 1500);
            } else {
                console.error('Error en respuesta:', data);
                
                if (data.redirect) {
                    if (confirm('🔐 Necesitas autorizar el acceso a tu Google Calendar para continuar. ¿Proceder?')) {
                        window.location.href = data.redirect;
                        return; // No restaurar el botón si vamos a redirigir
                    }
                } else {
                    showNotification('❌ ' + (data.message || 'Error desconocido'), 'error');
                }
                
                // Restaurar botón solo si no hay redirección
                button.innerHTML = originalText;
                button.disabled = false;
            }
        } catch (e) {
            console.error('Error parsing JSON:', e);
            console.error('Raw response:', text);
            showNotification('❌ Error en la respuesta del servidor', 'error');
            
            button.innerHTML = originalText;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showNotification('❌ Error de conexión al agregar el evento', 'error');
        
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 350px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 10px; border: none;';
            notification.innerHTML = `
                <strong>${message}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 5000);
        }
    </script>
</body>

@include('footer')
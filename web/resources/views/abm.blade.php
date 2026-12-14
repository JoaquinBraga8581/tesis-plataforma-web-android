
@include('header')
<meta name="csrf-token" content="{{ csrf_token() }}">


<div class="tacenter container mt-5">
    <!-- Cards iniciales -->
    <div class="width100 row justify-content-center mb-4 p-0">
      <div id="cardsIniciales" class="width100 row w-100">
        <div class="col-md-6 d-flex">
          <div id="cardAgregar" class="positionrelative ohidden card card-modern text-white w-100 h-100 cursorpointer mh350px"  onclick="showAgregar()">
            <img src="https://images.squarespace-cdn.com/content/v1/6600300b3fdec83fcb1a2c69/c4fa7532-80bd-4ca8-b26e-e4748fe9808e/clothing-drive.jpg" 
                 alt="Agregar" 
                 class="card-img h-100 ofcover fbrighness">
            <div class="card-img-overlay d-flex flex-column justify-content-center align-items-center">
              <h3 class="fs2p5rem  bold" >Agregar</h3>
            </div>
          </div>
        </div>

        <div class="col-md-6 d-flex">
          <div id="cardGestionar" class="positionrelative ohidden card card-modern text-white w-100 h-100 cursorpointer mh350px" onclick="showGestionar()">
            <img src="https://e.rpp-noticias.io/xlarge/2017/01/30/460146_336787.png" 
                 alt="Gestionar" 
                 class="card-img h-100 ofcover fbrighness" >
            <div class="card-img-overlay d-flex flex-column justify-content-center align-items-center">
              <h3 class="fs2p5rem  bold">Gestionar</h3>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Cards de crear -->
    <div id="crearCards" class="width100 row w-100 hidden position-relative p-0">
      <div class="col-md-6 d-flex">
        <div class="ohidden card positionrelative card-modern text-white w-100 h-100 cursorpointer mh350px" >
          <img src="https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752154904/a170d67d-eec0-473e-97f7-fdedf176fb99.png" 
               alt="Crear producto" 
               class="card-img h-100 ofcover fbrighness" >
          <a href="{{ route('contenido.crear', ['tipo' => 'producto']) }}" class="card-img-overlay d-flex flex-column justify-content-center align-items-center text-white text-decoration-none">
            <h3 class="fs2rem bold card-title" >Crear Producto</h3>
          </a>
        </div>
      </div>

      <div class="col-md-6 d-flex">
        <div class="positionrelative ohidden card card-modern text-white w-100 h-100 cursorpointer mh350px">
          <img src="https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752154996/7d20aba5-a712-49d2-bd9c-451c90e703b3.png" 
               alt="Crear noticia" 
               class="card-img h-100 ofcover fbrighness" >
          <a href="{{ route('contenido.crear', ['tipo' => 'noticia']) }}" class="card-img-overlay d-flex flex-column justify-content-center align-items-center text-white text-decoration-none">
            <h3 class="fs2rem bold card-title" >Crear Noticia</h3>
          </a>
        </div>
      </div>
    </div>

    <!-- Contenedor de gestión -->
    <div class="tacenter container mt-5 displaynone" id="gestionarContainer" >
      <div class="table-nav-buttons">
        <button id="btnCursos" class="btn-table-nav btn-cursos" onclick="showTable('cursos')">
          📚 Cursos
        </button>
        <button id="btnUsuarios" class="btn-table-nav btn-usuarios" onclick="showTable('usuarios')">
          👥 Usuarios
        </button>
        <button id="btnServicios" class="btn-table-nav btn-servicios" onclick="showTable('servicios')">
          🛍️ Productos/Servicios
        </button>
      </div>

      <div id="tableContainer" class="displaynone" >
        <!-- Tabla de Cursos -->
        <div id="cursos" class="displaynone" >
          <div class="modern-table-container">
            <div class="modern-table-header" id="cursosHeader">
              <h3>📚 Gestión de Cursos</h3>
            </div>
            <table class="table-modern">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Descripción</th>
                  <th>Estudiantes</th>
                  <th>Clases</th>
                  <th style="text-align: center;">Acciones</th>
                </tr>
              </thead>
              <tbody>
                @foreach($cursos as $curso)
                <tr>
                  <td>
                    <span class="id-badge">{{ $curso->id }}</span>
                  </td>
                  <td>
                    <strong>{{ $curso->producto->nombre }}</strong>
                  </td>
                  <td>
                    <span style="font-weight: 600; color: #aab9b0;">{{$curso->descripcion }}</span>
                  </td>
                  <td>
                    <span class="badge-modern badge-info-modern">
                      {{ $curso->users->count() }} inscriptos
                    </span>
                  </td>
                  <td>
                    <span class="badge-modern badge-success-modern">
                      {{ $curso->clases->count() }} clases
                    </span>
                  </td>
                  <td style="text-align: center;">
                    <button class="btn-action-modern btn-edit-modern btn-editar-curso" 
                            data-toggle="modal"
                            data-target="#modalEditarCurso"
                            data-id="{{ $curso->id }}"
                            data-nombre="{{ $curso->producto->nombre }}"
                            data-precio="{{ $curso->descripcion }}"
                            data-descripcion="{{ $curso->descripcion }}">
                      ✏️ Editar
                    </button>
                    
                    <form action="{{ route('abm.cursos.destroy', $curso->id) }}" class="displayinline" method="POST">
                      @csrf
{{ method_field('DELETE') }} 
                     <button class="btn-action-modern btn-delete-modern" onclick="return confirm('¿Eliminar curso?')">
                        🗑️ Eliminar
                      </button>
                    </form>
                    
                    <button class="btn-action-modern btn-info-modern btn-gestionar-clases" data-curso-id="{{ $curso->id }}">
                      📖 Clases
                    </button>
                    
                    <button class="btn-action-modern btn-primary-modern btn-asignar-usuarios" data-curso-id="{{ $curso->id }}">
                      👥 Usuarios
                    </button>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        <!-- Tabla de Usuarios -->
        <div id="usuarios" class="displaynone">
          <div class="modern-table-container">
            <div class="modern-table-header" id="usuariosHeader" >
              <h3>👥 Gestión de Usuarios</h3>
            </div>
            <table class="table-modern">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre Completo</th>
                  <th>Email</th>
                  <th>Rol</th>
                  <th style="text-align: center;">Acciones</th>
                </tr>
              </thead>
              <tbody>
                @foreach($usuarios as $usuario)
                <tr>
                  <td>
                    <span class="id-badge">{{ $usuario->id }}</span>
                  </td>
                  <td>
                    <strong>{{ $usuario->name }} {{ $usuario->surname }}</strong>
                  </td>
                  <td>
                    <span style="color: #4a5568;">{{ $usuario->email }}</span>
                  </td>
                  <td>
                    <span class="badge-modern badge-warning-modern">
                      {{ $usuario->rolNombre->nombre ?? 'Sin rol' }}
                    </span>
                  </td>
                  <td style="text-align: center;">
                    <a href="#" 
                       class="btn-action-modern btn-edit-modern btn-editar-usuario"
                       data-toggle="modal"
                       data-target="#modalEditarUsuario"
                       data-id="{{ $usuario->id }}"
                       data-name="{{ $usuario->name }}"
                       data-surname="{{ $usuario->surname }}"
                       data-email="{{ $usuario->email }}"
                       data-telefono="{{ $usuario->telefono }}"
                       data-rol="{{ $usuario->rol }}"
                       data-nacionalidad="{{ $usuario->nacionalidad }}">
                      ✏️ Modificar
                    </a>
                    <form action="{{ route('abm.usuarios.destroy', $usuario->id) }}" method="POST" class="displayinline" >
                      @csrf
{{ method_field('DELETE') }}         
             <button class="btn-action-modern btn-delete-modern" onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
                        🗑️ Eliminar
                      </button>
                    </form>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
            <div class="text-center" style="padding: 1.5rem;">
              <button class="btn-add-user" data-toggle="modal" data-target="#modalAgregarUsuario">
                ➕ Agregar Usuario
              </button>
            </div>
          </div>
        </div>

        <!-- Tabla de Productos/Servicios -->
        <div id="servicios" class="displaynone" >
          <div class="modern-table-container">
            <div class="modern-table-header" id="productosHeader">
              <h3>🛍️ Gestión de Productos y Servicios</h3>
            </div>
            <table class="table-modern">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Precio</th>
                  <th style="text-align: center;">Acciones</th>
                </tr>
              </thead>
              <tbody>
                @foreach($productos as $producto)
                <tr>
                  <td>
                    <span class="id-badge">{{ $producto->id }}</span>
                  </td>
                  <td>
                    <strong>{{ $producto->nombre }}</strong>
                  </td>
                  <td>
                    <span style="font-weight: 600; color: #48bb78;">${{ number_format($producto->precio, 2) }}</span>
                  </td>

                  <td style="text-align: center;">
                    <a href="#" 
                       class="btn-action-modern btn-edit-modern btn-editar-producto"
                       data-toggle="modal"
                       data-target="#modalEditarProducto"
                       data-id="{{ $producto->id }}"
                       data-nombre="{{ $producto->nombre }}"
                       data-precio="{{ $producto->precio }}"
                       data-imagen="{{ $producto->imagen }}">
                      ✏️ Modificar
                    </a>
                    <form action="{{ route('abm.productos.destroy', $producto->id) }}" method="POST" class="displayinline">
                      @csrf
{{ method_field('DELETE') }}                
      <button class="btn-action-modern btn-delete-modern" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                        🗑️ Eliminar
                      </button>
                    </form>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Botón Volver -->
    <button onclick="volverInicio()" 
            id="btnVolver"
            class="btn btn-light shadow-lg w60px"
            aria-label="Volver">
      ←
    </button>
  </div>
</main>

<!-- MODALES -->
 @include('modales.crear-usuario')
@include('modales.gestionar-clases')
@include('modales.asignar-usuarios')
@include('modales.editar-curso')
@include('modales.editar-usuario')
@include('modales.editar-producto')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// FUNCIONES DE NAVEGACIÓN CORREGIDAS (SIN DUPLICADOS)
function showAgregar() {
  console.log('showAgregar called');
  const cardsIniciales = document.getElementById("cardsIniciales");
  const crearCards = document.getElementById("crearCards");
  const btnVolver = document.getElementById("btnVolver");

  if (!cardsIniciales || !crearCards || !btnVolver) {
    console.error('Elementos no encontrados');
    return;
  }

  crearCards.classList.remove("fade-in", "fade-out");
  crearCards.style.opacity = "";
  crearCards.style.transform = "";

  cardsIniciales.classList.add("fade-out");
  setTimeout(() => {
    cardsIniciales.classList.add("hidden");
    cardsIniciales.classList.remove("fade-out", "visible", "fade-in");
    
    crearCards.classList.remove("hidden");
    void crearCards.offsetWidth;
    crearCards.classList.add("visible", "fade-in");
    btnVolver.style.display = "block";
  }, 500);
}

function showGestionar() {
  console.log('showGestionar called');
  const cardsIniciales = document.getElementById("cardsIniciales");
  const gestionarContainer = document.getElementById("gestionarContainer");
  const btnVolver = document.getElementById("btnVolver");

  if (!cardsIniciales || !gestionarContainer || !btnVolver) {
    console.error('Elementos no encontrados');
    return;
  }

  gestionarContainer.classList.remove("fade-in", "fade-out");
  gestionarContainer.style.opacity = "";
  gestionarContainer.style.transform = "";

  cardsIniciales.classList.add("fade-out");
  setTimeout(() => {
    cardsIniciales.classList.add("hidden");
    cardsIniciales.classList.remove("fade-out", "visible", "fade-in");
    
    gestionarContainer.style.display = "block";
    void gestionarContainer.offsetWidth;
    gestionarContainer.classList.add("fade-in");
    btnVolver.style.display = "block";
  }, 500);
}

function volverInicio() {
  console.log('volverInicio called');
  const cardsIniciales = document.getElementById("cardsIniciales");
  const crearCards = document.getElementById("crearCards");
  const gestionarContainer = document.getElementById("gestionarContainer");
  const btnVolver = document.getElementById("btnVolver");

  let vistaActiva = null;
  
  if (!crearCards.classList.contains("hidden")) {
    vistaActiva = crearCards;
    console.log('Vista activa: crearCards');
  } else if (gestionarContainer.style.display === "block") {
    vistaActiva = gestionarContainer;
    console.log('Vista activa: gestionarContainer');
  }

  if (vistaActiva) {
    vistaActiva.classList.add("fade-out");
    setTimeout(() => {
      if (vistaActiva === crearCards) {
        vistaActiva.classList.add("hidden");
        vistaActiva.classList.remove("fade-out", "visible", "fade-in");
        vistaActiva.style.opacity = "";
        vistaActiva.style.transform = "";
      } else {
        vistaActiva.style.display = "none";
        vistaActiva.classList.remove("fade-out", "fade-in");
        vistaActiva.style.opacity = "";
        vistaActiva.style.transform = "";
        
        const elementos = ['cursos', 'usuarios', 'servicios', 'tableContainer'];
        elementos.forEach(id => {
          const elemento = document.getElementById(id);
          if (elemento) {
            elemento.style.display = 'none';
            elemento.classList.remove('fade-in', 'fade-out');
          }
        });
        
        document.querySelectorAll('.btn-table-nav').forEach(btn => {
          btn.classList.remove('active');
        });
      }

      cardsIniciales.classList.remove("hidden", "fade-out", "fade-in");
      cardsIniciales.style.opacity = "";
      cardsIniciales.style.transform = "";
      cardsIniciales.classList.add("visible");
      
      void cardsIniciales.offsetWidth;
      
      cardsIniciales.classList.add("fade-in");
      btnVolver.style.display = "none";
      
    }, 500);
  } else {
    console.log('No hay vista activa detectada');
  }
}

function showTable(table) {
  const tableContainer = document.getElementById('tableContainer');
  
  if (tableContainer.style.display === 'none' || !tableContainer.style.display) {
    tableContainer.style.display = 'block';
  }

  const selected = document.getElementById(table);
  
  document.querySelectorAll('.btn-table-nav').forEach(btn => {
    btn.classList.remove('active');
  });
  
  if (selected.style.display === 'block') {
    selected.style.display = 'none';
    const todasLasTablas = ['cursos', 'usuarios', 'servicios'];
    const hayTablaVisible = todasLasTablas.some(id => 
      document.getElementById(id).style.display === 'block'
    );
    if (!hayTablaVisible) {
      tableContainer.style.display = 'none';
    }
    return;
  }
  
  const btnId = 'btn' + table.charAt(0).toUpperCase() + table.slice(1);
  const activeBtn = document.getElementById(btnId);
  if (activeBtn) {
    activeBtn.classList.add('active');
  }
  
  document.getElementById('cursos').style.display = 'none';
  document.getElementById('usuarios').style.display = 'none';
  document.getElementById('servicios').style.display = 'none';
  
  selected.style.display = 'block';
}

// jQuery ready - TODOS LOS EVENT LISTENERS AQUÍ
$(document).ready(function() {
  console.log('Document ready');
  
  $(document).on('click', '.btn-gestionar-clases', function() {
    var cursoId = $(this).data('curso-id');
    console.log('Gestionar clases para curso:', cursoId);
    cargarClasesCurso(cursoId);
    $('#modalGestionarClases').modal('show');
  });

  $(document).on('click', '.btn-asignar-usuarios', function() {
    var cursoId = $(this).data('curso-id');
    console.log('Asignar usuarios para curso:', cursoId);
    cargarUsuariosCurso(cursoId);
    $('#modalAsignarUsuarios').modal('show');
  });

  $(document).on('click', '.btn-editar-curso', function() {
    var cursoId = $(this).data('id');
    var nombre = $(this).data('nombre');
    var precio = $(this).data('precio');
    var descripcion = $(this).data('descripcion');
    
    console.log('Editando curso:', cursoId, nombre, precio);
    
    $('#edit_idCurso').val(cursoId);
    $('#edit_curso_nombre').val(nombre);
    $('#edit_curso_precio').val(precio);
    $('#edit_curso_descripcion').val(descripcion);
  });

  // Abrir modal de editar producto y rellenar campos
  $(document).on('click', '.btn-editar-producto', function(e) {
    e.preventDefault();
    var $btn = $(this);
    var id = $btn.data('id');
    $('#edit_producto_id').val(id || '');
    $('#edit_producto_nombre').val($btn.data('nombre') || '');
    $('#edit_producto_precio').val($btn.data('precio') || '');

    // Imagen preview
    var imagen = $btn.data('imagen');
    if (imagen) {
      var imgHtml = '<img src="' + imagen + '" alt="Imagen" style="max-width:150px; max-height:150px;" />';
      $('#edit_producto_imagen_preview').html(imgHtml);
    } else {
      $('#edit_producto_imagen_preview').html('');
    }

    $('#modalEditarProducto').modal('show');
  });

  // Guardar cambios de producto via AJAX
  window.guardarCambiosProducto = function() {
    var form = document.getElementById('formEditarProducto');
    var fd = new FormData(form);
    var id = $('#edit_producto_id').val();
    if (!id) { alert('ID de producto faltante'); return; }
    fd.append('_method', 'PUT');
    $('#edit_producto_errors').html('');

    fetch('/abm/productos/' + id, {
      method: 'POST',
      body: fd,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(async response => {
      const text = await response.text();
      const ct = response.headers.get('content-type') || '';
      if (response.ok && ct.indexOf('application/json') !== -1) return JSON.parse(text);
      if (response.status === 422 && ct.indexOf('application/json') !== -1) return JSON.parse(text);
      throw new Error('Respuesta inesperada del servidor: ' + text.substring(0,200));
    })
    .then(data => {
      if (data.success) {
        $('#modalEditarProducto').modal('hide');
        alert('Producto actualizado exitosamente');
        location.reload();
      } else {
        if (data.errors) {
          let html = '<div class="alert alert-danger"><ul>';
          Object.keys(data.errors).forEach(key => { data.errors[key].forEach(msg => { html += '<li>'+msg+'</li>'; }); });
          html += '</ul></div>';
          $('#edit_producto_errors').html(html);
        } else {
          $('#edit_producto_errors').html('<div class="alert alert-danger">'+(data.message||'Error desconocido')+'</div>');
        }
      }
    })
    .catch(err => {
      console.error('Error al guardar producto:', err);
      $('#edit_producto_errors').html('<div class="alert alert-danger">Error de red o servidor. Revisa la consola.</div>');
    });
  };

  // Abrir modal de editar usuario y rellenar campos
  $(document).on('click', '.btn-editar-usuario', function(e) {
    e.preventDefault();
    var $btn = $(this);
    var id = $btn.data('id');
    $('#edit_user_id').val(id || '');
    $('#edit_user_name').val($btn.data('name') || '');
    $('#edit_user_surname').val($btn.data('surname') || '');
    $('#edit_user_email').val($btn.data('email') || '');
    $('#edit_user_telefono').val($btn.data('telefono') || '');
    $('#edit_user_rol').val($btn.data('rol') || '');
    $('#edit_user_nacionalidad').val($btn.data('nacionalidad') || '');
    $('#edit_user_password').val('');
    $('#modalEditarUsuario').modal('show');
  });

  // Guardar cambios de usuario via AJAX
// Guardar cambios de usuario via AJAX - VERSIÓN CORREGIDA
// Guardar cambios de usuario via AJAX - VERSIÓN CORREGIDA
window.guardarCambiosUsuario = function() {
  var form = document.getElementById('formEditarUsuario');
  var fd = new FormData(form);
  var id = $('#edit_user_id').val();
  
  if (!id) { 
    alert('ID de usuario faltante'); 
    return; 
  }

  // Method spoofing para rutas PUT
  fd.append('_method', 'PUT');

  // Limpiar errores previos
  $('#edit_user_errors').html('');

  fetch('/abm/usuarios/' + id, {
    method: 'POST',
    body: fd,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
      'Accept': 'application/json',  // CRÍTICO: Le dice al servidor que esperamos JSON
      'X-Requested-With': 'XMLHttpRequest'  // CRÍTICO: Identifica como petición AJAX
    }
  })
  .then(async response => {
    // Primero obtener el texto completo
    const text = await response.text();
    
    // Log completo para debug
    console.log('=== DEBUG RESPUESTA SERVIDOR ===');
    console.log('Status:', response.status);
    console.log('Content-Type:', response.headers.get('content-type'));
    console.log('Texto completo (primeros 1000 chars):', text.substring(0, 1000));
    console.log('================================');
    
    // Verificar el content-type
    const ct = response.headers.get('content-type') || '';
    
    // Si la respuesta es exitosa y el contenido parece ser JSON
    if (response.ok && ct.indexOf('application/json') !== -1) {
      try {
        return JSON.parse(text);
      } catch (e) {
        throw new Error('Respuesta JSON inválida: ' + text.substring(0, 100));
      }
    } 
    // Si NO es JSON o hay error, extraer el mensaje de error del HTML si es posible
    else {
      // Intentar extraer el mensaje de error del HTML Laravel
      const errorMatch = text.match(/<title>(.*?)<\/title>/i);
      const errorTitle = errorMatch ? errorMatch[1] : 'Error desconocido';
      
      // Buscar el mensaje de error específico
      const messageMatch = text.match(/<h1[^>]*>(.*?)<\/h1>/i);
      const errorMessage = messageMatch ? messageMatch[1] : '';
      
      console.error('Error HTML detectado:', errorTitle, errorMessage);
      
      throw new Error(`Error del servidor: ${errorTitle}. ${errorMessage}. Revisa la consola para más detalles.`);
    }
  })
  .then(data => {
    if (data.success) {
      $('#modalEditarUsuario').modal('hide');
      alert('Usuario actualizado exitosamente');
      // Recargar la página para reflejar los cambios
      location.reload();
    } else {
      // Mostrar errores de validación
      if (data.errors) {
        let html = '<div class="alert alert-danger"><ul>';
        Object.keys(data.errors).forEach(key => {
          data.errors[key].forEach(msg => {
            html += '<li>' + msg + '</li>';
          });
        });
        html += '</ul></div>';
        $('#edit_user_errors').html(html);
      } else {
        $('#edit_user_errors').html(
          '<div class="alert alert-danger">' + 
          (data.message || 'Error desconocido') + 
          '</div>'
        );
      }
    }
  })
  .catch(err => {
    console.error('Error al guardar usuario:', err);
    
    // Mostrar error más descriptivo
    let errorMsg = err.message || 'Error de red o servidor';
    
    $('#edit_user_errors').html(
      '<div class="alert alert-danger">' +
      '<strong>Error:</strong> ' + errorMsg +
      '<br><small>Revisa la consola del navegador para más detalles.</small>' +
      '</div>'
    );
  });
};

  // Función para crear usuario vía AJAX
  window.guardarNuevoUsuario = function() {
    var form = document.getElementById('formCrearUsuario');
    var fd = new FormData(form);

    // Limpiar errores previos
    $('#create_user_errors').html('');

    fetch('/usuarios', {
      method: 'POST',
      body: fd,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(async response => {
      const text = await response.text();
      const ct = response.headers.get('content-type') || '';
      if (response.ok && ct.indexOf('application/json') !== -1) {
        return JSON.parse(text);
      }
      if (response.status === 422 && ct.indexOf('application/json') !== -1) {
        return JSON.parse(text);
      }
      // si no es JSON, lanzar error con contenido
      throw new Error('Respuesta inesperada: ' + text.substring(0, 200));
    })
    .then(data => {
      if (data.success || (data.redirect ?? false)) {
        $('#modalAgregarUsuario').modal('hide');
        alert('Usuario creado correctamente');
        location.reload();
      } else {
        if (data.errors) {
          let html = '<div class="alert alert-danger"><ul>';
          Object.keys(data.errors).forEach(key => {
            data.errors[key].forEach(msg => { html += '<li>' + msg + '</li>'; });
          });
          html += '</ul></div>';
          $('#create_user_errors').html(html);
        } else {
          $('#create_user_errors').html('<div class="alert alert-danger">' + (data.message || 'Error desconocido') + '</div>');
        }
      }
    })
    .catch(err => {
      console.error('Error al crear usuario:', err);
      $('#create_user_errors').html('<div class="alert alert-danger">Error de red o servidor. Revisa la consola.</div>');
    });
  };

  // Interceptar envío del formulario de crear usuario para usar AJAX
  $('#formCrearUsuario').on('submit', function(e) {
    e.preventDefault();
    guardarNuevoUsuario();
  });

});

// FUNCIONES AJAX - UNA SOLA VEZ CADA UNA
function cargarClasesCurso(cursoId) {
  $('#nuevo_idCurso').val(cursoId);
  
  fetch(`/abm/cursos/${cursoId}/clases`)
    .then(response => response.json())
    .then(data => {
      let html = '';
      if (data.clases && data.clases.length > 0) {
        data.clases.forEach(clase => {
          html += `
            <div class="card mb-2">
              <div class="jccenter dflex fdcolumn card-body">
                <div class="width100 row align-items-center">
                  <div class="col-md-8">
<h6 class="mb-1">Clase ${clase.nro} - ${clase.nombre}</h6>
                    <small class="text-info">${clase.fechaClase ? new Date(clase.fechaClase).toLocaleDateString() : 'Fecha no definida'} - ${clase.horaClase || 'Sin hora'}</small>
                  </div>
                  <div class="col-md-4 text-right">
                    <button class="btn btn-warning btn-sm" onclick="editarClase(${clase.id}, '${clase.nombre}','${clase.nro}', '${clase.descripcion || ''}', '${clase.fechaClase || ''}', '${clase.horaClase || ''}', '${clase.zoom_url || ''}', '${clase.pdf_url || ''}')">
                      <i class="fas fa-edit"></i> Editar
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="eliminarClase(${clase.id})">
                      <i class="fas fa-trash"></i> Eliminar
                    </button>
                  </div>
                </div>
              </div>
            </div>
          `;
        });
      } else {
        html = '<div class="alert alert-info">No hay clases creadas para este curso.</div>';
      }
      $('#listaClases').html(html);
    })
    .catch(error => {
      console.error('Error:', error);
      $('#listaClases').html('<div class="alert alert-danger">Error al cargar las clases.</div>');
    });
}

function cargarUsuariosCurso(cursoId) {
  $('#asignar_idCursoo').val(cursoId);
  
  fetch(`/abm/cursos/${cursoId}/usuarios`)
    .then(response => response.json())
    .then(data => {
      let html = '';
      if (data.usuarios && data.usuarios.length > 0) {
        data.usuarios.forEach(usuario => {
          html += `
            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
              <div>
                <strong>${usuario.name} ${usuario.surname}</strong>
                <br>
                <small class="text-muted">${usuario.email}</small>
              </div>
              <button class="btn btn-danger btn-sm" onclick="removerUsuarioDeCurso(${usuario.id}, ${cursoId})">
                <i class="fas fa-times"></i> Remover
              </button>
            </div>
          `;
        });
      } else {
        html = '<div class="alert alert-info">No hay usuarios asignados a este curso.</div>';
      }
      $('#usuariosAsignados').html(html);
      
      actualizarSelectUsuarios(data.usuarios || []);
    })
    .catch(error => {
      console.error('Error:', error);
      $('#usuariosAsignados').html('<div class="alert alert-danger">Error al cargar los usuarios.</div>');
    });
}

function mostrarFormAgregarClase() {
  const form = document.getElementById('formAgregarClase');
  const btnAgregar = event.target.closest('button');
  
  if (form.classList.contains('displaynone')) {
    // Mostrar el formulario
    form.classList.remove('displaynone');
    // Cambiar el texto e ícono del botón
    if (btnAgregar) {
      btnAgregar.innerHTML = '<i class="fas fa-minus"></i> Ocultar Formulario';
    }
  } else {
    // Ocultar el formulario
    form.classList.add('displaynone');
    // Restaurar el texto e ícono del botón
    if (btnAgregar) {
      btnAgregar.innerHTML = '<i class="fas fa-plus"></i> Agregar Nueva Clase';
    }
  }
}

function ocultarFormAgregarClase() {
  const form = document.getElementById('formAgregarClase');
  const btnAgregar = document.querySelector('button[onclick="mostrarFormAgregarClase()"]');
  
  // Ocultar el formulario
  form.classList.add('displaynone');
  // Restaurar el botón
  if (btnAgregar) {
    btnAgregar.innerHTML = '<i class="fas fa-plus"></i> Agregar Nueva Clase';
  }
  // Limpiar el formulario
  document.getElementById('formNuevaClase').reset();
}
function guardarNuevaClase() {
  const form = document.getElementById('formNuevaClase');
  const formData = new FormData(form);
  
  // DEBUG: Ver qué datos se están enviando
  console.log('Datos del formulario:');
  for (let pair of formData.entries()) {
    console.log(pair[0] + ': ' + pair[1]);
  }
  
  fetch('/abm/clases', {
    method: 'POST',
    body: formData,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Clase creada exitosamente');
      ocultarFormAgregarClase();
      cargarClasesCurso($('#nuevo_idCurso').val());
    } else {
      alert('Error al crear la clase: ' + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Error al crear la clase');
  });
}

function editarClase(id, nombre,nro, descripcion, fecha, hora, zoom, pdf) {
  $('#edit_clase_id').val(id);
  $('#edit_clase_nombre').val(nombre);
  $('#edit_clase_nro').val(nro);
  $('#edit_clase_descripcion').val(descripcion);
  $('#edit_clase_fecha').val(fecha ? fecha.split(' ')[0] : '');
  $('#edit_clase_hora').val(hora || '');
  $('#edit_clase_zoom').val(zoom);
  $('#edit_clase_pdf').val(pdf);
  $('#modalEditarClase').modal('show');
}

function guardarCambiosClase() {
  const formData = new FormData($('#formEditarClase')[0]);
  const claseId = $('#edit_clase_id').val();
  
  fetch(`/abm/clases/${claseId}`, {
    method: 'POST',
    body: formData,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Clase actualizada exitosamente');
      $('#modalEditarClase').modal('hide');
      cargarClasesCurso($('#nuevo_idCurso').val());
    } else {
      alert('Error al actualizar la clase: ' + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Error al actualizar la clase');
  });
}

function eliminarClase(id) {
  if (confirm('¿Estás seguro de que deseas eliminar esta clase?')) {
    fetch(`/abm/clases/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Clase eliminada exitosamente');
        cargarClasesCurso($('#nuevo_idCurso').val());
      } else {
        alert('Error al eliminar la clase: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error al eliminar la clase');
    });
  }
}

function asignarUsuarioACurso() {
  const formData = new FormData($('#formAsignarUsuario')[0]);
  
  fetch('/abm/cursos/asignar-usuario', {
    method: 'POST',
    body: formData,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Usuario asignado exitosamente');
      cargarUsuariosCurso($('#asignar_idCurso').val());
      $('#formAsignarUsuario')[0].reset();
    } else {
      alert('Error al asignar usuario: ' + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Error al asignar usuario');
  });
}

function removerUsuarioDeCurso(usuarioId, cursoId) {
  if (confirm('¿Estás seguro de que deseas remover este usuario del curso?')) {
    fetch('/abm/cursos/remover-usuario', {
      method: 'POST',
      body: JSON.stringify({
        usuario_id: usuarioId,
        idCurso: cursoId
      }),
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Usuario removido exitosamente');
        cargarUsuariosCurso(cursoId);
      } else {
        alert('Error al remover usuario: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error al remover usuario');
    });
  }
}

function actualizarSelectUsuarios(usuariosAsignados) {
  const select = $('#select_usuario');
  const usuariosAsignadosIds = usuariosAsignados.map(u => u.id);
  
  select.find('option').each(function() {
    const userId = parseInt($(this).val());
    if (usuariosAsignadosIds.includes(userId)) {
      $(this).hide();
    } else {
      $(this).show();
    }
  });
}

function guardarCambiosCurso() {
  const form = document.getElementById('formEditarCurso');
  const cursoId = document.getElementById('edit_idCurso').value;

  console.log('Guardando curso ID:', cursoId);

  if (!cursoId) {
    alert('Error: no se encontró el ID del curso.');
    return;
  }

  const formData = new FormData(form);
  formData.set('_method', 'PUT');

  fetch(`/abm/cursos/${cursoId}`, {
    method: 'POST',
    body: formData,
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    }
  })
  .then(response => {
    console.log('Status:', response.status);
    // CAMBIO: Ver el texto completo del error
    return response.text();
  })
  .then(text => {
    console.log('Respuesta completa:', text);
    
    // Intentar parsear como JSON
    try {
      const data = JSON.parse(text);
      if (data.success) {
        alert('Curso actualizado exitosamente');
        $('#modalEditarCurso').modal('hide');
        location.reload();
      } else {
        alert('Error al actualizar el curso: ' + (data.message || 'Error desconocido'));
      }
    } catch (e) {
      // Si no es JSON, mostrar el HTML del error
      console.error('No es JSON, HTML de error:', text.substring(0, 500));
      alert('Error del servidor. Revisa la consola para más detalles.');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Error al actualizar el curso');
  });
}
</script>

@include('footer')
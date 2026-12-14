@include('header')

<div class="container-fluid">
    <div class="row width100 jccenter">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Crear 
                @if($tipo === 'producto') 
                    Producto
                @elseif($tipo === 'noticia') 
                    Noticia
                @else 
                    Contenido
                @endif
                </h2>
                <div>
                    <a href="{{ route('abm') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <button class="btn btn-outline-secondary me-2" onclick="resetEditor()">
                        <i class="fas fa-refresh"></i> Limpiar
                    </button>
                    <button class="btn btn-success" onclick="saveContent()">
                        <i class="fas fa-save"></i> Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div id="alertContainer"></div>
    
    <div class="row width100 jccenter">
        <div class="col-md-6">
            <div class="bgblanco editor-panel oyauto p20px">
                <h5 class="mb-3">Editor de Contenido</h5>
                
                <form id="contentForm"
                      action="{{ 
                          $tipo === 'producto' 
                          ? route('contenido.store.producto') 
                          : ($tipo === 'noticia' 
                              ? route('contenido.store.noticia') 
                              : '#') 
                      }}" 
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="tipo" value="{{ $tipo }}">
                    <input type="hidden" name="elementos" id="elementosInput">
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Configuración del Card</h6>
                        </div>
                        <div class="fdcolumn dflex card-body jccenter">
                            <div class="tacenter cursorpointer image-upload p20px" onclick="document.getElementById('cardImage').click()">
                                <div id="imagePreview">
                                    <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                    <p class="text-muted">Haz clic para subir imagen</p>
                                </div>
                                <input type="file" name="imagen" id="cardImage" accept="image/*" style="display: none;">
                            </div>
                            @error('imagen')
                            <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            
                            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" 
                                   id="cardTitle" placeholder="Título del card" value="{{ old('titulo', 'Asesoramiento de Imagen Personal') }}">
                            @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <select name="categoria" class="form-control @error('categoria') is-invalid @enderror mt-2" 
                                    id="cardCategoria" onchange="toggleCursoFields()">
                                <option value="">Seleccionar categoría</option>
                                @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}"
                                        {{ old('categoria') == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                                @endforeach
                            </select>
                            @error('categoria')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if($tipo === 'noticia')
                            {{-- Campo de Descripción para Noticias --}}
                            <textarea name="descripcion" class="form-control mt-2 @error('descripcion') is-invalid @enderror"
                                      id="cardDescription" placeholder="Descripción de la noticia" rows="5">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                {{-- Campo de URL de destino para la noticia --}}
                <input type="text" name="url" class="form-control mt-2 @error('url') is-invalid @enderror"
                    id="cardUrl" placeholder="URL de destino (p. ej. /campus o https://example.com)" value="{{ old('url') }}">
                @error('url')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                            @endif

                            @if($tipo === 'producto')
                            {{-- Campos solo para Productos --}}
                            <input type="text" name="precio" class="form-control mt-2 @error('precio') is-invalid @enderror" 
                                   id="cardPrice" placeholder="precio" value="{{ old('precio', '350000') }}">
                            @error('precio')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <select name="modalidad" class="form-control mt-2 @error('modalidad') is-invalid @enderror" id="cardModalidad">
                                <option value="">Seleccionar Modalidad</option>
                                @foreach ($modalidades as $modalidad)
                                <option value="{{ $modalidad->id }}" {{ old('modalidad') == $modalidad->id ? 'selected' : '' }}>
                                    {{ $modalidad->nombre }}
                                </option>
                                @endforeach
                            </select>
                            @error('modalidad')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            {{-- CAMPOS DE CURSO - Solo aparecen si se selecciona categoría "Curso" --}}
                            <div id="cursoFields" class="displaynone curso-fields mt-3">
                                <div class="form-group mb-3">
                                    <label>Fecha de Inicio</label>
                                    <input type="date" name="fechaInicio" class="form-control @error('fechaInicio') is-invalid @enderror" 
                                           id="fechaInicio" value="{{ old('fechaInicio') }}">
                                    @error('fechaInicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label>Fecha de Fin</label>
                                    <input type="date" name="fechaFin" class="form-control @error('fechaFin') is-invalid @enderror" 
                                           id="fechaFin" value="{{ old('fechaFin') }}">
                                    @error('fechaFin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label>Hora de las Clases</label>
                                    <input type="time" name="horaCurso" class="form-control @error('horaCurso') is-invalid @enderror" 
                                           id="horaCurso" value="{{ old('horaCurso') }}">
                                    @error('horaCurso')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </form>
                
                @if($tipo === 'producto')
                <div class="mb-3">
                    <h6>Agregar Elementos</h6>
                    <div class="row width100 jccenter">
                        <div class="col-4">
                            <button class="add-element-btn width100" type="button" onclick="addElement('titulo')">
                                <i class="fas fa-heading"></i><br>Título
                            </button>
                        </div>
                        <div class="col-4">
                            <button class="add-element-btn width100" type="button" onclick="addElement('subtitulo')">
                                <i class="fas fa-text-height"></i><br>Subtítulo
                            </button>
                        </div>
                        <div class="col-4">
                            <button class="add-element-btn width100" type="button" onclick="addElement('parrafo')">
                                <i class="fas fa-paragraph"></i><br>Párrafo
                            </button>
                        </div>
                    </div>
                    <div class="row width100 jccenter">
                        <div class="col-6">
                            <button class="add-element-btn width100" type="button" onclick="addElement('seccion')">
                                <i class="fas fa-list"></i><br>Sección
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="add-element-btn width100" type="button" onclick="addElement('espaciado')">
                                <i class="fas fa-arrows-alt-v"></i><br>Espaciado
                            </button>
                        </div>
                    </div>
                </div>
                
                <div id="elementsList" class="sortable-list"></div>
                @endif
            </div>
        </div>
        
        {{-- CORREGIR: Vista previa a la derecha --}}
        <div class="col-md-6">
            <div class="bgblanco preview-panel p20px">
                <h5 class="mb-3">Vista Previa</h5>
                
                @if($tipo === 'noticia')
                {{-- Vista previa exacta como las cards reales de noticias --}}
                <div class="col-md-4 mb-4" style="max-width: none;">
                    <div class="card h-100 br1rem" id="noticiaPreview">
                        <img src="" alt="Vista previa" id="previewImage"
                             class="br1rem h250px width100 card-img-top h200px img-novedad ofcover bgblanco h100p"
                             style="display: none; border-radius: 1rem;">
                        <div class="fdcolumn dflex card-body jccenter">
                            <h5 class="card-title fs1p1rem" id="previewTitulo">Título de la noticia</h5>
                            <p class="fs1p1rem card-text" id="previewDescripcion">Descripción de la noticia...</p>
                        </div>
                    </div>
                </div>
                @else
                {{-- Vista previa de elementos (para productos) --}}
                <div id="previewContainer"></div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-2 mb-0">Guardando contenido...</p>
            </div>
        </div>
    </div>
</div>

<!-- Datos serializados en atributos data- para evitar problemas del linter/editor al mezclar Blade/PHP en scripts -->
<div id="blade-data" style="display:none"
     data-modalidad='@json($modalidades->pluck("nombre","id"))'
     data-categoria='@json($categorias->pluck("nombre","id"))'>
</div>

<script>
    // Leer los datos desde los atributos data- y parsear a objetos JS con fallback vacío
    const bladeDataEl = document.getElementById('blade-data');
    const modalidadMap = bladeDataEl && bladeDataEl.dataset && bladeDataEl.dataset.modalidad
        ? JSON.parse(bladeDataEl.dataset.modalidad)
        : {};
    const categoriaMap = bladeDataEl && bladeDataEl.dataset && bladeDataEl.dataset.categoria
        ? JSON.parse(bladeDataEl.dataset.categoria)
        : {};
</script>

<script>
let elements = [];
let elementCounter = 0;

// AGREGAR: Función para mostrar/ocultar campos de curso
function toggleCursoFields() {
    const categoriaSelect = document.getElementById('cardCategoria');
    const cursoFields = document.getElementById('cursoFields');
    const categoriaSeleccionada = categoriaSelect.value;
    
    // Buscar si la categoría seleccionada es "Curso" (ID 2 según tu seeder)
    const categoriaTexto = categoriaMap[categoriaSeleccionada];
    
    if (categoriaTexto && categoriaTexto.toLowerCase() === 'curso') {
        cursoFields.classList.add('show');
        console.log('[CURSO] Campos de curso mostrados');
    } else {
        cursoFields.classList.remove('show');
        // Limpiar los campos cuando se ocultan
        document.getElementById('fechaInicio').value = '';
        document.getElementById('fechaFin').value = '';
        document.getElementById('horaCurso').value = '';
        console.log('[CURSO] Campos de curso ocultados');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('[INIT] DOMContentLoaded');
    initializeSortable();
    updatePreview();

    // Event listeners para todos los campos
    document.getElementById('cardTitle').addEventListener('input', updatePreview);
    document.getElementById('cardImage').addEventListener('change', handleImageUpload);
    document.getElementById('cardCategoria').addEventListener('change', function() {
        toggleCursoFields(); // AGREGAR: Llamar a la función cuando cambie la categoría
        updatePreview();
    });
    
    // Event listeners específicos según el tipo
    const tipo = document.querySelector('input[name="tipo"]').value;
    
    if (tipo === 'noticia') {
        const cardDescription = document.getElementById('cardDescription');
        if (cardDescription) {
            cardDescription.addEventListener('input', updatePreview);
        }
    } else if (tipo === 'producto') {
        const cardModalidad = document.getElementById('cardModalidad');
        const cardPrice = document.getElementById('cardPrice');
        
        if (cardModalidad) cardModalidad.addEventListener('input', updatePreview);
        if (cardPrice) cardPrice.addEventListener('input', updatePreview);
        
        // Elementos iniciales para productos
        addElement('titulo', 'Asesoramiento de imagen personal');
        addElement('parrafo', 'Potenciá tu imagen personal...');
        addElement('parrafo', 'Descubrí cómo potenciar tu imagen...');
        addElement('seccion', 'Visagismo');
        addElement('seccion', 'Colorimetría');
        addElement('seccion', 'Cuerpo');
        addElement('seccion', 'Estilo');
    }

    // AGREGAR: Verificar estado inicial de los campos de curso
    toggleCursoFields();

    console.log('[INIT] Inicialización completada para tipo:', tipo);
});

function initializeSortable() {
    const elementsList = document.getElementById('elementsList');
    if (elementsList) {
        new Sortable(elementsList, {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function(evt) {
                const oldIndex = evt.oldIndex;
                const newIndex = evt.newIndex;

                const movedElement = elements.splice(oldIndex, 1)[0];
                elements.splice(newIndex, 0, movedElement);

                updatePreview();
            }
        });
    }
}

function addElement(type, defaultText = '') {
    const element = {
        id: elementCounter++,
        type: type,
        content: defaultText || getDefaultContent(type),
        expanded: false
    };

    elements.push(element);
    renderElement(element);
    updatePreview();
}

function getDefaultContent(type) {
    switch(type) {
        case 'titulo': return 'Nuevo Título';
        case 'modalidad': return 'Nueva modalidad';
        case 'parrafo': return 'Nuevo párrafo de contenido...';
        case 'seccion': return 'Nueva Sección';
        case 'espaciado': return '20px';
        default: return '';
    }
}

function renderElement(element) {
    console.log('[RENDER] Renderizando elemento:', element);
    const elementsList = document.getElementById('elementsList');
    if (!elementsList) return;
    
    const elementDiv = document.createElement('div');
    elementDiv.className = 'positionrelative element-item bgwhite';
    elementDiv.dataset.id = element.id;

    elementDiv.innerHTML = `
        <button class="br50p bordernone cursorpointer btn-remove colorwhite" onclick="removeElement(${element.id})">×</button>
        <div class="element-controls dflex">
            <span class="drag-handle"><i class="fas fa-grip-vertical"></i></span>
            <span class="badge bg-warning">${element.type.charAt(0).toUpperCase() + element.type.slice(1)}</span>
        </div>
        ${renderElementContent(element)}
    `;

    elementsList.appendChild(elementDiv);
}

function renderElementContent(element) {
    switch(element.type) {
        case 'titulo':
        case 'modalidad':
            return `<input type="text" class="form-control" value="${element.content}" onchange="updateElement(${element.id}, this.value)">`;
        case 'parrafo':
            return `<textarea class="form-control" rows="3" onchange="updateElement(${element.id}, this.value)">${element.content}</textarea>`;
        case 'seccion':
            return `
                <input type="text" class="form-control" value="${element.content}" onchange="updateElement(${element.id}, this.value)" placeholder="Nombre de la sección">
                <textarea class="form-control" rows="2" onchange="updateElementProperty(${element.id}, 'sectionContent', this.value)" placeholder="Contenido de la sección (opcional)">${element.sectionContent || ''}</textarea>
            `;
        case 'espaciado':
            return `
                <div class="input-group">
                    <input type="number" class="form-control" value="${parseInt(element.content)}" onchange="updateElement(${element.id}, this.value + 'px')" min="0" max="100">
                    <span class="input-group-text">px</span>
                </div>
            `;
        default:
            return '';
    }
}

function updateElement(id, value) {
    const element = elements.find(el => el.id === id);
    if (element) {
        console.log(`[UPDATE] Elemento actualizado (id: ${id})`, 'Nuevo valor:', value);
        element.content = value;
        updatePreview();
    }
}

function updateElementProperty(id, property, value) {
    const element = elements.find(el => el.id === id);
    if (element) {
        element[property] = value;
        updatePreview();
    }
}

function removeElement(id) {
    elements = elements.filter(el => el.id !== id);
    const elementToRemove = document.querySelector(`[data-id="${id}"]`);
    if (elementToRemove) {
        elementToRemove.remove();
    }
    updatePreview();
}

function updatePreview() {
    const tipo = document.querySelector('input[name="tipo"]').value;
    console.log('[PREVIEW] Actualizando preview para tipo:', tipo);
    
    if (tipo === 'noticia') {
        updateNoticiaPreview();
    } else {
        updateProductoPreview();
    }
}

function updateNoticiaPreview() {
    console.log('[PREVIEW] Actualizando preview de noticia');
    
    const cardTitle = document.getElementById('cardTitle').value || 'Título de la noticia';
    const cardDescriptionElement = document.getElementById('cardDescription');
    const cardDescription = cardDescriptionElement ? cardDescriptionElement.value : 'Descripción de la noticia...';
    
    // Actualizar título (usando el mismo ID que en las cards reales)
    const previewTitulo = document.getElementById('previewTitulo');
    if (previewTitulo) {
        previewTitulo.textContent = cardTitle;
        console.log('[PREVIEW] Título actualizado:', cardTitle);
    }
    
    // Actualizar descripción (usando el mismo ID que en las cards reales)
    const previewDescripcion = document.getElementById('previewDescripcion');
    if (previewDescripcion) {
        previewDescripcion.textContent = cardDescription || 'Descripción de la noticia...';
        console.log('[PREVIEW] Descripción actualizada:', cardDescription);
    }
    
    // Actualizar imagen con el mismo estilo que las cards reales
    const previewImage = document.getElementById('previewImage');
    const imageFile = document.getElementById('cardImage').files[0];
    
    if (imageFile && previewImage) {
        const imageURL = URL.createObjectURL(imageFile);
        previewImage.src = imageURL;
        previewImage.alt = cardTitle; // Mismo alt que las cards reales
        previewImage.style.display = 'block';
        console.log('[PREVIEW] Imagen actualizada');
    } else if (previewImage) {
        previewImage.style.display = 'none';
        console.log('[PREVIEW] Imagen oculta');
    }
    // URL de destino
    const cardUrlElement = document.getElementById('cardUrl');
    const cardUrl = cardUrlElement ? (cardUrlElement.value || '#') : '#';

    // Envolver la card de preview con el enlace si existe
    const noticiaCard = document.getElementById('noticiaPreview');
    if (noticiaCard) {
        // Si ya está dentro de un enlace, actualizar href
        const parentLink = noticiaCard.closest('a');
        if (parentLink) {
            parentLink.href = cardUrl;
        } else if (cardUrl && cardUrl !== '#') {
            const wrapper = document.createElement('a');
            wrapper.href = cardUrl;
            wrapper.style.textDecoration = 'none';
            wrapper.appendChild(noticiaCard.parentNode.removeChild(noticiaCard));
            const previewPanel = document.querySelector('.preview-panel .col-md-4');
            if (previewPanel) previewPanel.appendChild(wrapper);
        }
    }
    
    console.log('[PREVIEW] Vista previa de noticia completada');
}

function updateProductoPreview() {
    const previewContainer = document.getElementById('previewContainer');
    if (!previewContainer) return;
    
    const cardTitle = document.getElementById('cardTitle').value;
    const modalidadId = document.getElementById('cardModalidad').value;
    const modalidadNombre = modalidadMap[modalidadId] || '';
    const cardPrice = '$' + document.getElementById('cardPrice').value;
    const buttonText = 'Comprar';

    let contentHTML = '';
    elements.forEach(element => {
        switch(element.type) {
            case 'titulo':
                contentHTML += `<h3 class="mb-3">${element.content}</h3>`;
                break;
            case 'modalidad':
                contentHTML += `<h5 class="mb-3 text-muted">${element.content}</h5>`;
                break;
            case 'parrafo':
                contentHTML += `<p class="mb-3">${element.content}</p>`;
                break;
            case 'seccion':
                contentHTML += `
                    <div class="cursorpointer preview-section bgblanco" onclick="toggleSection(${element.id})">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">${element.content}</span>
                            <i class="fas fa-plus" id="icon-${element.id}"></i>
                        </div>
                        <div class="displaynone section-content" id="content-${element.id}">
                            ${element.sectionContent || 'Contenido de la sección...'}
                        </div>
                    </div>
                `;
                break;
            case 'espaciado':
                contentHTML += `<div style="height: ${element.content}"></div>`;
                break;
        }
    });

    let imageHTML = '';
    const imageFile = document.getElementById('cardImage').files[0];
    if (imageFile) {
        const imageURL = URL.createObjectURL(imageFile);
        imageHTML = `<img src="${imageURL}" alt="Imagen del producto" class="h200px preview-image width100 ofcover">`;
    } else {
        imageHTML = `<div class="h200px preview-image ofcover width100 d-flex align-items-center justify-content-center bg-light"><i class="fas fa-image fa-3x text-muted"></i></div>`;
    }

    previewContainer.innerHTML = `
        <div class=" width100 row jccenter preview-card ohidden">
            <div class="p20px tacenter col-md-5 preview-card-left bgblanco ohidden">
                ${imageHTML}
                <h4 class="mb-2">${cardTitle}</h4>
                <p class="text-muted mb-3">${modalidadNombre}</p>
                <p class="text-muted mb-3">${cardPrice}</p>
                <button class="bordernone cursorpointer preview-button width100">${buttonText}</button>
            </div>
            <div class="col-md-7 preview-card-right ohidden p20px">
                ${contentHTML}
            </div>
        </div>
    `;
}

function toggleSection(id) {
    const content = document.getElementById(`content-${id}`);
    const icon = document.getElementById(`icon-${id}`);

    if (content && icon) {
        if (content.classList.contains('show')) {
            content.classList.remove('show');
            icon.className = 'fas fa-plus';
        } else {
            content.classList.add('show');
            icon.className = 'fas fa-minus';
        }
    }
}

function handleImageUpload(event) {
    const file = event.target.files[0];
    if (file) {
        console.log('[UPLOAD] Imagen seleccionada:', file.name);
        const reader = new FileReader();
        reader.onload = function(e) {
            const imagePreview = document.getElementById('imagePreview');
            if (imagePreview) {
                imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 8px;">`;
                document.querySelector('.image-upload').classList.add('has-image');
            }
            updatePreview();
        };
        reader.readAsDataURL(file);
    } else {
        console.warn('[UPLOAD] No se seleccionó ninguna imagen');
    }
}

function resetEditor() {
    if (confirm('¿Estás seguro de que quieres limpiar todo el contenido?')) {
        elements = [];
        elementCounter = 0;
        
        const elementsList = document.getElementById('elementsList');
        if (elementsList) {
            elementsList.innerHTML = '';
        }
        
        document.getElementById('cardTitle').value = '';
        
        const tipo = document.querySelector('input[name="tipo"]').value;
        
        if (tipo === 'producto') {
            document.getElementById('cardModalidad').value = '';
            document.getElementById('cardPrice').value = '';
            
            // AGREGAR: Limpiar campos de curso
            document.getElementById('fechaInicio').value = '';
            document.getElementById('fechaFin').value = '';
            document.getElementById('horaCurso').value = '';
        } else if (tipo === 'noticia') {
            const cardDescription = document.getElementById('cardDescription');
            if (cardDescription) {
                cardDescription.value = '';
            }
            const cardUrl = document.getElementById('cardUrl');
            if (cardUrl) cardUrl.value = '';
        }
        
        document.getElementById('cardCategoria').value = '';
        document.getElementById('cardImage').value = '';
        
        const imagePreview = document.getElementById('imagePreview');
        if (imagePreview) {
            imagePreview.innerHTML = `
                <i class="fas fa-image fa-3x text-muted mb-2"></i>
                <p class="text-muted">Haz clic para subir imagen</p>
            `;
        }
        
        const imageUpload = document.querySelector('.image-upload');
        if (imageUpload) {
            imageUpload.classList.remove('has-image');
        }
        
        // AGREGAR: Ocultar campos de curso al limpiar
        toggleCursoFields();
        
        updatePreview();
    }
}

function showAlert(message, type = 'success') {
    const alertContainer = document.getElementById('alertContainer');
    if (alertContainer) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        alertContainer.appendChild(alertDiv);

        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}

function saveContent() {
    const cardTitle = document.getElementById('cardTitle').value;
    if (!cardTitle.trim()) {
        console.warn('[SAVE] El título está vacío');
        showAlert('El título es obligatorio', 'danger');
        return;
    }

    const tipo = document.querySelector('input[name="tipo"]').value;
    
    // Validaciones específicas por tipo
    if (tipo === 'noticia') {
        const cardDescriptionElement = document.getElementById('cardDescription');
        const cardDescription = cardDescriptionElement ? cardDescriptionElement.value : '';
        if (!cardDescription.trim()) {
            showAlert('La descripción es obligatoria para las noticias', 'danger');
            return;
        }
    }

    // Solo para productos, guardar elementos
    if (tipo === 'producto') {
        const elementosData = elements.map(element => ({
            type: element.type,
            content: element.content,
            sectionContent: element.sectionContent || null,
            order: elements.indexOf(element)
        }));

        console.log('[SAVE] Datos a guardar:', elementosData);
        document.getElementById('elementosInput').value = JSON.stringify(elementosData);
    }

    const loadingModal = new bootstrap.Modal(document.getElementById('loadingModal'));
    loadingModal.show();

    const form = document.getElementById('contentForm');
    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.text())
    .then(text => {
        console.log('[SAVE] Respuesta cruda:', text);
        try {
            const data = JSON.parse(text);
            loadingModal.hide();
            
            if (data.success) {
                showAlert('Contenido guardado exitosamente', 'success');
                setTimeout(() => {
                    window.location.href = data.redirect || '/abm';
                }, 1500);
            } else {
                showAlert(data.message || 'Error al guardar el contenido', 'danger');
            }
        } catch (e) {
            console.error('[SAVE] No es JSON válido:', e);
            loadingModal.hide();
            showAlert('Error: la respuesta del servidor no es JSON válido', 'danger');
        }
    })
    .catch(error => {
        console.error('[SAVE] Error en la petición:', error);
        loadingModal.hide();
        showAlert('Error de conexión al guardar el contenido', 'danger');
    });
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
@include('footer')
let elements = [];
let elementCounter = 0;

document.addEventListener('DOMContentLoaded', function() {
    console.log('[INIT] DOMContentLoaded');
    initializeSortable();
    updatePreview();

    document.getElementById('cardTitle').addEventListener('input', updatePreview);
    document.getElementById('cardModalidad').addEventListener('input', updatePreview);
    document.getElementById('cardPrice').addEventListener('input', updatePreview);
    document.getElementById('cardImage').addEventListener('change', handleImageUpload);

    addElement('titulo', 'Asesoramiento de imagen personal');
    addElement('parrafo', 'Potenciá tu imagen personal...');
    addElement('parrafo', 'Descubrí cómo potenciar tu imagen...');
    addElement('seccion', 'Visagismo');
    addElement('seccion', 'Colorimetría');
    addElement('seccion', 'Cuerpo');
    addElement('seccion', 'Estilo');

    console.log('[INIT] Elementos iniciales cargados:', elements);
});

function initializeSortable() {
    const elementsList = document.getElementById('elementsList');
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
    const elementDiv = document.createElement('div');
    elementDiv.className = 'element-item bgwhite positionrelative'; 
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
    document.querySelector(`[data-id="${id}"]`).remove();
    updatePreview();
}

function updatePreview() {
    const previewContainer = document.getElementById('previewContainer');
    const cardTitle = document.getElementById('cardTitle').value;
    const modalidadId = document.getElementById('cardModalidad').value;
    console.log('[PREVIEW] Modalidad ID seleccionada:', modalidadId);
    const modalidadNombre = modalidadMap[modalidadId] || '';
    console.log('[PREVIEW] Modalidad nombre resuelto:', modalidadNombre);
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
                        <div class="section-content" id="content-${element.id}">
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
        imageHTML = `<img src="${imageURL}" alt="Imagen del producto" class="h200px preview-image width100">`;
    } else {
        imageHTML = `<div class="h200px preview-image width100 d-flex align-items-center justify-content-center bg-light"><i class="fas fa-image fa-3x text-muted"></i></div>`;
    }

    previewContainer.innerHTML = `
        <div class=" jccenter row preview-card ohidden">
            <div class="tacenter col-md-5 preview-card-left bgblanco ohidden">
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

    if (content.classList.contains('show')) {
        content.classList.remove('show');
        icon.className = 'fas fa-plus';
    } else {
        content.classList.add('show');
        icon.className = 'fas fa-minus';
    }
}

function handleImageUpload(event) {
    const file = event.target.files[0];
    if (file) {
        console.log('[UPLOAD] Imagen seleccionada:', file.name);
        const reader = new FileReader();
        reader.onload = function(e) {
            const imagePreview = document.getElementById('imagePreview');
            imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 8px;">`;
            document.querySelector('.image-upload').classList.add('has-image');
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
        document.getElementById('elementsList').innerHTML = '';
        document.getElementById('cardTitle').value = '';
        document.getElementById('cardModalidad').value = '';
        document.getElementById('buttonText').value = 'Comprar';
        document.getElementById('cardImage').value = '';
        document.getElementById('buttonLink').value = '';
        document.getElementById('imagePreview').innerHTML = `
            <i class="fas fa-image fa-3x text-muted mb-2"></i>
            <p class="text-muted">Haz clic para subir imagen</p>
        `;
        document.querySelector('.image-upload').classList.remove('has-image');
        updatePreview();
    }
}

function showAlert(message, type = 'success') {
    const alertContainer = document.getElementById('alertContainer');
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

function saveContent() {
    if (!document.getElementById('cardTitle').value.trim()) {
        console.warn('[SAVE] El título está vacío');
        showAlert('El título es obligatorio', 'danger');
        return;
    }

    const elementosData = elements.map(element => ({
        type: element.type,
        content: element.content,
        sectionContent: element.sectionContent || null,
        order: elements.indexOf(element)
    }));

    console.log('[SAVE] Datos a guardar:', elementosData);

    document.getElementById('elementosInput').value = JSON.stringify(elementosData);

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
  console.log('[SAVE] Respuesta cruda:', text);  //
  try {
    const data = JSON.parse(text);
  } catch (e) {
    console.error('[SAVE] No es JSON válido:', e);
    showAlert('Error: la respuesta del servidor no es JSON válido', 'danger');
  }
})
}

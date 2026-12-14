<!-- Modal Gestionar Clases -->
<div class="modal fade" id="modalGestionarClases" tabindex="-1" role="dialog" aria-labelledby="modalGestionarClasesLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalGestionarClasesLabel">Gestionar Clases del Curso</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <button class="btn btn-success btn-sm" onclick="mostrarFormAgregarClase()">
            <i class="fas fa-plus"></i> Agregar Nueva Clase
          </button>
        </div>
        
        <!-- Formulario para agregar clase -->
        <div id="formAgregarClase" class="displaynone mb-4 p-3 border rounded bg-light">
          <h6>Nueva Clase</h6>
          <form id="formNuevaClase">
            <input type="hidden" id="nuevo_idCurso" name="idCurso">
            
            <div class="row width100">
              <div class="col-md-3">
                <div class="form-group">
                  <label>Número de Clase</label>
                  <input type="number" name="nro" class="form-control" min="1" required>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label>Nombre de Clase</label>
                  <input type="text" name="nombre" class="form-control" required>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label>Fecha de Clase</label>
                  <input type="date" name="fechaClase" class="form-control" required>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label>Hora de Clase</label>
                  <input type="time" name="horaClase" class="form-control" required>
                </div>
              </div>
            </div>
            
            <div class="form-group">
              <label>Descripción</label>
              <textarea name="descripcion" class="form-control" rows="2"></textarea>
            </div>
            
            <div class="row width100">
              <div class="col-md-6">
                <div class="form-group">
                  <label>URL de Zoom</label>
                  <input type="url" name="zoom_url" class="form-control">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>URL del PDF</label>
                  <input type="url" name="pdf_url" class="form-control">
                </div>
              </div>
            </div>
            
            <div class="text-right">
              <button type="button" class="btn btn-secondary btn-sm" onclick="ocultarFormAgregarClase()">Cancelar</button>
              <button type="submit" class="btn btn-success btn-sm">Guardar Clase</button>
            </div>
          </form>
        </div>

        <!-- Lista de clases -->
        <div id="listaClases">
          <!-- Se llenará dinámicamente -->
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Editar Clase -->
<div class="modal fade" id="modalEditarClase" tabindex="-1" role="dialog" aria-labelledby="modalEditarClaseLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditarClaseLabel">Editar Clase</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formEditarClase">
          <input type="hidden" id="edit_clase_id" name="id">
          
          <div class="row width100">
            <div class="col-md-6">
              <div class="form-group">
                <label>N° de Clase</label>
                <input type="number" name="nro" id="edit_clase_nro" class="form-control" min="1" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Nombre de Clase</label>
                <input type="text" name="nombre" id="edit_clase_nombre" class="form-control" required>
              </div>
            </div>
          </div>
          
          <div class="row width100">
            <div class="col-md-6">
              <div class="form-group">
                <label>Fecha de Clase</label>
                <input type="date" name="fechaClase" id="edit_clase_fecha" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Hora de Clase</label>
                <input type="time" name="horaClase" id="edit_clase_hora" class="form-control" required>
              </div>
            </div>
          </div>
          
          <div class="form-group">
            <label>Descripción</label>
            <textarea name="descripcion" id="edit_clase_descripcion" class="form-control" rows="2"></textarea>
          </div>
          
          <div class="row width100">
            <div class="col-md-6">
              <div class="form-group">
                <label>URL de Zoom</label>
                <input type="url" name="zoom_url" id="edit_clase_zoom" class="form-control">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>URL del PDF</label>
                <input type="url" name="pdf_url" id="edit_clase_pdf" class="form-control">
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success" onclick="guardarCambiosClase()">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>
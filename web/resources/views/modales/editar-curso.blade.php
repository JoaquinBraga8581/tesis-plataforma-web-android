<!-- Modal Editar Curso -->
<div class="modal fade" id="modalEditarCurso" tabindex="-1" role="dialog" aria-labelledby="modalEditarCursoLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditarCursoLabel">Editar Curso</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formEditarCurso" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="edit_idCurso" name="id">
          
          <div class="form-group">
            <label for="edit_curso_nombre">Nombre del Curso</label>
            <input type="text" name="nombre" id="edit_curso_nombre" class="form-control" required>
          </div>
          
  
          
          <div class="form-group">
            <label for="edit_curso_descripcion">Descripción</label>
            <textarea name="descripcion" id="edit_curso_descripcion" class="form-control" rows="3" required></textarea>
          </div>
          
          <div class="form-group">
            <label for="edit_curso_imagen">Imagen del Curso</label>
            <input type="file" name="imagen" id="edit_curso_imagen" class="form-control-file" accept="image/*">
            <small class="form-text text-muted">Deja vacío si no deseas cambiar la imagen actual</small>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success" onclick="guardarCambiosCurso()">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>
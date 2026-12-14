<!-- Modal Editar Producto -->
<div class="modal fade" id="modalEditarProducto" tabindex="-1" role="dialog" aria-labelledby="modalEditarProductoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditarProductoLabel">Editar Producto / Servicio</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="edit_producto_errors"></div>
        <form id="formEditarProducto" enctype="multipart/form-data">
          <input type="hidden" id="edit_producto_id" name="id">

          <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" id="edit_producto_nombre" class="form-control" required>
          </div>

          <div class="row width100">
            <div class="col-md-6">
              <div class="form-group">
                <label>Precio</label>
                <input type="number" step="0.01" name="precio" id="edit_producto_precio" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Categoría</label>
                <select name="categoria_id" id="edit_producto_categoria" class="form-control">
                  <option value="">-- Seleccionar --</option>
                  @if(isset($categorias))
                    @foreach($categorias as $cat)
                      <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
          </div>


          <div class="form-group">
            <label>Imagen (opcional)</label>
            <input type="file" name="imagen" id="edit_producto_imagen" class="form-control-file">
            <small class="form-text text-muted">Si subes una nueva imagen, reemplazará la anterior.</small>
            <div id="edit_producto_imagen_preview" class="mt-2"></div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success" onclick="guardarCambiosProducto()">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>

<!-- Instrucciones:
  - Incluir `categorias` desde la vista que lo necesita si quieres mostrar el select.
  - Rellenar campos desde JS usando los atributos `data-*` del botón editar.
  - Implementar `guardarCambiosProducto()` (AJAX) apuntando a `/abm/productos/{id}` o usar un form action.
-->

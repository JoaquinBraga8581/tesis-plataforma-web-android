<!-- Modal Agregar Usuario -->
<div class="modal fade" id="modalAgregarUsuario" tabindex="-1" role="dialog" aria-labelledby="modalAgregarUsuarioLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAgregarUsuarioLabel">Agregar Usuario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="create_user_errors"></div>
        <form id="formCrearUsuario" enctype="multipart/form-data" method="POST" action="{{ route('usuarios.store') }}">
          @csrf

          <div class="row width100">
            <div class="col-md-6">
              <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="name" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Apellido</label>
                <input type="text" name="surname" class="form-control" required>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="row width100">
            <div class="col-md-6">
              <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="telefono" class="form-control">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Nacionalidad</label>
                <select name="nacionalidad" class="form-control">
                  <option value="">-- Seleccionar --</option>
                  @if(isset($nacionalidades))
                    @foreach($nacionalidades as $nac)
                      <option value="{{ $nac->id }}">{{ $nac->nombre }}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
          </div>

          <div class="row width100">
            <div class="col-md-6">
              <div class="form-group">
                <label>Rol</label>
                <select name="rol" class="form-control" required>
                  <option value="">-- Seleccionar --</option>
                  @if(isset($roles))
                    @foreach($roles as $r)
                      <option value="{{ $r->id }}">{{ $r->nombre }}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required minlength="8">
              </div>
            </div>
          </div>

          <div class="row width100">
            <div class="col-md-6">
              <div class="form-group">
                <label>Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" class="form-control" required minlength="8">
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Imagen de perfil (opcional)</label>
            <input type="file" name="imagen" class="form-control-file">
            <small class="form-text text-muted">Opcional. Si se sube, se guardará en el servidor.</small>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" form="formCrearUsuario" class="btn btn-primary">Crear Usuario</button>
      </div>
    </div>
  </div>
</div>

<!-- Instrucciones: 
  - Este modal espera pasar `roles` y `nacionalidades` desde la vista que lo incluye.
  - Por defecto el formulario envía a la ruta `usuarios.store` (resource controller). Si prefieres AJAX, implementa un handler similar a `guardarCambiosUsuario()` y apunta a `/abm/usuarios`.
-->

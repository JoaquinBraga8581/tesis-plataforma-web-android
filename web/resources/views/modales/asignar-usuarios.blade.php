
<!-- Modal Asignar Usuarios -->
<div class="modal fade" id="modalAsignarUsuarios" tabindex="-1" role="dialog" aria-labelledby="modalAsignarUsuariosLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAsignarUsuariosLabel">Gestionar Usuarios del Curso</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Usuarios asignados -->
        <div class="mb-4">
          <h6>Usuarios Asignados</h6>
          <div id="usuariosAsignados" class="border rounded p-3 mh200px oyauto" >
            <!-- Se llenará dinámicamente -->
          </div>
        </div>

        <!-- Agregar usuario -->
        <div>
          <h6>Agregar Usuario</h6>
          <form id="formAsignarUsuario">
            <input type="hidden" id="asignar_curso_id" name="curso_id">
            <div class="row width100">
              <div class="col-md-8">
                <select name="usuario_id" id="select_usuario" class="form-control" required>
                  <option value="">Seleccionar usuario...</option>
                  @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}">{{ $usuario->name }} {{ $usuario->surname }} ({{ $usuario->email }})</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <button type="submit" class="btn btn-primary btn-block">Asignar</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
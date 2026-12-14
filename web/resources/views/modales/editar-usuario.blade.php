
<!-- Modal Editar Usuario -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" role="dialog" aria-labelledby="modalEditarUsuarioLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modalEditarUsuarioLabel">Editar Usuario</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div id="edit_user_errors"></div>
				<form id="formEditarUsuario" enctype="multipart/form-data">
					<input type="hidden" id="edit_user_id" name="id">

					<div class="row width100">
						<div class="col-md-6">
							<div class="form-group">
								<label>Nombre</label>
								<input type="text" name="name" id="edit_user_name" class="form-control" required>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Apellido</label>
								<input type="text" name="surname" id="edit_user_surname" class="form-control" required>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label>Email</label>
						<input type="email" name="email" id="edit_user_email" class="form-control" required>
					</div>

					<div class="row width100">
						<div class="col-md-6">
							<div class="form-group">
								<label>Teléfono</label>
								<input type="text" name="telefono" id="edit_user_telefono" class="form-control">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Nacionalidad</label>
								<select name="nacionalidad" id="edit_user_nacionalidad" class="form-control">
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
								<select name="rol" id="edit_user_rol" class="form-control">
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
								<label>Contraseña (opcional)</label>
								<input type="password" name="password" id="edit_user_password" class="form-control" placeholder="Dejar vacío para no cambiar">
							</div>
						</div>
					</div>

					<div class="form-group">
						<label>Imagen de perfil (opcional)</label>
						<input type="file" name="imagen" id="edit_user_imagen" class="form-control-file">
						<small class="form-text text-muted">Si subes una nueva imagen, reemplazará la existente.</small>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
				<button type="button" class="btn btn-success" onclick="guardarCambiosUsuario()">Guardar Cambios</button>
			</div>
		</div>
	</div>
</div>

<!-- Instrucciones:
	- Incluir este partial pasando `roles` y `nacionalidades` cuando corresponda.
	- Abrir el modal con `$('#modalEditarUsuario').modal('show')` y rellenar los inputs por JS.
	- Implementar la función JS `guardarCambiosUsuario()` para enviar el formulario por AJAX o enviarlo a la ruta correspondiente.
--> 

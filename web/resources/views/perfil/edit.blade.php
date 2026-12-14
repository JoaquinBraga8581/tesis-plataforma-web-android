@include('header')

<main class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-user-circle me-2 text-primary"></i> Editar Perfil</h2>
    </div>

    <div class="card mx-auto shadow-lg border-0 rounded-4" style="max-width: 800px;">
        <div class="card-body px-4 py-5">
            <form action="{{ route('perfil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-4 text-center">
                        <div class="mb-3">
                            @if(!empty($user->imagen))
                                <img src="{{ $user->imagen }}" alt="Avatar" class="rounded-circle" style="width:140px; height:140px; object-fit:cover;">
                            @else
                                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width:140px; height:140px;">
                                    <i class="fa-solid fa-user fa-4x text-secondary"></i>
                                </div>
                            @endif
                        </div>
                        <div class="text-muted small mb-2">Haz clic en "Examinar" para cambiar tu foto</div>
                        <input type="file" name="imagen" accept="image/*" class="form-control form-control-sm" />
                    </div>

                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Apellido</label>
                            <input type="text" name="surname" value="{{ old('surname', $user->surname) }}" class="form-control" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" value="{{ old('telefono', $user->telefono) }}" class="form-control" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nacionalidad</label>
                            <select name="nacionalidad" class="form-select">
                                <option value="">-- Seleccionar --</option>
                                @foreach($nacionalidades as $n)
                                    <option value="{{ $n->id }}" {{ (old('nacionalidad', $user->nacionalidad) == $n->id) ? 'selected' : '' }}>{{ $n->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                            <a href="{{ route('perfil') }}" class="btn btn-secondary">Cancelar</a>
                        </div>

                    </div>
                </div>

            </form>
        </div>
    </div>
</main>

@include('footer')

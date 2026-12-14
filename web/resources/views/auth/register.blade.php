@include('header')

<main class="dflex fdcolumn aicenter">
    <div class="tacenter container mt-5">
        <h2 class="text-center mb-4 textologin">Registro de Usuario</h2>
        <div class="card shadow-sm">
            <div class="dflex fdcolumn  card-body jccenter">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fa-solid fa-user"></i> Nombre:
                        </label>
                        <input class="form-control" placeholder="Nombre" type="text" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="surname" class="form-label">
                            <i class="fa-solid fa-user"></i> Apellido:
                        </label>
                        <input class="form-control" placeholder="Apellido" type="text" id="surname" name="surname">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fa-solid fa-user"></i> Email:
                        </label>
                        <input class="form-control" placeholder="Email" type="email" id="email" name="email" required>
                    </div>
                                        <div class="mb-3">
    <label for="telefono" class="form-label">
        <i class="fa-solid fa-phone"></i> Teléfono:
    </label>
    <input class="form-control" placeholder="Teléfono" type="text" id="telefono" name="telefono" required>
</div>
<div class="mb-3">
    <label for="password" class="form-label">
        <i class="fa-solid fa-key"></i> Contraseña:
    </label>
    <input class="form-control" placeholder="Contraseña" type="password" id="password" name="password" required>
</div>
<div class="mb-3">
    <label for="password_confirmation" class="form-label">
        <i class="fa-solid fa-key"></i> Confirmar Contraseña:
    </label>
    <input class="form-control" placeholder="Confirmar Contraseña" type="password" id="password_confirmation" name="password_confirmation" required>
</div>
                    <div class="mb-3">
                        <label for="nacionalidad" class="form-label">
                            <i class="fa-solid fa-flag"></i> Nacionalidad:
                        </label>
                        <select class="form-select" id="nacionalidad" name="nacionalidad">
                            <option value="" disabled selected>Seleccione su nacionalidad</option>
                            <option value="1">Argentina</option>
                            <option value="2">Uruguay</option>
                            <option value="3">Chile</option>
                        </select>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-regular fa-registered"></i> Registrarse
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@include('footer')
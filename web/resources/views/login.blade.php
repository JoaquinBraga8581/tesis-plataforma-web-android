@include('header')

<!-- jQuery y Select2 (solo una vez y en orden correcto) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.6.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<main class="dflex fdcolumn aicenter">
    <div class="tacenter container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="positionrelative ohidden auth-slider-container tacenter" id="authSlider">
            <div class="auth-slider-track dflex">
                <div class="auth-form width100">
                    <h2 class="text-center mb-4 textologin font-weight-bold" style="letter-spacing:1px;">Iniciar Sesión</h2>
             
                    @if(session('mensaje'))
                        <div class='alert alert-warning text-center'>{{ session('mensaje') }}</div>
                    @endif
                    @if($errors->any() && old('form_type') !== 'register')
                        <div class="alert alert-danger text-center">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ url('login') }}">
                        @csrf
                        <input type="hidden" name="form_type" value="login">
                        <div class="mb-3">
                            <label for="email" class="form-label font-weight-bold">
                                <i class="fa-solid fa-user"></i> Email
                            </label>
                            <input class="form-control rounded-pill px-4" placeholder="Email" type="email" name="email" id="email" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label font-weight-bold">
                                <i class="fa-solid fa-key"></i> Contraseña
                            </label>
                            <input class="form-control rounded-pill px-4" placeholder="Contraseña" type="password" name="password" id="password" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <a href="{{ route('password.request') }}" class="text-decoration-none olvide">¿Olvidaste tu contraseña?</a>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-danger btn-block rounded-pill px-4 py-2 font-weight-bold shadow-sm">
                                <i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión
                            </button>
                        </div>
                    </form>
                    <hr class="my-4">
                    <div class="text-center">
                        <span>¿No tienes cuenta?</span>
                        <button type="button" class="btn btn-outline-primary rounded-pill px-4 ml-2" id="showRegisterBtn">Registrarse</button>
                    </div>
                    <div class="text-center mt-3">
    <a href="{{ route('google.login') }}" class="btn btn-outline-danger rounded-pill px-4">
       <img src="{{ asset('img/google.png') }}" alt="Google" style="width:20px;vertical-align:middle;margin-right:8px;">  Iniciar Sesion con Google
    </a>
</div>
                </div>      
                <div class="auth-form width100">
                    <h2 class="text-center mb-4 textologin">Registro de Usuario</h2>
                    @if($errors->any() && old('form_type') === 'register')
                        <div class="alert alert-danger">
                            <ul class="mb-2">
                                @foreach($errors->all() as $error)
                                    <li style="font-size:0.95em;">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <input type="hidden" name="form_type" value="register">
                        <div  class="pleft0 pright0 ptop0 pbottom0 jccenter mleft0 mright0 marrwidth100 row g-2 mb-2">
                            <div class="col">
                                <label for="name" class="form-label mb-1">
                                    <i class="fa-solid fa-user"></i> Nombre
                                </label>
                                <input class="form-control form-control-sm" placeholder="Nombre" type="text" id="name" name="name" required>
                            </div>
                            <div class="col">
                                <label for="surname" class="form-label mb-1">
                                    <i class="fa-solid fa-user"></i> Apellido
                                </label>
                                <input class="form-control form-control-sm" placeholder="Apellido" type="text" id="surname" name="surname">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label for="email_reg" class="form-label mb-1">
                                <i class="fa-solid fa-envelope"></i> Email
                            </label>
                            <input class="form-control form-control-sm" placeholder="Email" type="email" id="email_reg" name="email" required>
                        </div>
                        <div class="mb-2">
                            <label for="telefono" class="form-label mb-1">
                                <i class="fa-solid fa-phone"></i> Teléfono
                            </label>
                            <input class="form-control form-control-sm" placeholder="Teléfono" type="text" id="telefono" name="telefono" required>
                        </div>
                        <div class="mb-2">
                            <label for="password_reg" class="form-label mb-1">
                                <i class="fa-solid fa-key"></i> Contraseña
                            </label>
                            <input class="form-control form-control-sm" placeholder="Contraseña" type="password" id="password_reg" name="password" required>
                        </div>
                        <div class="mb-2">
                            <label for="password_confirmation" class="form-label mb-1">
                                <i class="fa-solid fa-key"></i> Confirmar Contraseña
                            </label>
                            <input class="form-control form-control-sm" placeholder="Confirmar Contraseña" type="password" id="password_confirmation" name="password_confirmation" required>
                        </div>
                        <div class="mb-3">
                            <label for="nacionalidad" class="form-label mb-1">
                                <i class="fa-solid fa-flag"></i> Nacionalidad
                            </label>
                            <select class="select2-nacionalidad" id="nacionalidad" name="nacionalidad" style="width:100%">
                                <option value="" disabled selected>Seleccione su nacionalidad</option>
                                <option value="1" data-img="{{ asset('img/AR.png') }}">Argentina</option>
                                <option value="2" data-img="{{ asset('img/UY.png') }}">Uruguay</option>
                                <option value="3" data-img="{{ asset('img/CL.png') }}">Chile</option>
                            </select>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-danger btn-block rounded-pill px-4 py-2 font-weight-bold shadow-sm">
                                <i class="fa-solid fa-right-to-bracket"></i> Registrarse
                            </button>
                        </div>
                        <div class="text-center mt-2">
                            <button type="button" class="btn btn-link p-0" id="showLoginBtn" style="font-size:0.95em;">¿Ya tienes cuenta? Iniciar Sesión</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<div id="blade-flags" 
     data-show-register="{{ $errors->any() && old('form_type') === 'register' ? 'true' : 'false' }}" 
     style="display:none"></div>

<script>
document.getElementById('showRegisterBtn').onclick = function() {
    document.getElementById('authSlider').classList.add('show-register');
};
document.getElementById('showLoginBtn').onclick = function() {
    document.getElementById('authSlider').classList.remove('show-register');
};

var showRegister = document.getElementById('blade-flags').dataset.showRegister === 'true';
if (showRegister) {
    document.getElementById('authSlider').classList.add('show-register');
}

$(document).ready(function() {
    function formatState (state) {
        if (!state.id) {
            return state.text;
        }
        var img = $(state.element).data('img');
        if (img) {
            return $('<span><img src="' + img + '" class="img-flag" style="width: 22px; margin-right: 8px; vertical-align: middle;" /> ' + state.text + '</span>');
        }
        return state.text;
    }
  
    $('#nacionalidad').select2({
        theme: 'bootstrap4',
        templateResult: formatState,
        templateSelection: formatState,
        minimumResultsForSearch: -1
    });
});
</script>

@include('footer')
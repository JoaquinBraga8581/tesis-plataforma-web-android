<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfecta Imagen | Potencia Tu Estilo, Transforma Tu Vida</title>
    <link rel="stylesheet" href="{{ asset('lib/bootstrap/css/bootstrap.min.css') }}">
    <link href="{{ asset('assets/estilo.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('img/perfecta-imagen-favicon.png') }}" type="image/x-icon">
</head>

<body>
  <div>
    <a target="_blank" class="whatsapp cursorpointer" href="https://api.whatsapp.com/send/?phone=5491170665732&text&type=phone_number&app_absent=0" rel="noopener noreferrer">
      <img src="{{ asset('img/whatsapp.svg') }}" alt="Perfecta Imagen">
    </a>
  </div>

  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#"><img class="img-fluid width100" src="{{ asset('img/perfima1.jpg') }}" alt="Logo"></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
<ul class="navbar-nav ml-auto">
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('home') }}">Home</a>
    </li>
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('noticia') }}">Noticias</a>
    </li>
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('servicios') }}">Servicios & Cursos</a>
    </li>
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('campus') }}">Campus</a>
    </li>

    @guest
        <li class="nav-item active">
            <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
        </li>
    @endguest

    @auth
        @if(Auth::user()->rol == 2)
            <li class="nav-item active">
                <a class="nav-link" href="{{ route('abm') }}">Administración</a>
            </li>
        @endif
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle fw-bold" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                {{ Auth::user()->name }}
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="{{ route('perfil') }}">Mi perfil</a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item" type="submit">Cerrar sesión</button>
                </form>
            </div>
        </li>
    @endauth
</ul>

      <div class="socialContainerNavbar d-flex justify-content-center">
        <a href="https://www.facebook.com/PerfectaImagen1/" target="_blank">
          <img class="img-fluid h50px w50px width100" src="{{ asset('img/fb-dark.svg') }}" alt="Facebook icono">
        </a>
        <a href="https://www.instagram.com/perfectaimagen_/?hl=es" target="_blank">
          <img class="img-fluid h50px  w50px width100" src="{{ asset('img/ig-dark.svg') }}" alt="Instagram Icono">
        </a>
      </div>
    </div>
  </nav>

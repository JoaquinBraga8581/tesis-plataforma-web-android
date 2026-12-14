@include('header')

<main class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="letter-spacing: 1px;">
            <i class="fa-solid fa-user-circle me-2 text-primary"></i> Mi Perfil
        </h2>
        <p class="text-muted">Revisa y gestiona tu información personal</p>
    </div>

    @if(session('mensaje'))
        <div class="alert alert-success text-center shadow-sm">
            <i class="fa-solid fa-check-circle me-2"></i>{{ session('mensaje') }}
        </div>
    @endif

    <div class="card mx-auto shadow-lg border-0 rounded-4" style="max-width: 500px;">
        <div class="card-body px-4 py-5 text-center">

            <div class="mb-4">
                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center shadow-sm"
                     style="width: 100px; height: 100px;">
                    @if(!empty($user->imagen))
                        <img src="{{ $user->imagen }}" alt="Avatar" style="width:100px; height:100px; object-fit:cover; border-radius:50%;" />
                    @else
                        <i class="fa-solid fa-user fa-3x text-secondary"></i>
                    @endif
                </div>
            </div>

            <h4 class="fw-bold mb-3">{{ $user->name }} {{ $user->surname ?? '' }}</h4>

            <div class="text-start">
                <p class="mb-2">
                    <i class="fa-solid fa-envelope text-danger me-2"></i>
                    <strong>Email:</strong> {{ $user->email }}
                </p>
                <p class="mb-2">
                    <i class="fa-solid fa-phone text-success me-2"></i>
                    <strong>Teléfono:</strong> {{ $user->telefono ?? '-' }}
                </p>
                <p class="mb-2">
                    <i class="fa-solid fa-flag text-warning me-2"></i>
                    <strong>Nacionalidad:</strong>    {{ optional(\App\Models\Nacionalidad::find($user->nacionalidad))->nombre ?? '-' }}
                </p>
            </div>

            <hr class="my-4">

            <a href="{{ route('perfil.edit') }}" 
               class="btn btn-primary rounded-pill px-4 shadow-sm">
               <i class="fa-solid fa-pen-to-square me-2"></i>Editar Perfil
            </a>

        </div>
    </div>
</main>



@include('footer')

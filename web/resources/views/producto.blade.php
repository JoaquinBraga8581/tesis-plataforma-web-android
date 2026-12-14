@include('header')

<div class="container py-5 tacenter">
    <div class="jccenter row width100 justify-content-center align-items-start">
        <!-- Card con imagen a la izquierda -->
        <div class="col-md-5 mb-4 mb-md-0">
            <div class="card shadow p-4 h-100 ml-40px">
                <img src="{{ $producto->imagen }}" alt="{{ $producto->nombre }}" class="img-fluid mb-4 br1rem" >
                <h2 class="mb-3 font-weight-bold">{{ $producto->nombre }}</h2>
                <p class="lead">{{ $producto->descripcion ?? '' }}</p>
                
                <!-- Mostrar precio -->
                @if($producto->precio)
                    <div class="precio mb-3">
                        <h4 class="text-primary">${{ number_format($producto->precio, 2) }}</h4>
                    </div>
                @endif

                <!-- Botón de compra mejorado -->
                @if($isPurchased)
                    <button class="btn btn-success btn-block mt-auto" disabled>
                        <i class="fas fa-check"></i> Ya adquirido
                    </button>
                @else
                    <button 
                        class="btn cursorpointer cursoLink btn-primary btn-block mt-auto btn-comprar"
                        data-nombre="{{ $producto->nombre }}"
                        data-precio="{{ $producto->precio }}"
                        data-descripcion="{{ $producto->descripcion ?? '' }}"
                        data-imagen="{{ $producto->imagen }}"
                        data-id="{{ $producto->id }}"
                    >
                        <i class="fas fa-shopping-cart"></i> Comprar ahora
                    </button>
                @endif
            </div>
        </div>

        <!-- Contenido del curso a la derecha -->
        <div class="col-md-7 d-flex flex-column justify-content-start">
            <div class="cursoTitulo mb-3 mt-2">
                <h2 class="mb-0">{{ $producto->nombre }}</h2>
                <span class="text-muted">{{ $producto->descripcion ?? '' }}</span>
            </div>

            <div class="cursoDesc">
                @if($producto->tipos && $producto->tipos->count())
                    @php
                        $tiposOrdenados = $producto->tipos->sortBy('orden');
                    @endphp
                    
                    @foreach($tiposOrdenados as $tipo)
                        @switch($tipo->tipo)
                            @case(1)
                                <!-- Tipo 1: Contenido simple -->
                                <div class="tipo-contenido mb-3">
                                    <p>{{ $tipo->contenido }}</p>
                                </div>
                                @break

                            @case(2)
                                <!-- Tipo 2: Descripción principal -->
                                <div class="tipo-descripcion mb-4">
                                    <p class="lead">{{ $tipo->contenido }}</p>
                                </div>
                                @break

                            @case(3)
                                <!-- Tipo 3: Acordeón con contenido y sección -->
                                <div class="acordeon-item mb-3">
                                    <ul class="cursoAcordeon pleft0 margin" >
                                        <li>
                                            <details>
                                                <summary class="cursorpointer dflex aicenter">
                                                    <h3 class="mb-0">{{ $tipo->contenido }}</h3>
                                                </summary>
                                                <div class="acordeon-contenido p-3">
                                                    @if($tipo->contenidoSeccion)
                                                        <p>{{ $tipo->contenidoSeccion }}</p>
                                                    @endif
                                                </div>
                                            </details>
                                        </li>
                                    </ul>
                                </div>
                                @break

                            @case(4)
                                <!-- Tipo 4: Contenido especial -->
                                <div class="tipo-especial mb-4">
                                    <div class="card border-left-primary">
                                        <div class="fdcolumn dflex jccenter card-body">
                                            <p class="mb-0">{{ $tipo->contenido }}</p>
                                            @if($tipo->contenidoSeccion)
                                                <small class="text-muted">{{ $tipo->contenidoSeccion }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @break
                                @case(5)
                                <h4>{{$tipo->contenido}}</h4>
                                @break

                                @case(6)
                                <div class=" tacenter clases-container mb-4 ohidden bgwhite">
                                <ul class="clases-lista margin">
                                <li class="dflex aicenter"><span>{{$tipo->contenido}}</span> {{$tipo->contenidoSeccion}}.</li>
                                    </ul>
                                </div>
                                @break
                            @default
                                <!-- Tipo por defecto -->
                                <div class="tipo-default mb-3">
                                    <p>{{ $tipo->contenido }}</p>
                                    @if($tipo->contenidoSeccion)
                                        <small class="text-muted d-block mt-1">{{ $tipo->contenidoSeccion }}</small>
                                    @endif
                                </div>
                        @endswitch
                    @endforeach
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Información:</strong> No hay contenido adicional disponible para este producto.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>



<script>
    window.USER_LOGGED = "{{ Auth::check() ? 'true' : 'false' }}";
    window.LOGIN_URL = "{{ route('login') }}";
    window.MERCADO_PAGO_ROUTE = "{{ route('mercado_pago.preference') }}";
    window.CSRF_TOKEN = "{{ csrf_token() }}";
</script>
<script src="{{ asset('js/mercadopago.js') }}"></script>

@include('footer')
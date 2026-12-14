@include('header')

<div class="container py-5 tacenter">
    <!-- Mensajes de Estado de Pago -->
    <div id="payment-notification" class="mb-4" style="display: none;">
        <!-- Mensaje de Éxito -->
        <div id="payment-success" class="alert alert-success alert-dismissible fade show" role="alert" style="display: none;">
            <h4 class="alert-heading">¡Pago Exitoso! ✓</h4>
            <p>Tu compra se ha procesado correctamente. Ya puedes acceder a tu contenido.</p>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <!-- Mensaje de Pago Fallido -->
        <div id="payment-failure" class="alert alert-danger alert-dismissible fade show" role="alert" style="display: none;">
            <h4 class="alert-heading">Pago No Procesado</h4>
            <p>Hubo un problema al procesar tu pago. Por favor, intenta nuevamente.</p>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <!-- Mensaje de Pago Pendiente -->
        <div id="payment-pending" class="alert alert-warning alert-dismissible fade show" role="alert" style="display: none;">
            <h4 class="alert-heading">Pago Pendiente ⏳</h4>
            <p>Tu pago está siendo procesado. Te notificaremos cuando se confirme.</p>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <!-- Mensaje de Error -->
        <div id="payment-error" class="alert alert-danger alert-dismissible fade show" role="alert" style="display: none;">
            <h4 class="alert-heading">Error en el Pago</h4>
            <p id="error-message">Ocurrió un error al procesar tu pago.</p>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>

    <h2 class="text-center mb-5 font-weight-bold ls1px">Servicios y Cursos</h2>
    <div class="jccenter row width100">
        <!-- Columna Izquierda -->
        <div class="col-md-6">
            @foreach($productosIzquierda as $producto)
            <div class="position-relative mb-4">
                <img src="{{ $producto->imagen }}" alt="{{ $producto->nombre }}" class="img-fluid img-servicio br1rem">
                <a href="{{ url('producto/'.$producto->id) }}" class="overlay-info-link">
                    <div class="overlay-info d-flex flex-column justify-content-center align-items-center">
                        <span class="overlay-nombre">{{ $producto->nombre }}</span>
                        <span class="overlay-precio">${{ number_format($producto->precio, 2) }}</span>
                        @if(in_array($producto->id, $productosComprados))
                            <span class="overlay-adquirido">✓ ADQUIRIDO</span>
                        @endif
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <!-- Columna Derecha -->
        <div class="col-md-6">
            @foreach($productosDerecha as $producto)
            <div class="position-relative mb-4">
                <img src="{{ $producto->imagen }}" alt="{{ $producto->nombre }}" class="img-fluid img-servicio br1rem">
                <a href="{{ url('producto/'.$producto->id) }}" class="overlay-info-link">
                    <div class="overlay-info d-flex flex-column justify-content-center align-items-center">
                        <span class="overlay-nombre">{{ $producto->nombre }}</span>
                        <span class="overlay-precio">${{ number_format($producto->precio, 2) }}</span>
                        @if(in_array($producto->id, $productosComprados))
                            <span class="overlay-adquirido">✓ ADQUIRIDO</span>
                        @endif
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
// Detectar parámetros de la URL
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const tipoPago = urlParams.get('pago');
    const compraId = urlParams.get('compra_id');
    const cursoId = urlParams.get('curso_id');
    const mensaje = urlParams.get('mensaje');
    
    const notificationContainer = document.getElementById('payment-notification');
    
    if (tipoPago) {
        notificationContainer.style.display = 'block';
        
        // Scroll suave hacia arriba para ver la notificación
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        switch(tipoPago) {
            case 'exitoso':
                document.getElementById('payment-success').style.display = 'block';
                // Opcional: recargar la página después de 3 segundos para actualizar productos comprados
                setTimeout(function() {
                    // Limpiar la URL sin recargar
                    window.history.replaceState({}, document.title, window.location.pathname);
                    location.reload();
                }, 3000);
                break;
                
            case 'fallido':
                document.getElementById('payment-failure').style.display = 'block';
                // Limpiar la URL después de mostrar el mensaje
                setTimeout(function() {
                    window.history.replaceState({}, document.title, window.location.pathname);
                }, 5000);
                break;
                
            case 'pendiente':
                document.getElementById('payment-pending').style.display = 'block';
                setTimeout(function() {
                    window.history.replaceState({}, document.title, window.location.pathname);
                }, 5000);
                break;
                
            case 'error':
                const errorDiv = document.getElementById('payment-error');
                errorDiv.style.display = 'block';
                if (mensaje) {
                    document.getElementById('error-message').textContent = 
                        'Error: ' + decodeURIComponent(mensaje);
                }
                setTimeout(function() {
                    window.history.replaceState({}, document.title, window.location.pathname);
                }, 5000);
                break;
        }
    }
});
</script>

@include('footer')

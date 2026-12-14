@include('header')

<div class="container py-5">
    <h2 class="text-center mb-5 font-weight-bold ls1px" >Novedades</h2>
    <div class="jccenter row width100">
        @foreach($noticias as $noticia)
        <div class="col-md-4 mb-4">
            <!-- Agregar el enlace aquí -->
            <a href="{{ $noticia->url }}" class="text-decoration-none" target="_blank">
                <div class="bordernone cursorpointer card h-100 noticia-card ohidden">
                    <div class="positionrelative ohidden h250px width100 img-container tacenter">
                        <img src="{{ $noticia->imagen }}" alt="{{ $noticia->titulo }}" class="h100p h250px bgblanco width100 padding0 card-img-top br1rem img-novedad ofcover h200px">
                    </div>
                    <div class="fdcolumn dflex card-body jccenter">
                        <h5 class="card-title fs1p1rem">{{ $noticia->titulo }}</h5>
                        <p class="fs1p1rem card-text">{{ $noticia->descripcion }}</p>
                        <div class="text-right mt-3">
                            <small class="text-muted">
                                <i class="fas fa-external-link-alt"></i> Ver más
                            </small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

@include('footer')
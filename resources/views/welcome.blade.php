@extends('layouts.app')

@section('content')
<section class="hero position-relative text-white d-flex align-items-center" style="min-height: 90vh; background-image: linear-gradient(130deg, rgba(6,27,70,0.9), rgba(0,0,0,0.7)), url('{{ asset('img/inicio/tecnologia.png') }}'); background-size: cover; background-position: center;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">{{ $ajustes->nombre }}</h1>
        <p class="lead fw-light mb-4 fs-4">{{ $ajustes->descripcion }}</p>
        <a href="{{ route('contacto') }}" class="btn btn-pagina btn-lg px-5 py-3 shadow" style="background-color: #0CD609; border-color: none; color: white; letter-spacing: 1px;">Contáctanos</a>
    </div>
</section>

<section id="servicios" class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-3">
            <div class="col-md-8 offset-md-2">
                <h2 class="fw-bold">Conoce nuestros servicios</h2>
                <p class="text-muted">En NDH ofrecemos servicios tecnológicos integrales diseñados para optimizar, proteger y potenciar la operación de tu empresa, combinando software, infraestructura y soluciones digitales adaptadas a tus necesidades.</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach ($servicios as $servicio)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 card-modern">
                        <img src="{{ asset('img/servicios/'.$servicio->imagen) }}" class="card-img-top" style="height:220px; object-fit:cover;" alt="{{ $servicio->nombre }}">
                        <div class="card-body d-flex flex-column">
                            <h3 class="card-title fw-bold text-center">{{ $servicio->nombre }}</h3>
                            <p class="card-text text-muted" style="text-align: justify;">
                                {{ Str::limit($servicio->descripcion ?? 'Descripción no disponible', 200) }}
                            </p>
                            <a href="{{route('servicios')}}" class="btn btn-pagina w-100 mt-auto" style="background-color:#0CD609; color:white; letter-spacing:1px;">
                                Ver más
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container" style="max-width: 1000px;">
        <h3 class="fw-bold text-center mb-3">Alianzas</h3>
        <p class="text-muted text-center mb-4">
            Trabajamos en alianza con marcas líderes en tecnología para ofrecer soluciones confiables, innovadoras y de alto rendimiento a nuestros clientes.
        </p>

        <div class="alianzas-slider">
            <div class="alianzas-track">

                <img src="{{ asset('img/alianzas/Canieti.png') }}">
                <img src="{{ asset('img/alianzas/syscom.png') }}">
                <img src="{{ asset('img/alianzas/Alda.png') }}">
                <img src="{{ asset('img/alianzas/IFT.png') }}">
                <img src="{{ asset('img/alianzas/amigo-yuc.png') }}">
                <img src="{{ asset('img/alianzas/WoodgeniX.png') }}">
                <img src="{{ asset('img/alianzas/kwan-technology.png') }}">
                <img src="{{ asset('img/alianzas/IDEE.png') }}">

                <!-- duplicadas para efecto infinito -->
                <img src="{{ asset('img/alianzas/Canieti.png') }}">
                <img src="{{ asset('img/alianzas/syscom.png') }}">
                <img src="{{ asset('img/alianzas/Alda.png') }}">
                <img src="{{ asset('img/alianzas/IFT.png') }}">
                <img src="{{ asset('img/alianzas/amigo-yuc.png') }}">
                <img src="{{ asset('img/alianzas/WoodgeniX.png') }}">
                <img src="{{ asset('img/alianzas/kwan-technology.png') }}">
                <img src="{{ asset('img/alianzas/IDEE.png') }}">

            </div>
        </div>
    </div>
</section>

<section class="py-3 bg-light mt-4">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold mb-3">¿Por qué elegir Negocios De Hoy?</h3>
            <p class="text-muted">Nuestro enfoque combina experiencia tecnológica, soluciones personalizadas y acompañamiento constante para impulsar el crecimiento de tu empresa.</p>
        </div>

        <div class="row g-4" style="max-width: 1000px; margin: 0 auto;">
            <div class="col-md-6">
                <div class="d-flex">
                    <div class="me-3 fs-2"><i class="bi bi-puzzle-fill" style="color: #97FC00;"></i></div>
                    <div class="info-text">
                        <h5 class="fw-bold">Soluciones a la medida</h5>
                        <p class="text-muted text-justify">Analizamos cada proyecto para ofrecer soluciones personalizadas que realmente se ajusten a las necesidades de tu negocio.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="d-flex">
                    <div class="me-3 fs-2"><i class="bi bi-cpu-fill" style="color: #567F99;"></i></div>
                    <div class="info-text">
                        <h5 class="fw-bold">Experiencia tecnológica</h5>
                        <p class="text-muted text-justify">Contamos con conocimientos en software, infraestructura y diseño digital para brindar un servicio integral.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="d-flex">
                    <div class="me-3 fs-2"><i class="bi bi-graph-up-arrow" style="color: #412069;"></i></div>
                    <div class="info-text">
                        <h5 class="fw-bold">Enfoque costo/beneficio</h5>
                        <p class="text-muted text-justify">Buscamos siempre la mejor relación entre calidad y costo, cuidando la inversión de nuestros clientes.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="d-flex">
                    <div class="me-3 fs-2"><i class="bi bi-headset" style="color: #8F033B;"></i></div>
                    <div class="info-text">
                        <h5 class="fw-bold">Soporte y acompañamiento</h5>
                        <p class="text-muted text-justify">Acompañamos a nuestros clientes antes, durante y después de cada proyecto con atención confiable.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

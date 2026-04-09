@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card contenedor">
                <div class="card-header fw-bolder text-center">
                    CREAR SERVICIO
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Errores de validación:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show text-center">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    <form action="{{ route('servicios.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return confirmarPosicion()">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="posicion" class="form-label fw-bold">Posición</label>
                            <input type="number" class="form-control" id="posicion" name="posicion" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="nombre" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="imagen" class="form-label fw-bold">Imagen</label>
                            <input type="file" class="form-control" id="imagen" name="imagen">
                        </div>
                        <div class="form-group mb-3">
                            <label for="icono" class="form-label fw-bold">Nombre del icono</label>
                            <input type="text" class="form-control" id="icono" name="icono" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="descripcion" class="form-label fw-bold">Descripción <small class="text-muted">(máximo 200 caracteres)</small></label>
                            <textarea style="resize: none;height: 80px;" class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="3" required>{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="elementos" class="form-label"><span class="fw-bold">Elementos</span></label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="elementos" name="elementos" required>{{ $servicio->elementos }}</textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-guardar w-50">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function confirmarPosicion(){

    let posicion = document.getElementById("posicion").value;

    let posicionesExistentes = @json($posiciones);

    if(posicionesExistentes.includes(parseInt(posicion))){
        return confirm("Esta posición ya existe. ¿Deseas reemplazar el elemento en esa posición y reordenar los demás?");
    }

    return true;
}
</script>
@endsection
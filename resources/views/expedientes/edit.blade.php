<!DOCTYPE html>
<html>
<head>
    <title>Editar Expediente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1>Editar Expediente</h1>

    <form action="{{ route('expedientes.update', $expediente->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Número</label>
            <input type="text" name="numero_expediente" class="form-control"
                value="{{ $expediente->numero_expediente }}">
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control">{{ $expediente->descripcion }}</textarea>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control">
                <option {{ $expediente->estado == 'Abierto' ? 'selected' : '' }}>Abierto</option>
                <option {{ $expediente->estado == 'En proceso' ? 'selected' : '' }}>En proceso</option>
                <option {{ $expediente->estado == 'Cerrado' ? 'selected' : '' }}>Cerrado</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Fecha Apertura</label>
            <input type="date" name="fecha_apertura" class="form-control"
                value="{{ $expediente->fecha_apertura }}">
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('expedientes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

</body>
</html>
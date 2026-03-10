<!DOCTYPE html>
<html>
<head>
    <title>Crear Expediente</title>
</head>
<body>

<h1>Crear Expediente</h1>

<form action="{{ route('expedientes.store') }}" method="POST">
    @csrf

    <label>Número de expediente:</label>
    <input type="text" name="numero_expediente" required>
    <br><br>

    <label>Descripción:</label>
    <textarea name="descripcion" required></textarea>
    <br><br>

    <label>Estado:</label>
    <select name="estado" required>
        <option value="Abierto">Abierto</option>
        <option value="En proceso">En proceso</option>
        <option value="Cerrado">Cerrado</option>
    </select>
    <br><br>

    <label>Fecha de apertura:</label>
    <input type="date" name="fecha_apertura" required>
    <br><br>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('expedientes.index') }}">Volver</a>

</body>
</html>
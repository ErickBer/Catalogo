<h1>Agregar Producto</h1>

@if($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="{{ old('nombre') }}"><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion">{{ old('descripcion') }}</textarea><br><br>

    <label>Precio:</label><br>
    <input type="number" name="precio" step="0.01" value="{{ old('precio') }}"><br><br>

    <label>Imagen:</label><br>
    <input type="file" name="imagen"><br><br>

    <button type="submit">Agregar Producto</button>
</form>

<a href="{{ route('productos.index') }}">Volver al catálogo</a>
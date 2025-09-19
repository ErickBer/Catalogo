<h1>Editar Producto</h1>

@if($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}"><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion">{{ old('descripcion', $producto->descripcion) }}</textarea><br><br>

    <label>Precio:</label><br>
    <input type="number" name="precio" step="0.01" value="{{ old('precio', $producto->precio) }}"><br><br>

    <label>Imagen:</label><br>
    @if($producto->imagen)
        <img src="{{ asset('storage/' . $producto->imagen) }}" width="150"><br>
    @endif
    <input type="file" name="imagen"><br><br>

    <button type="submit">Actualizar Producto</button>
</form>

<a href="{{ route('productos.index') }}">Volver al catálogo</a>
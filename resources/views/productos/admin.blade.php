<h1>Administrar Productos</h1>
<a href="{{ route('productos.create') }}">Agregar Producto</a>
<form action="{{ route('logout') }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit">Cerrar Sesión</button>
</form>

<table border="1" cellpadding="10">
    <tr>
        <th>Imagen</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Acciones</th>
    </tr>
    @foreach($productos as $producto)
    <tr>
        <td>
            @if($producto->imagen)
                <img src="{{ asset('storage/' . $producto->imagen) }}" width="100">
            @endif
        </td>
        <td>{{ $producto->nombre }}</td>
        <td>${{ $producto->precio }}</td>
        <td>
            <a href="{{ route('productos.edit', $producto->id) }}">Editar</a>
            <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
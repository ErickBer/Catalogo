

<h1>Catálogo de Productos</h1>
@foreach($productos as $producto)
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        @if($producto->imagen)
            <img src="{{ asset('storage/' . $producto->imagen) }}" width="150">
        @endif
        <h2>{{ $producto->nombre }}</h2>
        <p>{{ $producto->descripcion }}</p>
        <strong>${{ $producto->precio }}</strong>
    </div>
@endforeach
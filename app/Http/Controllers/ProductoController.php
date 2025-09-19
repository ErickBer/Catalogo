<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    //Vista Publica

    public function index()
    {
        $productos=Producto::all();
	return view('productos.index', compact('productos'));
    }

    //CRUD para administrador
    public function create()
    {
        return view('productos.create');

    }


    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric',
            'imagen' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $path = $request->file('imagen')?->store('imagenes', 'public');

        Producto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'imagen' => $path
        ]);

        return redirect()->route('productos.index');
    }


    public function show(Producto $producto)
    {
        //
    }

	// Edita cualquier valor de los productos o producto en si
    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

	
    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric'
        ]);

        $data = $request->only(['nombre', 'descripcion', 'precio']);
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('imagenes', 'public');
        }

        $producto->update($data);

        return redirect()->route('productos.index');
    }

    /**
     * Remueve cualquier dato relacionado a un producto
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index');
    }
}

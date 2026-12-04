<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
  {
   $productos = [
       [
           'id' => 1,
           'name' => 'Teclado mecánico',
           'description' => 'Teclado mecánico con conexión USB.',
           'price' => 59.90
       ],
       [
           'id' => 2,
           'name' => 'Ratón inalámbrico',
           'description' => 'Ratón inalámbrico con sensor óptico.',
           'price' => 29.95
       ],
       [
           'id' => 3,
           'name' => 'Monitor 24"',
           'description' => 'Monitor Full HD de 24 pulgadas.',
           'price' => 149.00
       ]
   ];

   // *** ¡¡¡ ESTO ES LO IMPORTANTE !!! ***
   // Invocamos la renderización de la vista y le pasamos la lista de productos.
   return view('productos.index', [
       'productos' => $productos
   ]);
  }


    /**
     * Show the form for creating a new resource.
     */
  public function create()
  {
   return view('productos.create');
  }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return 'Aquí estaría el código para almacenar el producto de create() en la BD';
    }

    /**
     * Display the specified resource.
     */
  public function show(string $id)
  {
   // Producto de prueba. Pronto aprenderemos a traerlo de la BD.
   $producto = [
       'id' => $id,
       'name' => 'Teclado mecánico',
       'description' => 'Teclado mecánico con conexión USB.',
       'price' => 59.90
   ];

   // *** ESTO ES LO IMPORTANTE ***
   // Renderizamos la vista y le pasamos los datos del producto
   return view('productos.show', [
       'producto' => $producto
   ]);
  }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('productos.edit', ['id' => $id]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         return "Aquí se actualizaría el producto con id = $id";
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         return "Aquí se eliminará el producto con id = $id";
    }
}

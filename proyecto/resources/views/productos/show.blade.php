 @extends('layouts.app')

 @section('title', $producto['name'])

 @section('content')

     <h2>{{ $producto['name'] }}</h2>

     <p>{{ $producto['description'] }}</p>

     <p>
         <strong>Precio:</strong>
         {{ $producto['price'] }} €
     </p>

     <p>
         <a href="{{ route('products.index') }}">
             Volver al listado
         </a>

         <a href="{{ route('products.edit', $producto['id']) }}">
             Editar producto
         </a>
     </p>

 <form
     method="POST"
     action="{{ route('products.destroy', $producto['id']) }}"
 >

     @csrf
     @method('DELETE')

     <button type="submit">
         Eliminar producto
     </button>

 </form>


 @endsection

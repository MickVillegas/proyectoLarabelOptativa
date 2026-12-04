 @extends('layouts.app')

 @section('title', 'Listado de productos')

 @section('content')

     <h2>Productos</h2>

     <p>
         <a href="{{ route('products.create') }}">Crear producto</a>
     </p>

     @foreach ($productos as $producto)
         <article>
             <h3>
                 <a href="{{ route('products.show', $producto['id']) }}">
                     {{ $producto['name'] }}
                 </a>
             </h3>

             <p>{{ $producto['description'] }}</p>

             <p>Precio: {{ $producto['price'] }} €</p>

             <p>
                 <a href="{{ route('products.show', $producto['id']) }}">
                     Ver producto
                 </a>

                 <a href="{{ route('products.edit', $producto['id']) }}">
                     Editar
                 </a>
             </p>
         </article>
     @endforeach

 @endsection

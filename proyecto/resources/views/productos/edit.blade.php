 @extends('layouts.app')

 @section('title', 'Editar producto')

 @section('content')

     <h2>Editar producto</h2>

    <form method="POST" action="{{ route('products.update', $id) }}">
    @csrf
    @method('PUT')

         <p>
             <label for="name">Nombre:</label>
             <input
                 type="text"
                 id="name"
                 name="name"
                 value="{{ old('name') }}"
             >

             @error('name')
                 <span>{{ $message }}</span>
             @enderror
         </p>

         <p>
             <label for="description">Descripción:</label>
             <textarea
                 id="description"
                 name="description"
             >{{ old('description') }}</textarea>

             @error('description')
                 <span>{{ $message }}</span>
             @enderror
         </p>

         <p>
             <label for="price">Precio:</label>
             <input
                 type="number"
                 id="price"
                 name="price"
                 step="0.01"
                 value="{{ old('price') }}"
             >

             @error('price')
                 <span>{{ $message }}</span>
             @enderror
         </p>

         <button type="submit">
             Guardar cambios
         </button>

     </form>

 @endsection

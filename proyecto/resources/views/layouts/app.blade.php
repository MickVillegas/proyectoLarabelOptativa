  <!DOCTYPE html>
  <html lang="es">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">

      <title>@yield('title', 'Productos')</title>

      @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body>

      <header>
          <h1>Gestión de productos</h1>

          <nav>
              <a href="{{ route('products.index') }}">Productos</a>
              <a href="{{ route('products.create') }}">Nuevo producto</a>
          </nav>
      </header>

      <main>
          @yield('content')
      </main>

  </body>
  </html>

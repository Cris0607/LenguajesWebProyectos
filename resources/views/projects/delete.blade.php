<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eliminar Proyecto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>

  <body class="container py-5">

    <h2 class="text-center mb-4 text-danger">Eliminar Proyecto</h2>

    <div class="alert alert-warning text-center">
      <p>¿Seguro que deseas eliminar el proyecto <strong>#{{ $proyecto->id }} - {{ $proyecto->nombre }}</strong>?</p>
      <p>{{ $proyecto->descripcion }}</p>
    </div>

    <form action="{{ route('projects.destroy', $proyecto->id) }}" method="POST" class="text-center">
      @csrf
      @method('DELETE')
      <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancelar</a>
      <button type="submit" class="btn btn-danger">Sí, eliminar</button>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

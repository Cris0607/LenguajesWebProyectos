<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Proyecto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>

  <body class="container py-5">

    <h2 class="text-center mb-4">Actualizar Proyecto #{{ $proyecto->id }}</h2>

    <form action="{{ route('projects.update', $proyecto->id) }}" method="POST" class="mx-auto" style="max-width: 600px;">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre del Proyecto</label>
        <input class="form-control" name="nombre" id="nombre" type="text"
               value="{{ $proyecto->nombre }}" placeholder="Nombre del proyecto">
      </div>

      <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción del Proyecto</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ $proyecto->descripcion }}</textarea>
      </div>

      <div class="d-flex justify-content-between">
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Volver</a>
        <button type="submit" class="btn btn-primary">Actualizar</button>
      </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

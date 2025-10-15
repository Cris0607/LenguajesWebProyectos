<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestión de Proyectos</title>

  {{-- Bootstrap 5 --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- Bootstrap Icons (opcional, solo para los íconos de los inputs) --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background:#f7f8fa; }
    .page-title { letter-spacing:.5px; }
    .card { border:0; border-radius:1rem; box-shadow: 0 10px 25px rgba(0,0,0,.06); }
    .card .card-title { font-weight:700; }
    .form-label { font-weight:600; }
    .helper { font-size:.875rem; color:#6c757d; }
    .btn-wide { min-width: 220px; }
  </style>
</head>

<body>
  <nav class="navbar navbar-light bg-white border-bottom">
    <div class="container">
      <span class="navbar-brand mb-0 h5">Gestión de Proyectos</span>
      <a class="btn btn-outline-secondary btn-sm" href="{{ route('projects.index') }}">
        <i class="bi bi-card-list me-1"></i> Ver listado
      </a>
    </div>
  </nav>

  <main class="container py-5">
    <h1 class="text-center page-title mb-4">Panel rápido</h1>
    <p class="text-center text-muted mb-5">Actualiza, elimina o crea proyectos desde un solo lugar.</p>

    <div class="row g-4">
      {{-- ====================== ACTUALIZAR ====================== --}}
      <div class="col-12 col-lg-4">
        <div class="card h-100">
          <div class="card-body p-4">
            <h5 class="card-title mb-3"><i class="bi bi-pencil-square me-2"></i>Actualizar datos</h5>
            <p class="helper mb-4">Ingresa el ID del proyecto para abrir el formulario de edición.</p>

            <form id="formEditProject" method="GET" novalidate>
              <label for="id" class="form-label">ID del Proyecto</label>
              <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-hash"></i></span>
                <input type="number" class="form-control" id="id" name="id" placeholder="Ejemplo: 12" required>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-wide">
                  <i class="bi bi-search me-1"></i> Buscar para Actualizar
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      {{-- ====================== ELIMINAR ====================== --}}
      <div class="col-12 col-lg-4">
        <div class="card h-100">
          <div class="card-body p-4">
            <h5 class="card-title mb-3"><i class="bi bi-trash3 me-2"></i>Eliminar datos</h5>
            <p class="helper mb-4">Ingresa el ID del proyecto para ir a la confirmación de eliminación.</p>

            <form id="formDeleteProject" method="GET" novalidate>
              <label for="id_delete" class="form-label">ID del Proyecto</label>
              <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-hash"></i></span>
                <input type="number" class="form-control" id="id_delete" name="id" placeholder="Ejemplo: 12" required>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-danger btn-wide">
                  <i class="bi bi-search me-1"></i> Buscar para Eliminar
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      {{-- ====================== CREAR NUEVO ====================== --}}
      <div class="col-12 col-lg-4">
        <div class="card h-100">
          <div class="card-body p-4">
            <h5 class="card-title mb-3"><i class="bi bi-plus-circle me-2"></i>Ingreso de datos</h5>
            <p class="helper mb-4">Crea un nuevo proyecto con nombre y descripción.</p>

            <form action="{{ route('projects.store') }}" method="POST">
              @csrf
              @method('POST')

              <label for="nombre" class="form-label">Nombre del proyecto</label>
              <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-bookmark"></i></span>
                <input class="form-control" name="nombre" id="nombre" type="text" placeholder="Ej: Landing corporativa">
              </div>

              <label for="descripcion" class="form-label">Descripción</label>
              <textarea class="form-control mb-4" id="descripcion" name="descripcion" rows="4"
                        placeholder="Breve detalle del proyecto..."></textarea>

              <div class="d-grid">
                <button type="submit" class="btn btn-success btn-wide">
                  <i class="bi bi-check2-circle me-1"></i> Guardar
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </main>

  {{-- Scripts --}}
  <script>
    // Buscar para actualizar
    document.getElementById('formEditProject').addEventListener('submit', function (e) {
      e.preventDefault();
      const id = document.getElementById('id').value;
      if (id) window.location.href = `/projects/${id}/edit`;
      else alert('Por favor, ingrese un ID válido.');
    });

    // Buscar para eliminar
    document.getElementById('formDeleteProject').addEventListener('submit', function (e) {
      e.preventDefault();
      const id = document.getElementById('id_delete').value;
      if (id) window.location.href = `/projects/${id}/delete`;
      else alert('Por favor, ingrese un ID válido.');
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

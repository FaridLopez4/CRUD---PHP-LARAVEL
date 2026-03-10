<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Expedientes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        /* Fade general */
        body {
            animation: fadeInBody 0.6s ease-in-out;
        }

        @keyframes fadeInBody {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Card animada */
        .card {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Hover filas */
        .table-hover tbody tr {
            transition: all 0.2s ease-in-out;
        }

        .table-hover tbody tr:hover {
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        /* Botones */
        .btn {
            transition: all 0.2s ease-in-out;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        /* Animación alerta */
        .alert {
            animation: fadeSlide 0.5s ease-in-out;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

    </style>
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark shadow">
    <div class="container">
        <span class="navbar-brand mb-0 h1">
            <i class="bi bi-folder2-open"></i> Sistema de Expedientes
        </span>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-lg border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Lista de Expedientes</h4>

            <a href="{{ route('expedientes.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle"></i> Nuevo
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Fecha Apertura</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expedientes as $expediente)
                        <tr id="row-{{ $expediente->id }}">
                            <td>{{ $expediente->id }}</td>
                            <td>{{ $expediente->numero_expediente }}</td>
                            <td>{{ $expediente->descripcion }}</td>

                            <td>
                                @if($expediente->estado == 'Abierto')
                                    <span class="badge bg-success">Abierto</span>
                                @elseif($expediente->estado == 'En proceso')
                                    <span class="badge bg-warning text-dark">En proceso</span>
                                @else
                                    <span class="badge bg-danger">Cerrado</span>
                                @endif
                            </td>

                            <td>{{ $expediente->fecha_apertura }}</td>

                            <td class="text-center">

                                <a href="{{ route('expedientes.edit', $expediente->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('expedientes.destroy', $expediente->id) }}"
                                      method="POST"
                                      class="form-delete"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                No hay expedientes registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Animación eliminar -->
<script>
document.querySelectorAll('.form-delete').forEach(form => {

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        if (!confirm('¿Eliminar expediente?')) return;

        let row = this.closest('tr');

        row.style.transition = "all 0.4s ease";
        row.style.opacity = "0";
        row.style.transform = "translateX(-20px)";

        setTimeout(() => {
            this.submit();
        }, 400);
    });

});
</script>

</body>
</html>
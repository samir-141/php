<?php
require_once __DIR__ . '/../app/controllers/ReservaController.php';

$controller = new ReservaController();
$data = $controller->index();

$admin = $data['admin'] ?? null;
$reservas = $data['reservas'];
$estadisticas = $data['estadisticas'];
$barberos = $data['barberos'];

$pageTitle = 'Gestión de Reservaciones';
$reservasCount = count($reservas);

include __DIR__ . '/../app/views/layout/header.php';
?>

<!-- Reservations Management -->
<div class="bg-white rounded-xl shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 class="text-xl font-bold">Todas las Reservaciones</h2>
        <div class="flex space-x-3">
            <select id="filterEstado" class="border rounded-lg px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-secondary" title="Filtrar por estado">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendientes</option>
                <option value="confirmada">Confirmadas</option>
                <option value="completada">Completadas</option>
                <option value="cancelada">Canceladas</option>
            </select>
            <button id="addReservaBtn" class="bg-secondary hover:bg-amber-700 text-white font-medium py-2 px-4 rounded-lg text-sm">
                <i class="fas fa-plus mr-1"></i> Nueva Reserva
            </button>
        </div>
    </div>
    <div class="p-6">
        <table id="reservationsTable" class="w-full datatable">
            <thead>
                <tr class="text-left border-b">
                    <th class="pb-3">Cliente</th>
                    <th class="pb-3">Servicios</th>
                    <th class="pb-3">Barbero</th>
                    <th class="pb-3">Fecha/Hora</th>
                    <th class="pb-3">Total</th>
                    <th class="pb-3">Estado</th>
                    <th class="pb-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php if (empty($reservas)): ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-500">
                            <i class="fas fa-calendar-times text-4xl mb-4 block"></i>
                            <p>No hay reservaciones registradas</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reservas as $reserva): ?>
                        <tr>
                            <td class="py-4">
                                <div class="flex items-center">
                                    <div class="bg-blue-100 text-blue-800 p-2 rounded-lg mr-3">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <span class="font-medium"><?php echo htmlspecialchars($reserva['cliente_nombre']); ?></span>
                                </div>
                            </td>
                            <td class="py-4 text-gray-600">
                                <?php echo htmlspecialchars($reserva['servicios'] ?? 'Sin servicios'); ?>
                            </td>
                            <td class="py-4">
                                <?php echo htmlspecialchars($reserva['barbero_nombre'] ?? 'Sin asignar'); ?>
                            </td>
                            <td class="py-4">
                                <?php 
                                $fecha = new DateTime($reserva['fecha']);
                                $horaInicio = new DateTime($reserva['hora_inicio']);
                                echo $fecha->format('d/m/Y') . '<br>' . $horaInicio->format('H:i');
                                ?>
                            </td>
                            <td class="py-4 font-bold">
                                                                        S/<?php echo number_format($reserva['total'], 2); ?>
                            </td>
                            <td class="py-4">
                                <?php
                                $estadoClass = '';
                                $estadoText = '';
                                switch ($reserva['estado']) {
                                    case 'pendiente':
                                        $estadoClass = 'bg-yellow-100 text-yellow-800';
                                        $estadoText = 'Pendiente';
                                        break;
                                    case 'confirmada':
                                        $estadoClass = 'bg-blue-100 text-blue-800';
                                        $estadoText = 'Confirmada';
                                        break;
                                    case 'completada':
                                        $estadoClass = 'bg-green-100 text-green-800';
                                        $estadoText = 'Completada';
                                        break;
                                    case 'cancelada':
                                        $estadoClass = 'bg-red-100 text-red-800';
                                        $estadoText = 'Cancelada';
                                        break;
                                    default:
                                        $estadoClass = 'bg-gray-100 text-gray-800';
                                        $estadoText = 'Desconocido';
                                }
                                ?>
                                <span class="<?php echo $estadoClass; ?> px-2 py-1 rounded-full text-xs">
                                    <?php echo $estadoText; ?>
                                </span>
                            </td>
                            <td class="py-4">
                                <button onclick="editReserva(<?php echo $reserva['id']; ?>)"
                                    class="text-blue-500 hover:text-blue-700 mr-2" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php if ($reserva['estado'] === 'pendiente' || $reserva['estado'] === 'confirmada'): ?>
                                    <button onclick="completarReserva(<?php echo $reserva['id']; ?>)"
                                        class="text-green-500 hover:text-green-700 mr-2" title="Completar">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="cancelarReserva(<?php echo $reserva['id']; ?>)"
                                        class="text-red-500 hover:text-red-700" title="Cancelar">
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Estadísticas de Reservas -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500">Total Reservas</p>
                <h3 class="text-3xl font-bold mt-2"><?php echo $estadisticas['total'] ?? 0; ?></h3>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-calendar text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500">Pendientes</p>
                <h3 class="text-3xl font-bold mt-2"><?php echo $estadisticas['pendientes'] ?? 0; ?></h3>
            </div>
            <div class="bg-yellow-100 p-3 rounded-full">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500">Completadas</p>
                <h3 class="text-3xl font-bold mt-2"><?php echo $estadisticas['completadas'] ?? 0; ?></h3>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-check text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500">Canceladas</p>
                <h3 class="text-3xl font-bold mt-2"><?php echo $estadisticas['canceladas'] ?? 0; ?></h3>
            </div>
            <div class="bg-red-100 p-3 rounded-full">
                <i class="fas fa-times text-red-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<script>
// Funciones para manejar reservas
function editReserva(id) {
    // Implementar edición de reserva
    showInfo('Función de edición en desarrollo');
}

function completarReserva(id) {
    confirmAction('¿Confirmar que la reserva ha sido completada?', function() {
        fetch('api/reservas.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'completar',
                id: id
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('Reserva completada correctamente');
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showError(data.message || 'Error al completar la reserva');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // showError('Error de conexión');
        });
    });
}

function cancelarReserva(id) {
    confirmAction('¿Estás seguro de cancelar esta reserva?', function() {
        fetch('api/reservas.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'cancelar',
                id: id
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('Reserva cancelada correctamente');
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showError(data.message || 'Error al cancelar la reserva');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // showError('Error de conexión');
        });
    });
}

function showError(message) {
    alert(message);
}

function showInfo(message) {
    alert(message);
}

function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Filtro por estado
document.getElementById('filterEstado').addEventListener('change', function() {
    const estado = this.value;
    const table = $('#reservationsTable').DataTable();
    
    if (estado) {
        table.column(5).search(estado).draw();
    } else {
        table.column(5).search('').draw();
    }
});
</script>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?> 
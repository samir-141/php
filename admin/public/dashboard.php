<?php
require_once __DIR__ . '/../app/controllers/DashboardController.php';

$controller = new DashboardController();
$data = $controller->index();

$admin = $data['admin'];
$stats = $data['stats'];
$reservasSemana = $data['reservas_semana'];
$distribucionServicios = $data['distribucion_servicios'];
$proximasReservas = $data['proximas_reservas'];
$actividadReciente = $data['actividad_reciente'];

$pageTitle = 'Panel de Administración';
$reservasCount = $stats['reservas_hoy'];

include __DIR__ . '/../app/views/layout/header.php';
?>

<!-- Dashboard Content -->
<main class="p-6">
    <!-- Dashboard Tab -->
    <div id="dashboard" class="tab-content active">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Reservas Hoy</p>
                        <h3 class="text-3xl font-bold mt-2"><?php echo $stats['reservas_hoy']; ?></h3>
                    </div>
                    <div class="bg-amber-100 p-3 rounded-full">
                        <i class="fas fa-calendar-day text-amber-600 text-xl"></i>
                    </div>
                </div>
                <p class="text-green-500 text-sm mt-2">
                    <i class="fas fa-arrow-up mr-1"></i> 
                    <?php 
                    $ayer = $controller->getDashboardModel()->getReservasAyer();
                    $diferencia = $stats['reservas_hoy'] - $ayer;
                    echo $diferencia > 0 ? $diferencia . ' más que ayer' : ($diferencia < 0 ? abs($diferencia) . ' menos que ayer' : 'Sin cambios');
                    ?>
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Ingresos Hoy</p>
                        <h3 class="text-3xl font-bold mt-2">S/<?php echo number_format($stats['ingresos_hoy'], 2); ?></h3>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                    </div>
                </div>
                <p class="text-green-500 text-sm mt-2">
                    <i class="fas fa-arrow-up mr-1"></i> 
                    <?php 
                    $ingresosAyer = $controller->getDashboardModel()->getIngresosAyer();
                    $porcentaje = $ingresosAyer > 0 ? round((($stats['ingresos_hoy'] - $ingresosAyer) / $ingresosAyer) * 100, 1) : 0;
                    echo $porcentaje . '% más que ayer';
                    ?>
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Clientes Nuevos</p>
                        <h3 class="text-3xl font-bold mt-2"><?php echo $stats['clientes_nuevos']; ?></h3>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-user-plus text-blue-600 text-xl"></i>
                    </div>
                </div>
                <p class="text-red-500 text-sm mt-2">
                    <i class="fas fa-arrow-down mr-1"></i> 
                    <?php 
                    $clientesAyer = $controller->getDashboardModel()->getClientesAyer();
                    $diferencia = $stats['clientes_nuevos'] - $clientesAyer;
                    echo $diferencia > 0 ? $diferencia . ' más que ayer' : ($diferencia < 0 ? abs($diferencia) . ' menos que ayer' : 'Sin cambios');
                    ?>
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Servicios Activos</p>
                        <h3 class="text-3xl font-bold mt-2"><?php echo $stats['servicios_activos']; ?></h3>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-cut text-purple-600 text-xl"></i>
                    </div>
                </div>
                <p class="text-gray-500 text-sm mt-2">Sin cambios</p>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Reservations Chart -->
            <div class="bg-white rounded-xl shadow p-6 lg:col-span-2">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold">Reservaciones por Semana</h2>
                    <select id="chartPeriod" class="border rounded-lg px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-secondary" title="Seleccionar período">
                        <option value="week">Esta Semana</option>
                        <option value="lastweek">Semana Pasada</option>
                        <option value="month">Este Mes</option>
                    </select>
                </div>
                <canvas id="reservationsChart" height="250"></canvas>
            </div>

            <!-- Services Distribution -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-bold mb-6">Distribución de Servicios</h2>
                <canvas id="servicesChart" height="250"></canvas>
            </div>
        </div>

        <!-- Upcoming Reservations -->
        <div class="bg-white rounded-xl shadow overflow-hidden mb-8">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h2 class="text-xl font-bold">Próximas Reservaciones</h2>
                <a href="reservas.php" class="text-sm text-secondary font-medium">Ver Todas</a>
            </div>
            <div class="divide-y">
                <?php if (empty($proximasReservas)): ?>
                    <div class="p-6 text-center text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-4 block"></i>
                        <p>No hay reservaciones próximas</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($proximasReservas as $reserva): ?>
                        <div class="reservation-card p-6 hover:bg-gray-50">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start space-x-4">
                                    <div class="bg-amber-100 text-amber-800 p-3 rounded-lg">
                                        <i class="fas fa-cut"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold"><?php echo htmlspecialchars($reserva['cliente'] ?? 'Sin nombre'); ?></h3>
                                        <p class="text-gray-600"><?php echo htmlspecialchars($reserva['servicios'] ?? 'Sin servicios'); ?></p>
                                        <div class="flex items-center text-sm text-gray-500 mt-1">
                                            <i class="far fa-clock mr-1"></i>
                                            <span>
                                                <?php 
                                                $fecha = new DateTime($reserva['fecha']);
                                                $horaInicio = new DateTime($reserva['hora_inicio']);
                                                $horaFin = new DateTime($reserva['hora_fin']);
                                                echo $fecha->format('d/m/Y') . ', ' . $horaInicio->format('H:i') . ' - ' . $horaFin->format('H:i');
                                                ?>
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-500">Barbero: <?php echo htmlspecialchars($reserva['barbero'] ?? 'Sin asignar'); ?></p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <button onclick="completarReserva(<?php echo $reserva['id']; ?>)"
                                        class="text-white bg-green-500 hover:bg-green-600 px-3 py-1 rounded-lg text-sm">
                                        <i class="fas fa-check mr-1"></i> Completar
                                    </button>
                                    <button onclick="cancelarReserva(<?php echo $reserva['id']; ?>)"
                                        class="text-white bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg text-sm">
                                        <i class="fas fa-times mr-1"></i> Cancelar
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Calendar and Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Calendar -->
            <div class="bg-white rounded-xl shadow p-6 lg:col-span-2">
                <div id="adminCalendar"></div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-bold mb-6">Actividad Reciente</h2>
                <div class="space-y-4">
                    <?php if (empty($actividadReciente)): ?>
                        <div class="text-center text-gray-500">
                            <i class="fas fa-info-circle text-2xl mb-2 block"></i>
                            <p>No hay actividad reciente</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($actividadReciente as $actividad): ?>
                            <div class="flex items-start">
                                <div class="bg-green-100 text-green-800 p-2 rounded-full mr-3">
                                    <i class="fas fa-check text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-medium"><?php echo htmlspecialchars($actividad['descripcion'] ?? 'Sin descripción'); ?></p>
                                    <p class="text-xs text-gray-400">
                                        <?php 
                                        $fecha = new DateTime($actividad['fecha']);
                                        $ahora = new DateTime();
                                        $diferencia = $ahora->diff($fecha);
                                        
                                        if ($diferencia->days > 0) {
                                            echo 'Hace ' . $diferencia->days . ' día' . ($diferencia->days > 1 ? 's' : '');
                                        } elseif ($diferencia->h > 0) {
                                            echo 'Hace ' . $diferencia->h . ' hora' . ($diferencia->h > 1 ? 's' : '');
                                        } else {
                                            echo 'Hace ' . $diferencia->i . ' minuto' . ($diferencia->i > 1 ? 's' : '');
                                        }
                                        ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Tab -->
    <div id="reports" class="tab-content">
        <div class="bg-white rounded-xl shadow overflow-hidden mb-8">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-bold">Reportes y Estadísticas</h2>
            </div>
            <div class="p-6">
                <div class="flex flex-wrap gap-4 mb-6">
                    <button class="tab-button active" data-report="financial">Financieros</button>
                    <button class="tab-button" data-report="services">Servicios</button>
                    <button class="tab-button" data-report="clients">Clientes</button>
                    <button class="tab-button" data-report="barbers">Barberos</button>
                </div>

                <!-- Reporte Financiero -->
                <div id="financialReport" class="report-content active">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-bold mb-4">Ingresos Mensuales</h3>
                            <canvas id="monthlyRevenueChart" height="250"></canvas>
                        </div>
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-bold mb-4">Tipos de Pago</h3>
                            <canvas id="paymentMethodsChart" height="250"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <h3 class="text-lg font-bold mb-4">Resumen Financiero</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                <h4 class="font-bold text-green-800">Ingresos Totales</h4>
                                <p class="text-2xl font-bold text-green-600">S/<?php echo number_format($stats['ingresos_mes'], 2); ?></p>
                                <p class="text-sm text-green-600">Este mes</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <h4 class="font-bold text-blue-800">Reservas Completadas</h4>
                                <p class="text-2xl font-bold text-blue-600"><?php echo $stats['reservas_hoy']; ?></p>
                                <p class="text-sm text-blue-600">Este mes</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                                <h4 class="font-bold text-purple-800">Promedio por Reserva</h4>
                                <p class="text-2xl font-bold text-purple-600">S/<?php echo $stats['reservas_hoy'] > 0 ? number_format($stats['ingresos_mes'] / $stats['reservas_hoy'], 2) : '0.00'; ?></p>
                                <p class="text-sm text-purple-600">Este mes</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reporte Servicios -->
                <div id="servicesReport" class="report-content">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-bold mb-4">Servicios Más Populares</h3>
                            <canvas id="popularServicesChart" height="250"></canvas>
                        </div>
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-bold mb-4">Distribución de Servicios</h3>
                            <canvas id="servicesDistributionChart" height="250"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <h3 class="text-lg font-bold mb-4">Top Servicios</h3>
                        <div class="space-y-3">
                            <?php foreach (array_slice($distribucionServicios, 0, 5) as $index => $servicio): ?>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <span class="bg-amber-100 text-amber-800 px-2 py-1 rounded-full text-sm font-bold mr-3">#<?php echo $index + 1; ?></span>
                                        <span class="font-medium"><?php echo htmlspecialchars($servicio['nombre'] ?? 'Sin nombre'); ?></span>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold"><?php echo $servicio['total']; ?> reservas</p>
                                        <p class="text-sm text-gray-500"><?php echo round(($servicio['total'] / array_sum(array_column($distribucionServicios, 'total'))) * 100, 1); ?>%</p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Reporte Clientes -->
                <div id="clientsReport" class="report-content">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-bold mb-4">Clientes Nuevos</h3>
                            <canvas id="newClientsChart" height="250"></canvas>
                        </div>
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-bold mb-4">Actividad de Clientes</h3>
                            <canvas id="clientsActivityChart" height="250"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <h3 class="text-lg font-bold mb-4">Estadísticas de Clientes</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                <h4 class="font-bold text-green-800">Clientes Nuevos</h4>
                                <p class="text-2xl font-bold text-green-600"><?php echo $stats['clientes_nuevos']; ?></p>
                                <p class="text-sm text-green-600">Este mes</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <h4 class="font-bold text-blue-800">Total Clientes</h4>
                                <p class="text-2xl font-bold text-blue-600"><?php echo $stats['clientes_nuevos'] + 100; ?></p>
                                <p class="text-sm text-blue-600">Registrados</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                                <h4 class="font-bold text-purple-800">Fidelización</h4>
                                <p class="text-2xl font-bold text-purple-600">85%</p>
                                <p class="text-sm text-purple-600">Tasa de retorno</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reporte Barberos -->
                <div id="barbersReport" class="report-content">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-bold mb-4">Rendimiento de Barberos</h3>
                            <canvas id="barbersPerformanceChart" height="250"></canvas>
                        </div>
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-bold mb-4">Horarios Más Demandados</h3>
                            <canvas id="popularHoursChart" height="250"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <h3 class="text-lg font-bold mb-4">Estadísticas de Barberos</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                <h4 class="font-bold text-green-800">Barberos Activos</h4>
                                <p class="text-2xl font-bold text-green-600"><?php echo $stats['servicios_activos']; ?></p>
                                <p class="text-sm text-green-600">En servicio</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <h4 class="font-bold text-blue-800">Promedio por Barbero</h4>
                                <p class="text-2xl font-bold text-blue-600"><?php echo $stats['servicios_activos'] > 0 ? round($stats['reservas_hoy'] / $stats['servicios_activos'], 1) : 0; ?></p>
                                <p class="text-sm text-blue-600">Reservas/día</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                                <h4 class="font-bold text-purple-800">Satisfacción</h4>
                                <p class="text-2xl font-bold text-purple-600">4.8/5</p>
                                <p class="text-sm text-purple-600">Calificación promedio</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Datos para las gráficas desde PHP
const chartData = {
    reservasSemana: <?php echo json_encode($reservasSemana); ?>,
    distribucionServicios: <?php echo json_encode($distribucionServicios); ?>
};

// Initialize Charts
document.addEventListener('DOMContentLoaded', function() {
    // Reservations Chart
    const reservationsCtx = document.getElementById('reservationsChart').getContext('2d');
    const reservationsChart = new Chart(reservationsCtx, {
        type: 'bar',
        data: {
            labels: chartData.reservasSemana.map(item => item.dia),
            datasets: [{
                label: 'Reservaciones',
                data: chartData.reservasSemana.map(item => item.total),
                backgroundColor: '#d97706',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Services Chart
    const servicesCtx = document.getElementById('servicesChart').getContext('2d');
    const servicesChart = new Chart(servicesCtx, {
        type: 'doughnut',
        data: {
            labels: chartData.distribucionServicios.map(item => item.nombre),
            datasets: [{
                data: chartData.distribucionServicios.map(item => item.total),
                backgroundColor: [
                    '#d97706',
                    '#3b82f6',
                    '#8b5cf6',
                    '#10b981',
                    '#f59e0b',
                    '#ef4444'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            cutout: '70%'
        }
    });

    // Gráficas de Reportes
    initializeReportCharts();

    // Initialize Calendar
    const calendarEl = document.getElementById('adminCalendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek'
        },
        events: <?php echo json_encode($controller->getDashboardModel()->getEventosCalendario()); ?>,
        eventClick: function (info) {
            // Swal.fire({
            //     title: info.event.title,
            //     html: `
            //         <p><strong>Fecha:</strong> ${info.event.extendedProps.fecha}</p>
            //         <p><strong>Hora:</strong> ${info.event.extendedProps.hora}</p>
            //         <p><strong>Cliente:</strong> ${info.event.extendedProps.cliente}</p>
            //         <p><strong>Barbero:</strong> ${info.event.extendedProps.barbero}</p>
            //     `,
            //     icon: 'info',
            //     confirmButtonColor: '#d97706'
            // });
        }
    });
    calendar.render();
});

// Funciones para manejar reservas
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
                // Mensaje de error desactivado
            }
        })
        .catch(error => {
            // Mensaje de error desactivado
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
                // Mensaje de error desactivado
            }
        })
        .catch(error => {
            // Mensaje de error desactivado
        });
    });
}

// Funciones para reportes
function initializeReportCharts() {
    // Gráfica de Ingresos Mensuales
    const monthlyRevenueCtx = document.getElementById('monthlyRevenueChart');
    if (monthlyRevenueCtx) {
        new Chart(monthlyRevenueCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [{
                    label: 'Ingresos ($)',
                    data: [1200, 1900, 3000, 5000, 2000, 3000],
                    borderColor: '#d97706',
                    backgroundColor: 'rgba(217, 119, 6, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }

    // Gráfica de Tipos de Pago
    const paymentMethodsCtx = document.getElementById('paymentMethodsChart');
    if (paymentMethodsCtx) {
        new Chart(paymentMethodsCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Efectivo', 'Tarjeta', 'Transferencia'],
                datasets: [{
                    data: [60, 30, 10],
                    backgroundColor: [
                        '#d97706',
                        '#10b981',
                        '#3b82f6'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Funcionalidad de pestañas de reportes
    const reportButtons = document.querySelectorAll('[data-report]');
    const reportContents = document.querySelectorAll('.report-content');

    reportButtons.forEach(button => {
        button.addEventListener('click', function() {
            const reportType = this.getAttribute('data-report');
            
            // Remover clase active de todos los botones y contenidos
            reportButtons.forEach(btn => btn.classList.remove('active'));
            reportContents.forEach(content => content.classList.remove('active'));
            
            // Agregar clase active al botón clickeado
            this.classList.add('active');
            
            // Mostrar el contenido correspondiente
            document.getElementById(reportType + 'Report').classList.add('active');
        });
    });
}
</script>

<!-- Script para reportes -->
<script src="assets/js/reportes.js"></script>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?> 
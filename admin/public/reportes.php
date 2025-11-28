<?php
require_once __DIR__ . '/../app/controllers/ReporteController.php';

try {
$controller = new ReporteController();
$data = $controller->index();

    $admin = $data['admin'] ?? null;
    $estadisticasGenerales = $data['estadisticas_generales'] ?? [];
    $ingresosMensuales = $data['ingresos_mensuales'] ?? [];
    $tiposPago = $data['tipos_pago'] ?? [];
    $detalleIngresos = $data['detalle_ingresos'] ?? [];
    $serviciosPopulares = $data['servicios_populares'] ?? [];
    $clientesFrecuentes = $data['clientes_frecuentes'] ?? [];
    $rendimientoBarberos = $data['rendimiento_barberos'] ?? [];
    $tendenciasMensuales = $data['tendencias_mensuales'] ?? [];
    
} catch (Exception $e) {
    // En caso de error, inicializar con arrays vacíos
    $admin = null;
    $estadisticasGenerales = [];
    $ingresosMensuales = [];
    $tiposPago = [];
    $detalleIngresos = [];
    $serviciosPopulares = [];
    $clientesFrecuentes = [];
    $rendimientoBarberos = [];
    $tendenciasMensuales = [];
}

$pageTitle = 'Reportes y Estadísticas';
include __DIR__ . '/../app/views/layout/header.php';
?>

<!-- Reports Content -->
<main class="p-6">
    <!-- Header con filtros y opciones -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">📊 Reportes y Estadísticas</h2>
                    <p class="text-gray-600 mt-1">Análisis completo del negocio</p>
                </div>
                <div class="flex items-center gap-3 mt-4 sm:mt-0">
                    <!-- Filtro de período -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-medium text-gray-700">Período:</label>
                        <select id="periodoFilter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            <option value="hoy">Hoy</option>
                            <option value="semana">Esta Semana</option>
                            <option value="mes" selected>Este Mes</option>
                            <option value="trimestre">Este Trimestre</option>
                            <option value="año">Este Año</option>
                        </select>
                    </div>
                    
                    <!-- Botón de actualizar -->
                    <button id="refreshData" class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors duration-200 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Actualizar
                    </button>
                    
                    <!-- Botón de imprimir -->
                    <button id="printReport" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Clientes</p>
                    <p class="text-3xl font-bold"><?php echo number_format($estadisticasGenerales['total_clientes'] ?? 0); ?></p>
                </div>
                <div class="bg-blue-400 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Ingresos Totales</p>
                                                    <p class="text-3xl font-bold">S/<?php echo number_format($estadisticasGenerales['ingresos_totales'] ?? 0, 2); ?></p>
                </div>
                <div class="bg-green-400 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Reservas Completadas</p>
                    <p class="text-3xl font-bold"><?php echo number_format($estadisticasGenerales['total_reservas_completadas'] ?? 0); ?></p>
                </div>
                <div class="bg-purple-400 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Barberos Activos</p>
                    <p class="text-3xl font-bold"><?php echo number_format($estadisticasGenerales['total_barberos'] ?? 0); ?></p>
                </div>
                <div class="bg-orange-400 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Pestañas de Reportes -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-wrap gap-2">
                <button class="tab-button active bg-orange-500 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200" data-report="financial">
                    💰 Financieros
                </button>
                <button class="tab-button bg-gray-100 text-gray-700 hover:bg-gray-200 px-4 py-2 rounded-lg font-medium transition-all duration-200" data-report="services">
                    ✂️ Servicios
                </button>
                <button class="tab-button bg-gray-100 text-gray-700 hover:bg-gray-200 px-4 py-2 rounded-lg font-medium transition-all duration-200" data-report="clients">
                    👥 Clientes
                </button>
                <button class="tab-button bg-gray-100 text-gray-700 hover:bg-gray-200 px-4 py-2 rounded-lg font-medium transition-all duration-200" data-report="barbers">
                    🧔 Barberos
                </button>
            </div>
                </div>

        <div class="p-6">
                <!-- Reporte Financiero -->
                <div id="financialReport" class="report-content active">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">📈 Ingresos por Período</h3>
                        <div class="h-64">
                            <canvas id="monthlyRevenueChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">💳 Distribución de Pagos</h3>
                        <div class="h-64">
                            <canvas id="paymentMethodsChart"></canvas>
                        </div>
                        </div>
                    </div>

                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">📊 Detalle de Ingresos</h3>
                        <div class="flex gap-2">
                            <button id="exportFinancialCSV" class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600 transition-colors">
                                Exportar CSV
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table id="financialTable" class="w-full min-w-full">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Mes</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Total Ingresos</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Total Reservas</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Promedio</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if (empty($detalleIngresos)): ?>
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                                </svg>
                                                <p>No hay datos disponibles</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($detalleIngresos as $ingreso): ?>
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="py-4 px-4 font-medium text-gray-900"><?php echo htmlspecialchars($ingreso['mes']); ?></td>
                                            <td class="py-4 px-4 font-bold text-green-600">S/<?php echo number_format($ingreso['total_ingresos'], 2); ?></td>
                                            <td class="py-4 px-4 text-gray-700"><?php echo $ingreso['total_reservas']; ?></td>
                                            <td class="py-4 px-4 text-gray-600">S/<?php echo number_format($ingreso['total_ingresos'] / max($ingreso['total_reservas'], 1), 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>

                <!-- Reporte Servicios -->
            <div id="servicesReport" class="report-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">🔥 Servicios Más Populares</h3>
                        <div class="h-64">
                            <canvas id="popularServicesChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">👨‍💼 Servicios por Barbero</h3>
                        <div class="h-64">
                            <canvas id="servicesByBarberChart"></canvas>
                        </div>
                        </div>
                    </div>

                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">🏆 Top Servicios</h3>
                        <div class="flex gap-2">
                            <button id="exportServicesCSV" class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600 transition-colors">
                                Exportar CSV
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table id="servicesTable" class="w-full min-w-full">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Servicio</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Total Reservas</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Ingresos Generados</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Rendimiento</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if (empty($serviciosPopulares)): ?>
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                                </svg>
                                                <p>No hay datos disponibles</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($serviciosPopulares as $index => $servicio): ?>
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="py-4 px-4">
                                                <div class="flex items-center gap-3">
                                                    <span class="text-2xl"><?php echo ['🥇', '🥈', '🥉'][$index] ?? '🏅'; ?></span>
                                                    <span class="font-medium text-gray-900"><?php echo htmlspecialchars($servicio['nombre']); ?></span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-700"><?php echo $servicio['total_reservas']; ?></td>
                                            <td class="py-4 px-4 font-bold text-green-600">S/<?php echo number_format($servicio['ingresos_generados'], 2); ?></td>
                                            <td class="py-4 px-4">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-16 bg-gray-200 rounded-full h-2">
                                                        <div class="bg-orange-500 h-2 rounded-full" style="width: <?php echo min(($servicio['total_reservas'] / max(array_column($serviciosPopulares, 'total_reservas'))) * 100, 100); ?>%"></div>
                                                    </div>
                                                    <span class="text-sm text-gray-600"><?php echo round(($servicio['total_reservas'] / max(array_column($serviciosPopulares, 'total_reservas'))) * 100); ?>%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>

                <!-- Reporte Clientes -->
            <div id="clientsReport" class="report-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">📈 Clientes Nuevos</h3>
                        <div class="h-64">
                            <canvas id="newClientsChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">👥 Distribución de Clientes</h3>
                        <div class="h-64">
                            <canvas id="clientsDistributionChart"></canvas>
                        </div>
                        </div>
                    </div>

                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">⭐ Clientes Más Frecuentes</h3>
                        <div class="flex gap-2">
                            <button id="exportClientsCSV" class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600 transition-colors">
                                Exportar CSV
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table id="clientsTable" class="w-full min-w-full">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Cliente</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Email</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Total Reservas</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Total Gastado</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Última Visita</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Nivel</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if (empty($clientesFrecuentes)): ?>
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                                </svg>
                                                <p>No hay datos disponibles</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($clientesFrecuentes as $index => $cliente): ?>
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="py-4 px-4">
                                                <div class="flex items-center gap-3">
                                                    <span class="text-2xl"><?php echo ['👑', '🥇', '🥈', '🥉'][$index] ?? '⭐'; ?></span>
                                                    <span class="font-medium text-gray-900"><?php echo htmlspecialchars($cliente['nombre'] ?? 'Sin nombre'); ?></span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-600"><?php echo htmlspecialchars($cliente['email'] ?? 'Sin email'); ?></td>
                                            <td class="py-4 px-4 text-gray-700"><?php echo $cliente['total_reservas']; ?></td>
                                            <td class="py-4 px-4 font-bold text-green-600">S/<?php echo number_format($cliente['total_gastado'], 2); ?></td>
                                            <td class="py-4 px-4 text-gray-600"><?php echo $cliente['ultima_visita'] ? date('d/m/Y', strtotime($cliente['ultima_visita'])) : 'N/A'; ?></td>
                                            <td class="py-4 px-4">
                                                <?php 
                                                $nivel = 'Bronce';
                                                $color = 'text-yellow-600';
                                                if ($cliente['total_reservas'] >= 10) {
                                                    $nivel = 'Oro';
                                                    $color = 'text-yellow-500';
                                                } elseif ($cliente['total_reservas'] >= 5) {
                                                    $nivel = 'Plata';
                                                    $color = 'text-gray-400';
                                                }
                                                ?>
                                                <span class="px-2 py-1 bg-gray-100 rounded-full text-xs font-medium <?php echo $color; ?>">
                                                    <?php echo $nivel; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>

                <!-- Reporte Barberos -->
            <div id="barbersReport" class="report-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">📊 Rendimiento de Barberos</h3>
                        <div class="h-64">
                            <canvas id="barbersPerformanceChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">🕐 Horarios Más Demandados</h3>
                        <div class="h-64">
                            <canvas id="popularHoursChart"></canvas>
                        </div>
                        </div>
                    </div>

                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">🏆 Rendimiento por Barbero</h3>
                        <div class="flex gap-2">
                            <button id="exportBarbersCSV" class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600 transition-colors">
                                Exportar CSV
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table id="barbersTable" class="w-full min-w-full">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Barbero</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Total Reservas</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Ingresos Generados</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Promedio por Reserva</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Clientes Únicos</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Rendimiento</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if (empty($rendimientoBarberos)): ?>
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                <p>No hay datos disponibles</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($rendimientoBarberos as $index => $barbero): ?>
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="py-4 px-4">
                                                <div class="flex items-center gap-3">
                                                    <span class="text-2xl"><?php echo ['🥇', '🥈', '🥉'][$index] ?? '👨‍💼'; ?></span>
                                                    <span class="font-medium text-gray-900"><?php echo htmlspecialchars($barbero['nombre'] ?? 'Sin nombre'); ?></span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-700"><?php echo $barbero['total_reservas']; ?></td>
                                            <td class="py-4 px-4 font-bold text-green-600">S/<?php echo number_format($barbero['ingresos_generados'], 2); ?></td>
                                            <td class="py-4 px-4 text-gray-600">S/<?php echo number_format($barbero['promedio_por_reserva'], 2); ?></td>
                                            <td class="py-4 px-4 text-gray-700"><?php echo $barbero['clientes_unicos']; ?></td>
                                            <td class="py-4 px-4">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-16 bg-gray-200 rounded-full h-2">
                                                        <div class="bg-orange-500 h-2 rounded-full" style="width: <?php echo min(($barbero['ingresos_generados'] / max(array_column($rendimientoBarberos, 'ingresos_generados'))) * 100, 100); ?>%"></div>
                                                    </div>
                                                    <span class="text-sm text-gray-600"><?php echo round(($barbero['ingresos_generados'] / max(array_column($rendimientoBarberos, 'ingresos_generados'))) * 100); ?>%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
@media print {
    .tab-button, #refreshData, #printReport, #periodoFilter, 
    .export-btn, button[class*="bg-green-500"] {
        display: none !important;
    }
    
    .bg-white {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    
    .report-content {
        display: block !important;
    }
    
    .hidden {
        display: block !important;
    }
}

.tab-button.active {
    background-color: #f97316 !important;
    color: white !important;
}

.report-content {
    display: none;
}

.report-content.active {
    display: block;
}

/* Animaciones suaves */
.report-content {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Scrollbar personalizada */
.overflow-x-auto::-webkit-scrollbar {
    height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>

<script>
let charts = {};
let currentPeriod = 'mes';
let currentReport = 'financial';

window.addEventListener('DOMContentLoaded', () => {
    initCharts();
    setupEvents();
    loadReportData(currentReport, currentPeriod);
});

function initCharts() {
    charts = {
        monthlyRevenue: createChart('monthlyRevenueChart', 'line', 'Ingresos (S/)', '#f97316', null, true),
        paymentMethods: createChart('paymentMethodsChart', 'doughnut', '', '', [
            '#f97316','#10b981','#3b82f6','#ef4444','#8b5cf6']),
        popularServices: createChart('popularServicesChart', 'bar', 'Reservas', '#f97316', null, false),
        servicesByBarber: createChart('servicesByBarberChart', 'bar', 'Servicios', '#3b82f6', null, false),
        newClients: createChart('newClientsChart', 'line', 'Clientes Nuevos', '#10b981', null, false),
        barbersPerformance: createChart('barbersPerformanceChart', 'bar', 'Ingresos (S/)', '#8b5cf6', null, true)
    };
}

function createChart(id, type, label, color, bgColors, showCurrency = false) {
    const ctx = document.getElementById(id);
    if (!ctx) return null;
    return new Chart(ctx.getContext('2d'), {
        type,
        data: {
            labels: [],
            datasets: [{
                label,
                data: [],
                borderColor: color,
                backgroundColor: bgColors || color,
                tension: 0.4,
                fill: type === 'line',
                borderRadius: type === 'bar' ? 4 : 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: type !== 'doughnut' ? false : true, position: 'bottom' } },
            scales: type !== 'doughnut' ? { 
                y: { 
                    beginAtZero: true, 
                    ticks: { 
                        callback: v => showCurrency ? 'S/' + v.toLocaleString() : v.toLocaleString() 
                    } 
                } 
            } : {}
        }
    });
}

function setupEvents() {
    document.getElementById('periodoFilter')?.addEventListener('change', function() {
        currentPeriod = this.value;
        loadReportData(currentReport, currentPeriod);
    });
    document.getElementById('refreshData')?.addEventListener('click', function() {
        loadReportData(currentReport, currentPeriod);
    });
    document.getElementById('printReport')?.addEventListener('click', () => window.print());
    document.querySelectorAll('[data-report]').forEach(btn => {
        btn.addEventListener('click', function() {
            switchReport(this.getAttribute('data-report'));
        });
    });
    document.getElementById('exportFinancialCSV')?.addEventListener('click', () => exportToCSV('financial'));
    document.getElementById('exportServicesCSV')?.addEventListener('click', () => exportToCSV('services'));
    document.getElementById('exportClientsCSV')?.addEventListener('click', () => exportToCSV('clients'));
    document.getElementById('exportBarbersCSV')?.addEventListener('click', () => exportToCSV('barbers'));
}

function switchReport(reportType) {
    currentReport = reportType;
    document.querySelectorAll('[data-report]').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-report') === reportType);
    });
    document.querySelectorAll('.report-content').forEach(content => {
        content.classList.toggle('active', content.id === reportType + 'Report');
        content.classList.toggle('hidden', content.id !== reportType + 'Report');
    });
    loadReportData(reportType, currentPeriod);
}

function loadReportData(reportType, period) {
    showLoading();
    fetch(`api/reportes.php?tipo=${reportType}&periodo=${period}`)
        .then(r => r.json())
        .then(res => {
            console.log('API response:', res); // LOG PARA DEPURACIÓN
            if (!res.success || !res.data) {
                showNoData(reportType);
                hideLoading();
                return;
            }
            // Validar que los datos tengan la estructura esperada
            if (Object.keys(res.data).length === 0) {
                showNoData(reportType);
                hideLoading();
                return;
            }
            updateChartsAndTables(reportType, res.data);
            hideLoading();
        })
        .catch(e => { showErrorMessage('Error al cargar los datos del reporte'); showNoData(reportType); hideLoading(); });
}

function showNoData(reportType) {
    // Limpiar tablas y gráficas
    if (reportType === 'financial') {
        renderFinancialTable([]);
        if (charts.monthlyRevenue) { charts.monthlyRevenue.data.labels = []; charts.monthlyRevenue.data.datasets[0].data = []; charts.monthlyRevenue.update(); }
        if (charts.paymentMethods) { charts.paymentMethods.data.labels = []; charts.paymentMethods.data.datasets[0].data = []; charts.paymentMethods.update(); }
    }
    if (reportType === 'services') {
        renderServicesTable([]);
        if (charts.popularServices) { charts.popularServices.data.labels = []; charts.popularServices.data.datasets[0].data = []; charts.popularServices.update(); }
        if (charts.servicesByBarber) { charts.servicesByBarber.data.labels = []; charts.servicesByBarber.data.datasets[0].data = []; charts.servicesByBarber.update(); }
    }
    if (reportType === 'clients') {
        renderClientsTable([]);
        if (charts.newClients) { charts.newClients.data.labels = []; charts.newClients.data.datasets[0].data = []; charts.newClients.update(); }
    }
    if (reportType === 'barbers') {
        renderBarbersTable([]);
        if (charts.barbersPerformance) { charts.barbersPerformance.data.labels = []; charts.barbersPerformance.data.datasets[0].data = []; charts.barbersPerformance.update(); }
    }
}

function updateChartsAndTables(reportType, data) {
    // Gráficas
    if (reportType === 'financial') {
        if (charts.monthlyRevenue && data.ingresos_por_periodo) {
            charts.monthlyRevenue.data.labels = data.ingresos_por_periodo.map(i => i.fecha);
            charts.monthlyRevenue.data.datasets[0].data = data.ingresos_por_periodo.map(i => parseFloat(i.ingresos));
            charts.monthlyRevenue.update();
        }
        if (charts.paymentMethods && data.tipos_pago) {
            charts.paymentMethods.data.labels = data.tipos_pago.map(i => i.metodo_pago);
            charts.paymentMethods.data.datasets[0].data = data.tipos_pago.map(i => parseInt(i.total));
            charts.paymentMethods.update();
        }
        renderFinancialTable(data.detalle_ingresos || []);
    }
    if (reportType === 'services') {
        if (charts.popularServices && data.servicios_populares) {
            charts.popularServices.data.labels = data.servicios_populares.map(i => i.nombre);
            charts.popularServices.data.datasets[0].data = data.servicios_populares.map(i => parseInt(i.total_reservas));
            charts.popularServices.update();
        }
        if (charts.servicesByBarber && data.servicios_por_barbero) {
            const barberData = {};
            data.servicios_por_barbero.forEach(i => { barberData[i.barbero] = (barberData[i.barbero]||0) + parseInt(i.total_servicios); });
            charts.servicesByBarber.data.labels = Object.keys(barberData);
            charts.servicesByBarber.data.datasets[0].data = Object.values(barberData);
            charts.servicesByBarber.update();
        }
        renderServicesTable(data.servicios_populares || []);
    }
    if (reportType === 'clients') {
        if (charts.newClients && data.clientes_nuevos) {
            charts.newClients.data.labels = data.clientes_nuevos.map(i => i.fecha);
            charts.newClients.data.datasets[0].data = data.clientes_nuevos.map(i => parseInt(i.nuevos_clientes));
            charts.newClients.update();
        }
        renderClientsTable(data.clientes_frecuentes || []);
    }
    if (reportType === 'barbers') {
        if (charts.barbersPerformance && data.rendimiento_barberos) {
            charts.barbersPerformance.data.labels = data.rendimiento_barberos.map(i => i.nombre);
            charts.barbersPerformance.data.datasets[0].data = data.rendimiento_barberos.map(i => parseFloat(i.ingresos_generados));
            charts.barbersPerformance.update();
        }
        renderBarbersTable(data.rendimiento_barberos || []);
    }
}

function renderFinancialTable(detalle) {
    const tbody = document.querySelector('#financialTable tbody');
    if (!tbody) return;
    tbody.innerHTML = '';
    if (!detalle.length) {
        tbody.innerHTML = `<tr><td colspan="4" class="py-8 text-center text-gray-500">No hay datos disponibles</td></tr>`;
        return;
    }
    detalle.forEach(ingreso => {
        tbody.innerHTML += `<tr class="hover:bg-gray-50 transition-colors">
            <td class="py-4 px-4 font-medium text-gray-900">${ingreso.mes || ''}</td>
            <td class="py-4 px-4 font-bold text-green-600">S/${parseFloat(ingreso.total_ingresos).toFixed(2)}</td>
            <td class="py-4 px-4 text-gray-700">${ingreso.total_reservas}</td>
            <td class="py-4 px-4 text-gray-600">S/${(parseFloat(ingreso.total_ingresos) / Math.max(ingreso.total_reservas, 1)).toFixed(2)}</td>
        </tr>`;
    });
}
function renderServicesTable(servicios) {
    const tbody = document.querySelector('#servicesTable tbody');
    if (!tbody) return;
    tbody.innerHTML = '';
    if (!servicios.length) {
        tbody.innerHTML = `<tr><td colspan="4" class="py-8 text-center text-gray-500">No hay datos disponibles</td></tr>`;
        return;
    }
    const maxReservas = Math.max(...servicios.map(s => parseInt(s.total_reservas)));
    servicios.forEach((servicio, idx) => {
        tbody.innerHTML += `<tr class="hover:bg-gray-50 transition-colors">
            <td class="py-4 px-4"><div class="flex items-center gap-3"><span class="text-2xl">${['🥇','🥈','🥉'][idx]||'🏅'}</span><span class="font-medium text-gray-900">${servicio.nombre}</span></div></td>
            <td class="py-4 px-4 text-gray-700">${servicio.total_reservas}</td>
            <td class="py-4 px-4 font-bold text-green-600">S/${parseFloat(servicio.ingresos_generados).toFixed(2)}</td>
            <td class="py-4 px-4"><div class="flex items-center gap-2"><div class="w-16 bg-gray-200 rounded-full h-2"><div class="bg-orange-500 h-2 rounded-full" style="width: ${Math.min((servicio.total_reservas/maxReservas)*100,100)}%"></div></div><span class="text-sm text-gray-600">${Math.round((servicio.total_reservas/maxReservas)*100)}%</span></div></td>
        </tr>`;
    });
}
function renderClientsTable(clientes) {
    const tbody = document.querySelector('#clientsTable tbody');
    if (!tbody) return;
    tbody.innerHTML = '';
    if (!clientes.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="py-8 text-center text-gray-500">No hay datos disponibles</td></tr>`;
        return;
    }
    clientes.forEach((cliente, idx) => {
        let nivel = 'Bronce', color = 'text-yellow-600';
        if (cliente.total_reservas >= 10) { nivel = 'Oro'; color = 'text-yellow-500'; }
        else if (cliente.total_reservas >= 5) { nivel = 'Plata'; color = 'text-gray-400'; }
        tbody.innerHTML += `<tr class="hover:bg-gray-50 transition-colors">
            <td class="py-4 px-4"><div class="flex items-center gap-3"><span class="text-2xl">${['👑','🥇','🥈','🥉'][idx]||'⭐'}</span><span class="font-medium text-gray-900">${cliente.nombre}</span></div></td>
            <td class="py-4 px-4 text-gray-600">${cliente.email}</td>
            <td class="py-4 px-4 text-gray-700">${cliente.total_reservas}</td>
            <td class="py-4 px-4 font-bold text-green-600">S/${parseFloat(cliente.total_gastado).toFixed(2)}</td>
            <td class="py-4 px-4 text-gray-600">${cliente.ultima_visita ? new Date(cliente.ultima_visita).toLocaleDateString() : 'N/A'}</td>
            <td class="py-4 px-4"><span class="px-2 py-1 bg-gray-100 rounded-full text-xs font-medium ${color}">${nivel}</span></td>
        </tr>`;
    });
}
function renderBarbersTable(barberos) {
    const tbody = document.querySelector('#barbersTable tbody');
    if (!tbody) return;
    tbody.innerHTML = '';
    if (!barberos.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="py-8 text-center text-gray-500">No hay datos disponibles</td></tr>`;
        return;
    }
    const maxIngresos = Math.max(...barberos.map(b => parseFloat(b.ingresos_generados)));
    barberos.forEach((barbero, idx) => {
        tbody.innerHTML += `<tr class="hover:bg-gray-50 transition-colors">
            <td class="py-4 px-4"><div class="flex items-center gap-3"><span class="text-2xl">${['🥇','🥈','🥉'][idx]||'👨‍💼'}</span><span class="font-medium text-gray-900">${barbero.nombre}</span></div></td>
            <td class="py-4 px-4 text-gray-700">${barbero.total_reservas}</td>
            <td class="py-4 px-4 font-bold text-green-600">S/${parseFloat(barbero.ingresos_generados).toFixed(2)}</td>
            <td class="py-4 px-4 text-gray-600">S/${parseFloat(barbero.promedio_por_reserva).toFixed(2)}</td>
            <td class="py-4 px-4 text-gray-700">${barbero.clientes_unicos}</td>
            <td class="py-4 px-4"><div class="flex items-center gap-2"><div class="w-16 bg-gray-200 rounded-full h-2"><div class="bg-orange-500 h-2 rounded-full" style="width: ${Math.min((barbero.ingresos_generados/maxIngresos)*100,100)}%"></div></div><span class="text-sm text-gray-600">${Math.round((barbero.ingresos_generados/maxIngresos)*100)}%</span></div></td>
        </tr>`;
    });
}

function exportToCSV(reportType) {
    fetch(`api/reportes.php?tipo=${reportType}&formato=csv&periodo=${currentPeriod}`)
        .then(r => r.blob())
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `reporte_${reportType}_${currentPeriod}_${new Date().toISOString().split('T')[0]}.csv`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
        })
        .catch(() => showErrorMessage('Error al exportar el archivo CSV'));
}
function showLoading() {
    if (document.getElementById('loading')) return;
    const loadingDiv = document.createElement('div');
    loadingDiv.id = 'loading';
    loadingDiv.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    loadingDiv.innerHTML = `
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 animate-spin text-orange-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-gray-700">Cargando datos...</span>
            </div>
        </div>
    `;
    document.body.appendChild(loadingDiv);
}
function hideLoading() {
    document.getElementById('loading')?.remove();
}
function showErrorMessage(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded shadow-lg z-50';
    errorDiv.innerHTML = `
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <strong>Error:</strong> ${message}
        </div>
    `;
    document.body.appendChild(errorDiv);
    setTimeout(() => { errorDiv.remove(); }, 5000);
}
setInterval(() => { loadReportData(currentReport, currentPeriod); }, 300000);
</script>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?> 
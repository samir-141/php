<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../../app/controllers/ReporteController.php';

try {
    $controller = new ReporteController();
    
    $tipo = $_GET['tipo'] ?? 'financial';
    $periodo = $_GET['periodo'] ?? 'mes';
    $formato = $_GET['formato'] ?? 'json';
    
    // Si es formato CSV, cambiar el header
    if ($formato === 'csv') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="reporte_' . $tipo . '_' . $periodo . '_' . date('Y-m-d') . '.csv"');
    }
    
    $data = [];
    
    switch ($tipo) {
        case 'financial':
            $data = [
                'ingresos_por_periodo' => $controller->getReporteFinanciero($periodo)['ingresos_por_periodo'],
                'tipos_pago' => $controller->getReporteFinanciero($periodo)['tipos_pago'],
                'detalle_ingresos' => $controller->getReporteFinanciero($periodo)['detalle_ingresos']
            ];
            break;
            
        case 'services':
            $data = [
                'servicios_populares' => $controller->getReporteServicios()['servicios_populares'],
                'servicios_por_barbero' => $controller->getReporteServicios()['servicios_por_barbero'],
                'horarios_demandados' => $controller->getReporteServicios()['horarios_demandados']
            ];
            break;
            
        case 'clients':
            $data = [
                'clientes_frecuentes' => $controller->getReporteClientes($periodo)['clientes_frecuentes'],
                'clientes_nuevos' => $controller->getReporteClientes($periodo)['clientes_nuevos']
            ];
            break;
            
        case 'barbers':
            $data = [
                'rendimiento_barberos' => $controller->getReporteBarberos()['rendimiento_barberos'],
                'servicios_por_barbero' => $controller->getReporteBarberos()['servicios_por_barbero'],
                'horarios_demandados' => $controller->getReporteBarberos()['horarios_demandados']
            ];
            break;
            
        default:
            $data = $controller->index();
            break;
    }
    
    if ($formato === 'csv') {
        exportToCSV($data, $tipo);
    } else {
        echo json_encode([
            'success' => true,
            'data' => $data,
            'tipo' => $tipo,
            'periodo' => $periodo
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'tipo' => $tipo ?? 'unknown',
        'periodo' => $periodo ?? 'unknown'
    ]);
}

function exportToCSV($data, $tipo) {
    $output = fopen('php://output', 'w');
    
    switch ($tipo) {
        case 'financial':
            fputcsv($output, ['Fecha', 'Ingresos', 'Reservas']);
            if (isset($data['ingresos_por_periodo'])) {
                foreach ($data['ingresos_por_periodo'] as $fila) {
                    fputcsv($output, [$fila['fecha'], $fila['ingresos'], $fila['reservas']]);
                }
            }
            break;
            
        case 'services':
            fputcsv($output, ['Servicio', 'Total Reservas', 'Ingresos Generados']);
            if (isset($data['servicios_populares'])) {
                foreach ($data['servicios_populares'] as $fila) {
                    fputcsv($output, [$fila['nombre'], $fila['total_reservas'], $fila['ingresos_generados']]);
                }
            }
            break;
            
        case 'clients':
            fputcsv($output, ['Cliente', 'Email', 'Total Reservas', 'Total Gastado', 'Última Visita']);
            if (isset($data['clientes_frecuentes'])) {
                foreach ($data['clientes_frecuentes'] as $fila) {
                    fputcsv($output, [
                        $fila['nombre'],
                        $fila['email'],
                        $fila['total_reservas'],
                        $fila['total_gastado'],
                        $fila['ultima_visita'] ?? 'N/A'
                    ]);
                }
            }
            break;
            
        case 'barbers':
            fputcsv($output, ['Barbero', 'Total Reservas', 'Ingresos Generados', 'Promedio por Reserva', 'Clientes Únicos']);
            if (isset($data['rendimiento_barberos'])) {
                foreach ($data['rendimiento_barberos'] as $fila) {
                    fputcsv($output, [
                        $fila['nombre'],
                        $fila['total_reservas'],
                        $fila['ingresos_generados'],
                        $fila['promedio_por_reserva'],
                        $fila['clientes_unicos']
                    ]);
                }
            }
            break;
    }
    
    fclose($output);
}
?> 
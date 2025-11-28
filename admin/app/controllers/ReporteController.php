<?php
require_once __DIR__ . '/../models/Reporte.php';
require_once __DIR__ . '/AuthController.php';

class ReporteController {
    private $reporteModel;
    private $authController;

    public function __construct() {
        $this->reporteModel = new Reporte();
        $this->authController = new AuthController();
        $this->authController->requireAuth();
    }

    public function index() {
        try {
            $mesActual = date('m');
            $añoActual = date('Y');
            
            $data = [
                'admin' => $this->authController->getCurrentAdmin(),
                'estadisticas_generales' => $this->reporteModel->getEstadisticasGenerales(),
                'ingresos_mensuales' => $this->reporteModel->getIngresosMensuales($mesActual, $añoActual),
                'tipos_pago' => $this->reporteModel->getTiposPago(),
                'detalle_ingresos' => $this->reporteModel->getDetalleIngresos(),
                'servicios_populares' => $this->reporteModel->getServiciosMasPopulares(),
                'clientes_frecuentes' => $this->reporteModel->getClientesMasFrecuentes(),
                'rendimiento_barberos' => $this->reporteModel->getRendimientoBarberos(),
                'tendencias_mensuales' => $this->reporteModel->getTendenciasMensuales()
            ];

            return $data;
        } catch (Exception $e) {
            // Log del error
            error_log("Error en ReporteController::index: " . $e->getMessage());
            
            // Retornar datos vacíos en caso de error
            return [
                'admin' => $this->authController->getCurrentAdmin(),
                'estadisticas_generales' => [],
                'ingresos_mensuales' => [],
                'tipos_pago' => [],
                'detalle_ingresos' => [],
                'servicios_populares' => [],
                'clientes_frecuentes' => [],
                'rendimiento_barberos' => [],
                'tendencias_mensuales' => []
            ];
        }
    }

    public function getReporteFinanciero($periodo = 'mes') {
        $data = [
            'ingresos_por_periodo' => $this->reporteModel->getIngresosPorPeriodo($periodo),
            'tipos_pago' => $this->reporteModel->getTiposPago(),
            'detalle_ingresos' => $this->reporteModel->getDetalleIngresos()
        ];

        return $data;
    }

    public function getReporteServicios() {
        $data = [
            'servicios_populares' => $this->reporteModel->getServiciosMasPopulares(),
            'servicios_por_barbero' => $this->reporteModel->getServiciosPorBarbero(),
            'horarios_demandados' => $this->reporteModel->getHorariosMasDemandados()
        ];

        return $data;
    }

    public function getReporteClientes($periodo = 'mes') {
        $data = [
            'clientes_frecuentes' => $this->reporteModel->getClientesMasFrecuentes(),
            'clientes_nuevos' => $this->reporteModel->getClientesNuevosPorPeriodo($periodo)
        ];

        return $data;
    }

    public function getReporteBarberos($fechaInicio = null, $fechaFin = null) {
        $data = [
            'rendimiento_barberos' => $this->reporteModel->getRendimientoBarberos($fechaInicio, $fechaFin),
            'servicios_por_barbero' => $this->reporteModel->getServiciosPorBarbero(),
            'horarios_demandados' => $this->reporteModel->getHorariosMasDemandados()
        ];

        return $data;
    }

    public function getDatosGraficas($tipo = 'financiero', $periodo = 'mes') {
        switch ($tipo) {
            case 'financiero':
                return $this->getDatosGraficasFinancieras($periodo);
            case 'servicios':
                return $this->getDatosGraficasServicios();
            case 'clientes':
                return $this->getDatosGraficasClientes($periodo);
            case 'barberos':
                return $this->getDatosGraficasBarberos();
            default:
                return [];
        }
    }

    private function getDatosGraficasFinancieras($periodo) {
        $ingresosPorPeriodo = $this->reporteModel->getIngresosPorPeriodo($periodo);
        $tiposPago = $this->reporteModel->getTiposPago();
        $tendencias = $this->reporteModel->getTendenciasMensuales();

        $datos = [
            'ingresos' => [
                'labels' => [],
                'data' => []
            ],
            'tipos_pago' => [
                'labels' => [],
                'data' => []
            ],
            'tendencias' => [
                'labels' => [],
                'data' => []
            ]
        ];

        // Datos para gráfica de ingresos por período
        foreach ($ingresosPorPeriodo as $ingreso) {
            $datos['ingresos']['labels'][] = $ingreso['fecha'];
            $datos['ingresos']['data'][] = floatval($ingreso['ingresos']);
        }

        // Datos para gráfica de tipos de pago
        foreach ($tiposPago as $pago) {
            $datos['tipos_pago']['labels'][] = $pago['metodo_pago'] ?: 'No especificado';
            $datos['tipos_pago']['data'][] = intval($pago['total']);
        }

        // Datos para gráfica de tendencias
        foreach ($tendencias as $tendencia) {
            $datos['tendencias']['labels'][] = $tendencia['mes'];
            $datos['tendencias']['data'][] = floatval($tendencia['ingresos']);
        }

        return $datos;
    }

    private function getDatosGraficasServicios() {
        $serviciosPopulares = $this->reporteModel->getServiciosMasPopulares();
        $serviciosPorBarbero = $this->reporteModel->getServiciosPorBarbero();

        $datos = [
            'servicios_populares' => [
                'labels' => [],
                'data' => []
            ],
            'servicios_por_barbero' => [
                'labels' => [],
                'data' => []
            ]
        ];

        // Datos para gráfica de servicios populares
        foreach ($serviciosPopulares as $servicio) {
            $datos['servicios_populares']['labels'][] = $servicio['nombre'];
            $datos['servicios_populares']['data'][] = intval($servicio['total_reservas']);
        }

        // Datos para gráfica de servicios por barbero
        $barberosData = [];
        foreach ($serviciosPorBarbero as $servicio) {
            if (!isset($barberosData[$servicio['barbero']])) {
                $barberosData[$servicio['barbero']] = 0;
            }
            $barberosData[$servicio['barbero']] += intval($servicio['total_servicios']);
        }

        foreach ($barberosData as $barbero => $total) {
            $datos['servicios_por_barbero']['labels'][] = $barbero;
            $datos['servicios_por_barbero']['data'][] = $total;
        }

        return $datos;
    }

    private function getDatosGraficasClientes($periodo) {
        $clientesNuevos = $this->reporteModel->getClientesNuevosPorPeriodo($periodo);

        $datos = [
            'clientes_nuevos' => [
                'labels' => [],
                'data' => []
            ]
        ];

        // Datos para gráfica de clientes nuevos
        foreach ($clientesNuevos as $cliente) {
            $datos['clientes_nuevos']['labels'][] = $cliente['fecha'];
            $datos['clientes_nuevos']['data'][] = intval($cliente['nuevos_clientes']);
        }

        return $datos;
    }

    private function getDatosGraficasBarberos() {
        $rendimientoBarberos = $this->reporteModel->getRendimientoBarberos();

        $datos = [
            'rendimiento_barberos' => [
                'labels' => [],
                'data' => []
            ]
        ];

        // Datos para gráfica de rendimiento de barberos
        foreach ($rendimientoBarberos as $barbero) {
            $datos['rendimiento_barberos']['labels'][] = $barbero['nombre'];
            $datos['rendimiento_barberos']['data'][] = floatval($barbero['ingresos_generados']);
        }

        return $datos;
    }

    public function exportarReporte($tipo, $formato = 'json') {
        $datos = [];
        
        switch ($tipo) {
            case 'financiero':
                $datos = $this->getReporteFinanciero();
                break;
            case 'servicios':
                $datos = $this->getReporteServicios();
                break;
            case 'clientes':
                $datos = $this->getReporteClientes();
                break;
            case 'barberos':
                $datos = $this->getReporteBarberos();
                break;
            case 'general':
                $datos = $this->index();
                break;
        }

        if ($formato === 'json') {
            header('Content-Type: application/json');
            echo json_encode($datos);
        } elseif ($formato === 'csv') {
            $this->exportarCSV($datos, $tipo);
        }

        return $datos;
    }

    private function exportarCSV($datos, $tipo) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="reporte_' . $tipo . '_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Encabezados según el tipo de reporte
        switch ($tipo) {
            case 'financiero':
                fputcsv($output, ['Fecha', 'Ingresos', 'Reservas']);
                foreach ($datos['ingresos_por_periodo'] as $fila) {
                    fputcsv($output, [$fila['fecha'], $fila['ingresos'], $fila['reservas']]);
                }
                break;
            case 'servicios':
                fputcsv($output, ['Servicio', 'Total Reservas', 'Ingresos Generados']);
                foreach ($datos['servicios_populares'] as $fila) {
                    fputcsv($output, [$fila['nombre'], $fila['total_reservas'], $fila['ingresos_generados']]);
                }
                break;
            // Agregar más casos según sea necesario
        }
        
        fclose($output);
    }
}
?> 
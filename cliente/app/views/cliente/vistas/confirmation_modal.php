<!-- Modal de Confirmación de Reserva -->
<div id="confirmationModal" class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden backdrop-blur-sm">
    <div class="min-h-screen px-4 text-center flex items-center justify-center">
        <div
            class="inline-block w-full max-w-md p-0 overflow-hidden text-left align-middle transition-all transform bg-white shadow-2xl rounded-2xl">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4 text-center">
                <div
                    class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-white bg-opacity-20 mb-2">
                    <i class="fas fa-check text-white text-lg"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-1">¡Reserva por confirmar!</h3>
                <p class="text-green-100 text-xs">Revisa los detalles antes de agendar</p>
            </div>

            <div class="px-6 py-4">
                <!-- Información del servicio destacada -->
                <div
                    class="flex items-center justify-between mb-4 p-3 bg-amber-50 rounded-lg border-l-4 border-amber-500">
                    <div class="flex items-center">
                        <i class="fas fa-cut text-amber-600 text-lg mr-3"></i>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm" id="modalServicio"></h4>
                            <p class="text-xs text-gray-600" id="modalBarbero"></p>
                        </div>
                    </div>
                    <p class="text-xl font-bold text-amber-600" id="modalPrecio"></p>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4 text-sm">
                    <div class="flex items-center">
                        <i class="fas fa-calendar text-gray-400 w-4 mr-2"></i>
                        <div>
                            <p class="text-xs text-gray-500">Fecha</p>
                            <p class="font-semibold text-gray-900" id="modalFecha"></p>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <i class="fas fa-clock text-gray-400 w-4 mr-2"></i>
                        <div>
                            <p class="text-xs text-gray-500">Hora</p>
                            <p class="font-semibold text-gray-900" id="modalHora"></p>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <i class="fas fa-user text-gray-400 w-4 mr-2"></i>
                        <div>
                            <p class="text-xs text-gray-500">Cliente</p>
                            <p class="font-semibold text-gray-900 text-xs" id="modalCliente"></p>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <i class="fas fa-phone text-gray-400 w-4 mr-2"></i>
                        <div>
                            <p class="text-xs text-gray-500">Teléfono</p>
                            <p class="font-semibold text-gray-900 text-xs" id="modalTelefono"></p>
                        </div>
                    </div>
                </div>


                <div class="space-y-2 mb-4 text-sm">
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-gray-400 w-4 mr-2"></i>
                        <div class="flex-1">
                            <span class="text-xs text-gray-500">Email: </span>
                            <span class="font-semibold text-gray-900 text-xs" id="modalEmail"></span>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <i class="fas fa-sticky-note text-gray-400 w-4 mr-2 mt-1"></i>
                        <div class="flex-1">
                            <span class="text-xs text-gray-500">Notas: </span>
                            <span class="font-semibold text-gray-900 text-xs" id="modalNotas"></span>
                        </div>
                    </div>
                </div>

                <!-- Código de reserva  -->
                <div class="bg-gray-50 p-3 rounded-lg text-center mb-4">
                    <p class="text-xs text-gray-500 mb-1">Código de reserva</p>
                    <p class="font-mono text-base font-bold text-gray-700" id="modalCodigoReserva"></p>
                </div>

                <!-- Sección de Pago con Yape -->
                <div id="yapeSection"
                    class="mb-4 p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg border border-purple-200">
                    <div class="flex items-center justify-center mb-3">
                        <i class="fab fa-paypal text-purple-600 mr-2" style="color: #722F8C;"></i>
                        <h4 class="font-semibold text-purple-800">Pagar con Yape</h4>
                    </div>

                    <div class="flex items-center justify-center space-x-6">
                        <!-- QR Code -->
                        <div class="text-center">
                            <div id="qrYapeContainer"
                                class="w-28 h-28 bg-white border-2 border-purple-300 rounded-lg flex flex-col items-center justify-center shadow-md">
                                <div id="qrYapeCode" class="w-full h-full"></div>
                            </div>
                            <p class="text-xs text-purple-600 mt-2 font-medium">
                                Escanea el QR
                            </p>
                        </div>

                        <!-- Separador y precio -->
                        <div class="flex flex-col items-center">
                            <div class="text-center mb-2">
                                <p class="text-lg font-bold text-purple-700" id="modalPrecioYape"></p>
                                <p class="text-xs text-purple-600">Monto a pagar</p>
                            </div>

                            <!-- Botón Yape -->
                            <button type="button" onclick="pagarConYape()"
                                class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-lg transition duration-300 flex items-center justify-center text-sm shadow-md">
                                <i class="fab fa-paypal mr-2" style="color: white;"></i>
                                Abrir Yape
                            </button>
                        </div>
                    </div>

                    <p class="text-xs text-center text-purple-600 mt-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Escanea el QR o toca "Abrir Yape" para pagar directamente
                    </p>
                </div>

                <!-- Otros botones de acción -->
                <div class="space-y-2">
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="enviarWhatsApp()"
                            class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-3 rounded-lg transition duration-300 flex items-center justify-center text-sm">
                            <i class="fab fa-whatsapp mr-1"></i>
                            WhatsApp
                        </button>

                        <button type="button" onclick="imprimirReserva()"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-3 rounded-lg transition duration-300 flex items-center justify-center text-sm">
                            <i class="fas fa-print mr-1"></i>
                            Imprimir
                        </button>
                    </div>

                    <button type="button" onclick="confirmarReserva()"
                        class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center">
                        <i class="fas fa-calendar-check mr-2"></i>
                        CONFIRMAR RESERVA
                    </button>

                    <button type="button" onclick="cerrarModal()"
                        class="w-full bg-gray-50 hover:bg-gray-100 text-gray-600 font-medium py-2 px-4 rounded-lg transition duration-300 flex items-center justify-center text-sm">
                        <i class="fas fa-times mr-1"></i>
                        Cerrar
                    </button>
                </div>

                <!-- Próximos pasos  -->
                <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                    <p class="font-semibold text-blue-900 text-sm mb-1">Próximos pasos</p>
                    <ul class="text-xs text-blue-800 space-y-0.5">
                        <li>• La modificación/cancelación de la reserva se debe realizar con 48h de anticipación</li>
                        <li>• Presenta este código al llegar</li>
                        <li>• Llega 5 minutos antes</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Agregar librería de QR Code
    const qrScript = document.createElement('script');
    qrScript.src = 'https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js';
    document.head.appendChild(qrScript);

    // Variables globales para configuración de Yape
    let yapeConfig = null;

    // Cargar configuración de Yape al inicio
    async function cargarConfiguracionYape() {
        try {
            console.log('Intentando cargar configuración de Yape...');
            const response = await fetch('/barbero/cliente/public/api/yape_config.php');
            console.log('Respuesta del servidor:', response.status);

            const data = await response.json();
            console.log('Datos recibidos:', data);

            if (data.success && data.enabled) {
                yapeConfig = data.config;
                console.log('✅ Configuración de Yape cargada correctamente:', yapeConfig);
                mostrarOpcionesYape();
            } else {
                console.warn('❌ Yape no está disponible:', data.message);
                ocultarOpcionesYape();
            }
        } catch (error) {
            console.error('❌ Error cargando configuración de Yape:', error);
            ocultarOpcionesYape();
        }
    }

    // Función para mostrar opciones de Yape cuando está disponible
    function mostrarOpcionesYape() {
        const yapeSection = document.getElementById('yapeSection');
        if (yapeSection) {
            yapeSection.style.display = 'block';
            console.log('✅ Sección de Yape mostrada');
        } else {
            console.error('❌ No se encontró la sección de Yape en el DOM');
        }
    }

    // Función para ocultar opciones de Yape si no está disponible
    function ocultarOpcionesYape() {
        const yapeSection = document.getElementById('yapeSection');
        if (yapeSection) {
            yapeSection.style.display = 'none';
            console.log('❌ Opciones de Yape ocultadas - configuración no disponible');
        } else {
            console.log('❌ No se encontró la sección de Yape para ocultar');
        }
    }

    // Función mejorada para generar QR de Yape
    function generarQRYape(monto, concepto = 'Pago barbería') {
        console.log('Generando QR de Yape para:', { monto, concepto, yapeConfig });

        if (!yapeConfig) {
            console.warn('Configuración de Yape no disponible, usando datos de respaldo');
            // Usar configuración de respaldo para pruebas
            yapeConfig = {
                phone: '987654321',
                business_name: 'Barbería Menspire',
                default_message: 'Pago barbería'
            };
        }

        // Crear mensaje para Yape
        const codigo = document.getElementById('modalCodigoReserva').textContent;
        const mensaje = `${yapeConfig.business_name} - ${concepto} - Código: ${codigo}`;

        // Formato de deep link para abrir Yape directamente
        const urlYapeApp = `yape://payment?phone=${yapeConfig.phone}&amount=${monto}&message=${encodeURIComponent(mensaje)}`;

        // Formato web alternativo para navegadores
        const urlYapeWeb = `https://yape.com.pe/pay?phone=${yapeConfig.phone}&amount=${monto}&message=${encodeURIComponent(mensaje)}`;

        // Usar el formato de app para móviles, web para desktop
        const esMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        const urlParaQR = esMobile ? urlYapeApp : urlYapeWeb;

        // Generar QR cuando la librería esté cargada
        const generarQR = () => {
            const qrContainer = document.getElementById('qrYapeCode');
            if (!qrContainer) return;

            qrContainer.innerHTML = ''; // Limpiar contenido previo

            // Crear canvas para el QR
            const canvas = document.createElement('canvas');
            qrContainer.appendChild(canvas);

            QRCode.toCanvas(canvas, urlParaQR, {
                width: 120,
                height: 120,
                color: {
                    dark: '#722F8C', // Color oficial de Yape
                    light: '#FFFFFF'
                },
                margin: 2,
                errorCorrectionLevel: 'M'
            }, function (error) {
                if (error) {
                    console.error('Error generando QR de Yape:', error);
                    qrContainer.innerHTML = `
                    <div class="flex flex-col items-center justify-center h-full text-purple-600">
                        <i class="fab fa-paypal text-3xl mb-2" style="color: #722F8C;"></i>
                        <span class="text-xs font-semibold">Yape</span>
                        <span class="text-xs">S/${monto}</span>
                    </div>
                `;
                } else {
                    // Agregar logo de Yape en el centro del QR (opcional)
                    const ctx = canvas.getContext('2d');
                    const logoSize = 20;
                    const centerX = canvas.width / 2 - logoSize / 2;
                    const centerY = canvas.height / 2 - logoSize / 2;

                    // Crear un pequeño cuadrado blanco para el logo
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(centerX - 2, centerY - 2, logoSize + 4, logoSize + 4);

                    // Agregar texto "Y" de Yape
                    ctx.fillStyle = '#722F8C';
                    ctx.font = 'bold 16px Arial';
                    ctx.textAlign = 'center';
                    ctx.fillText('Y', canvas.width / 2, canvas.height / 2 + 6);
                }
            });
        };

        // Si la librería ya está cargada, generar inmediatamente
        if (typeof QRCode !== 'undefined') {
            generarQR();
        } else {
            // Si no, esperar a que se cargue
            qrScript.onload = generarQR;
        }
    }

    // Función para mostrar el modal de confirmación
    function mostrarModalConfirmacion(datos) {
        // Actualizar el contenido del modal
        document.getElementById('modalCodigoReserva').textContent = datos.codigo_reserva;
        document.getElementById('modalServicio').textContent = datos.servicio_nombre;
        document.getElementById('modalFecha').textContent = formatearFecha(datos.fecha);
        document.getElementById('modalHora').textContent = formatearHora(datos.hora_inicio);
        document.getElementById('modalBarbero').textContent = datos.barbero_nombre;
        document.getElementById('modalPrecio').textContent = `S/${parseFloat(datos.precio).toFixed(2)}`;
        document.getElementById('modalCliente').textContent = datos.cliente_nombre;
        document.getElementById('modalTelefono').textContent = datos.cliente_telefono;
        document.getElementById('modalEmail').textContent = datos.cliente_email;
        document.getElementById('modalNotas').textContent = datos.notas || '-';

        // Actualizar precio para Yape
        document.getElementById('modalPrecioYape').textContent = `S/${parseFloat(datos.precio).toFixed(2)}`;

        // Generar QR de Yape
        const montoSinSimbolo = parseFloat(datos.precio).toFixed(2);
        generarQRYape(montoSinSimbolo, `Barbería - ${datos.servicio_nombre}`);

        // Mostrar el modal
        document.getElementById('confirmationModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    // Función para cerrar el modal
    function cerrarModal() {
        document.getElementById('confirmationModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Función para abrir Yape directamente
    function pagarConYape() {
        if (!yapeConfig) {
            console.error('Configuración de Yape no disponible');
            Swal.fire({
                title: 'Error',
                text: 'La configuración de Yape no está disponible',
                icon: 'error',
                confirmButtonColor: '#d97706'
            });
            return;
        }

        // Obtener datos del modal
        const codigo = document.getElementById('modalCodigoReserva').textContent;
        const servicio = document.getElementById('modalServicio').textContent;
        const precio = document.getElementById('modalPrecio').textContent.replace('S/', '');

        // Crear mensaje para Yape
        const mensaje = `${yapeConfig.business_name} - ${servicio} - Código: ${codigo}`;

        // Crear deep link para Yape
        const urlYapeApp = `yape://payment?phone=${yapeConfig.phone}&amount=${precio}&message=${encodeURIComponent(mensaje)}`;

        // Detectar si es móvil para usar deep link o mostrar instrucciones
        const esMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);

        if (esMobile) {
            // Intentar abrir la app de Yape directamente
            window.location.href = urlYapeApp;

            // Mostrar mensaje de confirmación después de un momento
            setTimeout(() => {
                Swal.fire({
                    title: 'Yape abierto',
                    text: `Se ha abierto Yape para pagar S/${precio}. Completa el pago y regresa aquí.`,
                    icon: 'info',
                    confirmButtonColor: '#722F8C',
                    confirmButtonText: 'Entendido'
                });
            }, 1000);
        } else {
            // En desktop, mostrar instrucciones
            Swal.fire({
                title: 'Pagar con Yape',
                html: `
                <p class="mb-3">Para pagar desde tu computadora:</p>
                <ol class="text-left text-sm space-y-2">
                    <li>1. Abre Yape en tu celular</li>
                    <li>2. Escanea el código QR mostrado arriba</li>
                    <li>3. Confirma el pago de <strong>S/${precio}</strong></li>
                    <li>4. El concepto será: <em>${mensaje}</em></li>
                </ol>
            `,
                icon: 'info',
                confirmButtonColor: '#722F8C',
                confirmButtonText: 'Entendido'
            });
        }
    }

    // Función para enviar detalles por WhatsApp
    function enviarWhatsApp() {
        const codigo = document.getElementById('modalCodigoReserva').textContent;
        const servicio = document.getElementById('modalServicio').textContent;
        const fecha = document.getElementById('modalFecha').textContent;
        const hora = document.getElementById('modalHora').textContent;
        const barbero = document.getElementById('modalBarbero').textContent;
        const precio = document.getElementById('modalPrecio').textContent;

        const mensaje = ` *RESERVA BARBERÍA MENSPIRE GARSTON* \n\n` +
            `*Código:* ${codigo}\n` +
            `*Servicio:* ${servicio}\n` +
            `*Fecha:* ${fecha}\n` +
            `*Hora:* ${hora}\n` +
            `*Barbero:* ${barbero}\n` +
            `*Precio:* ${precio}\n\n` +
            `¡Nos vemos pronto! `;

        const url = `https://wa.me/?text=${encodeURIComponent(mensaje)}`;
        window.open(url, '_blank');
    }

    // Función para confirmar la reserva
    function confirmarReserva() {
        // Obtener el código de reserva del modal
        const codigoReserva = document.getElementById('modalCodigoReserva').textContent;

        // Si es un código temporal, intentar crear la reserva nuevamente
        if (codigoReserva.startsWith('TEMP-')) {
            // Reenviar los datos del formulario
            const form = document.getElementById('bookingForm');
            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: formData
            })
                .then(async response => {
                    let data;
                    try {
                        data = await response.json();
                    } catch (e) {
                        throw new Error('Respuesta inválida del servidor');
                    }
                    if (!response.ok) {
                        throw new Error(data.error || data.message || `HTTP error! status: ${response.status}`);
                    }
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        // Actualizar el código en el modal con el real
                        document.getElementById('modalCodigoReserva').textContent = data.codigo_reserva;

                        Swal.fire({
                            title: '¡Reserva Confirmada!',
                            text: 'Tu reserva ha sido confirmada exitosamente. Te hemos enviado un correo con los detalles.',
                            icon: 'success',
                            confirmButtonColor: '#d97706',
                            confirmButtonText: 'Entendido'
                        }).then(() => {
                            cerrarModal();
                            // Opcional: recargar la página o redirigir
                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.error || 'No se pudo confirmar la reserva',
                            icon: 'error',
                            confirmButtonColor: '#d97706'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error al confirmar reserva:', error);
                    Swal.fire({
                        title: 'Error',
                        text: error.message || 'No se pudo confirmar la reserva. Intenta nuevamente.',
                        icon: 'error',
                        confirmButtonColor: '#d97706'
                    });
                });
        } else {
            // La reserva ya existe, solo mostrar confirmación
            Swal.fire({
                title: '¡Reserva Confirmada!',
                text: 'Tu reserva ha sido confirmada exitosamente. Te hemos enviado un correo con los detalles.',
                icon: 'success',
                confirmButtonColor: '#d97706',
                confirmButtonText: 'Entendido'
            }).then(() => {
                cerrarModal();
                // Opcional: recargar la página o redirigir
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            });
        }
    }

    // Función para imprimir la reserva
    function imprimirReserva() {
        const codigo = document.getElementById('modalCodigoReserva').textContent;
        const servicio = document.getElementById('modalServicio').textContent;
        const fecha = document.getElementById('modalFecha').textContent;
        const hora = document.getElementById('modalHora').textContent;
        const barbero = document.getElementById('modalBarbero').textContent;
        const precio = document.getElementById('modalPrecio').textContent;
        const cliente = document.getElementById('modalCliente').textContent;
        const telefono = document.getElementById('modalTelefono').textContent;
        const email = document.getElementById('modalEmail').textContent;

        const printContent = `
        <div style="font-family: Arial, sans-serif; max-width: 400px; margin: 0 auto; padding: 20px;">
            <div style="text-align: center; margin-bottom: 20px;">
                <h1 style="color: #d97706; margin: 0;">BARBERÍA MENSPIRE</h1>
                <h2 style="margin: 10px 0;">Comprobante de Reserva</h2>
            </div>
            
            <div style="border: 2px solid #d97706; padding: 15px; margin-bottom: 20px;">
                <p style="text-align: center; font-size: 18px; font-weight: bold; margin: 0;">
                    Código: ${codigo}
                </p>
            </div>
            
            <div style="margin-bottom: 20px;">
                <p><strong>Servicio:</strong> ${servicio}</p>
                <p><strong>Fecha:</strong> ${fecha}</p>
                <p><strong>Hora:</strong> ${hora}</p>
                <p><strong>Barbero:</strong> ${barbero}</p>
                <p><strong>Precio:</strong> ${precio}</p>
            </div>
            
            <div style="margin-bottom: 20px;">
                <h3>Datos del Cliente:</h3>
                <p><strong>Nombre:</strong> ${cliente}</p>
                <p><strong>Teléfono:</strong> ${telefono}</p>
                <p><strong>Email:</strong> ${email}</p>
            </div>
            
            <div style="border-top: 1px solid #ccc; padding-top: 15px; font-size: 12px; color: #666;">
                <p>• Presenta este código al llegar a la barbería</p>
                <p>• Llega 5 minutos antes de tu cita</p>
                <p>• Para cancelar o reprogramar, contáctanos con 24h de anticipación</p>
            </div>
        </div>
    `;

        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
        <html>
            <head>
                <title>Reserva ${codigo}</title>
                <style>
                    body { margin: 0; padding: 20px; }
                    @media print {
                        body { margin: 0; }
                    }
                </style>
            </head>
            <body>
                ${printContent}
            </body>
        </html>
    `);
        printWindow.document.close();
        printWindow.print();
    }

    // Función para formatear fecha
    function formatearFecha(fecha) {
        const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        return new Date(fecha).toLocaleDateString('es-ES', opciones);
    }

    // Función para formatear hora
    function formatearHora(hora) {
        const [h, m] = hora.split(':');
        const hora12 = parseInt(h) % 12 || 12;
        const ampm = parseInt(h) >= 12 ? 'PM' : 'AM';
        return `${hora12}:${m} ${ampm}`;
    }

    // Manejar el envío del formulario
    document.addEventListener('DOMContentLoaded', function () {
        // Mostrar sección de Yape por defecto (se ocultará si hay problemas)
        mostrarOpcionesYape();

        // Cargar configuración de Yape al cargar la página
        cargarConfiguracionYape();

        // Actualizar el campo precio al cargar la página y al cambiar el servicio
        const serviceSelect = document.getElementById('service');
        const priceInput = document.getElementById('selectedServicePrice');
        if (serviceSelect && priceInput) {
            function updatePrice() {
                const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
                priceInput.value = selectedOption ? selectedOption.getAttribute('data-precio') : '';
            }
            updatePrice();
            serviceSelect.addEventListener('change', updatePrice);
        }
    });

    document.getElementById('bookingForm').addEventListener('submit', function (e) {
        e.preventDefault();
        // Forzar selección de servicio si no hay ninguno seleccionado
        const serviceSelect = document.getElementById('service');
        if (serviceSelect && !serviceSelect.value) {
            for (let i = 0; i < serviceSelect.options.length; i++) {
                if (serviceSelect.options[i].value) {
                    serviceSelect.selectedIndex = i;
                    break;
                }
            }
        }
        // Ahora crear el FormData (después de forzar el valor en el DOM)
        const formData = new FormData(this);
        // Forzar el valor de service_id en el FormData
        if (serviceSelect && serviceSelect.value) {
            formData.set('service_id', serviceSelect.value);
        }
        // Forzar el valor de precio en el FormData
        const priceInput = document.getElementById('selectedServicePrice');
        if (priceInput && priceInput.value) {
            formData.set('precio', priceInput.value);
        }
        // Validar que se haya seleccionado un horario
        if (!formData.get('hora_inicio')) {
            Swal.fire({
                title: 'Error',
                text: 'Por favor selecciona un horario disponible',
                icon: 'error',
                confirmButtonColor: '#d97706'
            });
            return;
        }
        // Validar que se haya seleccionado un servicio
        if (!formData.get('service_id')) {
            Swal.fire({
                title: 'Error',
                text: 'Por favor selecciona un tipo de servicio',
                icon: 'error',
                confirmButtonColor: '#d97706'
            });
            return;
        }
        // Validar que el precio esté presente
        if (!formData.get('precio')) {
            Swal.fire({
                title: 'Error',
                text: 'No se pudo obtener el precio del servicio. Selecciona un servicio válido.',
                icon: 'error',
                confirmButtonColor: '#d97706'
            });
            return;
        }

        // Validar campos requeridos
        const camposRequeridos = ['name', 'email', 'phone', 'service_id', 'fecha'];
        for (let campo of camposRequeridos) {
            if (!formData.get(campo)) {
                Swal.fire({
                    title: 'Error',
                    text: `El campo ${campo} es requerido`,
                    icon: 'error',
                    confirmButtonColor: '#d97706'
                });
                return;
            }
        }

        // Mostrar loading
        Swal.fire({
            title: 'Procesando...',
            text: 'Creando tu reserva',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch(this.action, {
            method: 'POST',
            body: formData
        })
            .then(async response => {
                console.log('Server response:', response); // Log the server response
                let data;
                try {
                    data = await response.json();
                } catch (e) {
                    throw new Error('Respuesta inválida del servidor');
                }
                if (!response.ok) {
                    throw new Error(data.error || data.message || `HTTP error! status: ${response.status}`);
                }
                return data;
            })
            .then(data => {
                Swal.close();
                if (data.success) {
                    // Obtener los datos del formulario para el modal
                    const servicioSelect = document.getElementById('service');
                    const servicioOption = servicioSelect.options[servicioSelect.selectedIndex];
                    const barberoSelect = document.getElementById('barber');
                    const barberoOption = barberoSelect.options[barberoSelect.selectedIndex];

                    const datosReserva = {
                        codigo_reserva: data.codigo_reserva,
                        servicio_nombre: servicioOption.text.split('(')[0].trim(),
                        fecha: formData.get('fecha'),
                        hora_inicio: formData.get('hora_inicio'),
                        barbero_nombre: barberoOption.value ? barberoOption.text : 'Cualquier barbero',
                        precio: formData.get('precio'),
                        cliente_nombre: formData.get('name'),
                        cliente_telefono: formData.get('phone'),
                        cliente_email: formData.get('email'),
                        notas: formData.get('notas') || '-'
                    };

                    mostrarModalConfirmacion(datosReserva);
                    this.reset();
                    // Limpiar horarios seleccionados
                    document.getElementById('timeSlotsGrid').innerHTML = '';
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.error || data.message || 'Hubo un error al procesar tu reserva',
                        icon: 'error',
                        confirmButtonColor: '#d97706'
                    });
                }
            })
            .catch(error => {
                Swal.close();
                console.error('Error:', error);
                // Obtener los datos del formulario incluso cuando hay error
                const servicioSelect = document.getElementById('service');
                const servicioOption = servicioSelect.options[servicioSelect.selectedIndex];
                const barberoSelect = document.getElementById('barber');
                const barberoOption = barberoSelect.options[barberoSelect.selectedIndex];

                const datosReserva = {
                    codigo_reserva: 'TEMP-' + Math.random().toString(36).substr(2, 9).toUpperCase(),
                    servicio_nombre: servicioOption.text.split('(')[0].trim(),
                    fecha: formData.get('fecha'),
                    hora_inicio: formData.get('hora_inicio'),
                    barbero_nombre: barberoOption.value ? barberoOption.text : 'Cualquier barbero',
                    precio: formData.get('precio'),
                    cliente_nombre: formData.get('name'),
                    cliente_telefono: formData.get('phone'),
                    cliente_email: formData.get('email'),
                    notas: formData.get('notas') || 'Sin notas'
                };

                mostrarModalConfirmacion(datosReserva);
            });
    });

    // Función mejorada para pagar con Yape (desde botón)
    function pagarConYape() {
        if (!yapeConfig) {
            Swal.fire({
                title: 'Error',
                text: 'Yape no está disponible en este momento',
                icon: 'error',
                confirmButtonColor: '#f59e0b'
            });
            return;
        }

        const codigo = document.getElementById('modalCodigoReserva').textContent;
        const servicio = document.getElementById('modalServicio').textContent;
        const precio = document.getElementById('modalPrecio').textContent;
        const precioNumerico = precio.replace('S/', '');

        const mensaje = `${yapeConfig.business_name} - ${servicio} - Código: ${codigo}`;

        // Detectar si es móvil
        const esMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);

        if (esMobile) {
            // En móvil: intentar abrir la app de Yape directamente
            const urlYapeApp = `yape://payment?phone=${yapeConfig.phone}&amount=${precioNumerico}&message=${encodeURIComponent(mensaje)}`;

            // Crear un enlace temporal para abrir la app
            const link = document.createElement('a');
            link.href = urlYapeApp;
            link.style.display = 'none';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            // Mostrar mensaje de confirmación
            setTimeout(() => {
                Swal.fire({
                    title: 'Abriendo Yape...',
                    html: `
                    <div class="text-center">
                        <i class="fab fa-paypal text-5xl mb-4" style="color: #722F8C;"></i>
                        <p>Se está abriendo la aplicación Yape</p>
                        <p class="text-sm text-gray-600 mt-2">
                            <strong>Destino:</strong> ${yapeConfig.business_name}<br>
                            <strong>Monto:</strong> ${precio}<br>
                            <strong>Concepto:</strong> ${servicio}
                        </p>
                        <div class="mt-3 p-3 bg-purple-50 rounded-lg">
                            <p class="text-xs text-purple-800">
                                💡 Si no se abre automáticamente, busca "Yape" en tu teléfono
                            </p>
                        </div>
                    </div>
                `,
                    icon: 'info',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#722F8C',
                    timer: 8000,
                    timerProgressBar: true
                });
            }, 100);

        } else {
            // En desktop: mostrar instrucciones para escanear QR
            Swal.fire({
                title: 'Pagar con Yape',
                html: `
                <div class="text-center">
                    <i class="fas fa-mobile-alt text-4xl mb-4 text-purple-600"></i>
                    <p class="mb-4">Escanea el código QR mostrado arriba con tu teléfono para pagar con Yape</p>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-700">
                            <strong>Destino:</strong> ${yapeConfig.business_name}<br>
                            <strong>Monto:</strong> ${precio}<br>
                            <strong>Concepto:</strong> ${servicio}<br>
                            <strong>Código:</strong> ${codigo}
                        </p>
                    </div>
                    <div class="mt-3 text-xs text-gray-600">
                        📱 Abre Yape → Escanear QR → Apunta a la pantalla
                    </div>
                </div>
            `,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#722F8C',
                width: '400px'
            });
        }
    }
</script>
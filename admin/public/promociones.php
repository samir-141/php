<?php
require_once __DIR__ . '/../app/controllers/PromocionController.php';

$controller = new PromocionController();
$data = $controller->index();

$admin = $data['admin'] ?? null;
$promociones = $data['promociones'];
$servicios = $data['servicios'];

$pageTitle = 'Gestión de Promociones';
$reservasCount = 0;

include __DIR__ . '/../app/views/layout/header.php';
?>

<!-- Promotions Management -->
<div class="bg-white rounded-xl shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 class="text-xl font-bold">Gestión de Promociones</h2>
        <button id="addPromotionBtn"
            class="bg-secondary hover:bg-amber-700 text-white font-medium py-2 px-4 rounded-lg text-sm">
            <i class="fas fa-plus mr-1"></i> Nueva Promoción
        </button>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($promociones)): ?>
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-tag text-4xl text-gray-400 mb-4 block"></i>
                    <p class="text-gray-500">No hay promociones registradas</p>
                </div>
            <?php else: ?>
                <?php foreach ($promociones as $promocion): ?>
                    <div class="promo-card bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                        <div class="relative h-48">
                            <img src="<?php echo htmlspecialchars($promocion['imagen_url'] ?: 'public/assets/img/promo-default.jpg'); ?>"
                                alt="<?php echo htmlspecialchars($promocion['titulo']); ?>" class="w-full h-full object-cover">
                            <div
                                class="absolute top-4 right-4 bg-secondary text-white px-3 py-1 rounded-full text-sm font-bold">
                                -<?php echo $promocion['descuento_porcentaje']; ?>%
                            </div>
                            <?php if (!$promocion['activa']): ?>
                                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                    <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                        Inactiva
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($promocion['titulo']); ?></h3>
                            <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($promocion['descripcion']); ?></p>

                            <div class="flex justify-between items-center mb-4">
                                <span
                                    class="text-2xl font-bold text-primary">$<?php echo number_format($promocion['precio'], 2); ?></span>
                                <span
                                    class="text-gray-400 line-through">$<?php echo number_format($promocion['precio'] / (1 - $promocion['descuento_porcentaje'] / 100), 2); ?></span>
                            </div>

                            <div class="text-sm text-gray-500 mb-4">
                                <p><strong>Válida desde:</strong>
                                    <?php echo date('d/m/Y', strtotime($promocion['fecha_inicio'])); ?></p>
                                <p><strong>Válida hasta:</strong>
                                    <?php echo date('d/m/Y', strtotime($promocion['fecha_fin'])); ?></p>
                            </div>

                            <div class="flex justify-between">
                                <button onclick="editPromocion(<?php echo $promocion['id']; ?>)"
                                    class="text-blue-500 hover:text-blue-700 edit-promo">
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                                <button onclick="deletePromocion(<?php echo $promocion['id']; ?>)"
                                    class="text-red-500 hover:text-red-700 delete-promo">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Promotion Modal -->
<div id="promotionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 id="promotionModalTitle" class="text-xl font-bold">Nueva Promoción</h3>
                <button id="closePromotionModal" class="text-gray-500 hover:text-gray-700" title="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="promotionForm">
                <input type="hidden" id="promotionId" name="id">
                <div class="space-y-4">
                    <div>
                        <label for="promotionTitle" class="block text-gray-700 mb-2">Título*</label>
                        <input type="text" id="promotionTitle" name="titulo"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                            placeholder="Ej: Pack Premium, max 45 letras" maxlength="45" required>
                    </div>

                    <div>
                        <label for="promotionDescription" class="block text-gray-700 mb-2">Descripción*</label>
                        <textarea id="promotionDescription" name="descripcion"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                            rows="3" placeholder="Describe la promoción, max 400 letras" maxlength="400"
                            required></textarea>
                    </div>

                    <div>
                        <label for="promotionImage" class="block text-gray-700 mb-2">Imagen</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                            <i class="fas fa-image text-3xl text-gray-400 mb-2"></i>
                            <p class="text-gray-500">Arrastra una imagen o haz clic para seleccionar</p>
                            <input type="file" id="promotionImage" name="imagen" class="hidden" accept="image/*">
                            <button type="button" id="uploadImageBtn"
                                class="mt-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm">
                                Seleccionar Imagen
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="promotionPrice" class="block text-gray-700 mb-2">Precio Promoción ($)*</label>
                            <input type="number" id="promotionPrice" name="precio" step="0.01"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                                placeholder="0.00" required>
                        </div>
                        <div>
                            <label for="promotionDiscount" class="block text-gray-700 mb-2">Descuentos (%)*</label>
                            <input type="number" id="promotionDiscount" name="descuento"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                                min="0" max="100" step="1" required placeholder="Ingresa un valor entre 0 y 100">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="promotionStart" class="block text-gray-700 mb-2">Fecha Inicio*</label>
                            <input type="date" id="promotionStart" name="fecha_inicio"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                                required>
                        </div>
                        <div>
                            <label for="promotionEnd" class="block text-gray-700 mb-2">Fecha Fin*</label>
                            <input type="date" id="promotionEnd" name="fecha_fin"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                                required>
                        </div>
                    </div>

                    <div>
                        <label for="promotionServices" class="block text-gray-700 mb-2">Servicios Incluidos</label>
                        <select id="promotionServices" name="servicios[]"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                            multiple>
                            <?php foreach ($servicios as $servicio): ?>
                                <option value="<?php echo $servicio['id']; ?>">
                                    <?php echo htmlspecialchars($servicio['nombre']); ?> -
                                    $<?php echo number_format($servicio['precio'], 2); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" id="cancelPromotionBtn"
                            class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-100">Cancelar</button>
                        <button type="submit"
                            class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-amber-700">Guardar
                            Promoción</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // limitations for user
    const discountInput = document.getElementById('promotionDiscount');

    discountInput.addEventListener('input', function () {
        let value = parseInt(this.value);
        if (isNaN(value)) return;

        if (value > 100) this.value = 100;
        if (value < 0) this.value = 0;
    });


    // Promotion Modal Functions
    document.getElementById('addPromotionBtn').addEventListener('click', function () {
        document.getElementById('promotionModalTitle').textContent = 'Nueva Promoción';
        document.getElementById('promotionForm').reset();
        document.getElementById('promotionId').value = '';
        // Limpiar selección de servicios
        const serviciosSelect = document.getElementById('promotionServices');
        Array.from(serviciosSelect.options).forEach(opt => opt.selected = false);
        document.getElementById('promotionModal').classList.remove('hidden');
    });

    document.getElementById('closePromotionModal').addEventListener('click', function () {
        document.getElementById('promotionModal').classList.add('hidden');
    });

    document.getElementById('cancelPromotionBtn').addEventListener('click', function () {
        document.getElementById('promotionModal').classList.add('hidden');
    });

    // Edit Promotion
    function editPromocion(id) {
        fetch(`api/promociones.php?action=get&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const promocion = data.promocion;
                    document.getElementById('promotionModalTitle').textContent = 'Editar Promoción';
                    document.getElementById('promotionId').value = promocion.id;
                    document.getElementById('promotionTitle').value = promocion.titulo;
                    document.getElementById('promotionDescription').value = promocion.descripcion;
                    document.getElementById('promotionPrice').value = promocion.precio;
                    document.getElementById('promotionDiscount').value = promocion.descuento_porcentaje;
                    document.getElementById('promotionStart').value = promocion.fecha_inicio;
                    document.getElementById('promotionEnd').value = promocion.fecha_fin;
                    // Seleccionar servicios incluidos
                    const serviciosSelect = document.getElementById('promotionServices');
                    Array.from(serviciosSelect.options).forEach(opt => {
                        opt.selected = (promocion.servicios_incluidos || []).map(String).includes(opt.value);
                    });
                    document.getElementById('promotionModal').classList.remove('hidden');
                } else {
                    showError(data.message || 'Error al cargar la promoción');
                }
            })
            .catch(error => {
                showError('Error de conexión');
            });
    }

    // Delete Promotion
    function deletePromocion(id) {
        confirmAction('¿Estás seguro de eliminar esta promoción?', function () {
            fetch('api/promociones.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'delete',
                    id: id
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccess('Promoción eliminada correctamente');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        // showError(data.message || 'Error al eliminar la promoción');
                    }
                })
                .catch(error => {
                    // console.error('Error:', error);
                    // showError('Error de conexión');
                });
        });
    }

    // Form Submit
    document.getElementById('promotionForm').addEventListener('submit', function (e) {
        e.preventDefault();

        confirmAction('¿Deseas guardar esta promoción?', () => {
            const formData = new FormData(this);
            const promotionId = document.getElementById('promotionId').value;
            const action = promotionId ? 'update' : 'create';

            if (promotionId) {
                formData.append('id', promotionId);
            }
            formData.append('action', action);

            // Asegurarse de enviar todos los servicios seleccionados
            const serviciosSelect = document.getElementById('promotionServices');
            const selected = Array.from(serviciosSelect.selectedOptions).map(opt => opt.value);
            formData.delete('servicios[]');
            selected.forEach(val => formData.append('servicios[]', val));

            fetch('api/promociones.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccess(data.message);
                        document.getElementById('promotionModal').classList.add('hidden');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showError(data.message || 'Error al guardar la promoción');
                    }
                })
                .catch(error => {
                    showError('Error de conexión');
                });
        });
    });

    // Image upload functionality
    document.getElementById('uploadImageBtn').addEventListener('click', function () {
        document.getElementById('promotionImage').click();
    });

    document.getElementById('promotionImage').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                // Aquí podrías mostrar una vista previa de la imagen
                console.log('Imagen seleccionada:', file.name);
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?>
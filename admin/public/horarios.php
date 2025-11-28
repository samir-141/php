<?php
require_once __DIR__ . '/../app/views/layout/header.php';
?>

<div class="bg-white rounded-xl shadow overflow-hidden mb-8 max-w-2xl mx-auto mt-8">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h2 class="text-xl font-bold">Horario Comercial</h2>
    </div>
    <form id="horarioForm" class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
            <div>
                <label for="horaApertura" class="block text-gray-700 mb-2">Horario de Apertura</label>
                <input type="time" id="horaApertura" name="hora_inicio" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary" value="09:00" required>
            </div>
            <div>
                <label for="horaCierre" class="block text-gray-700 mb-2">Horario de Cierre</label>
                <input type="time" id="horaCierre" name="hora_fin" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary" value="18:00" required>
            </div>
        </div>
        <div class="flex justify-end space-x-3 pt-6">
            <button type="button" onclick="window.location.href='dashboard.php'" class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-100">Cancelar</button>
            <button type="submit" class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-amber-700">Guardar Horario</button>
        </div>
    </form>
</div>

<script>
document.getElementById('horarioForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const hora_inicio = document.getElementById('horaApertura').value;
    const hora_fin = document.getElementById('horaCierre').value;
    
    fetch('api/horarios.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `hora_inicio=${hora_inicio}&hora_fin=${hora_fin}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // alert('Horario actualizado correctamente');
            location.reload();
        } else {
            // alert(data.message);
        }
    })
    .catch(err => {
        // alert('Error de conexión');
    });
});
</script>

<?php require_once __DIR__ . '/../app/views/layout/footer.php'; ?> 

<section id="servicios" class="py-12 bg-gradient-to-br from-gray-50 via-white to-gray-50">
    <div class="container mx-auto px-4">
        <!-- Header Compacto -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-r from-amber-500 to-amber-600 rounded-full mb-4 shadow-lg">
                <i class="fas fa-cut text-white text-lg"></i>
            </div>
            <h2 class="text-2xl md:text-3xl font-serif font-bold mb-2 text-gray-800">NUESTROS SERVICIOS</h2>
            <p class="text-gray-600 max-w-xl mx-auto text-sm">
                Descubre nuestra gama completa de servicios profesionales
            </p>
            <div class="w-16 h-0.5 bg-gradient-to-r from-amber-500 to-amber-600 mx-auto mt-3 rounded-full"></div>
        </div>

        <!-- Cards  -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($servicios as $index => $servicio): ?>
            <div class="group relative bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100 overflow-hidden">
                
               
                <?php if ($servicio['destacado']): ?>
                <div class="absolute top-3 right-3 z-10">
                    <span class="bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow-md">
                        <i class="fas fa-star mr-1"></i>Destacado
                    </span>
                </div>
                <?php endif; ?>

          
                <div class="relative h-16 bg-gradient-to-br from-amber-400 via-amber-500 to-amber-600 overflow-hidden">
                    <div class="absolute inset-0 bg-black bg-opacity-10"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-scissors text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="absolute top-0 right-0 w-12 h-12 bg-white bg-opacity-10 rounded-full -translate-y-6 translate-x-6"></div>
                </div>

                <div class="p-4">
                 
                    <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-amber-600 transition-colors duration-300">
                        <?= htmlspecialchars($servicio['nombre']) ?>
                    </h3>
                    
                  
                    <p class="text-gray-600 text-xs mb-3 leading-relaxed line-clamp-2">
                        <?= htmlspecialchars($servicio['descripcion']) ?>
                    </p>
                    
                   
                    <div class="flex items-center justify-between mb-3 text-xs">
                        <div class="flex items-center text-gray-500">
                            <i class="fas fa-clock mr-1 text-amber-500"></i>
                            <span><?= $servicio['duracion'] ?>min</span>
                        </div>
        
                    </div>
                    
                 
                    <div class="mb-4">
                        <div class="flex items-baseline justify-center">
                            <span class="text-2xl font-bold text-gray-800">S/<?= number_format($servicio['precio'], 0) ?></span>
                            <span class="text-gray-500 text-xs ml-1">.<?= str_pad(($servicio['precio'] - floor($servicio['precio'])) * 100, 2, '0') ?></span>
                        </div>
                    </div>
                    
               
                    <!-- Botón Reservar para todas las pantallas -->
                    <button onclick="seleccionarServicio(<?= $servicio['id'] ?>)"
                        class="w-full bg-gradient-to-r from-gray-800 to-gray-900 hover:from-amber-500 hover:to-amber-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg text-sm">
                        <i class="fas fa-calendar-check mr-1"></i>
                        Reservar
                    </button>
                </div>

                <!-- Efecto de Brillo -->
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent opacity-0 group-hover:opacity-10 transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-all duration-700"></div>
            </div>
            <?php endforeach; ?>
        </div>


        <!-- Solo visible en móviles -->
        <div class="mt-12 text-center lg:hidden">
            <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-xl p-6 shadow-xl">
                <h3 class="text-xl font-bold text-white mb-2">¿Necesitas algo especial?</h3>
                <p class="text-amber-100 mb-4 text-sm">Servicios personalizados disponibles</p>
                <button onclick="document.getElementById('reservas').scrollIntoView({ behavior: 'smooth' })"
                    class="bg-white text-amber-600 font-bold py-2.5 px-6 rounded-full hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 text-sm">
                    <i class="fas fa-phone mr-2"></i>
                    Consultar
                </button>
            </div>
        </div>
    </div>
</section>

<style>
/* Animaciones */
@keyframes float-compact {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
}

.group:hover {
    animation: float-compact 2s ease-in-out infinite;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Efecto de gradiente  */
.price-gradient-compact {
    background: linear-gradient(45deg, #f59e0b, #d97706);
    background-size: 200% 200%;
    animation: gradient-compact 2s ease infinite;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

@keyframes gradient-compact {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style> 
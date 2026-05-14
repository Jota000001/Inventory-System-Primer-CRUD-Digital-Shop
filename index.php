<?php
// index.php
session_start();
require_once 'config/db.php';

// Mostrar mensajes de sesión y limpiarlos
$mensaje = $_SESSION['mensaje'] ?? '';
$tipo_mensaje = $_SESSION['tipo_mensaje'] ?? 'success';
unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);

// Incluir template header
include 'template/header.php';
?>

<!-- Mensaje flotante -->
<?php if ($mensaje): ?>
    <div class="mensaje-flotante">
        <div class="<?php echo $tipo_mensaje == 'success' ? 'bg-green-500' : 'bg-red-500'; ?> text-white px-6 py-3 rounded-lg shadow-lg">
            <?php echo $mensaje; ?>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const msg = document.querySelector('.mensaje-flotante');
            if (msg) msg.style.opacity = '0';
            setTimeout(() => { if(msg) msg.style.display = 'none'; }, 300);
        }, 3000);
    </script>
<?php endif; ?>

<!-- Encabezado -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-slate-800">🏪 Digital Shop</h1>
        <p class="text-slate-500 mt-1">Sistema de Control de Inventario</p>
    </div>
    <button onclick="abrirModal()" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition font-semibold shadow-lg">
        + Nueva Entrada
    </button>
</div>

<!-- Tabla de productos -->
<div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gradient-to-r from-slate-100 to-slate-50 border-b-2 border-slate-200">
                <tr>
                    <th class="p-4 font-semibold text-slate-700">ID</th>
                    <th class="p-4 font-semibold text-slate-700">Producto</th>
                    <th class="p-4 font-semibold text-slate-700">Marca</th>
                    <th class="p-4 font-semibold text-slate-700">Categoría</th>
                    <th class="p-4 font-semibold text-slate-700 text-center">Stock</th>
                    <th class="p-4 font-semibold text-slate-700 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM productos ORDER BY id_producto DESC";
                $resultado = $conn->query($sql);
                
                if ($resultado && $resultado->num_rows > 0) {
                    while($prod = $resultado->fetch_assoc()) {
                        $stockColor = $prod['stock'] < 5 ? 'text-red-600 font-bold' : 'text-green-600 font-bold';
                        $stockBg = $prod['stock'] < 5 ? 'bg-red-50' : 'bg-green-50';
                        ?>
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="p-4 font-mono text-sm text-slate-500"><?php echo $prod['id_producto']; ?></td>
                            <td class="p-4">
                                <div class="font-bold text-slate-800"><?php echo htmlspecialchars($prod['nombre']); ?></div>
                            </td>
                            <td class="p-4 text-slate-600"><?php echo htmlspecialchars($prod['marca']); ?></td>
                            <td class="p-4">
                                <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-full"><?php echo htmlspecialchars($prod['categoria']); ?></span>
                            </td>
                            <td class="p-4 text-center">
                                <span class="inline-block px-3 py-1 rounded-lg <?php echo $stockBg; ?>">
                                    <span class="text-lg <?php echo $stockColor; ?>"><?php echo $prod['stock']; ?></span>
                                    <span class="text-xs text-slate-500"> unidades</span>
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex gap-2 justify-center">
                                    <a href="actions/reponer.php?id=<?php echo $prod['id_producto']; ?>&cantidad=10" 
                                       class="btn-accion bg-emerald-500 text-white px-3 py-1 rounded-lg hover:bg-emerald-600 text-sm font-semibold transition inline-block">
                                        +10
                                    </a>
                                    <a href="actions/vender.php?id=<?php echo $prod['id_producto']; ?>&cantidad=1" 
                                       onclick="return confirmarVenta('<?php echo addslashes($prod['nombre']); ?>', <?php echo $prod['stock']; ?>)"
                                       class="btn-accion bg-blue-500 text-white px-3 py-1 rounded-lg hover:bg-blue-600 text-sm font-semibold transition inline-block">
                                        Vender 1
                                    </a>
                                    <a href="actions/eliminar.php?id=<?php echo $prod['id_producto']; ?>" 
                                       onclick="return confirmarEliminacion('<?php echo addslashes($prod['nombre']); ?>')"
                                       class="btn-accion bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 text-sm font-semibold transition inline-block">
                                        Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo '<tr><td colspan="6" class="p-8 text-center text-slate-500">📦 No hay productos registrados. ¡Agrega tu primer producto!</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Estadísticas rápidas -->
<?php
$total_productos = $conn->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$total_stock = $conn->query("SELECT SUM(stock) as total FROM productos")->fetch_assoc()['total'];
$productos_bajos = $conn->query("SELECT COUNT(*) as total FROM productos WHERE stock < 5")->fetch_assoc()['total'];
?>
<div class="grid grid-cols-3 gap-4 mt-6">
    <div class="bg-white rounded-lg p-4 text-center shadow hover:shadow-lg transition">
        <div class="text-2xl font-bold text-blue-600"><?php echo $total_productos; ?></div>
        <div class="text-sm text-slate-500">Total Productos</div>
    </div>
    <div class="bg-white rounded-lg p-4 text-center shadow hover:shadow-lg transition">
        <div class="text-2xl font-bold text-green-600"><?php echo $total_stock; ?></div>
        <div class="text-sm text-slate-500">Unidades en Stock</div>
    </div>
    <div class="bg-white rounded-lg p-4 text-center shadow hover:shadow-lg transition">
        <div class="text-2xl font-bold text-red-600"><?php echo $productos_bajos; ?></div>
        <div class="text-sm text-slate-500">Productos Bajos (&lt;5)</div>
    </div>
</div>

<!-- Modal para agregar producto -->
<div id="modalProducto" class="modal">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-slate-800">📝 Registrar Producto</h2>
            <button onclick="cerrarModal()" class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
        </div>
        <p class="text-xs text-slate-500 mb-4">* Si el ID ya existe, se sumará al stock actual</p>
        
        <form action="actions/guardar.php" method="POST">
            <div class="mb-3">
                <label class="block text-sm font-medium text-slate-700 mb-1">ID del Producto *</label>
                <input type="text" name="id" required 
                       class="w-full border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="Ej: P001">
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-slate-700 mb-1">Nombre *</label>
                <input type="text" name="nombre" 
                       class="w-full border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="Ej: Laptop Gaming">
            </div>
            
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Marca</label>
                    <input type="text" name="marca" 
                           class="w-full border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                           placeholder="Ej: Lenovo">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Categoría</label>
                    <select name="categoria" class="w-full border border-slate-300 rounded-lg p-2">
                        <option value="Celulares">📱 Celulares</option>
                        <option value="Portátiles">💻 Portátiles</option>
                        <option value="Periféricos">🖱️ Periféricos</option>
                        <option value="Consolas">🎮 Consolas</option>
                        <option value="Accesorios">🔌 Accesorios</option>
                        <option value="Ordenadores">🖥️ Ordenadores</option>
                        <option value="Electrónicos">📺 Electrónicos</option>
                        <option value="Otros">🛠️ Otros</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Cantidad *</label>
                <input type="number" name="stock" required min="1" value="1"
                       class="w-full border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                    💾 Guardar
                </button>
                <button type="button" onclick="cerrarModal()" class="flex-1 bg-slate-300 text-slate-700 py-2 rounded-lg hover:bg-slate-400 transition font-semibold">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<?php
// Cerrar conexión
$conn->close();
// Incluir template footer
include 'template/footer.php';
?>
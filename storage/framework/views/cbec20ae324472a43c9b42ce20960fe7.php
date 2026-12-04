<?php $__env->startSection('title', 'Productos'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-intro">
        <span class="eyebrow">CATÁLOGO</span>
        <h1>Productos</h1>
        <p>Gestiona la colección Nike: tenis, camisas, buzos y más.</p>
    </div>

    <div class="toolbar">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Producto::class)): ?>
            <a class="button" href="<?php echo e(route('productos.create')); ?>">
                <span aria-hidden="true">＋</span> Nuevo producto
            </a>
        <?php endif; ?>

        <form class="search-form" action="<?php echo e(route('productos.index')); ?>" method="GET">
            <input
                type="text"
                name="q"
                value="<?php echo e($q); ?>"
                placeholder="Nombre o SKU"
                aria-label="Buscar por nombre o SKU"
            >
            <select name="categoria" aria-label="Filtrar por categoría">
                <option value="">Todas las categorías</option>
                <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat); ?>" <?php if($categoria === $cat): echo 'selected'; endif; ?>><?php echo e($cat); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit">Buscar</button>

            <?php if($q !== '' || $categoria !== ''): ?>
                <a href="<?php echo e(route('productos.index')); ?>">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>SKU</th>
                    <th>Categoría</th>
                    <th>Talla</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="record-id">#<?php echo e($producto->id); ?></td>
                        <td>
                            <div class="person-cell">
                                <span class="person-cell__avatar" aria-hidden="true">
                                    <?php echo e(strtoupper(substr($producto->nombre, 0, 1))); ?>

                                </span>
                                <?php echo e($producto->nombre); ?>

                            </div>
                        </td>
                        <td><span class="sku-badge"><?php echo e($producto->sku); ?></span></td>
                        <td><span class="category-tag"><?php echo e($producto->categoria); ?></span></td>
                        <td class="<?php echo e($producto->talla ? '' : 'data-muted'); ?>"><?php echo e($producto->talla ?? '—'); ?></td>
                        <td class="price-cell">$<?php echo e(number_format($producto->precio, 0, ',', '.')); ?></td>
                        <td>
                            <span class="stock-badge <?php echo e($producto->stock > 0 ? 'stock-badge--in' : 'stock-badge--out'); ?>">
                                <?php echo e($producto->stock > 0 ? $producto->stock . ' uds.' : 'Agotado'); ?>

                            </span>
                        </td>
                        <td class="actions">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $producto)): ?>
                                <a href="<?php echo e(route('productos.edit', $producto)); ?>">Editar</a>
                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $producto)): ?>
                                <form
                                    action="<?php echo e(route('productos.destroy', $producto)); ?>"
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar este producto?')"
                                >
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit">Eliminar</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <strong><?php echo e(($q !== '' || $categoria !== '') ? 'No encontramos coincidencias' : 'Aún no hay productos'); ?></strong>
                                <span><?php echo e(($q !== '' || $categoria !== '') ? 'Prueba con otro nombre, SKU o categoría.' : 'Cuando registres productos, aparecerán aquí.'); ?></span>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php echo e($productos->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/d4nx3l/Documents/gestor-nike/resources/views/productos/index.blade.php ENDPATH**/ ?>
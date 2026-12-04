<?php $__env->startSection('title', 'Crear Producto'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-intro">
        <span class="eyebrow">NUEVO PRODUCTO</span>
        <h1>Agregar producto</h1>
        <p>Registra una nueva pieza en la colección.</p>
    </div>

    <div class="form-card">
        <form action="<?php echo e(route('productos.store')); ?>" method="POST">
            <?php echo $__env->make('productos._form', [
                'producto' => $producto,
                'buttonText' => 'Guardar producto',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </div>

    <a class="back-link" href="<?php echo e(route('productos.index')); ?>">
        <span aria-hidden="true">←</span> Volver al catálogo
    </a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/d4nx3l/Documents/gestor-nike/resources/views/productos/create.blade.php ENDPATH**/ ?>
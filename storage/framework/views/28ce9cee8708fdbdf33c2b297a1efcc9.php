<?php $__env->startSection('title', 'Editar Producto'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-intro">
        <span class="eyebrow">EDITAR PRODUCTO</span>
        <h1>Actualizar producto</h1>
        <p>Modifica la información y guarda los cambios.</p>
    </div>

    <div class="form-card">
        <form action="<?php echo e(route('productos.update', $producto)); ?>" method="POST">
            <?php echo method_field('PUT'); ?>

            <?php echo $__env->make('productos._form', [
                'producto' => $producto,
                'buttonText' => 'Guardar cambios',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </div>

    <a class="back-link" href="<?php echo e(route('productos.index')); ?>">
        <span aria-hidden="true">←</span> Volver al catálogo
    </a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/d4nx3l/Documents/gestor-nike/resources/views/productos/edit.blade.php ENDPATH**/ ?>
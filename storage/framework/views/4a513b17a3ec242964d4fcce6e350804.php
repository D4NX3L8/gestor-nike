<?php if($errors->any()): ?>
    <div class="danger">
        <strong>Se encontraron errores:</strong>
        <ul>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<?php echo csrf_field(); ?>

<?php
    $categorias = ['Tenis', 'Camisas', 'Buzos', 'Pantalones', 'Accesorios'];
?>

<div class="field">
    <label for="nombre">Nombre</label>
    <input
        id="nombre"
        type="text"
        name="nombre"
        value="<?php echo e(old('nombre', $producto->nombre)); ?>"
        maxlength="120"
        placeholder="Ej. Air Max Pulse"
    >
</div>

<div class="field">
    <label for="sku">SKU</label>
    <input
        id="sku"
        type="text"
        name="sku"
        value="<?php echo e(old('sku', $producto->sku)); ?>"
        maxlength="40"
        placeholder="Ej. NK-1001-AM"
    >
</div>

<div class="field">
    <label for="categoria">Categoría</label>
    <select id="categoria" name="categoria">
        <option value="">Selecciona una categoría</option>
        <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat); ?>" <?php if(old('categoria', $producto->categoria) === $cat): echo 'selected'; endif; ?>><?php echo e($cat); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="field">
    <label for="talla">Talla <span class="field__optional">(opcional)</span></label>
    <input
        id="talla"
        type="text"
        name="talla"
        value="<?php echo e(old('talla', $producto->talla)); ?>"
        maxlength="20"
        placeholder="Ej. 42, M, XL"
    >
</div>

<div class="field-row">
    <div class="field">
        <label for="precio">Precio (COP)</label>
        <input
            id="precio"
            type="number"
            name="precio"
            value="<?php echo e(old('precio', $producto->precio)); ?>"
            min="0"
            step="0.01"
            placeholder="0.00"
        >
    </div>

    <div class="field">
        <label for="stock">Stock</label>
        <input
            id="stock"
            type="number"
            name="stock"
            value="<?php echo e(old('stock', $producto->stock ?? 0)); ?>"
            min="0"
            step="1"
            placeholder="0"
        >
    </div>
</div>

<button type="submit">
    <?php echo e($buttonText ?? 'Guardar'); ?>

</button>
<?php /**PATH /home/d4nx3l/Documents/gestor-nike/resources/views/productos/_form.blade.php ENDPATH**/ ?>
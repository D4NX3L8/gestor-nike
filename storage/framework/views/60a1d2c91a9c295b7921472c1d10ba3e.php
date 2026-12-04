<?php $__env->startSection('title', 'Usuarios'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-intro">
        <span class="eyebrow">ADMINISTRACIÓN</span>
        <h1>Usuarios</h1>
        <p>Gestiona cuentas, roles y permisos de acceso al sistema.</p>
    </div>

    <div class="toolbar">
        <a class="button" href="<?php echo e(route('admin.users.create')); ?>">＋ Nuevo usuario</a>

        <form class="search-form" action="<?php echo e(route('admin.users.index')); ?>" method="GET">
            <input
                type="text"
                name="q"
                value="<?php echo e($q); ?>"
                placeholder="Nombre o correo"
                aria-label="Buscar por nombre o correo"
            >
            <select name="role" aria-label="Filtrar por rol">
                <option value="">Todos los roles</option>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if($role === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit">Buscar</button>
            <?php if($q !== '' || $role !== ''): ?>
                <a href="<?php echo e(route('admin.users.index')); ?>">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listedUser): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="record-id">#<?php echo e($listedUser->id); ?></td>
                        <td><?php echo e($listedUser->name); ?></td>
                        <td><?php echo e($listedUser->email); ?></td>
                        <td><span class="category-tag"><?php echo e($roles[$listedUser->role] ?? $listedUser->role); ?></span></td>
                        <td class="actions">
                            <a href="<?php echo e(route('admin.users.edit', $listedUser)); ?>">Editar</a>
                            <?php if(auth()->user()->is($listedUser)): ?>
                                <span class="data-muted">Cuenta activa</span>
                            <?php else: ?>
                                <form
                                    action="<?php echo e(route('admin.users.destroy', $listedUser)); ?>"
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar este usuario?')"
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
                        <td colspan="5">
                            <div class="empty-state">
                                <strong>No encontramos usuarios</strong>
                                <span>Prueba con otro nombre, correo o rol.</span>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php echo e($users->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/d4nx3l/Documents/gestor-nike/resources/views/admin/users/index.blade.php ENDPATH**/ ?>
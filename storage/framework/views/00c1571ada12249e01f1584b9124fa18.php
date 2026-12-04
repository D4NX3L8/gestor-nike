<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Gestor Nike'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="app-body">
    <header class="site-header">
        <div class="site-header__inner">
            <a class="brand" href="<?php echo e(route('productos.index')); ?>">
                <span class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="22" height="22"><path d="M21 8.5c-1.4.6-5.3 2.3-8.7 3.7-3.8 1.6-7 2.9-8.8 2.9-1.2 0-2.1-.5-2.5-1.5-.5-1.3.1-3.1 1.8-5.1-.5 1-.5 1.8-.1 2.4.3.4.8.6 1.5.6 1.3 0 3.7-.8 7.1-2.2L21 5v3.5z"/></svg>
                </span>
                <span class="brand__text">
                    <strong>GESTOR NIKE</strong>
                    <small>Colección &amp; Inventario</small>
                </span>
            </a>

            <nav class="site-nav" aria-label="Navegación principal">
                <a class="site-nav__link <?php echo e(request()->routeIs('productos.*') ? 'is-active' : ''); ?>"
                    href="<?php echo e(route('productos.index')); ?>">Productos</a>

                <?php if(auth()->guard()->check()): ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-users')): ?>
                        <a class="site-nav__link <?php echo e(request()->routeIs('admin.users.*') ? 'is-active' : ''); ?>"
                            href="<?php echo e(route('admin.users.index')); ?>">Usuarios</a>
                    <?php endif; ?>

                    <span class="user-greeting">
                        <span class="user-greeting__dot" aria-hidden="true"></span>
                        <?php echo e(auth()->user()->name); ?>

                    </span>

                    <?php if(Route::has('profile.edit')): ?>
                        <a class="site-nav__link <?php echo e(request()->routeIs('profile.*') ? 'is-active' : ''); ?>"
                            href="<?php echo e(route('profile.edit')); ?>">Perfil</a>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="button button--quiet" type="submit">Salir</button>
                    </form>
                <?php endif; ?>

                <?php if(auth()->guard()->guest()): ?>
                    <a class="site-nav__link" href="<?php echo e(route('login')); ?>">Iniciar sesión</a>
                    <a class="button button--small" href="<?php echo e(route('register')); ?>">Crear cuenta</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="page-shell">
        <?php if(session('ok')): ?>
            <div class="notice notice--success" role="status">
                <span class="notice__icon" aria-hidden="true">✓</span>
                <?php echo e(session('ok')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="notice notice--error" role="alert"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php if(isset($header)): ?>
            <div class="page-slot-header"><?php echo e($header); ?></div>
        <?php endif; ?>

        <?php if(isset($slot)): ?>
            <?php echo e($slot); ?>

        <?php else: ?>
            <?php echo $__env->yieldContent('content'); ?>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <span>GESTOR NIKE</span>
        <span>Just Do It.</span>
    </footer>
</body>
</html>
<?php /**PATH /home/d4nx3l/Documents/gestor-nike/resources/views/layouts/app.blade.php ENDPATH**/ ?>
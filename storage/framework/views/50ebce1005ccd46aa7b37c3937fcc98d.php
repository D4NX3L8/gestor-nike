<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Gestor Nike | Acceso</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="guest-body">
    <main class="guest-layout">
        <section class="guest-aside">
            <a class="brand brand--light" href="/">
                <span class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="22" height="22"><path d="M21 8.5c-1.4.6-5.3 2.3-8.7 3.7-3.8 1.6-7 2.9-8.8 2.9-1.2 0-2.1-.5-2.5-1.5-.5-1.3.1-3.1 1.8-5.1-.5 1-.5 1.8-.1 2.4.3.4.8.6 1.5.6 1.3 0 3.7-.8 7.1-2.2L21 5v3.5z"/></svg>
                </span>
                <span class="brand__text">
                    <strong>GESTOR NIKE</strong>
                    <small>Colección &amp; Inventario</small>
                </span>
            </a>

            <div class="guest-aside__message">
                <span class="eyebrow eyebrow--light">PERFORMANCE · STYLE · INNOVATION</span>
                <h1>El control de tu colección, al siguiente nivel.</h1>
                <p>Administra productos, stock y catálogo con una experiencia rápida y moderna.</p>
            </div>

            <div class="guest-aside__footer">
                <span class="guest-aside__spark" aria-hidden="true">—</span>
                <span>Diseñado para moverte rápido.</span>
            </div>
        </section>

        <section class="guest-content">
            <div class="auth-card">
                <div class="auth-card__topline">
                    <span class="eyebrow">ACCESO SEGURO</span>
                    <span class="auth-card__accent" aria-hidden="true"></span>
                </div>
                <?php echo e($slot); ?>

            </div>
            <p class="guest-content__footnote">Gestor Nike <span>·</span> Just Do It.</p>
        </section>
    </main>
</body>
</html>
<?php /**PATH /home/d4nx3l/Documents/gestor-nike/resources/views/layouts/guest.blade.php ENDPATH**/ ?>
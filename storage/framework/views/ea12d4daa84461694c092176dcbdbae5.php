<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'Каталог'); ?> — <?php echo e(config('app.name')); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
<nav class="navbar navbar-expand bg-dark navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('catalog.index')); ?>"><?php echo e(config('app.name')); ?></a>
        <a class="nav-link text-light" href="<?php echo e(route('feedback.form')); ?>">Обратная связь</a>
    </div>
</nav>
<main class="container flex-grow-1">
    <?php if(session('status')): ?>
        <div class="alert alert-success"><?php echo e(session('status')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>
<footer class="bg-white border-top py-3 mt-4">
    <div class="container small text-muted">
        <?php echo e(config('lab.student')); ?> (<?php echo e(config('lab.group')); ?>, N = <?php echo e(config('lab.number')); ?>)
        · код занятия: <strong><?php echo e(config('lab.code')); ?></strong>
        · <?php echo e(now()->format('d.m.Y H:i:s')); ?>

    </div>
</footer>
</body>
</html>
<?php /**PATH C:\OSPanel\home\lpr18-voskovets\resources\views/layouts/app.blade.php ENDPATH**/ ?>
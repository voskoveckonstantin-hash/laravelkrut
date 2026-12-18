<?php $__env->startSection('content'); ?>
<h1><?php echo e($title); ?></h1>

<form method="GET" action="<?php echo e(route('catalog.index')); ?>" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="q" value="<?php echo e($search); ?>" class="form-control" placeholder="ФИО ученика">
    </div>
    <div class="col-md-4">
        <select name="sort" class="form-select">
            <option value="full_name" <?php if($sort === 'full_name'): echo 'selected'; endif; ?>>По ФИО</option>
            <option value="birth_date" <?php if($sort === 'birth_date'): echo 'selected'; endif; ?>>По дате рождения</option>
            <option value="average_score" <?php if($sort === 'average_score'): echo 'selected'; endif; ?>>По среднему баллу</option>
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-secondary">Найти</button></div>
</form>

<table class="table table-striped table-bordered bg-white">
    <thead class="table-dark">
        <tr><th>№</th><th>ФИО</th><th>Класс</th><th>Дата рождения</th><th>Средний балл</th><th>Льгота</th></tr>
    </thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $pupils; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pupil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($loop->iteration); ?></td>
            <td><a href="<?php echo e(route('catalog.show', ['id' => $pupil['id']])); ?>"><?php echo e($pupil['full_name']); ?></a></td>
            <td><a href="<?php echo e(route('catalog.class', ['schoolClass' => $pupil['school_class']])); ?>"><?php echo e($pupil['school_class']); ?></a></td>
            <td><?php echo e($pupil['birth_date']); ?></td>
            <td><?php echo e(number_format($pupil['average_score'], 2, ',', ' ')); ?></td>
            <td><?php echo e($pupil['has_benefit'] ? 'Да' : 'Нет'); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-muted">Ничего не найдено.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\OSPanel\home\lpr18-voskovets\resources\views/catalog/index.blade.php ENDPATH**/ ?>
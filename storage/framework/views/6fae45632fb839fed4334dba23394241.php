

<?php $__env->startSection('content'); ?>

<h4>Admin Dashboard</h4>


<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['label' => 'Total',       'key' => 'total',       'color' => 'primary'],
        ['label' => 'Pending',     'key' => 'pending',     'color' => 'warning'],
        ['label' => 'In Progress', 'key' => 'in_progress', 'color' => 'info'],
        ['label' => 'Resolved',    'key' => 'resolved',    'color' => 'success'],
        ['label' => 'Rejected',    'key' => 'rejected',    'color' => 'danger'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-2">
        <div class="card text-white bg-<?php echo e($card['color']); ?> text-center p-3">
            <div style="font-size:2rem;font-weight:700"><?php echo e($counts[$card['key']]); ?></div>
            <div><?php echo e($card['label']); ?></div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="d-flex gap-2 flex-wrap">
    <a href="<?php echo e(route('admin.complaints')); ?>" class="btn btn-primary">All Complaints</a>
    <a href="<?php echo e(route('admin.users')); ?>" class="btn btn-secondary">Manage Users</a>
    <a href="<?php echo e(route('admin.categories')); ?>" class="btn btn-dark">Manage Categories</a>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>
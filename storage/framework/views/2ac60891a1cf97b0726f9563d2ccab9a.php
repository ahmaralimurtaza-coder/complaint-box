

<?php $__env->startSection('content'); ?>

<h4>My Notifications</h4>

<div class="card">
    <ul class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <?php echo e($n->message); ?>

            <small class="text-muted"><?php echo e($n->created_at->diffForHumans()); ?></small>
        </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <li class="list-group-item text-center text-muted py-3">No notifications yet.</li>
        <?php endif; ?>
    </ul>
</div>


<div class="mt-3"><?php echo e($notifications->links()); ?></div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\user\notifications.blade.php ENDPATH**/ ?>
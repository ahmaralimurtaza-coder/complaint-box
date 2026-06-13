

<?php $__env->startSection('content'); ?>

<h4>My Dashboard</h4>



<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['label' => 'Total',       'key' => 'total',       'color' => 'primary'],
        ['label' => 'Pending',     'key' => 'pending',     'color' => 'warning'],
        ['label' => 'In Progress', 'key' => 'in_progress', 'color' => 'info'],
        ['label' => 'Resolved',    'key' => 'resolved',    'color' => 'success'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-3">
        <div class="card text-white bg-<?php echo e($card['color']); ?> text-center p-3">
            <div style="font-size:2rem;font-weight:700"><?php echo e($counts[$card['key']]); ?></div>
            <div><?php echo e($card['label']); ?></div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<a href="<?php echo e(route('user.complaints.create')); ?>" class="btn btn-success mb-3">+ Submit New Complaint</a>
<a href="<?php echo e(route('user.complaints')); ?>" class="btn btn-outline-primary mb-3 ms-2">My Complaints</a>
<a href="<?php echo e(route('user.profile')); ?>" class="btn btn-outline-secondary mb-3 ms-2">My Profile</a>


<?php if($notifications->isNotEmpty()): ?>
<h5 class="mt-3">Recent Notifications</h5>
<ul class="list-group">
    <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li class="list-group-item list-group-item-info d-flex justify-content-between">
        <span><?php echo e($n->message); ?></span>
        <small class="text-muted"><?php echo e($n->created_at->diffForHumans()); ?></small>
    </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<a href="<?php echo e(route('user.notifications')); ?>" class="btn btn-sm btn-link mt-1">View all notifications →</a>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\user\dashboard.blade.php ENDPATH**/ ?>
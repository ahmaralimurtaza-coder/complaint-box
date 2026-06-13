

<?php $__env->startSection('content'); ?>

<div class="card p-4">
    <h4><?php echo e($complaint->title); ?></h4>

    <p><strong>Category:</strong> <?php echo e($complaint->category->name); ?></p>
    <p><strong>Submitted:</strong> <?php echo e($complaint->created_at->format('d M Y')); ?></p>
    <p>
        <strong>Status:</strong>
        <span class="badge bg-<?php echo e($complaint->badgeClass()); ?>"><?php echo e(ucfirst($complaint->status)); ?></span>
    </p>

    <hr>
    <p><?php echo e($complaint->description); ?></p>

    
    <?php if($complaint->file_path): ?>
    <p>
        <a href="<?php echo e(Storage::url($complaint->file_path)); ?>" target="_blank">
            📎 View Attachment
        </a>
    </p>
    <?php endif; ?>

    
    <?php if($complaint->admin_remark): ?>
    <div class="alert alert-info mt-3">
        <strong>Admin Response:</strong><br>
        <?php echo e($complaint->admin_remark); ?>

    </div>
    <?php else: ?>
    <p class="text-muted mt-3"><em>No admin response yet.</em></p>
    <?php endif; ?>

    <a href="<?php echo e(route('user.complaints')); ?>" class="btn btn-secondary mt-2">← Back to My Complaints</a>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\user\show_complaint.blade.php ENDPATH**/ ?>
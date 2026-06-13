

<?php $__env->startSection('content'); ?>

<div class="card p-4">
    <h4><?php echo e($complaint->title); ?></h4>

    <p><strong>Submitted by:</strong> <?php echo e($complaint->user->name); ?> (<?php echo e($complaint->user->email); ?>)</p>
    <p><strong>Category:</strong> <?php echo e($complaint->category->name); ?></p>
    <p><strong>Date:</strong> <?php echo e($complaint->created_at->format('d M Y')); ?></p>
    <p>
        <strong>Current Status:</strong>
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

    <hr>

    
    
    <form method="POST" action="<?php echo e(route('admin.complaints.update', $complaint)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label><strong>Update Status</strong></label>
            <select name="status" class="form-select">
                <?php $__currentLoopData = ['pending','in_progress','resolved','rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s); ?>" <?php echo e($complaint->status == $s ? 'selected' : ''); ?>>
                    <?php echo e(ucfirst(str_replace('_', ' ', $s))); ?>

                </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="mb-3">
            <label><strong>Admin Remark / Response</strong></label>
            <textarea name="admin_remark" rows="4" class="form-control"
                      placeholder="Write your response here..."><?php echo e(old('admin_remark', $complaint->admin_remark)); ?></textarea>
        </div>

        <button class="btn btn-primary">Save Changes</button>
        <a href="<?php echo e(route('admin.complaints')); ?>" class="btn btn-secondary ms-2">← Back</a>
    </form>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\admin\show_complaint.blade.php ENDPATH**/ ?>
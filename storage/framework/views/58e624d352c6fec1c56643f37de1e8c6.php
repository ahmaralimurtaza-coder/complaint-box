

<?php $__env->startSection('content'); ?>

<div class="card p-4">
    <h4>Submit a Complaint</h4>

    
    <form method="POST" action="<?php echo e(route('user.complaints.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo e(old('title')); ?>" required>
        </div>

        
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>" <?php echo e(old('category_id') == $cat->id ? 'selected' : ''); ?>>
                        <?php echo e($cat->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control" required><?php echo e(old('description')); ?></textarea>
        </div>

        
        <div class="mb-3">
            <label>Attachment <small class="text-muted">(optional, max 2MB)</small></label>
            <input type="file" name="attachment" class="form-control">
        </div>

        <button class="btn btn-primary">Submit Complaint</button>
        <a href="<?php echo e(route('user.dashboard')); ?>" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\user\create_complaint.blade.php ENDPATH**/ ?>
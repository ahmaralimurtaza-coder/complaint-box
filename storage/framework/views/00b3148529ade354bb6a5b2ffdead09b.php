

<?php $__env->startSection('content'); ?>

<div class="card p-4">
    <h4>Edit Complaint</h4>

    
    <form method="POST" action="<?php echo e(route('user.complaints.update', $complaint)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label>Title</label>
            
            <input type="text" name="title" class="form-control"
                   value="<?php echo e(old('title', $complaint->title)); ?>" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select" required>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>"
                        <?php echo e($complaint->category_id == $cat->id ? 'selected' : ''); ?>>
                        <?php echo e($cat->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control" required>
                <?php echo e(old('description', $complaint->description)); ?>

            </textarea>
        </div>

        <button class="btn btn-primary">Update Complaint</button>
        <a href="<?php echo e(route('user.complaints')); ?>" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\user\edit_complaint.blade.php ENDPATH**/ ?>
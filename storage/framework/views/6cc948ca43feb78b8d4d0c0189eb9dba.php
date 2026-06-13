

<?php $__env->startSection('content'); ?>

<div class="row">

    
    <div class="col-md-4">
        <div class="card p-3">
            <h5>Add Category</h5>
            <form method="POST" action="<?php echo e(route('admin.categories.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-2">
                    <input type="text" name="name" class="form-control"
                           placeholder="Category name" required>
                </div>
                <button class="btn btn-success w-100">Add</button>
            </form>
        </div>
    </div>

    
    <div class="col-md-8">
        <h5>Existing Categories</h5>
        <div class="card">
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">

                    
                    <form method="POST" action="<?php echo e(route('admin.categories.update', $cat)); ?>"
                          class="d-flex gap-2 flex-grow-1 me-2">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="text" name="name" class="form-control form-control-sm"
                               value="<?php echo e($cat->name); ?>" required>
                        <button class="btn btn-sm btn-warning">Update</button>
                    </form>

                    
                    <form method="POST" action="<?php echo e(route('admin.categories.delete', $cat)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this category?')"
                                <?php echo e($cat->complaints_count > 0 ? 'disabled' : ''); ?>

                                title="<?php echo e($cat->complaints_count > 0 ? 'Has complaints, cannot delete' : 'Delete'); ?>">
                            Delete
                        </button>
                    </form>

                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li class="list-group-item text-center text-muted">No categories yet.</li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="mt-2"><?php echo e($categories->links()); ?></div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\admin\categories.blade.php ENDPATH**/ ?>
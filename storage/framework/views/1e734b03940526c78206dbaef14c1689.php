

<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>My Complaints</h4>
    <a href="<?php echo e(route('user.complaints.create')); ?>" class="btn btn-success">+ New Complaint</a>
</div>

<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($c->title); ?></td>
                <td><?php echo e($c->category->name); ?></td>

                
                <td><span class="badge bg-<?php echo e($c->badgeClass()); ?>"><?php echo e(ucfirst($c->status)); ?></span></td>

                <td><?php echo e($c->created_at->format('d M Y')); ?></td>
                <td>
                    <a href="<?php echo e(route('user.complaints.show', $c)); ?>" class="btn btn-sm btn-info">View</a>

                    
                    <?php if($c->status === 'pending'): ?>
                    <a href="<?php echo e(route('user.complaints.edit', $c)); ?>" class="btn btn-sm btn-warning">Edit</a>

                    <form method="POST" action="<?php echo e(route('user.complaints.delete', $c)); ?>" style="display:inline">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?> 
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this complaint?')">
                            Delete
                        </button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="text-center text-muted py-3">No complaints submitted yet.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<div class="mt-3"><?php echo e($complaints->links()); ?></div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\user\complaints.blade.php ENDPATH**/ ?>
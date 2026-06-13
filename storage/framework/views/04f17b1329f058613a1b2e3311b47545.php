

<?php $__env->startSection('content'); ?>

<h4>All Users</h4>

<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Complaints</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($u->id); ?></td>
                <td><?php echo e($u->name); ?></td>
                <td><?php echo e($u->email); ?></td>
                <td><?php echo e($u->complaints()->count()); ?></td>
                <td>
                    
                    <span class="badge bg-<?php echo e($u->is_blocked ? 'danger' : 'success'); ?>">
                        <?php echo e($u->is_blocked ? 'Blocked' : 'Active'); ?>

                    </span>
                </td>
                <td>
                    
                    <form method="POST" action="<?php echo e(route('admin.users.block', $u)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-sm btn-<?php echo e($u->is_blocked ? 'success' : 'danger'); ?>">
                            <?php echo e($u->is_blocked ? 'Unblock' : 'Block'); ?>

                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="text-center text-muted py-3">No users found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<div class="mt-3"><?php echo e($users->links()); ?></div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\admin\users.blade.php ENDPATH**/ ?>
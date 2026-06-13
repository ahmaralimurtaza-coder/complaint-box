

<?php $__env->startSection('content'); ?>

<h4>All Complaints</h4>



<form method="GET" class="row g-2 mb-3">

    
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All Statuses</option>
            <?php $__currentLoopData = ['pending','in_progress','resolved','rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s); ?>" <?php echo e(request('status') == $s ? 'selected' : ''); ?>>
                <?php echo e(ucfirst(str_replace('_', ' ', $s))); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">All Categories</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
                <?php echo e($cat->name); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    
    <div class="col-md-4">
        <input type="text" name="search" class="form-control"
               placeholder="Search by title or user name..." value="<?php echo e(request('search')); ?>">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>


<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th><th>User</th><th>Title</th>
                <th>Category</th><th>Status</th><th>Date</th><th></th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($c->id); ?></td>
                <td><?php echo e($c->user->name); ?></td>
                <td><?php echo e(Str::limit($c->title, 40)); ?></td>
                <td><?php echo e($c->category->name); ?></td>
                <td><span class="badge bg-<?php echo e($c->badgeClass()); ?>"><?php echo e(ucfirst($c->status)); ?></span></td>
                <td><?php echo e($c->created_at->format('d M Y')); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.complaints.show', $c)); ?>" class="btn btn-sm btn-info">Manage</a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="text-center text-muted py-3">No complaints found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<div class="mt-3"><?php echo e($complaints->links()); ?></div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\admin\complaints.blade.php ENDPATH**/ ?>
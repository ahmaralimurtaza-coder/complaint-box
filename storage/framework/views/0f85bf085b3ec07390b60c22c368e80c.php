

<?php $__env->startSection('content'); ?>

<div class="card p-4" style="max-width:500px">
    <h4>My Profile</h4>

    <form method="POST" action="<?php echo e(route('user.profile.update')); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?php echo e(old('name', $user->name)); ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="<?php echo e(old('email', $user->email)); ?>" required>
        </div>

        
        <div class="mb-3">
            <label>New Password <small class="text-muted">(leave blank to keep current)</small></label>
            <input type="password" name="new_password" class="form-control">
        </div>

        <div class="mb-3">
            <label>Confirm New Password</label>
            <input type="password" name="new_password_confirmation" class="form-control">
        </div>

        <button class="btn btn-primary">Save Changes</button>
    </form>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\user\profile.blade.php ENDPATH**/ ?>
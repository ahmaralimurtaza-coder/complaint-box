
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Complaint Box</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
    </style>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">📬 Complaint Box</a>

        <?php if(auth()->guard()->check()): ?>
        <div class="ms-auto d-flex align-items-center gap-3">

            
            <?php if(!auth()->user()->isAdmin()): ?>
            <a href="<?php echo e(route('user.notifications')); ?>" class="text-white text-decoration-none">
                🔔
                <?php if(auth()->user()->unreadNotificationsCount() > 0): ?>
                    <span class="badge bg-danger"><?php echo e(auth()->user()->unreadNotificationsCount()); ?></span>
                <?php endif; ?>
            </a>
            <?php endif; ?>

            <span class="text-white"><?php echo e(auth()->user()->name); ?></span>

            
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-outline-light">Logout</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</nav>



<div class="container mt-3">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($e); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
</div>



<div class="container my-4">
    <?php echo $__env->yieldContent('content'); ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\complaint-box\resources\views\layouts\app.blade.php ENDPATH**/ ?>



<?php $__env->startSection('header-title'); ?>
<?php echo e($post->title); ?>

<?php $__env->stopSection(); ?>  

<?php $__env->startSection('content'); ?>
<div class="main-container">
    <div class="main-block">
        <h1><?php echo e($post->title); ?></h1>
        <p><?php echo e($post->text); ?></p>
        <p><a href="<?php echo e(route('posts.one.edit', $post->id)); ?>">Редактировать</p>
    </div>
   <?php echo $__env->make('includes.aside', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<?php $__env->stopSection(); ?>  

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/st9/example-app/resources/views/posts/show.blade.php ENDPATH**/ ?>



<?php $__env->startSection('header-title'); ?>
Все посты сайта 
<?php $__env->stopSection(); ?>  

<?php $__env->startSection('content'); ?>
<div class="main-container">
    <div class="main-block">
        <h1>Все посты сайта </h1>
        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Dignissimos accusantium esse corrupti voluptate sunt labore libero excepturi voluptatem ad repellat commodi distinctio, accusamus recusandae autem eligendi, eius ipsum unde animi?</p>
   <?php echo $__env->make('includes.aside', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
   
 <div class="posts">
    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $el): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <h2><?php echo e($el->title); ?></h2>
        <p><?php echo e($el->anons); ?></p>
        <p><a href="<?php echo e(route('posts.one', $el->id)); ?>">Детальнее</p>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php $__env->stopSection(); ?>  

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/st9/example-app/resources/views/posts/index.blade.php ENDPATH**/ ?>



<?php $__env->startSection('header-title'); ?>
Домашняя страница
<?php $__env->stopSection(); ?>  

<?php $__env->startSection('content'); ?>
<div class="hero">
    <div class="hero-overlay">
        <h1>Добро пожаловать в itProger App</h1>
        <p>Учитесь программированию легко и удобно вместе с нами!</p>
        <a href="#" class="hero-btn">Начать</a>
    </div>
</div>

<div class="main-container">
    <div class="main-block">
        <h1>Home page</h1>
        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Dignissimos accusantium esse corrupti voluptate sunt labore libero excepturi voluptatem ad repellat commodi distinctio, accusamus recusandae autem eligendi, eius ipsum unde animi?</p>
    </div>
</div>
<?php echo $__env->make('includes.aside', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>  

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/st9/example-app/resources/views/static/home.blade.php ENDPATH**/ ?>
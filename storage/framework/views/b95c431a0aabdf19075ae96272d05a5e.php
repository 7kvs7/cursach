

<?php $__env->startSection('header-title'); ?>
Редактировать пост
<?php $__env->stopSection(); ?>  

<?php $__env->startSection('content'); ?>
<?php if($errors->any()): ?>
<div class="block-error">
  <ul>
    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li> <?php echo e($err); ?></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </ul>
</div>
<?php endif; ?>

<div class="main-container">
  <div class="main-block">
  <h1>Редактировать пост</h1>
  <form action="<?php echo e(route('posts.edit', $post->id)); ?>" method="POST">
    <?php echo csrf_field(); ?>


    <label for="title">Название</label>
    <input type="text" placeholder="Введите название" name="title" id="title" value="<?php echo e($post->title); ?>">

    <label for="anons">Анонс</label>
    <input type="text" placeholder="Введите анонс" name="anons" id="anons"  value="<?php echo e($post->anons); ?>">

    <label for="text">Текст</label>
    <textarea name="text" id="text" placeholder="Введите текст" value="<?php echo e($post->text); ?>"></textarea>

    <button type="submit">Редактировать</button>
  </form>
</div>
<?php echo $__env->make('includes.aside', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<?php $__env->stopSection(); ?>  

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/st9/example-app/resources/views/posts/edit.blade.php ENDPATH**/ ?>
<ul>

<?php $__currentLoopData = $childs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

	<li>

	    <?php echo e($child->title); ?>


	<?php if(count($child->childs)): ?>

            <?php echo $__env->make('manageChild',['childs' => $child->childs], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php endif; ?>

	</li>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</ul><?php /**PATH F:\xampp\htdocs\category-project\resources\views/manageChild.blade.php ENDPATH**/ ?>
<!DOCTYPE html>

<html>

<head>

	<title>Laravel Category Treeview Example</title>

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" />

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>

    <link href="/css/treeview.css" rel="stylesheet">

</head>

<body>

	<div class="container">     

		<div class="panel panel-primary">

			<div class="panel-heading">Manage Category TreeView</div>

	  		<div class="panel-body">

	  			<div class="row">

	  				<div class="col-md-6">

	  					<h3>Category List</h3>

				        <ul id="tree1">

				            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

				                <li>

				                    <?php echo e($category->title); ?>


				                    <?php if(count($category->childs)): ?>

				                        <?php echo $__env->make('manageChild',['childs' => $category->childs], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

				                    <?php endif; ?>

				                </li>

				            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

				        </ul>

	  				</div>

	  				<div class="col-md-6">

	  					<h3>Add New Category</h3>



				  			<form method="POST" action="<?php echo e(route('add.category')); ?>">
    <?php echo csrf_field(); ?>

    <?php if($message = Session::get('success')): ?>
        <div class="alert alert-success alert-block">
            <button type="button" class="close" data-dismiss="alert">×</button>	
            <strong><?php echo e($message); ?></strong>
        </div>
    <?php endif; ?>

    <div class="form-group <?php echo e($errors->has('title') ? 'has-error' : ''); ?>">
        <label>Title:</label>
        <input type="text" name="title" class="form-control" placeholder="Enter Title" value="<?php echo e(old('title')); ?>">
        <span class="text-danger"><?php echo e($errors->first('title')); ?></span>
    </div>

    <div class="form-group <?php echo e($errors->has('parent_id') ? 'has-error' : ''); ?>">
        <label>Category:</label>
        <select name="parent_id" class="form-control">
            <option value="">Select Category</option>
            <?php $__currentLoopData = $allCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $title): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($id); ?>" <?php echo e(old('parent_id') == $id ? 'selected' : ''); ?>>
                    <?php echo e($title); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <span class="text-danger"><?php echo e($errors->first('parent_id')); ?></span>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-success">Add New</button>
    </div>
</form>



	  				</div>

	  			</div>


	  			

	  		</div>

        </div>

    </div>

    <script src="/js/treeview.js"></script>

</body>

</html><?php /**PATH F:\xampp\htdocs\category-project\resources\views/categoryTreeview.blade.php ENDPATH**/ ?>
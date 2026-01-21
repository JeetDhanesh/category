<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 End-Level Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .handle { cursor: move; color: #aaa; padding: 10px; }
        .handle:hover { color: #000; }
        .card { border-radius: 10px; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white fw-bold">Add Category</div>
                <div class="card-body">
                    <form id="categoryForm">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">Name:</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Parent (Can be any level):</label>
                            <select name="parent_id" id="parent_id_dropdown" class="form-select dropdown-sync">
                                <option value="">None (Main)</option>
                                <?php $__currentLoopData = $allCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Save</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm mb-3">
                <div class="card-body py-2 d-flex align-items-center">
                    <label class="me-3 mb-0 fw-bold text-nowrap">Filter by Parent:</label>
                    <select id="filter_parent" class="form-select form-select-sm dropdown-sync">
                        <option value="">Show All</option>
                        <?php $__currentLoopData = $allCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between">
                    <span>Category List</span>
                    <small>Drag ☰ to Reorder</small>
                </div>
                <div class="card-body">
                    <table class="table table-hover data-table w-100">
                        <thead>
                            <tr>
                                <th width="50px">DRAG</th>
                                <th>Name</th>
                                <th>Parent</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="sortable-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>

<script type="text/javascript">
  $(function () {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "<?php echo e(route('categories.index')); ?>",
            data: function (d) {
                d.filter_parent = $('#filter_parent').val();
            }
        },
        columns: [
            {data: 'id', name: 'id', className: 'handle text-center', render: function() { return '☰'; }},
            {data: 'name', name: 'name'},
            {data: 'parent_name', name: 'parent_name'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

    $('#filter_parent').on('change', function() { table.draw(); });

    $('#categoryForm').on('submit', function(e){
        e.preventDefault();
        $.ajax({
            url: "<?php echo e(route('categories.store')); ?>",
            method: "POST",
            data: $(this).serialize(),
            success: function(response){
                // Sync both dropdowns with the new category
                let newOpt = `<option value="${response.category.id}">${response.category.name}</option>`;
                $('.dropdown-sync').append(newOpt);
                
                table.draw();
                $('#categoryForm')[0].reset();
                alert(response.success);
            }
        });
    });

    new Sortable(document.getElementById('sortable-body'), {
        handle: '.handle',
        animation: 150,
        onEnd: function () {
            let order = [];
            $('#sortable-body tr').each(function(index, element) {
                let rowData = table.row(element).data();
                if(rowData) order.push({ id: rowData.id, position: index + 1 });
            });
            $.post("<?php echo e(route('categories.updateOrder')); ?>", { _token: "<?php echo e(csrf_token()); ?>", order: order });
        }
    });
  });
</script>
</body>
</html><?php /**PATH F:\xampp\htdocs\category-project\resources\views/categories.blade.php ENDPATH**/ ?>
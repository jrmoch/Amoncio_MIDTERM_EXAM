


<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2 class="mb-3">Book Inventory</h2>

    
    <?php if($message = Session::get('success')): ?>
        <div class="alert alert-success">
            <?php echo e($message); ?>

        </div>
    <?php endif; ?>

    
    <form action="<?php echo e(route('books.search')); ?>" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="query" class="form-control" placeholder="Search by title, author, or ISBN" value="<?php echo e(request('query')); ?>">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    <div class="mb-3">
        <a href="<?php echo e(route('books.create')); ?>" class="btn btn-success">Add New Book</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Genre</th>
                <th>Year</th>
                <th>Status</th>
                <th width="200px">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($book->title); ?></td>
                    <td><?php echo e($book->author); ?></td>
                    <td><?php echo e($book->isbn); ?></td>
                    <td><?php echo e($book->genre); ?></td>
                    <td><?php echo e($book->published_year); ?></td>
                    <td>
                        <?php if($book->status === 'available'): ?>
                            <span class="badge bg-success">Available</span>
                        <?php elseif($book->status === 'checked_out'): ?>
                            <span class="badge bg-warning text-dark">Checked Out</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Archived</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('books.show', $book->id)); ?>" class="btn btn-info btn-sm">View</a>
                        <a href="<?php echo e(route('books.edit', $book->id)); ?>" class="btn btn-primary btn-sm">Edit</a>
                        <form action="<?php echo e(route('books.destroy', $book->id)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this book?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center">No books found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    
    <div class="d-flex justify-content-center">
        <?php echo $books->links(); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('books.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\book-inventory\resources\views/books/index.blade.php ENDPATH**/ ?>
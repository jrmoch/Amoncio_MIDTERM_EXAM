


<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2 class="mb-3">Book Details</h2>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title"><?php echo e($book->title); ?></h4>
            <h6 class="card-subtitle mb-2 text-muted">by <?php echo e($book->author); ?></h6>

            <p><strong>ISBN:</strong> <?php echo e($book->isbn); ?></p>
            <p><strong>Genre:</strong> <?php echo e($book->genre); ?></p>
            <p><strong>Published Year:</strong> <?php echo e($book->published_year); ?></p>
            <p><strong>Status:</strong>
                <?php if($book->status === 'available'): ?>
                    <span class="badge bg-success">Available</span>
                <?php elseif($book->status === 'checked_out'): ?>
                    <span class="badge bg-warning text-dark">Checked Out</span>
                <?php else: ?>
                    <span class="badge bg-danger">Archived</span>
                <?php endif; ?>
            </p>

            <p><strong>Created At:</strong> <?php echo e($book->created_at->format('d M Y, h:i A')); ?></p>
            <p><strong>Updated At:</strong> <?php echo e($book->updated_at->format('d M Y, h:i A')); ?></p>
        </div>
    </div>

    <div class="mt-3">
        <a href="<?php echo e(route('books.index')); ?>" class="btn btn-secondary">Back to List</a>
        <a href="<?php echo e(route('books.edit', $book->id)); ?>" class="btn btn-primary">Edit</a>
        <form action="<?php echo e(route('books.destroy', $book->id)); ?>" method="POST" style="display:inline;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Are you sure you want to delete this book?')">Delete</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('books.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\book-inventory\resources\views/books/show.blade.php ENDPATH**/ ?>
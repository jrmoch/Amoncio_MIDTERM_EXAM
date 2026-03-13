


<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2 class="mb-3">Edit Book</h2>

    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('books.update', $book->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label for="title" class="form-label">Title:</label>
            <input type="text" name="title" value="<?php echo e(old('title', $book->title)); ?>" class="form-control" placeholder="Enter title">
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Author:</label>
            <input type="text" name="author" value="<?php echo e(old('author', $book->author)); ?>" class="form-control" placeholder="Enter author">
        </div>

        <div class="mb-3">
            <label for="isbn" class="form-label">ISBN:</label>
            <input type="text" name="isbn" value="<?php echo e(old('isbn', $book->isbn)); ?>" class="form-control" placeholder="Enter ISBN">
        </div>

        <div class="mb-3">
            <label for="genre" class="form-label">Genre:</label>
            <input type="text" name="genre" value="<?php echo e(old('genre', $book->genre)); ?>" class="form-control" placeholder="Enter genre">
        </div>

        <div class="mb-3">
            <label for="published_year" class="form-label">Published Year:</label>
            <input type="number" name="published_year" value="<?php echo e(old('published_year', $book->published_year)); ?>" class="form-control" placeholder="Enter year">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status:</label>
            <select name="status" class="form-select">
                <option value="available" <?php echo e(old('status', $book->status) == 'available' ? 'selected' : ''); ?>>Available</option>
                <option value="checked_out" <?php echo e(old('status', $book->status) == 'checked_out' ? 'selected' : ''); ?>>Checked Out</option>
                <option value="archived" <?php echo e(old('status', $book->status) == 'archived' ? 'selected' : ''); ?>>Archived</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Book</button>
        <a href="<?php echo e(route('books.index')); ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('books.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\book-inventory\resources\views/books/edit.blade.php ENDPATH**/ ?>
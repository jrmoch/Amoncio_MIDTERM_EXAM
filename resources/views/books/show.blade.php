{{-- resources/views/books/show.blade.php --}}
@extends('books.layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Book Details</h2>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $book->title }}</h4>
            <h6 class="card-subtitle mb-2 text-muted">by {{ $book->author }}</h6>

            <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
            <p><strong>Genre:</strong> {{ $book->genre }}</p>
            <p><strong>Published Year:</strong> {{ $book->published_year }}</p>
            <p><strong>Status:</strong>
                @if($book->status === 'available')
                    <span class="badge bg-success">Available</span>
                @elseif($book->status === 'checked_out')
                    <span class="badge bg-warning text-dark">Checked Out</span>
                @else
                    <span class="badge bg-danger">Archived</span>
                @endif
            </p>

            <p><strong>Created At:</strong> {{ $book->created_at->format('d M Y, h:i A') }}</p>
            <p><strong>Updated At:</strong> {{ $book->updated_at->format('d M Y, h:i A') }}</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to List</a>
        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-primary">Edit</a>
        <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Are you sure you want to delete this book?')">Delete</button>
        </form>
    </div>
</div>
@endsection

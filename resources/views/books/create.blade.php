{{-- resources/views/books/create.blade.php --}}
@extends('books.layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Add New Book</h2>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Title:</label>
            <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Enter title">
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Author:</label>
            <input type="text" name="author" value="{{ old('author') }}" class="form-control" placeholder="Enter author">
        </div>

        <div class="mb-3">
            <label for="isbn" class="form-label">ISBN:</label>
            <input type="text" name="isbn" value="{{ old('isbn') }}" class="form-control" placeholder="Enter ISBN">
        </div>

        <div class="mb-3">
            <label for="genre" class="form-label">Genre:</label>
            <input type="text" name="genre" value="{{ old('genre') }}" class="form-control" placeholder="Enter genre">
        </div>

        <div class="mb-3">
            <label for="published_year" class="form-label">Published Year:</label>
            <input type="number" name="published_year" value="{{ old('published_year') }}" class="form-control" placeholder="Enter year">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status:</label>
            <select name="status" class="form-select">
                <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                <option value="checked_out" {{ old('status') == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Save Book</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection

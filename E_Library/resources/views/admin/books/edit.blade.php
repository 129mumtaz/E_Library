@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<div class="glass-panel" style="padding: 30px; max-width: 800px; margin: 0 auto;">
    <div class="flex justify-between items-center mb-4">
        <h2>Edit Book</h2>
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline">Back to List</a>
    </div>

    <form method="POST" action="{{ route('admin.books.update', $book->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
        </div>
        
        <div class="form-group">
            <label>Cover Image (Optional)</label>
            <input type="file" name="cover_image" class="form-control" accept="image/*">
            @if($book->cover_path)
                <small style="color: var(--success-color);">Current cover uploaded.</small>
            @endif
        </div>
        
        <div class="flex gap-4">
            <div class="form-group" style="flex: 1;">
                <label>Author</label>
                <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (old('category_id', $book->category_id) == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="5" required>{{ old('description', $book->description) }}</textarea>
        </div>
        
        <div class="flex gap-4">
            <div class="form-group" style="flex: 1;">
                <label>Total Pages</label>
                <input type="number" name="pages" class="form-control" value="{{ old('pages', $book->pages) }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Total Copies</label>
                <input type="number" name="total_copies" class="form-control" value="{{ old('total_copies', $book->total_copies) }}" min="1" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Update Book</button>
    </form>
</div>
@endsection

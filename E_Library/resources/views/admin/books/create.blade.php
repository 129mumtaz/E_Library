@extends('layouts.app')

@section('title', 'Add New Book')

@section('content')
<div class="glass-panel" style="padding: 30px; max-width: 800px; margin: 0 auto;">
    <div class="flex justify-between items-center mb-4">
        <h2>Add New Book</h2>
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline">Back to List</a>
    </div>

    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        
        <div class="form-group">
            <label>Cover Image (Optional)</label>
            <input type="file" name="cover_image" class="form-control" accept="image/*">
        </div>
        
        <div class="flex gap-4">
            <div class="form-group" style="flex: 1;">
                <label>Author</label>
                <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category...</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
        </div>
        
        <div class="flex gap-4">
            <div class="form-group" style="flex: 1;">
                <label>Total Pages</label>
                <input type="number" name="pages" class="form-control" value="{{ old('pages') }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Total Copies</label>
                <input type="number" name="total_copies" class="form-control" value="{{ old('total_copies', 1) }}" min="1" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Save Book</button>
    </form>
</div>
@endsection

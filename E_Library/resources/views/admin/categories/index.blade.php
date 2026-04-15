@extends('layouts.app')

@section('title', 'Manage Categories - Admin')

@section('content')
<div class="glass-panel mb-4" style="padding: 20px;">
    <h2>Manage Categories</h2>
</div>

<div class="flex gap-4">
    <div style="flex: 1;">
        <div class="glass-panel" style="padding: 20px;">
            <h3 class="mb-4">Add New Category</h3>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Science Fiction">
                </div>
                <div class="form-group">
                    <label>Description (Optional)</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Save Category</button>
            </form>
        </div>
    </div>
    <div style="flex: 2;">
        <div class="glass-panel" style="padding: 20px;">
            <h3 class="mb-4">Category List</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Books Count</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td><span class="badge badge-blue">{{ $category->books()->count() }} Books</span></td>
                                <td>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure? This will delete all books in this category!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 12px;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">No categories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Manage Books - Admin')

@section('content')
<div class="glass-panel" style="padding: 20px; margin-bottom: 20px;">
    <div class="flex justify-between items-center">
        <h2>Manage Books</h2>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Book</a>
    </div>
</div>

<div class="glass-panel" style="padding: 20px;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Copies (Total/Avail)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                    <tr>
                        <td><strong>{{ $book->title }}</strong></td>
                        <td>{{ $book->author }}</td>
                        <td><span class="badge badge-blue">{{ $book->category->name }}</span></td>
                        <td>{{ $book->total_copies }} / <strong style="color: {{ $book->available_copies > 0 ? 'var(--success-color)' : 'var(--danger-color)' }}">{{ $book->available_copies }}</strong></td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-outline" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Delete this book?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="flex justify-center mt-6">
        {{ $books->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h2>Admin Dashboard</h2>
    <a href="{{ route('admin.books.index') }}" class="btn btn-primary">Manage Books</a>
</div>

<div class="book-grid mb-4" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
    <div class="glass-panel text-center" style="padding: 30px;">
        <h1 style="color: var(--primary-color);">{{ $stats['total_books'] }}</h1>
        <p>Total Books</p>
    </div>
    <div class="glass-panel text-center" style="padding: 30px;">
        <h1 style="color: var(--warning-color);">{{ $stats['active_borrowings'] }}</h1>
        <p>Active Borrowings</p>
    </div>
    <div class="glass-panel text-center" style="padding: 30px;">
        <h1 style="color: var(--success-color);">{{ $stats['total_users'] }}</h1>
        <p>Total Users</p>
    </div>
    <div class="glass-panel text-center" style="padding: 30px;">
        <h1 style="color: #a78bfa;">{{ $stats['total_categories'] }}</h1>
        <p>Categories</p>
    </div>
</div>

<div class="glass-panel" style="padding: 20px;">
    <h3 class="mb-4">Recent Borrowings</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Book</th>
                    <th>Borrow Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBorrowings as $b)
                    <tr>
                        <td>{{ $b->user->name }}</td>
                        <td>{{ $b->book->title }}</td>
                        <td>{{ $b->start_date }}</td>
                        <td>{{ $b->due_date }}</td>
                        <td>
                            <span class="badge {{ $b->status == 'active' ? 'badge-blue' : 'badge-green' }}">
                                {{ ucfirst($b->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No recent borrowings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

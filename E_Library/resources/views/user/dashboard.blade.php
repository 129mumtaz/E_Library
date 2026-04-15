@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="mb-4">
    <h2>Welcome back, {{ $user->name }}!</h2>
    @php
        $dueSoon = $borrowings->filter(function($b) {
            return $b->status == 'active' && \Carbon\Carbon::parse($b->due_date)->diffInDays(now()) <= 3;
        });
    @endphp
    @if($dueSoon->count() > 0)
        <div class="alert alert-warning" style="background: rgba(245, 158, 11, 0.2); border-left: 4px solid var(--warning-color); padding: 15px; margin-top: 15px;">
            <i class="fa-solid fa-bell" style="color: var(--warning-color);"></i> 
            You have {{ $dueSoon->count() }} book(s) due soon! Please return them to avoid penalties.
        </div>
    @endif
</div>

<div class="flex gap-4">
    <!-- Main Content -->
    <div style="flex-grow: 1;">
        <div class="glass-panel mb-4" style="padding: 20px;">
            <h3 class="mb-4"><i class="fa-solid fa-book-open"></i> My Borrowed Books</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Borrowed Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $b)
                            <tr>
                                <td>{{ $b->book->title }}</td>
                                <td>{{ $b->start_date }}</td>
                                <td>{{ $b->due_date }}</td>
                                <td>
                                    @if($b->status == 'active')
                                        <span class="badge badge-blue">Active</span>
                                    @else
                                        <span class="badge badge-green">Returned</span>
                                    @endif
                                </td>
                                <td>
                                    @if($b->status == 'active')
                                    <form action="{{ route('user.borrowing.return', $b->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-outline" style="padding: 4px 8px; font-size: 12px;">Return</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">You haven't borrowed any books yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div style="width: 300px; flex-shrink: 0;">
        <div class="glass-panel mb-4" style="padding: 20px;">
            <h3 class="mb-4"><i class="fa-solid fa-heart"></i> My Wishlist</h3>
            <ul style="list-style: none; padding: 0;">
                @forelse($wishlists as $w)
                    <li style="margin-bottom: 15px; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">
                        <a href="{{ route('books.show', $w->book->id) }}"><strong>{{ $w->book->title }}</strong></a>
                        <br>
                        <small style="color: #94a3b8;">{{ $w->book->category->name }}</small>
                    </li>
                @empty
                    <li>Your wishlist is empty.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

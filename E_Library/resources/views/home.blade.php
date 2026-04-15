@extends('layouts.app')

@section('title', 'Welcome to SCUBA Library')

@section('content')
<div class="hero">
    <h1 class="text-4xl font-extrabold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-purple-400">Discover a Universe of Knowledge</h1>
    <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-10">Read, borrow, and explore thousands of books in our premium digital library. Modern, seamless, and built for knowledge seekers.</p>
    
    <form action="{{ route('books.index') }}" method="GET" class="search-container">
        <div class="search-wrapper">
            <input type="text" name="search" class="search-input" placeholder="Search for books, authors, or categories..." required>
            <i class="fa-solid fa-search search-icon"></i>
        </div>
    </form>
</div>

<div class="mt-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold">Featured Books</h2>
            <p class="text-slate-400 text-sm">Our most popular and highly recommended titles</p>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-outline" style="border-radius: 10px;">
            View All <i class="fa-solid fa-arrow-right ml-2" style="font-size: 10px;"></i>
        </a>
    </div>

    <div class="book-grid">
        @foreach($featuredBooks as $book)
            <div class="book-card glass-panel flex flex-col">
                <div class="book-cover-container">
                    <img src="{{ $book->cover_path ? asset($book->cover_path) : 'https://via.placeholder.com/400x600?text='.urlencode($book->title) }}" alt="Cover" class="book-cover">
                    <div class="book-card-overlay">
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
                
                <div class="badge badge-blue">{{ $book->category->name }}</div>
                
                <div class="book-card-content">
                    <h3 class="book-title" title="{{ $book->title }}">{{ $book->title }}</h3>
                    <p class="book-author">by {{ $book->author }}</p>
                    
                    <div class="book-card-footer mt-auto">
                        <span class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full {{ $book->available_copies > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            <span class="text-xs font-semibold {{ $book->available_copies > 0 ? 'text-emerald-500' : 'text-rose-500' }}">
                                {{ $book->available_copies > 0 ? 'Available' : 'Borrowed' }}
                            </span>
                        </span>
                        <span class="text-xs text-slate-500 font-medium">{{ $book->available_copies }} left</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
.text-4xl { font-size: 3rem; line-height: 1; }
.font-extrabold { font-weight: 800; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.text-transparent { color: transparent; }
.bg-gradient-to-r { background-image: linear-gradient(to right, var(--tw-gradient-stops)); }
.from-indigo-400 { --tw-gradient-from: #818cf8; --tw-gradient-to: rgb(129 140 248 / 0); --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
.to-purple-400 { --tw-gradient-to: #c084fc; }
.mx-auto { margin-left: auto; margin-right: auto; }
.max-w-2xl { max-width: 42rem; }
.text-xl { font-size: 1.25rem; }
.ml-2 { margin-left: 0.5rem; }

/* Re-using catalog styles for consistency */
.book-card-overlay {
    position: absolute;
    inset: 0;
    background: rgba(11, 17, 32, 0.4);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition);
}
.book-card:hover .book-card-overlay { opacity: 1; }
.btn-sm { padding: 8px 16px; font-size: 12px; border-radius: 8px; }
.bg-emerald-500 { background-color: #10b981; }
.bg-rose-500 { background-color: #f43f5e; }
.text-emerald-500 { color: #10b981; }
.text-rose-500 { color: #f43f5e; }
.text-slate-400 { color: #94a3b8; }
.text-slate-500 { color: #64748b; }
.text-2xl { font-size: 1.5rem; }
.font-bold { font-weight: 700; }
</style>
@endsection

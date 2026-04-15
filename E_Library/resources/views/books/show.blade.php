@extends('layouts.app')

@section('title', $book->title . ' - SCUBA Library')

@section('content')
<div class="glass-panel" style="padding: 40px; margin-top: 20px;">
    <div class="flex gap-4">
        <div style="width: 300px; flex-shrink: 0;" class="book-cover-container">
            <img src="{{ $book->cover_path ? asset($book->cover_path) : 'https://via.placeholder.com/400x600?text='.urlencode($book->title) }}" alt="Cover" class="book-cover" style="box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        </div>
        
        <div style="flex-grow: 1;">
            <div class="badge badge-blue mb-2">{{ $book->category->name }}</div>
            <h1 class="mb-2">{{ $book->title }}</h1>
            <h3 style="color: #94a3b8; margin-bottom: 20px;">by {{ $book->author }}</h3>
            
            <p style="line-height: 1.6; margin-bottom: 30px;">
                {{ $book->description }}
            </p>
            
            <div class="flex gap-4 mb-4">
                <div>
                    <span style="color: #94a3b8; font-size: 14px;">Pages</span>
                    <br><strong>{{ $book->pages }}</strong>
                </div>
                <div>
                    <span style="color: #94a3b8; font-size: 14px;">Total Copies</span>
                    <br><strong>{{ $book->total_copies }}</strong>
                </div>
                <div>
                    <span style="color: #94a3b8; font-size: 14px;">Available</span>
                    <br><strong style="color: {{ $book->available_copies > 0 ? 'var(--success-color)' : 'var(--danger-color)' }}">{{ $book->available_copies }}</strong>
                </div>
            </div>

            <div class="flex gap-2 mt-4">
                @auth
                    @if($book->available_copies > 0)
                        <form action="{{ route('books.borrow', $book->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">Borrow Book</button>
                        </form>
                    @else
                        <button class="btn btn-danger" disabled>Unavailable</button>
                    @endif
                    
                    <form action="{{ route('books.wishlist', $book->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline" title="Add to Wishlist">
                            <i class="fa-solid fa-heart"></i> Add to Wishlist
                        </button>
                    </form>
                    
                    @if($book->available_copies > 0 && auth()->user()->borrowings()->where('book_id', $book->id)->where('status', 'active')->exists())
                        <a href="javascript:void(0)" onclick="document.getElementById('pdf-modal').style.display='flex';" class="btn btn-primary" style="background: var(--success-color);">
                            <i class="fa-solid fa-book-openReader"></i> Read Online
                        </a>
                        <a href="#" download="Sample_Book.pdf" class="btn btn-outline" style="border-color: var(--success-color); color: var(--success-color);">
                            <i class="fa-solid fa-download"></i> Download
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login to Borrow</a>
                @endauth
            </div>
        </div>
    </div>
</div>

<div class="mt-4 glass-panel" style="padding: 30px;">
    <h3>Reviews</h3>
    <hr style="border-color: var(--glass-border); margin: 15px 0;">
    
    @auth
    <form action="{{ route('books.review', $book->id) }}" method="POST" class="mb-4">
        @csrf
        <div class="flex gap-2 mb-2">
            <select name="rating" class="form-control" style="width: auto;">
                <option value="5">5 Stars</option>
                <option value="4">4 Stars</option>
                <option value="3">3 Stars</option>
                <option value="2">2 Stars</option>
                <option value="1">1 Star</option>
            </select>
        </div>
        <textarea name="comment" class="form-control mb-2" rows="3" placeholder="Write a review..."></textarea>
        <button type="submit" class="btn btn-primary">Submit Review</button>
    </form>
    @endauth

    <div class="reviews-list">
        @forelse($reviews as $review)
            <div style="padding: 15px; border-bottom: 1px solid var(--glass-border);">
                <strong>{{ $review->user->name }}</strong>
                <span class="badge badge-yellow">{{ $review->rating }} / 5</span>
                <p style="margin-top: 5px; color: #cbd5e1;">{{ $review->comment }}</p>
                <small style="color: #64748b;">{{ $review->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p>No reviews yet.</p>
        @endforelse
    </div>
</div>

<!-- PDF Modal Component -->
<div id="pdf-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; justify-content:center; align-items:center;">
    <div style="width: 80%; height: 90%; background: #fff; border-radius: 8px; overflow: hidden; position: relative;">
        <button onclick="document.getElementById('pdf-modal').style.display='none';" style="position: absolute; top: 10px; right: 20px; background: red; color: white; border: none; padding: 5px 15px; border-radius: 5px; cursor: pointer; z-index: 10;">Close Viewer</button>
        <iframe src="https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf" style="width:100%; height:100%; border:none;"></iframe>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Catalog - SCUBA Library')

@section('content')
@php
    function getCategoryIcon($name) {
        $name = strtolower($name);
        if (str_contains($name, 'science')) return 'fa-flask';
        if (str_contains($name, 'tech')) return 'fa-microchip';
        if (str_contains($name, 'fiction')) return 'fa-book-open';
        if (str_contains($name, 'history')) return 'fa-landmark';
        if (str_contains($name, 'business')) return 'fa-briefcase';
        if (str_contains($name, 'art')) return 'fa-palette';
        if (str_contains($name, 'mystery')) return 'fa-user-secret';
        if (str_contains($name, 'kid') || str_contains($name, 'child')) return 'fa-child';
        return 'fa-book';
    }
@endphp

<div class="glass-panel mb-4" style="padding: 20px;">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold">Book Catalog</h2>
            <p class="text-slate-400 text-sm">Explore our curated collection of knowledge</p>
        </div>
        
        <form action="{{ route('books.index') }}" method="GET" class="flex flex-wrap items-center gap-4" id="filter-form">
            <!-- Modern Category Dropdown -->
            <div class="custom-select-container" id="category-dropdown">
                <div class="custom-select-trigger">
                    <span class="placeholder flex items-center gap-2">
                        @php
                            $currentCat = $categories->where('slug', request('category'))->first();
                        @endphp
                        @if($currentCat)
                            <i class="fa-solid {{ getCategoryIcon($currentCat->name) }}"></i>
                            {{ $currentCat->name }}
                        @else
                            <i class="fa-solid fa-layer-group"></i>
                            All Categories
                        @endif
                    </span>
                    <i class="fa-solid fa-chevron-down arrow"></i>
                </div>
                <div class="custom-select-options">
                    <div class="custom-option {{ !request('category') ? 'active' : '' }}" data-value="">
                        <i class="fa-solid fa-layer-group"></i> All Categories
                    </div>
                    @foreach($categories as $cat)
                        <div class="custom-option {{ request('category') == $cat->slug ? 'active' : '' }}" data-value="{{ $cat->slug }}">
                            <i class="fa-solid {{ getCategoryIcon($cat->name) }}"></i> {{ $cat->name }}
                        </div>
                    @endforeach
                </div>
                <input type="hidden" name="category" id="category-input" value="{{ request('category') }}">
            </div>
            
            <div class="search-wrapper" style="max-width: 250px;">
                <input type="text" name="search" class="search-input" placeholder="Search books..." value="{{ request('search') }}" style="padding: 10px 15px 10px 45px; font-size: 14px; border-radius: 12px; height: 46px;">
                <i class="fa-solid fa-search search-icon" style="left: 15px; font-size: 14px;"></i>
            </div>
            
            <button type="submit" class="btn btn-primary" style="height: 46px; padding: 0 24px;">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
        </form>
    </div>
</div>

<div style="padding: 0 20px;">
    <div class="book-grid">
        @forelse($books as $book)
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
        @empty
            <div class="glass-panel text-center" style="grid-column: 1 / -1; padding: 100px 40px;">
                <div class="bg-indigo-500/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-magnifying-glass" style="font-size: 32px; color: var(--primary-color);"></i>
                </div>
                <h3 class="text-xl">No books found</h3>
                <p style="color: #94a3b8; margin-top: 10px;">We couldn't find any books matching your search. Try different keywords or categories.</p>
            </div>
        @endforelse
    </div>
</div>

<div class="flex justify-center mt-8">
    {{ $books->links('vendor.pagination.custom') }}
</div>

<style>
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
.mb-8 { margin-bottom: 2rem; }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dropdown = document.getElementById('category-dropdown');
    const trigger = dropdown.querySelector('.custom-select-trigger');
    const optionsMenu = dropdown.querySelector('.custom-select-options');
    const input = document.getElementById('category-input');
    const form = document.getElementById('filter-form');

    // Portal: Move options to body to escape parent clipping
    document.body.appendChild(optionsMenu);

    function updateMenuPosition() {
        if (!optionsMenu.classList.contains('open')) return;
        
        const rect = trigger.getBoundingClientRect();
        optionsMenu.style.width = `${rect.width}px`;
        optionsMenu.style.left = `${rect.left}px`;
        optionsMenu.style.top = `${rect.bottom + 5}px`;
    }

    // Toggle dropdown
    trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = dropdown.classList.toggle('open');
        optionsMenu.classList.toggle('open');
        
        if (optionsMenu.classList.contains('open')) {
            updateMenuPosition();
        }
    });

    // Handle option selection
    optionsMenu.querySelectorAll('.custom-option').forEach(option => {
        option.addEventListener('click', (e) => {
            e.stopPropagation();
            const value = option.dataset.value;
            const html = option.innerHTML;
            
            // Update UI
            trigger.querySelector('.placeholder').innerHTML = html;
            input.value = value;
            
            // Visual feedback
            optionsMenu.querySelectorAll('.custom-option').forEach(opt => opt.classList.remove('active'));
            option.classList.add('active');
            
            // Close and submit
            dropdown.classList.remove('open');
            optionsMenu.classList.remove('open');
            form.submit();
        });
    });

    // Sync position on scroll/resize
    window.addEventListener('scroll', updateMenuPosition, true);
    window.addEventListener('resize', updateMenuPosition);

    // Close on outside click
    document.addEventListener('click', (e) => {
        if (!dropdown.contains(e.target) && !optionsMenu.contains(e.target)) {
            dropdown.classList.remove('open');
            optionsMenu.classList.remove('open');
        }
    });
});
</script>
@endsection

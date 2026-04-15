<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $borrowings = Borrowing::where('user_id', $user->id)->with('book')->latest()->get();
        $wishlists = Wishlist::where('user_id', $user->id)->with('book')->get();
        
        return view('user.dashboard', compact('user', 'borrowings', 'wishlists'));
    }

    public function borrowBook(Request $request, Book $book)
    {
        $user = Auth::user();
        
        // Check if book available
        if ($book->available_copies <= 0) {
            return back()->with('error', 'Sorry, this book is currently unavailable.');
        }

        // Limit to 3 active borrowings
        $activeBorrowings = Borrowing::where('user_id', $user->id)->where('status', 'active')->count();
        if ($activeBorrowings >= 3) {
            return back()->with('error', 'You have reached the maximum limit of 3 borrowed books.');
        }

        // Check if already borrowed
        $alreadyBorrowed = Borrowing::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'active')
            ->exists();
            
        if ($alreadyBorrowed) {
            return back()->with('error', 'You are already borrowing this book.');
        }

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'start_date' => now(),
            'due_date' => now()->addDays(14),
            'status' => 'active',
        ]);

        $book->decrement('available_copies');

        return back()->with('success', 'Book borrowed successfully! Due in 14 days.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->user_id !== Auth::id() || $borrowing->status === 'returned') {
            return back()->with('error', 'Invalid action.');
        }

        $borrowing->update([
            'status' => 'returned',
            'return_date' => now(),
        ]);

        $borrowing->book->increment('available_copies');

        return back()->with('success', 'Book returned successfully!');
    }

    public function toggleWishlist(Book $book)
    {
        $user = Auth::user();
        $wishlist = Wishlist::where('user_id', $user->id)->where('book_id', $book->id)->first();

        if ($wishlist) {
            $wishlist->delete();
            return back()->with('success', 'Removed from wishlist.');
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
            ]);
            return back()->with('success', 'Added to wishlist!');
        }
    }

    public function submitReview(Request $request, Book $book)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::updateOrCreate(
            ['user_id' => Auth::id(), 'book_id' => $book->id],
            ['rating' => $request->rating, 'comment' => $request->comment]
        );

        return back()->with('success', 'Review submitted successfully!');
    }

    public function profile()
    {
        return view('user.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }
}

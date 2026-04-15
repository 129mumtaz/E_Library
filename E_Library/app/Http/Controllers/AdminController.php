<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_users' => User::count(),
            'active_borrowings' => Borrowing::where('status', 'active')->count(),
            'total_categories' => Category::count(),
        ];

        $recentBorrowings = Borrowing::with(['user', 'book'])->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentBorrowings'));
    }

    public function index()
    {
        $books = Book::with('category')->latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'pages' => 'required|integer',
            'total_copies' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverName = time() . '_' . $request->file('cover_image')->getClientOriginalName();
            $request->file('cover_image')->move(public_path('covers'), $coverName);
            $coverPath = 'covers/' . $coverName;
        }

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'pages' => $request->pages,
            'total_copies' => $request->total_copies,
            'available_copies' => $request->total_copies,
            'cover_path' => $coverPath,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Book added successfully!');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'pages' => 'required|integer',
            'total_copies' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $coverPath = $book->cover_path;
        if ($request->hasFile('cover_image')) {
            $coverName = time() . '_' . $request->file('cover_image')->getClientOriginalName();
            $request->file('cover_image')->move(public_path('covers'), $coverName);
            $coverPath = 'covers/' . $coverName;
            
            // Delete old cover if exists
            if ($book->cover_path && file_exists(public_path($book->cover_path))) {
                unlink(public_path($book->cover_path));
            }
        }

        $diff = $request->total_copies - $book->total_copies;

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'pages' => $request->pages,
            'total_copies' => $request->total_copies,
            'available_copies' => $book->available_copies + $diff,
            'cover_path' => $coverPath,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back()->with('success', 'Book deleted successfully!');
    }
}

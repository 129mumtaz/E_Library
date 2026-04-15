<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBooks = Book::with('category')
                             ->latest()
                             ->take(6)
                             ->get();
                             
        return view('home', compact('featuredBooks'));
    }
}

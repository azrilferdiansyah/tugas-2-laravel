<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(): View
    {
        // Ambil semua buku beserta nama author-nya
        $books = Book::with('author')->get();

        // Kirim data ke view
        return view('books.index', compact('books'));
    }
}

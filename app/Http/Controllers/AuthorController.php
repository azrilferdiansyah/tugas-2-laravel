<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(): View
    {
        // Ambil semua author + jumlah buku
        $authors = Author::withCount('books')->get();

        // Kirim data ke view
        return view('authors.index', compact('authors'));
    }
}

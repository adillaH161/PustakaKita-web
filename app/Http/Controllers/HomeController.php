<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Buku;

class HomeController extends Controller
{
    public function index()
    {
        // Get categories dengan count buku - optimized query
        $categories = Kategori::withCount('buku')
            ->orderBy('nama')
            ->get();

        // Data buku untuk "For You" - dari database
        $books = Buku::inRandomOrder()
            ->limit(6)
            ->get();

        // Data buku trending - from database
        $trendingBooks = Buku::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('index', compact('categories', 'books', 'trendingBooks'));
    }

    public function allKategori()
    {
        $kategoris = Kategori::withCount('buku')
            ->orderBy('nama')
            ->paginate(12);

        return view('buku.kategori', compact('kategoris'));
    }

    public function kategoriBuku($kategoriId)
    {
        $kategori = Kategori::findOrFail($kategoriId);
        $books = $kategori->buku()->paginate(12);

        return view('kategori.buku', compact('kategori', 'books'));
    }
}

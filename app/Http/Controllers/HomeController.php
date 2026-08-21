<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Official;
use App\Models\Potential;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = \App\Models\Slider::orderBy('order_number')->get();
        $articles = \App\Models\Article::latest('published_at')->take(3)->get();
        $agendas = \App\Models\Agenda::orderBy('date', 'desc')->take(4)->get();
        
        // Fetch demographic or provide fallback data
        $demographic = \App\Models\Demographic::first() ?? new \App\Models\Demographic([
            'total_population' => 1819,
            'male_population' => 868,
            'female_population' => 951,
        ]);
        
        return view('welcome', compact('sliders', 'articles', 'agendas', 'demographic'));
    }

    public function profil()
    {
        $profiles = \App\Models\Profile::all()->keyBy('type');
        return view('pages.profil', compact('profiles'));
    }

    public function sotk()
    {
        $officials = \App\Models\Official::orderBy('order_number')->get();
        return view('pages.sotk', compact('officials'));
    }

    public function lingkungan()
    {
        $lingkungans = \App\Models\Lingkungan::all();
        $demographic = \App\Models\Demographic::first();
        $totalPopulation = $demographic && $demographic->total_population > 0 ? $demographic->total_population : 1819;
        
        return view('pages.lingkungan', compact('lingkungans', 'totalPopulation'));
    }

    public function potensi()
    {
        $potentials = \App\Models\Potential::latest()->get();
        return view('pages.potensi', compact('potentials'));
    }

    public function kkn()
    {
        return view('pages.kkn');
    }

    public function berita()
    {
        $articles = \App\Models\Article::latest('published_at')->paginate(9);
        return view('pages.berita', compact('articles'));
    }

    public function beritaShow($slug)
    {
        $article = \App\Models\Article::where('slug', $slug)->firstOrFail();
        return view('pages.berita_show', compact('article'));
    }
}

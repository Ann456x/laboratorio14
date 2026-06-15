<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class KillerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $url = $search 
            ? "https://rickandmortyapi.com/api/character/?name=" . urlencode($search)
            : "https://rickandmortyapi.com/api/character";

        $response = Http::get($url);
        $data = $response->json();

        $characters = $data['results'] ?? [];

        return view('store.killers', compact('characters', 'search'));
    }
}
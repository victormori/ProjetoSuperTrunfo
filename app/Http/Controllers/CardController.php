<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cards = Card::all();

        return view('card.index', compact(['cards']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('card.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:255'],
            'strenght' => ['required', 'numeric'],
            'speed' => ['required', 'numeric'],
            'technique' => ['required', 'numeric'],
            'defense' => ['required', 'numeric'],
            'file' => ['required', 'file', 'mimes:jpg,png,jpeg']
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        $card =  new Card();
        $card->name = $request->name;
        $card->strenght = $request->name;
        $card->speed = $request->name;
        $card->technique = $request->name;
        $card->defense = $request->name;
        $card->filepath = $path;
        $card->active = true;

        $card->save();

        return redirect()->route('card.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

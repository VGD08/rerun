<?php

namespace App\Http\Controllers;

use App\Models\game;
use App\Http\Requests\StoregameRequest;
use App\Http\Requests\UpdategameRequest;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $spelletjes = Game::all();
    return view('games', compact('spelletjes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create',);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoregameRequest $request)
    {
        $validated = $request->validate([
            "name"=> "required",
            "price"=> "required",
        ]);

        Game::created($validated);
        return view('users', compact(var_name: "username"));
    }

    /**
     * Display the specified resource.
     */
    public function show(game $game)
    {
        return view('create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(game $game)
    {
        dd($game);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdategameRequest $request, game $game)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(game $game)
    {
        //
    }
}

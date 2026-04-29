<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Truck;
use Illuminate\Http\Request;

class TruckController extends Controller
{
    public function create()
    {
        return view('truck.create');
    }

    public function store(Request $request)
    {
        // STEP 1: create or get demo user
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => bcrypt('123456')
            ]
        );

        // STEP 2: create truck for that user
        $user->trucks()->create([
            'name' => $request->name,
            'number' => $request->number,
        ]);

        return "Truck Saved!";
    }

    public function index()
    {
        // STEP 3: get same user
        $user = User::where('email', 'demo@example.com')->first();

        $trucks = $user ? $user->trucks : [];

        return view('truck.list', compact('trucks'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        Location::create([
            'user_id' => Auth::id(),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return response()->json(['status' => 'success']);
    }

    /**
     * Display a listing of user locations for admin.
     */
    public function index(Request $request)
    {
        $users = User::all();
        $userId = $request->user_id;
        $date = $request->date ?? today()->format('Y-m-d');

        $query = Location::with('user');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($date) {
            $query->whereDate('created_at', $date);
        }

        $locations = $query->orderBy('created_at', 'asc')->get();

        return view('admin.locations.index', compact('users', 'locations', 'userId', 'date'));
    }
}

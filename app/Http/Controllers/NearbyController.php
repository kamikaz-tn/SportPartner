<?php

namespace App\Http\Controllers;

use App\Models\SportSpot;
use Illuminate\Http\Request;

class NearbyController extends Controller
{
    public function index(Request $request)
    {
        $query = SportSpot::query();

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->string('city') . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        $spots = $query->orderBy('city')->get();
        $cities = SportSpot::query()->distinct()->pluck('city');

        return view('nearby.index', [
            'spots' => $spots,
            'cities' => $cities,
            'filters' => $request->only(['city', 'type']),
        ]);
    }
}

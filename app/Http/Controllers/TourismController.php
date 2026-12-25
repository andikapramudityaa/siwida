<?php

namespace App\Http\Controllers;

use App\Models\Tourism;

class TourismController extends Controller
{
    public function getTourism(Tourism $tourism)
    {
        return view('tourism', [
            'pageTitle' => $tourism->name,
            'tourism' => $tourism->load('village'),
            'related' => Tourism::with('village')
                ->where('village_id', $tourism->village_id)
                ->whereKeyNot($tourism->getKey())
                ->latest()
                ->limit(3)
                ->get(),
        ]);
    }
}

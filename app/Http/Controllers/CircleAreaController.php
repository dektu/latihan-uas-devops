<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CircleAreaController extends Controller
{
    public function calculate(Request $request)
    {
        $data = $request->validateWithBag('circleArea', [
            'r' => 'required|numeric|gt:0',
        ], [
            'r.gt' => 'Jari-jari (r) harus lebih dari 0.',
        ]);

        $r = (float) $data['r'];

        return redirect('/')->with('circle_area_result', [
            'r' => $r,
            'luas' => round(M_PI * $r * $r, 2),
            'keliling' => round(2 * M_PI * $r, 2),
        ]);
    }
}
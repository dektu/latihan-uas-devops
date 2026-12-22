<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SquareRootController extends Controller
{
    public function calculate(Request $request)
    {
        $data = $request->validateWithBag('squareRoot', [
            'x' => 'required|numeric|min:0',
        ], [
            'x.min' => 'Nilai x tidak boleh negatif.',
        ]);

        $x = (float) $data['x'];
        $hasil = rtrim(rtrim(number_format(sqrt($x), 4, '.', ''), '0'), '.');

        return redirect('/')->with('square_root_result', [
            'x' => $x,
            'hasil' => $hasil,
        ]);
    }
}
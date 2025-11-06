<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes pour le projet INSTAT
|--------------------------------------------------------------------------
*/

Route::get('madagascar', function () {
    try {
        $population = DB::table('population')->orderByDesc('year')->first();
        $pib = DB::table('pib')->orderByDesc('year')->first();
        $inflation = DB::table('inflation')->orderByDesc('year')->first();

        $data = [
            [
                'nom' => 'Population',
                'valeur' => $population ? number_format($population->value, 0, ',', ' ') : 'N/A',
                'annee' => $population ? $population->year : 'N/A',
                'unite' => 'habitants',
            ],
            [
                'nom' => 'PIB',
                'valeur' => $pib ? number_format($pib->value, 0, ',', ' ') : 'N/A',
                'annee' => $pib ? $pib->year : 'N/A',
                'unite' => 'USD',
            ],
            [
                'nom' => 'Inflation',
                'valeur' => $inflation ? $inflation->value . ' %' : 'N/A',
                'annee' => $inflation ? $inflation->year : 'N/A',
                'unite' => 'pourcentage',
            ],
        ];

        return response()->json($data);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('contact', function (Request $request) {
    DB::table('contacts')->insert([
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'message' => $request->input('message'),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return response()->json(['success' => true, 'message' => 'Message envoyé avec succès !']);
});

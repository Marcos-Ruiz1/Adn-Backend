<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Negocios\AdnNegocio;

class AdnController extends Controller
{
    public function hasMutation(Request $request, AdnNegocio $adnNegocio)
    {
        // Validate input: array of strings
        $data = $request->validate([ 'adnSecuencia' => ['required', 'array'], ]);

        $hasMutation = $adnNegocio->hasMutation($data['adnSecuencia']);
        if ($hasMutation) {
            return response()->json(
                ['message' => 'Mutation detected'],
                200
            );
        }
        return response()->json(
            ['message' => 'No mutation detected'],
            403
        );
    }
}

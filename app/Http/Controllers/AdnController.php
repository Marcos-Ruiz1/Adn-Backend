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

        $result = $adnNegocio->hasMutation($data['adnSecuencia']);

        return response()->json([
            'result' => $result
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Negocios\AdnNegocio;
use App\Persistencias\AdnPersistencia;

class AdnController extends Controller
{
    public function hasMutation(Request $request, AdnNegocio $adnNegocio)
    {
        try {

            $data = $request->validate([
                'adnSecuencia' => ['required', 'array'],
            ]);

            $hasMutation = $adnNegocio->esMutacion($data['adnSecuencia']);
            if ($hasMutation) {
                return response()->json([
                    'message' => 'Mutation detected'
                ], 200);
            }
            return response()->json([
                'message' => 'No mutation detected'
            ], 403);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Datos inválidos',
                'details' => $e->errors()
            ], 400);

        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => 'Formato de ADN inválido',
                'details' => $e->getMessage()
            ], 400);

        } catch (\Exception $e) {
            $code = ($e->getCode() == 409) ? 409 : 500;
            return response()->json([
                'error' => 'Error de procesamiento',
                'details' => $e->getMessage()
            ], $code);
        }
    }

    public function stats(AdnNegocio $adnNegocio){
        $stats = $adnNegocio->obtenerStats();
        return response()->json($stats, 200);
    }

    public function list(AdnNegocio $adnNegocio){
        $listadosUltimosRegistros = $adnNegocio->obtenerUltimosListados();
        return response()->json($listadosUltimosRegistros, 200);
    }
}

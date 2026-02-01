<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Negocios\AdnNegocio;
use App\Persistencias\AdnPersistencia;

class AdnController extends Controller
{
    /**
     * Servicio para verificar si un ADN tiene mutación
     * @param Request $request la secuencia del Adn a verificar
     * @param AdnNegocio $adnNegocio inyección de la capa de negocio
     * @return \Illuminate\Http\JsonResponse un json con status 200 o 403
     */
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

    /**
     * Servicio para consultar las stats de los Adn's
     * @param AdnNegocio $adnNegocio inyección de capa de negocio
     * @return \Illuminate\Http\JsonResponse json con las stats
     */
    public function stats(AdnNegocio $adnNegocio){
        $stats = $adnNegocio->obtenerStats();
        return response()->json($stats, 200);
    }

    /**
     * Servicio para consultar el listado de las últimas 10 peticiones
     * @param AdnNegocio $adnNegocio inyección de capa de negocio
     * @return \Illuminate\Http\JsonResponse json con la lista de las últimas 10 peticiones
     */
    public function list(AdnNegocio $adnNegocio){
        $listadosUltimosRegistros = $adnNegocio->obtenerUltimosListados();
        return response()->json($listadosUltimosRegistros, 200);
    }
}

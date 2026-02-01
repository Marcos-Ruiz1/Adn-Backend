<?php

namespace App\Persistencias;
use App\Modelos\Adn;

Class AdnPersistencia
{
    /**
     * guardar() registra el Adn en la base de datos
     * @param Adn $adn EL Adn que se guardará en la base de datos
     * @return bool regresa true en caso de registro exitoso, false caso contrario
     */
    public function guardar(Adn $adn): bool
    {
        try {
            return $adn->save();
        } catch (Exception $e) {
            Log::error("Error al persistir el objeto Adn: " . $e->getMessage());
            return false;
        }
    }

    /**
     * existeSecuenciaAdn() valida si la sencuencia de Adn es única en nuestro sistema
     * @param string $sequence la secuencia de Adn que será evaluada
     * @return bool regresa true si existe, false caso contrario
     */
    public function existeSecuenciaAdn(string $sequence): bool
    {
        return Adn::where('sequence', $sequence)->exists();
    }

    /**
     * obtenerStats() regresa un combinado del número de ADN's con mutación, sin mutación y un ratio entre estas
     * dos variables
     * @return array el sumario de el número de ADN's con mutación, sin mutación y el ratio.
     */
    public function obtenerStats(): array
    {
        $stats = Adn::selectRaw('
        SUM(CASE WHEN "hasMutation" = true THEN 1 ELSE 0 END) as count_mutations,
        SUM(CASE WHEN "hasMutation" = false THEN 1 ELSE 0 END) as count_no_mutation
    ')->first();

        $countMutations = (int) $stats->count_mutations;
        $countNoMutation = (int) $stats->count_no_mutation;

        $total = $countMutations + $countNoMutation;

        return [
            'count_mutations' => $countMutations,
            'count_no_mutation' => $countNoMutation,
            'ratio' => $total > 0 ? $countMutations / $total : 0
        ];
    }

    /**
     * obtenerUltimosListados() regresa un listado de los 10 ultimos registros en la base de datos de los ADN's
     * @return array el sumario de los últimos 10 registros de ADN con su resultado
     */
    public function obtenerUltimosListados(): array
    {
        return Adn::query()
            ->select([
                'sequence',
                'hasMutation',
                'created_at',
            ])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($adn) {
                return [
                    'sequence' => $adn->sequence, // raw from DB
                    'has_mutation' => (bool) $adn->hasMutation,
                    'created_at' => $adn->created_at->toISOString(),
                ];
            })
            ->toArray();
    }



}

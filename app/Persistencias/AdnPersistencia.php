<?php

namespace App\Persistencias;

Class AdnPersistencia
{
    /**
     * Guardar() registra el Adn en la base de datos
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


}

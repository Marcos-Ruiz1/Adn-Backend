<?php
namespace App\Negocios;

class AdnNegocio
{
    //Carácteres válidos en las secuencia de ADN
    private const VALID_CHARS = ['A', 'T', 'C', 'G'];
    //El tamaño de las secuencias del ADN
    private const SEQ_LENGTH = 4;

    /**
     * hasMutation() valida sí el ADN tiene una mutación.
     * @param array $secuenciaAdn la secuencia del ADN que será revisada
     * @return bool true cuando tenga el ADN tenga mutación, false caso contrario
     */
    public function hasMutation(array $secuenciaAdn): bool
    {
        $this->validateADN($secuenciaAdn);

        $matrix = array_map('str_split', $secuenciaAdn);
        $n = count($matrix);
        $matches = 0;

        for ($row = 0; $row < $n; $row++) {
            for ($col = 0; $col < $n; $col++) {
                $char = $matrix[$row][$col];

                // Horizontal
                if ($this->check($matrix, $row, $col, 0, 1)) $matches++;
                // Vertical
                if ($this->check($matrix, $row, $col, 1, 0)) $matches++;
                // Diagonal
                if ($this->check($matrix, $row, $col, 1, 1)) $matches++;
                // Diagonal
                if ($this->check($matrix, $row, $col, 1, -1)) $matches++;

                if ($matches >= 2) {
                    return true; // mutation detected early
                }
            }
        }

        return false;
    }

    /**
     * check() revisa sí existe una sequencia de los mismos carácteres en una dirección: Vertical, horizontal, diagonales
     * @param array $matrix la matriz que representa la secuencia del ADN para trabajar más fácil con ella
     * @param int $row el indice inicial de la fila
     * @param int $col el indice inicial de la columna
     * @param int $rowDir la dirección del incremento de la fila
     * @param int $colDir la dirección del incremento de la columna
     * @return bool regresa true sí la secuencia es válida, false en caso contrario
     */
    private function check(array $matrix, int $row, int $col, int $rowDir, int $colDir): bool
    {
        $n = count($matrix);
        $char = $matrix[$row][$col];

        for ($i = 1; $i < self::SEQ_LENGTH; $i++) {
            $r = $row + $rowDir * $i;
            $c = $col + $colDir * $i;

            if ($r < 0 || $c < 0 || $r >= $n || $c >= $n) {
                return false;
            }

            if ($matrix[$r][$c] !== $char) {
                return false;
            }
        }

        return true;
    }

    /**
     * validateADN() revisa el formato de la secuencia del ADN para que sea uno válido
     * @param array $secuenciaAdn secuencia de ADN a validar
     * @return void
     */
    private function validateADN(array $secuenciaAdn): void
    {
        $n = count($secuenciaAdn);

        foreach ($secuenciaAdn as $row) {
            if (strlen($row) !== $n) {
                throw new InvalidArgumentException('ADN debe ser NxN');
            }

            foreach (str_split($row) as $char) {
                if (!in_array($char, self::VALID_CHARS, true)) {
                    throw new InvalidArgumentException('Carácter invalido de ADN');
                }
            }
        }
    }


}

<?php
namespace App\Negocios;
use App\Persistencias\AdnPersistencia;
use App\Modelos\Adn;
use Exception;

class AdnNegocio
{
    //Carácteres válidos en las secuencia de ADN
    private const VALID_CHARS = ['A', 'T', 'C', 'G'];
    //El tamaño de las secuencias del ADN
    private const SEQ_LENGTH = 4;
    private AdnPersistencia $persistencia;

    public function __construct()
    {
        $this->persistencia = new AdnPersistencia();
    }

    /**
     * hasMutation() valida sí el ADN tiene una mutación.
     * @param array $secuenciaAdn la secuencia del ADN que será revisada
     * @return bool true cuando tenga el ADN tenga mutación, false caso contrario
     */
    public function esMutacion(array $secuenciaAdn): bool
    {
        //Validar el formato de la secuencia del Adn
        $this->validarFormatoADN($secuenciaAdn);

        //Validar que no existe la sencuencia en nuestra base de datos
        $stringSecuencia = implode(',', $secuenciaAdn);

        if ($this->validarExistenciaAdn($stringSecuencia)) {
            throw new Exception("La secuencia de ADN ya ha sido procesada anteriormente.", 409);
        }

        $matrix = array_map('str_split', $secuenciaAdn);
        $n = count($matrix);
        $matches = 0;
        $hasMutationResult = false;

        for ($row = 0; $row < $n; $row++) {
            for ($col = 0; $col < $n; $col++) {
                // Horizontal, Vertical, Diagonales
                if ($this->revisarMatriz($matrix, $row, $col, 0, 1)) $matches++;
                if ($this->revisarMatriz($matrix, $row, $col, 1, 0)) $matches++;
                if ($this->revisarMatriz($matrix, $row, $col, 1, 1)) $matches++;
                if ($this->revisarMatriz($matrix, $row, $col, 1, -1)) $matches++;

                if ($matches >= 2) {
                    $hasMutationResult = true;
                    break 2; // Salir de ambos bucles si ya detectamos mutación
                }
            }
        }

        //Persiste el Adn en la base de datos sí es correcta la validación
        $adnModel = new Adn();
        $adnModel->sequence = $stringSecuencia;
        $adnModel->hasMutation = $hasMutationResult;

        $this->persistencia->guardar($adnModel);

        return $hasMutationResult;
    }

    /**
     * revisarMatriz() revisa sí existe una sequencia de los mismos carácteres en una dirección: Vertical, horizontal, diagonales
     * @param array $matrix la matriz que representa la secuencia del ADN para trabajar más fácil con ella
     * @param int $row el indice inicial de la fila
     * @param int $col el indice inicial de la columna
     * @param int $rowDir la dirección del incremento de la fila
     * @param int $colDir la dirección del incremento de la columna
     * @return bool regresa true sí la secuencia es válida, false en caso contrario
     */
    private function revisarMatriz(array $matrix, int $row, int $col, int $rowDir, int $colDir): bool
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
     * validarFormatoAdn() revisa el formato de la secuencia del ADN para que sea uno válido
     * @param array $secuenciaAdn secuencia de ADN a validar
     * @return void
     */
    private function validarFormatoAdn(array $secuenciaAdn): void
    {
        $n = count($secuenciaAdn);

        foreach ($secuenciaAdn as $row) {
            if (strlen($row) !== $n) {
                throw new InvalidArgumentException('ADN debe ser NxN');
            }

            foreach (str_split($row) as $char) {
                if (!in_array(strtoupper($char), self::VALID_CHARS, true)) {
                    throw new InvalidArgumentException('Carácter invalido de ADN');
                }
            }
        }
    }

    /**
     * validarExistenciaAdn() función que valida que una secuencia de adn existe en la bd
     * @param string $secuenciaAdn la secuencia que será validada en la bd
     * @return bool true en caso de encontrar la secuencia de adn en la bd, false caso contrario
     */
    private function validarExistenciaAdn(string $secuenciaAdn): bool
    {
        return $this->persistencia->existeSecuenciaAdn($secuenciaAdn);
    }

    /**
     * obtenerStats() función que obtiene un sumario de los ADN'S que están mutados, no mutados.
     * @return array sumario de las stats en la base de datos
     */
    public function obtenerStats(): array{
        return $this->persistencia->obtenerStats();
    }

    /**
     * obtenerUltimosListados() esta regresa los últimos 10 registros en la base de datos junto
     * con su estado de mutación o no mutación.
     * @return array  un arreglo con los últimos 10 registros en la base de datos.
     */
    public function obtenerUltimosListados(): array
    {
        $registros = $this->persistencia->obtenerUltimosListados();

        return array_map(function (array $registro) {
            return [
                'sequence' => $this->parsearSecuenciaStringAdn($registro['sequence']),
                'has_mutation' => $registro['has_mutation'],
                'created_at' => $registro['created_at'],
            ];
        }, $registros);
    }

    /**
     * parsearSecuenciaStringAdn() está converte un string en el formato deseado como arreglo
     * @param string $secuenciaAdn el string que será formateado a la estructura que se necesita de el
     * @return array las secuencias de adn convertidas a su estado original como arreglo de strings
     */
    private function parsearSecuenciaStringAdn(string $secuenciaAdn): array
    {
        return explode(',', $secuenciaAdn);
    }

}

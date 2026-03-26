<?php

class CalculadoraDesconto
{

    public function calcular(float $valor, float $percentual): float
    {
        if ($valor < 0) {
            throw new InvalidArgumentException("O valor não pode ser negativo");
        }

        if ($percentual < 0) {
            throw new InvalidArgumentException("O percentual não pode ser negativo");
        }
        if ($percentual > 100) {
            throw new InvalidArgumentException("O percentual não pode ser maior que 100");
        }
        
        
        return round($valor - ($valor * $percentual / 100),2);
    }
}
?>
<?php
use PHPUnit\Framework\TestCase;
require_once("./classes/CalculadoraDesconto.php");
// Não esqueça do require com o caminho do seu arquivo.
class CalculadoraDescontoTest extends TestCase
{
    public function testCalculaDescontoCorretamente()
    {
        $calc = new CalculadoraDesconto();
        $resultado = $calc->calcular(100, 10);
        $this->assertEquals(90, $resultado);
    }
    public function testNaoAplicaDescontoQuandoPercentualZero()
    {
        $calc = new CalculadoraDesconto();
        $resultado = $calc->calcular(200, 0);
        $this->assertEquals(200, $resultado);
    }

    public function testAplicaDescontoMaximo()
    {
        $calc = new CalculadoraDesconto();
        $resultado = $calc->calcular(150, 100);
        $this->assertEquals(0, $resultado);
    }

    public function testLancaExcecaoQuandoValorNegativo()
    {
        $this->expectException(InvalidArgumentException::class);
        $calc = new CalculadoraDesconto();
        $calc->calcular(-100, 10);
    }

    public function testLancaExcecaoQuandoPercentualNegativo()
    {
        $this->expectException(InvalidArgumentException::class);
        $calc = new CalculadoraDesconto();
        $calc->calcular(100, -5);
    }
    
    public function testLancaExcecaoQuandoPercentualMaiorQueCem()
    {
        $this->expectException(InvalidArgumentException::class);
        $calc = new CalculadoraDesconto();
        $calc->calcular(100, 150);
    }


    //EssA
    public function testResultadoComDecimal()
    {
        $calc = new CalculadoraDesconto();
        $resultado = $calc->calcular(99.90, 10);
        $this->assertEquals(89.91, $resultado, '', 0.01);
    }
}
?>

<?php
use PHPUnit\Framework\TestCase;
require_once("./classes/Produto.php");

class ProdutoTest extends TestCase
{
    public function testNomeVazio()
    {
        $this->expectException(InvalidArgumentException::class);
        $p = new Produto("", 2, 10);
    }
    public function testPrecoInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $p = new Produto("Banana", -2, 10);
    }
    public function testEstoqueInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $p = new Produto("banana", 2, -10);
    }
    public function testTemEstoque()
    {
        $p = new Produto("Caneta", 100.0, 1);
        $resposta = $p->temEstoque();
        $this->assertTrue($resposta);
    }
    public function testNaoTemEstoque()
    {
        $p = new Produto("Caneta", 100.0, 0);
        $resposta = $p->temEstoque();
        $this->assertFalse($resposta);
    }
    public function testReducaoValida()
    {
       $p = new Produto("Caneta", 100.0, 2);
       $reducao = $p->reduzirEstoque(1);
       $this->assertTrue($p->temEstoque());
    }
     public function testReducaoInvalida()
    {
       $this->expectException(InvalidArgumentException::class);
       $p = new Produto("Caneta", 100.0, 1);
       $p->reduzirEstoque(-1);
    }
     public function testReducaoMaiorQueEstoque()
    {
       $this->expectException(RuntimeException::class);
       $p = new Produto("Caneta", 100.0, 1);
       $p->reduzirEstoque(2);  
    }
     public function testAplicaDescontoCorretamente()
    {
        $produto = new Produto("Caneta", 100.0, 1);
        $resultado = $produto->aplicarDesconto(10);
        $this->assertEquals(90, $resultado);
    }

     public function testAplicaDescontoZero()
    {
        $produto = new Produto("Caneta", 100.0, 1);
        $DescontoMin = $produto->aplicarDesconto(0);
        $this->assertEquals(100.0, $DescontoMin);
    }
 
    public function testAplicaDescontoMaximo()
    {
        $produto = new Produto("Caneta", 100.0, 1);
        $DescontoMax = $produto->aplicarDesconto(100);
        $this->assertEquals(0.0, $DescontoMax);
    }
    public function testAplicarDescontoNegativo()
    {
        $p = new Produto("Maça", 18, 1);
        $this->expectException(InvalidArgumentException::class);
        $p->aplicarDesconto(-35);     
    } 
    public function testAplicarDescontoInvalido()
    {
        $p = new Produto("Maça", 18, 1);
        $this->expectException(InvalidArgumentException::class);
        $p->aplicarDesconto(101);     
    } 

}

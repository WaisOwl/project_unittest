<?php 
require_once 'MathSums.php';
use PHPUnit\Framework\TestCase;

class MathSumsTest extends TestCase{

    public function testsum15(){
        $suma=new MathSums();
        $resultado=$suma->sumIntegers(15); // $resultado=120
        $this->assertEquals(120, $resultado);
    }

    public function testsum6(){
        $suma=new MathSums();
        $resultado=$suma->sumIntegers(6); 
        $this->assertEquals(20,$resultado);
    }
}
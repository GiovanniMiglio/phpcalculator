<?php
trait Calculator 
{
    public function sum($a, $b) {
  return $a + $b;
}

public function sub($a, $b) {
  return $a - $b;
}

public function mol($a, $b) {
  return $a * $b;
}

public function div($a, $b) {
  return $a / $b;
}

public function sqr($a){
  return sqrt($a);
}
    
}
Class Rettangolo {
    use Calculator;
    private $base;
    private $altezza;

    public function __construct($base, $altezza) {
        $this->base = $base;
        $this->altezza = $altezza;
    }

    public function area() {
        return $this->mol($this->base, $this->altezza);
    }

    public function perimetro() {
        return $this->mol(2, $this->sum($this->base, $this->altezza));
    }
    public function diagonale() {
        return $this->sqr($this->sum($this->mol($this->base, $this->base), $this->mol($this->altezza, $this->altezza)));
    }
}
$rettangolo = new Rettangolo(4, 3);
echo "Area: " . $rettangolo->area() . "\n"; 
echo "Perimetro: " . $rettangolo->perimetro() . "\n";
echo "Diagonale: " . $rettangolo->diagonale() . "\n";
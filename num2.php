<?php
class QuadraticEquation {
    // Private data fields
    private $a;
    private $b;
    private $c;

    // Constructor
    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    // Getter methods
    public function getA() {
        return $this->a;
    }

    public function getB() {
        return $this->b;
    }

    public function getC() {
        return $this->c;
    }

    // Get discriminant (b^2 - 4ac)
    public function getDiscriminant() {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }

    // Get first root
    public function getRoot1() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant >= 0) {
            return (-$this->b + sqrt($discriminant)) / (2 * $this->a);
        } else {
            // Complex root
            $realPart = -$this->b / (2 * $this->a);
            $imagPart = sqrt(-$discriminant) / (2 * $this->a);
            return $realPart . " + " . $imagPart . "i";
        }
    }

    // Get second root
    public function getRoot2() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant >= 0) {
            return (-$this->b - sqrt($discriminant)) / (2 * $this->a);
        } else {
            // Complex root
            $realPart = -$this->b / (2 * $this->a);
            $imagPart = sqrt(-$discriminant) / (2 * $this->a);
            return $realPart . " - " . $imagPart . "i";
        }
    }
}

// Example usage

// Example 1: Equation with real roots (x^2 - 3x + 2 = 0)
$eq1 = new QuadraticEquation(1, -3, 2);
echo "Equation: x^2 - 3x + 2 = 0<br>";
echo "Discriminant: " . $eq1->getDiscriminant() . "<br>";
echo "Root 1: " . $eq1->getRoot1() . "<br>";
echo "Root 2: " . $eq1->getRoot2() . "<br><hr>";

// Example 2: Equation with complex roots (x^2 + x + 1 = 0)
$eq2 = new QuadraticEquation(1, 1, 1);
echo "Equation: x^2 + x + 1 = 0<br>";
echo "Discriminant: " . $eq2->getDiscriminant() . "<br>";
echo "Root 1: " . $eq2->getRoot1() . "<br>";
echo "Root 2: " . $eq2->getRoot2() . "<br>";
?>

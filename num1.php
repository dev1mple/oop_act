<?php
class Rectangle {
    // Properties
    private $width;
    private $height;

    // Constructor with default values
    public function __construct($width = 1, $height = 1) {
        $this->width = $width;
        $this->height = $height;
    }

    // Getter for Area
    public function getArea() {
        return $this->width * $this->height;
    }

    // Getter for Perimeter
    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }

    // Optional: Display rectangle info
    public function display() {
        echo "Width: " . $this->width . "<br>";
        echo "Height: " . $this->height . "<br>";
        echo "Area: " . $this->getArea() . "<br>";
        echo "Perimeter: " . $this->getPerimeter() . "<br>";
    }
}

// Example usage
$rect1 = new Rectangle(); // Default 1x1
$rect1->display();

echo "<hr>";

$rect2 = new Rectangle(5, 3); // Custom rectangle
$rect2->display();
?>

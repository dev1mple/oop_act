<?php
class Student {
    private $name;
    private $courses = []; // Array of courses
    private $courseFee = 1450; // Cost per course

    // Constructor
    public function __construct($name) {
        $this->name = $name;
    }

    // Add course
    public function addCourse($courseName) {
        if (!in_array($courseName, $this->courses)) {
            $this->courses[] = $courseName;
            echo "Course '$courseName' added for {$this->name}.<br>";
        } else {
            echo "Course '$courseName' is already enrolled.<br>";
        }
    }

    // Remove course
    public function removeCourse($courseName) {
        $key = array_search($courseName, $this->courses);
        if ($key !== false) {
            unset($this->courses[$key]);
            $this->courses = array_values($this->courses); // Reindex
            echo "Course '$courseName' removed for {$this->name}.<br>";
        } else {
            echo "Course '$courseName' not found.<br>";
        }
    }

    // Get total fee
    public function getTotalFee() {
        return count($this->courses) * $this->courseFee;
    }

    // Display student info
    public function displayInfo() {
        echo "Student Name: {$this->name}<br>";
        echo "Enrolled Courses: " . (empty($this->courses) ? "None" : implode(", ", $this->courses)) . "<br>";
        echo "Total Fee: PHP " . $this->getTotalFee() . "<br><hr>";
    }
}

// Example usage
$student1 = new Student("Juan Dela Cruz");

// Add courses
$student1->addCourse("Mathematics");
$student1->addCourse("Science");
$student1->addCourse("English");

// Remove one course
$student1->removeCourse("Science");

// Display info
$student1->displayInfo();
?>

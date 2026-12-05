<?php
// ID: 2106071
// Name: Arwa Badr

class Person {
    private string $name;

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function speak() {
        echo "Hello, my name is " . $this->name . "<br>";
    }

    public function getName(): string {
        return $this->name;
    }
}

class Professor extends Person {
    private float $salary;

    public function __construct(string $name, float $salary) {
        parent::__construct($name);
        $this->salary = $salary;
    }

    public function Teach() {
        echo "Professor " . $this->getName() . " is teaching.<br>";
    }
}

// ---------- Demo ----------
$person = new Person("Dareen");
$person->speak();
echo "Name: " . $person->getName() . "<br><br>";

$prof = new Professor("Dr. Rania", 15000.50);
$prof->speak();
echo "Name: " . $prof->getName() . "<br>";
$prof->Teach();

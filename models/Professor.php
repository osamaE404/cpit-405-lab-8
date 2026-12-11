<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
require_once __DIR__ . '/Person.php';
class Professor extends Person {
    private float $salary;
    public function __construct(string $name, float $salary) { parent::__construct($name); $this->salary = $salary; }
    public function teach(): string { return $this->getName() . " teaches Internet Applications."; }
    public function getSalary(): float { return $this->salary; }
}

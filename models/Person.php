<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
class Person {
    protected string $name;
    public function __construct(string $name) { $this->name = $name; }
    public function speak(): string { return "Hello, my name is " . $this->name . "."; }
    public function getName(): string { return $this->name; }
}

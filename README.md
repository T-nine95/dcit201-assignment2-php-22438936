# DCIT 201 Assignment 2: OOP in PHP

- **Name:** Dennis Adorku
- **Student ID:** 22438936
- **Repository:** https://github.com/T-nine95/dcit201-assignment2-php-22438936

## How to run
Requires PHP 8.1 or later. From the repository folder:

    cd q1-encapsulation && php index.php
    cd ../q2-inheritance && php index.php
    cd ../q3-polymorphism && php index.php
    cd ../q4-abstraction && php index.php

## Question 1: Encapsulation
```
```
### private and readonly
`private` controls who can access a property: only code inside the class. `readonly` controls how often it can be written: once. `$studentId` is public so other code can read it, and readonly so it cannot be changed. `$scores` is private because it changes only through `addScore()`, which checks each value.

## Question 2: Inheritance
```
```
### $this->name and $this->sku
`$name` is protected, so subclasses such as SmartPhone can use it. `$sku` is private to Product, so SmartPhone must use `getSku()`.

### Overriding getSku()
```
```
`getSku()` is declared `final`, so PHP does not allow a subclass to override it.

## Question 3: Polymorphism
```
```
### How checkout() works
`checkout()` only knows it has a `PaymentMethod`. PHP runs the `getName()` and `getFee()` of the actual object passed in, so the results differ. To add a gift voucher, I would write a new class that implements `PaymentMethod`. `checkout()`, the interface and the other classes would not change.

## Question 4: Abstraction
```
```
### final and abstract
`export()` is final so every report keeps the same order: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format writes them differently.

The interface `Exportable` says what an exporter can do. The abstract class `ReportExporter` holds the shared data and steps. The trait `Timestampable` is a reusable method that any class can include.

## AI use
I used the AI tool to assist with understanding the assignment requirements, php concepts and error messages. I also used it for guidance during the implementation process. I reviewed the work and used the explanations to improve my understanding of the programming concepts.

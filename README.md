
# DCIT 201 Assignment 2 – PHP

**Name:** Doku Terhoe Angelina  
**Student ID:** 22446741  
**Course:** DCIT 201

## GitHub Repository

Repository link: [https://github.com/GID-FRIK/dcit201-assignment2-php-22446741]

## Project Structure

This assignment is divided into four folders:

- q1-encapsulation – Encapsulation
- q2-inheritance – Inheritance
- q3-polymorphism – Polymorphism
- q4-abstraction – Abstraction

## How to Run the Programs

Open the main project folder in the terminal and run each question using the following commands:

Question 1:
```bash
php q1-encapsulation/index.php
```

Question 2:
```bash
php q2-inheritance/index.php
```

Question 3:
```bash
php q3-polymorphism/index.php
```

Question 4:
```bash
php q4-abstraction/index.php
```

PHP version 8.1 or later is required.

## Question 1: Encapsulation

Encapsulation is the process of keeping the data of a class protected and controlling access to it through public methods.

In this question, I created a StudentRecord class that uses private properties to protect student information and scores.

The program demonstrates:
- Private properties.
- Public getter and setter methods.
- Student ID validation.
- Course code validation.
- Score validation.
- Prevention of duplicate course entries.
- Calculation of average scores.
- Grade calculation.
- Prevention of unauthorized access to private properties.

## Question 2: Inheritance

Inheritance allows one class to acquire the properties and methods of another class.

In this question, I created a parent Product class and child classes named FoodItem, ElectronicItem, and SmartPhone.

The child classes inherit common properties and methods from the Product class while adding their own special features.

The program demonstrates:
- Parent and child classes.
- Code reuse through inheritance.
- Method overriding.
- Use of parent methods.
- Product discounts.
- Expiry date checking.
- Electronic product warranties.
- Smartphone storage capacity.

## Question 3: Polymorphism

Polymorphism allows different classes to implement the same interface in different ways.

In this question, I created a PaymentMethod interface implemented by MobileMoney, CardPayment, CashPayment, and BankTransfer.

Each payment method calculates its transaction fee differently.

The checkout function accepts any payment method through the PaymentMethod interface.

The program demonstrates:
- Interfaces.
- Multiple implementations of one interface.
- Different transaction fee calculations.
- Use of a common checkout function.
- Exception handling for invalid mobile money details.

## Question 4: Abstraction

Abstraction is the process of hiding unnecessary implementation details and showing only the important features of a class.

In this question, I used an interface, a trait, and an abstract class to create a report exporting system.

The Exportable interface defines the methods that every exporter must implement.

The Timestampable trait provides a reusable method for adding a generation date to reports.

The abstract ReportExporter class provides common report-exporting functionality.

The CsvExporter class exports reports in CSV format, while the MarkdownExporter class exports reports as Markdown tables.

### Why is export() final while formatHeader() and formatRow() are abstract?

The export() method is final because the general process of exporting a report should remain the same for every exporter. Making it final prevents child classes from changing the main export process.

The formatHeader() and formatRow() methods are abstract because different exporters need different ways of formatting report headings and rows.

### Difference between an interface, abstract class, and trait

**Interface:** An interface defines methods that a class must implement. It provides a common structure for different classes.

**Abstract class:** An abstract class can contain properties, normal methods, and abstract methods. It provides shared functionality to its child classes.

**Trait:** A trait allows methods to be reused in different classes without requiring inheritance.

## Output Copies

The actual output from each program will be included below after testing.

### Question 1 Output
[Paste actual Question 1 output here.]

### Question 2 Output
[Paste actual Question 2 output here.]

### Question 3 Output
[Paste actual Question 3 output here.]

### Question 4 Output
[Paste actual Question 4 output here.]

## AI Use Statement

AI assistance was used during the learning and development process to explain programming concepts and help with understanding errors and implementation requirements. I reviewed the work and used it to improve my understanding of object-oriented programming in PHP.

## Conclusion

This assignment has helped me understand and apply the four major principles of object-oriented programming: encapsulation, inheritance, polymorphism, and abstraction.

Through the practical exercises, I gained experience working with classes, objects, interfaces, traits, abstract classes, inheritance, validation, and exception handling in PHP.

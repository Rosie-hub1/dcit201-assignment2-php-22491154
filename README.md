# DCIT 201 – Programming I

## Assignment 2: Object-Oriented Programming Principles in PHP

**Student Name:** Rosemary Adjei

**Student ID:** 22491154

**GitHub Repository:** https://github.com/Rosie-hub1/dcit201-assignment2-php-22491154

## Project Overview

This repository contains my DCIT 201 Programming I Assignment 2. The assignment demonstrates four important Object-Oriented Programming (OOP) principles in PHP:

- Encapsulation
- Inheritance
- Polymorphism
- Abstraction

Each question is stored in its own folder and contains the PHP code and test program required for that question.

## Project Structure

This repository is organized into four folders, with each folder containing the PHP file for its respective question.

```text
dcit201-assignment2-php-22491154/
│
├── q1-encapsulation/
│   └── index.php
├── q2-inheritance/
│   └── index.php
├── q3-polymorphism/
│   └── index.php
├── q4-abstraction/
│   ├── index.php
│   └── output/
│       ├── student-report.csv
│       └── student-report.md
└── README.md
```

## How to Run Each Question

Each question can be run from its respective folder using the PHP command line.

### Question 1: Encapsulation
```bash
cd q1-encapsulation
php index.php
```
### Question 2: Inheritance
```bash
cd q2-inheritance
php index.php
```
### Question 3: Polymorphism
```bash
cd q3-polymorphism
php index.php
```
### Question 4: Abstraction
```bash
cd q4-abstraction
php index.php
```

## Question 1 Output

```text
Student Name: Rosemary Adjei
Student ID: 22491154
Add DCIT 201: bool(true)
Add DCIT 203: bool(true)
Invalid score: bool(false)
Duplicate course: bool(false)
Invalid course code: bool(false)
Course Count: 2
Average: 78.5
DCIT 201 Grade: A
DCIT 203 Grade: B
Missing Course Grade: N/A
Empty name rejected: Name cannot be empty.
Private scores protected.
Student ID cannot be changed.
```

## Question 2 Output

```text
Fresh Milk (FD-001) - GHS 25.00 | Expiry Date: 2026-12-20
Rice (FD-002) - GHS 120.00 | Expiry Date: 2027-06-15
Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,500.00 | Warranty: 12 months | Storage: 256GB
Fresh Milk expired: bool(true)
Rice expired: bool(false)
Phone after 10% discount:
Samsung Galaxy (SP-001) - GHS 3,150.00 | Warranty: 12 months | Storage: 256GB
SmartPhone is a Product: bool(true)
SmartPhone parent class: ElectronicItem
```

## Question 3 Output

```text
Payment Method: MTN Mobile Money
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
------------------------
Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
------------------------
Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
------------------------
Payment Method: GCB Bank Transfer
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
------------------------
Total Fees: GHS 10.50
Invalid phone rejected: Invalid mobile money phone number.
```

## Question 4 Output

```text
CSV REPORT
Student Report
Name,Course,Score
Rosemary,DCIT 201,85
Ama,DCIT 203,78
John,DCIT 207,90

Total Records: 3
Generated on 2026-12-28
MARKDOWN REPORT
# Student Report

| Name | Course | Score |
| --- | --- | --- |
| Rosemary | DCIT 201 | 85 |
| Ama | DCIT 203 | 78 |
| John | DCIT 207 | 90 |

Total Records: 3
Generated on 2026-12-28
Saved CSV: D:\Desktop\dcit201-assignment2-php-22491154\q4-abstraction/output/student-report.csv
Saved Markdown: D:\Desktop\dcit201-assignment2-php-22491154\q4-abstraction/output/student-report.md
Abstract class cannot be instantiated: Cannot instantiate abstract class ReportExporter
```

## Question 1 – Encapsulation

**1. What is the difference between private and readonly properties?**

A private property can only be accessed inside the class where it is declared. A readonly property can be assigned once and cannot be changed after it has been initialized.

**2. Why is `$studentId` public readonly while `$scores` is private?**

The student ID is public readonly because it should be accessible but must not be changed after creation. The scores are private because they should only be accessed and modified through the class methods. This protects the student's academic records.

## Question 2 – Inheritance

 **1. Why can SmartPhone access `$this->name` but not `$this->sku`?**

SmartPhone can access `$this->name` because it is protected in the Product class. Protected properties can be accessed by the class and its child classes. However, `$sku` is private, so it can only be accessed inside the Product class where it was declared.

**2. Attempt to Override getSku()**

I tried to override the `getSku()` method in the FoodItem class.

The PHP produced this error:

```text
Fatal error: Cannot override final method Product::getSku() in D:\Desktop\dcit201-assignment2-php-22491154\q2-inheritance\index.php on line 55
```

## Question 3 – Polymorphism

**1. Explain how `checkout()` gives a different result for each object although its code never changes**.

The `checkout()` method accepts any object that implements the `PaymentMethod` interface. Each payment class has its own implementation of `getName()` and `getFee()`. This allows the same `checkout()` method to produce different results depending on the payment method used.

**2. What would you need to add, and what would you not need to change, to support a new payment type such as a gift voucher?**

I would create a new `GiftVoucher` class that implements the `PaymentMethod` interface. The class would provide its own `getName()` and `getFee()` methods. I would not need to change the `checkout()` method because it can work with any class that implements the interface.

## Question 4 – Abstraction

 **1. Explain why `export()` is final while `formatHeader()` and `formatRow()` are abstract.**

The `export()` method is final to make sure all report exporters follow the same export process. It cannot be overridden by child classes. The `formatHeader()` and `formatRow()` methods are abstract because each child class must provide its own way of formatting the report header and rows.

 **2. Compare the roles of the interface, the abstract class and the trait in your solution.**

The `Exportable` interface defines the methods that every report exporter must have. The `ReportExporter` abstract class provides shared code and the main export process for its child classes. The `Timestampable` trait provides a reusable method for adding the generation date to reports.

## AI Usage Statement

I used ChatGPT as an AI tool to help me understand PHP and object-oriented programming concepts. It also helped me understand error messages, troubleshoot problems encountered while writing and testing my code, and organize the README file. The tool was used as a learning and support resource throughout the assignment.
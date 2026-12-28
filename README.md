# DCIT 201 Assignment 2: OOP in PHP

Name: Wilson Oparebea Kumi
Student ID: 22467842
Repository: https://github.com/Opare-057/dcit201-assignment2-php-22467842

## How to run
```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation
### Output
```
22467842 - Wilson Oparebea Kumi
Average with no scores: 0
DCIT 201, 85: added
DCIT 203, 76.5: added
MATH 223, 62: added
CBAS 210, 105: rejected
DCIT 201 again: rejected
dcit201, 70: rejected
Score for DCIT 201: 85
Courses: 3
Average: 74.5
Grade DCIT 201: A
Grade DCIT 203: B+
Grade MATH 223: C
Grade STAT 111: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```
### private vs readonly
`private` controls who can access a property: only code inside the class. `readonly` controls changes: once set, the property cannot be reassigned. `$studentId` is public and readonly so anyone can read it but nobody can change it. `$scores` is private because it has to change, but only through `addScore()`, which checks each value.

## Question 2: Inheritance
### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 18.00, expires 2026-11-15
Electric Iron (EL-001) - GHS 150.00, 12 months warranty
Galaxy A15 (PH-001) - GHS 1800.00, 24 months warranty, 128GB storage
FD-001 is not expired
FD-002 is expired
After 10% discount: Galaxy A15 (PH-001) - GHS 1620.00, 24 months warranty, 128GB storage
New price: 1,620.00
Phone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```
### name vs sku
`$name` is protected, so subclasses such as SmartPhone can use `$this->name`. `$sku` is private to Product, so SmartPhone cannot use `$this->sku` and must call `getSku()`.
### Overriding getSku() in FoodItem
```
PHP Fatal error:  Cannot override final method Product::getSku() in /workspaces/dcit201-assignment2-php-22467842/q2-inheritance/products.php on line 46
```
`getSku()` is declared `final`, so PHP does not allow any subclass to override it.

## Question 3: Polymorphism
### Output
```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Invalid mobile money number: 12345
```
### How checkout() works
`checkout()` only knows it has a PaymentMethod. When it calls `getName()` and `getFee()`, PHP runs the version belonging to that object's class. For a gift voucher I would add a `GiftVoucher` class that implements `PaymentMethod`. I would not change `checkout()`, the interface or the other classes.

## Question 4: Abstraction
### Output
```
Student ID,Name,Score
22467842,Wilson Kumi,85
10000001,Ama Mensah,78
10000002,Kofi Boateng,64
Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22467842 | Wilson Kumi | 85 |
| 10000001 | Ama Mensah | 78 |
| 10000002 | Kofi Boateng | 64 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```
### final vs abstract
`export()` is final so every report keeps the same order: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format must supply its own. The interface states what an exporter can do, the abstract class holds the shared steps, and the trait adds reusable timestamp code.

## AI use
I used Claude, an AI tool,to explain the concepts in order to write the code and guide me through GitHub and Codespaces.

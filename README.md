# DCIT 201 PHP Assignment

**Name:** Razak Rakib
**Student ID:** 22491036
**Repository:** PASTE YOUR LINK

Requires PHP 8.1 or newer.

## Q1: Encapsulation

```
cd q1-encapsulation
php index.php
```
Output:

```
Name: 'Ama Mensah'
Average with no scores: 0.0
Add DCIT 201: true
Add DCIT 203: true
Add MATH 223: true
Score above 100 (should fail): false
Duplicate course (should fail): false
Bad course code (should fail): false
Courses: 3
Average: 74.5
Grade DCIT 201: 'A'
Grade DCIT 203: 'B+'
Grade MATH 223: 'C'
Grade STAT 111: 'N/A'
Empty name rejected: Name cannot be empty
Bad ID rejected: Student ID must be exactly 8 digits
Outside access blocked: Cannot access private property StudentRecord::$scores
Change blocked: Cannot modify readonly property StudentRecord::$studentId
```
### In your README
`private` controls **who can access** a property: only code inside the class. `readonly` controls **how often it can be set**: once, and never changed afterwards. `$studentId` is public so anyone can read it, and readonly so nobody can change it. `$scores` is private so scores can only be added through `addScore()`, which checks them. It is not readonly because it must change when a score is added.

## Q2: Inheritance

```
cd q2-inheritance
php index.php
```
Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-30
Fresh Milk 1L (FD-002) - GHS 18.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128GB
FD-001 expired? No
FD-002 expired? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128GB
Phone is a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```
### In your README
`$name` is `protected`, so subclasses such as `SmartPhone` can use it. `$sku` is `private` to `Product`, so subclasses cannot see it and must call `getSku()`.

Overriding `getSku()` in `FoodItem` gives:

```
PHP Fatal error:  Cannot override final method Product::getSku() in .../x384/products.php on line 44
```
`getSku()` is declared `final` in `Product`, so no subclass may override it.

## Q3: Polymorphism

```
cd q3-polymorphism
php index.php
```
Output:

```
Amount: GHS 200.00 | MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0
```
### In your README
`checkout()` only knows it has a `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the actual object. To add a gift voucher, I would write a `GiftVoucher` class that implements `PaymentMethod`. `checkout()`, the interface and the other classes would not change.

## Q4: Abstraction

```
cd q4-abstraction
php index.php
```
Output:

```
ID,Name,Score
22000001,Ama Mensah,84
22000002,Kofi Boateng,71
22000003,Efua Asante,66
3 records. Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22000001 | Ama Mensah | 84 |
| 22000002 | Kofi Boateng | 71 |
| 22000003 | Efua Asante | 66 |

3 records. Generated on 2026-12-28

Saved to output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```
### In your README
`export()` is `final` so every exporter follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format must supply its own. The interface `Exportable` says what an exporter can do, the abstract class `ReportExporter` holds the shared steps and data, and the trait `Timestampable` is a reusable piece of code that any class could include.


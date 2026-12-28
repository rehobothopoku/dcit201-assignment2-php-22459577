# DCIT 201 Assignment 2: OOP Principles in PHP

- **Name:** Esek-Rehoboth Opoku
- **Student ID:** 22459577
- **Repository:** https://github.com/rehobothopoku/dcit201-assignment2-php-22459577.git

## How to run

Requires PHP 8.1 or newer. From the top folder:

```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

### Output

```
Record: 12345678, Ama Mensah
Average with no scores: 0
DCIT 201 = 82: accepted
DCIT 203 = 74.5: accepted
MATH 223 = 44: accepted
DCIT 205 = 101: rejected
DCIT 205 = -1: rejected
DCIT 201 again: rejected
dcit201 = 60: rejected
Courses: 3
DCIT 201 score: 82
Average: 66.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: F
Grade for STAT 111: N/A
New name: Ama K. Mensah
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Outside access: Cannot access private property StudentRecord::$scores
Change ID: Cannot modify readonly property StudentRecord::$studentId

Process finished with exit code 0
```

### private and readonly

`private` controls who can access a property: only code inside the class that declares it. `readonly` controls how often it can be written: once, and after that it cannot change, even inside the class.

`$studentId` is public so other code can read it, and readonly so it cannot be changed after the record is created. `$scores` is private so scores can only be added through `addScore()`, which checks them. It cannot be readonly because it changes each time a course is added.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24-month warranty, 128GB storage
Rice expired on 2026-12-28? No
Milk expired on 2026-12-28? Yes
After 10% off: Galaxy A15 (PH-001) - GHS 1800.00, 24-month warranty, 128GB storage
Phone SKU: PH-001, price: 1800
Bad discount: Discount must be from 0 to 100.
Phone is a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

Process finished with exit code 0
```

### $this->name and $this->sku

`$name` is protected, so subclasses can use it, including SmartPhone. `$sku` is private to Product, so SmartPhone cannot access it and must call `getSku()`.

### Overriding getSku()

```
Fatal error: Cannot override final method Product::getSku() in C:\Users\Hp\OneDrive - University of Ghana\Desktop\dcit201-php-assignment\q2-inheritance\FoodItem.php on line 28
Stack trace:
#0 C:\Users\Hp\OneDrive - University of Ghana\Desktop\dcit201-php-assignment\q2-inheritance\index.php(7): require_once()
#1 {main}
```

`getSku()` is declared `final`, so a subclass is not allowed to override it. PHP stops with a fatal error when it loads the class, so none of the program's later lines run.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected 12345: Phone number must be 10 digits starting with 0.
Rejected 1241234567: Phone number must be 10 digits starting with 0.
Rejected 02412345678: Phone number must be 10 digits starting with 0.

Process finished with exit code 0
```

### How checkout() works

`checkout()` accepts any object that implements `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the methods of the object's own class, so each payment type gives a different result.

To add a gift voucher, I would write a `GiftVoucher` class that implements `PaymentMethod`, then load it and create an object where needed. `checkout()`, the interface and the other payment classes would not change.

## Question 4: Abstraction

### Output

```
ID,Name,Score
12345678,Ama Mensah,85
23456789,Kofi Boateng,72
34567890,Esi Owusu,64

Records: 3 - Generated on 2026-12-28

Saved to: C:\Users\Hp\OneDrive - University of Ghana\Desktop\dcit201-php-assignment\q4-abstraction/output/lab-scores.csv

# DCIT 201 Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 12345678 | Ama Mensah | 85 |
| 23456789 | Kofi Boateng | 72 |
| 34567890 | Esi Owusu | 64 |

Records: 3 - Generated on 2026-12-28

Saved to: C:\Users\Hp\OneDrive - University of Ghana\Desktop\dcit201-php-assignment\q4-abstraction/output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter

Process finished with exit code 0
```

### final and abstract

`export()` is final so every report follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown format data differently, so each subclass must provide its own.

### Interface, abstract class and trait

- `Exportable` (interface) states what an exporter must be able to do. `saveReport()` depends only on it.
- `ReportExporter` (abstract class) holds the shared data and steps. It cannot be instantiated.
- `Timestampable` (trait) provides a reusable `stamp()` method that any class can include.

## AI statement
YES
I used Claude to help fix errors in my code.
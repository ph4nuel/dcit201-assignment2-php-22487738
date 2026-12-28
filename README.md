# DCIT 201 Assignment 2: OOP Principles in PHP

- **Name:** Akpabie Phanuel Adote Yannick
- **Student ID:** 22487738
- **Repository:** https://github.com/ph4nuel/dcit201-assignment2-php-22487738

## How to run

PHP 8.1 or later is needed, because the code uses readonly properties and enums.
Run each block from the main folder.

```bash
# Question 1
cd q1-encapsulation
php index.php
cd ..

# Question 2
cd q2-inheritance
php index.php
cd ..

# Question 3
cd q3-polymorphism
php index.php
cd ..

# Question 4
cd q4-abstraction
php index.php
cd ..
```

## Question 1: Encapsulation

### Output

```text
Student: Ama Mensah (10987654)
Average with no scores: 0
--- Adding scores ---
DCIT 201, 85 (expect true): true
DCIT 203, 72.5 (expect true): true
MATH 223, 44 (expect true): true
Score above 100 (expect false): false
Score below 0 (expect false): false
Duplicate course (expect false): false
Badly formatted code (expect false): false
--- Results ---
Courses: 3
Score for DCIT 203: 72.5
Average: 67.17
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: F
Grade for DCIT 999: N/A
--- Errors that should be caught ---
Empty name: Name cannot be empty
Bad ID: Student ID must be exactly 8 digits
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

### The difference between `private` and `readonly`

`private` controls **who** can use a property: only code inside the class can read or change it. `readonly` controls **how often** it can be set: once, inside the class, and never again. Anyone may still read it if it is public.

### Why `$studentId` is public and readonly while `$scores` is private

The student ID has to be visible, but it must never change, so `public readonly` fits and no getter is needed. The scores do have to change, because courses are added over time, so they cannot be readonly. Every change must also pass the checks in `addScore()`. If `$scores` were public, any code could store a score of 500 or replace an existing one.

## Question 2: Inheritance

### Output

```text
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-01
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A16 (PH-001) - GHS 2500.00 | Warranty: 24 months | Storage: 128GB
--- Expiry check ---
FD-001 on 2026-12-28: not expired
FD-002 on 2026-12-28: expired
--- 10% discount on the phone ---
Galaxy A16 (PH-001) - GHS 2250.00 | Warranty: 24 months | Storage: 128GB
150% discount rejected: Discount must be between 0 and 100
--- Is a SmartPhone a Product? ---
instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why `SmartPhone` can use `$this->name` but not `$this->sku`

`$name` is `protected` in `Product`, so `Product` and all the classes below it can use it. `$sku` is `private`, so only code written inside `Product` can use it. `SmartPhone` still has a SKU, but it must read it through the public method `getSku()`.

### Trying to override `getSku()` in `FoodItem`

I added this to `FoodItem`:

```php
public function getSku(): string
{
    return 'FOOD';
}
```

Error:

```text
Fatal error: Cannot override final method Product::getSku() in .../q2-inheritance/FoodItem.php on line 34
```

`getSku()` is declared `final` in `Product`, so subclasses inherit it but cannot replace it. This guarantees that every product returns its real stock code. I removed the method again so that the submitted code runs.

## Question 3: Polymorphism

### Output

```text
--- Checkout ---
GHS 200.00 by MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
GHS 200.00 by Card (**** 1111) | Fee: GHS 5.00 | Total: GHS 205.00
GHS 200.00 by Cash | Fee: GHS 0.00 | Total: GHS 200.00
GHS 200.00 by Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
--- Invalid mobile money number ---
Rejected: Phone number must be 10 digits starting with 0
```

### How `checkout()` gives a different result for each object

`checkout()` only knows that it has a `PaymentMethod`, so it can call `getName()` and `getFee()`. Each class has its own version of those methods, and PHP runs the version that belongs to the object it was given. The same line, `$method->getFee($amount)`, gives GHS 2.00 for mobile money and GHS 0.00 for cash.

### Supporting a gift voucher

**To add:** a class `GiftVoucher` that implements `PaymentMethod`, with its own `getName()` and `getFee()`, and an object of that class wherever it is used, such as the array in `index.php`.

**No change needed:** `checkout()`, the `PaymentMethod` interface and the four existing payment classes.

## Question 4: Abstraction

### Output

```text
--- CSV ---
Student ID,Name,Score
10987654,Ama Mensah,85
10987655,Kofi Boateng,72
10987656,Efua Darko,64
Records: 3 | Generated on 2026-12-28
--- Markdown ---
# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10987654 | Ama Mensah | 85 |
| 10987655 | Kofi Boateng | 72 |
| 10987656 | Efua Darko | 64 |

Records: 3 | Generated on 2026-12-28
--- Saved files ---
output/lab-scores.csv
output/lab-scores.md
--- Abstract class ---
Caught: Cannot instantiate abstract class ReportExporter
```

### Why `export()` is final while `formatHeader()` and `formatRow()` are abstract

The steps are the same for every report: header, rows, footer. Making `export()` final means no subclass can skip a step or change the order. How a header or a row looks is different in each format, and `ReportExporter` cannot know it, so those methods are abstract and every subclass must write its own.

### The interface, the abstract class and the trait

- **Interface (`Exportable`)** says what an exporter can do, with no code. `saveReport()` depends only on this, so it works with any exporter.
- **Abstract class (`ReportExporter`)** holds what the exporters share: the title, the date, `export()` and the footer. It leaves the formatting to its subclasses.
- **Trait (`Timestampable`)** is a small piece of reusable code. Any class can use it, even one that has nothing to do with reports.

## Tools and resources used

I used Claude as a guide to help in the debugging of code
I also made it teach me some concepts i didn't fully understand and was able to implement it accordingly
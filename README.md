# DCIT 201 Assignment 2 — Object-Oriented Programming Principles in PHP

**Name:** Rosa Adzo Mifetu Apaloo  
**Student ID:** 22447940  
**Repository:** https://github.com/USERNAME/dcit201-assignment2-php-22447940 (replace `USERNAME` with your GitHub username after creating the repository)

## Requirements
- PHP 8.1 or later (enums and readonly properties are used).
- Run each question from its own directory using `php index.php`.

## Question 1 — Encapsulation
Run:
```bash
cd q1-encapsulation
php index.php
```
Example output (the private-property and readonly-property error text can vary slightly by PHP version):
```text
Student: Rosa Adzo Mifetu Apaloo
Add DCIT 201: accepted
Add DCIT 203: accepted
Add DCIT 205: accepted
Score above 100: rejected
Duplicate course: rejected
Bad course code: rejected
Course count: 3
Average: 74.33
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for missing course: N/A
Empty name rejected: Name cannot be empty.
Private scores protected: Cannot access private property StudentRecord::$scores
Readonly ID protected: Cannot modify readonly property StudentRecord::$studentId
```

**README explanation:** A `private` property can only be accessed by methods inside its declaring class. A `readonly` property can be initialized once and cannot be reassigned afterwards. The ID is public readonly because callers are allowed to read the record ID but must not change it. Scores are private because they must only be changed through `addScore()`, which validates the course code, score range and duplicate entries.

**Student-record test note:** The `StudentRecord` class validates its own record ID as exactly eight digits, so the demonstration uses the valid sample value `12345678`. Your institutional student ID is shown above and in the file comments.

## Question 2 — Inheritance
Run:
```bash
cd q2-inheritance
php index.php
```
The test creates two food items, an electronic item and a smartphone, prints their summaries, checks expiry, applies a 10% phone discount, and verifies the inheritance relationship using `instanceof` and `get_parent_class()`.

**README explanation:** `SmartPhone` can access `$this->name` because `name` is `protected` in `Product`, so it is available to subclasses. It cannot access `$this->sku` because `sku` is `private`; only `Product` can access it directly, so subclasses use the public `getSku()` method.

**Final-method test and specification conflict:** The question says `getSummary()` must be `final` in `Product`, but it also requires `FoodItem`, `ElectronicItem`, and `SmartPhone` to override `getSummary()` and append their details. PHP does not allow a final method to be overridden. To keep the required subclass summaries working, this solution makes `getSummary()` overridable while keeping `getSku()` and `getPrice()` final. If `FoodItem` tries to override `getSku()`, PHP reports an error similar to:
```text
Fatal error: Cannot override final method Product::getSku()
```
This demonstrates the purpose of `final`: subclasses cannot replace a final method.

### Q2 output copy
```text
Brown Rice 5kg (FD-101) - GHS 120.00 | Expires: 2024-12-15
Yoghurt 500ml (FD-102) - GHS 35.00 | Expires: 2027-08-20
Laptop (EL-010) - GHS 4500.00 | Warranty: 24 months
Campus Smartphone (SP-020) - GHS 2800.00 | Warranty: 12 months | Storage: 256GB
FD-101 expired? Yes
FD-102 expired? No
Phone after 10% discount: Campus Smartphone (SP-020) - GHS 2520.00 | Warranty: 12 months | Storage: 256GB
SmartPhone is Product? Yes
Direct parent of SmartPhone: ElectronicItem
```

## Question 3 — Polymorphism
Run:
```bash
cd q3-polymorphism
php index.php
```
Example output:
```text
MTN Mobile Money (0557654321) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending 1123 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Bank Transfer (Ecobank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money rejected: Phone number must be 10 digits and start with 0.
```

**README explanation:** `checkout()` accepts the `PaymentMethod` interface, so it calls `getName()` and `getFee()` on any object implementing that interface. Each payment class supplies its own implementation, which is polymorphism: the same function call produces different behaviour depending on the object. To add a gift voucher, create a `GiftVoucher` class implementing `PaymentMethod` and implement its name and fee rules. The existing `checkout()` function does not need to change.

## Question 4 — Abstraction
Run:
```bash
cd q4-abstraction
php index.php
```
The program prints CSV and Markdown reports, saves `output/lab-scores.csv` and `output/lab-scores.md`, and catches the error raised when trying to instantiate the abstract `ReportExporter` class.

**README explanation:** `export()` is final so every exporter follows the same overall process: build the header, format each row, then add the footer. `formatHeader()` and `formatRow()` are abstract because each file format must provide its own formatting. The interface defines the methods every exporter promises to provide; the abstract class shares the common export workflow and properties; the trait supplies reusable timestamp functionality.

### Q4 output copy
```text
CSV REPORT
Student,Course,Score
"Ama","DCIT 201","86"
"Kojo","DCIT 203","74"
"Esi","DCIT 205","68"
Records: 3 | Generated on 2026-12-28

MARKDOWN REPORT
# Lab Scores
| Student | Course | Score |
| --- | --- | --- |
| Ama | DCIT 201 | 86 |
| Kojo | DCIT 203 | 74 |
| Esi | DCIT 205 | 68 |

Records: 3 | Generated on 2026-12-28
Abstract class cannot be instantiated: Cannot instantiate abstract class ReportExporter
```

## Commit plan
Use at least five meaningful commits, for example:
1. `Add project README and configuration`
2. `Q1: implement student academic record encapsulation`
3. `Q2: implement campus shop product inheritance`
4. `Q3: implement polymorphic checkout payments`
5. `Q4: implement abstract report exporters`
6. `Add generated CSV and Markdown report files`

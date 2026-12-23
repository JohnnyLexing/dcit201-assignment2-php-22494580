# DCIT 201: Assignment 2 – Object-Oriented Programming Principles in PHP

* **Name:** John Fofie Junior
* **Student ID:** 22494580
* **Course:** DCIT 201 – Programming I (First Semester, 2026/2027)
* **Institution:** University of Ghana, Department of Computer Science
* **Public Repository:** https://github.com/JohnnyLexing/dcit201-assignment2-php-22494580

---

## How to Run Each Question

Make sure PHP 8.2+ is installed and available in your terminal (`php -v`). Every PHP file starts with `declare(strict_types=1);` and runs directly from the command line.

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
*Note: Running Question 4 generates and saves the CSV and Markdown report files inside `q4-abstraction/output/`.*

---

## Program Outputs

### Question 1 Output (`q1-encapsulation/index.php`)
```text
Student record
Student ID: 22494580
John Fofie Junior (22494580) - average: 84.83%
Scores:
  DCIT 201: 85.0%
  MATH 121: 78.5%
  STAT 111: 91.0%
```

### Question 2 Output (`q2-inheritance/index.php`)
```text
Product catalogue
Ghanaian cocoa powder (SKU: FOOD-001) - GHS 42.50 - expires 2027-06-30
Smartphone X (SKU: ELEC-014) - GHS 3499.99 - 24-month warranty - Android 16
```

### Question 3 Output (`q3-polymorphism/index.php`)
```text
Checkout options
MTN Mobile Money: amount GHS 250.00, fee GHS 3.75, total GHS 253.75
Card payment: amount GHS 250.00, fee GHS 6.25, total GHS 256.25
Cash: amount GHS 250.00, fee GHS 0.00, total GHS 250.00
Bank transfer: amount GHS 250.00, fee GHS 2.50, total GHS 252.50
```

### Question 4 Output (`q4-abstraction/index.php`)
```text
Saved reports:
  output/student-score-report.csv
  output/student-score-report.md
```
The CSV and Markdown files contain the same sample rows; the generated date is set when the script runs.

---

## Conceptual Answers ("In your README")

### Question 1: Encapsulation
**Difference between `private` and `readonly`, and why `$studentId` is `public readonly` while `$scores` is private:**

* **`private`** controls **visibility**—only code inside the declaring class (`StudentRecord`) can read or modify the property directly.
* **`readonly`** controls **mutability**—once the property is initialized inside the constructor, it can never be reassigned again, even from inside the class.
* **`$studentId`** is `public readonly` because a student's ID is safe for outside code to read directly, but it must remain permanently immutable once the record is created.
* **`$scores`** is `private` because it is a mutable array that must only be updated through `addScore()`, ensuring every course code format, score range (`0`–`100`), and duplicate-course check is enforced.

### Question 2: Inheritance
**Why `SmartPhone` can use `$this->name` but not `$this->sku`:**

* `$name` is declared `protected` in `Product`, which makes it accessible inside `Product` and any subclass down the inheritance chain (`ElectronicItem` → `SmartPhone`).
* `$sku` is declared `private` in `Product`, which restricts direct access strictly to `Product` itself. Subclasses must read it using the inherited `getSku()` method instead.

**Error when attempting to override `getSku()` in `FoodItem`:**
```text
PHP Fatal error: Cannot override final method Product::getSku()
```

**Explanation:**
`getSku()` is declared `final public function` in `Product`. Marking a method as `final` prevents any subclass from overriding it, guaranteeing that a product's SKU retrieval behavior stays consistent across the entire hierarchy.

### Question 3: Polymorphism
**How `checkout()` gives a different result for each object without changing its code:**

`checkout(PaymentMethod $method, float $amount)` depends only on the `PaymentMethod` interface, not on any concrete class. Through **polymorphism (dynamic dispatch)**, PHP checks the actual object type passed in at runtime and calls that specific class's `getName()` and `getFee()` implementation—no `if`, `switch`, or `instanceof` checks are needed.

**Supporting a new payment type (e.g., a Gift Voucher):**
* **What to add:** A new class (e.g., `GiftVoucher`) that `implements PaymentMethod` and defines its own `getName()` and `getFee()` methods, plus creating an instance of it in `index.php`.
* **What NOT to change:** The `checkout()` function, the `PaymentMethod` interface, the `Network` enum, and all existing payment classes remain completely untouched.

### Question 4: Abstraction
**Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`:**

This follows the **Template Method** pattern. `export()` defines the fixed overall algorithm (extract column keys → format header → format each row → append footer), so marking it `final` guarantees subclasses cannot alter the export workflow. Meanwhile, `formatHeader()` and `formatRow()` are `abstract` because each exporter format (CSV vs. Markdown) must provide its own concrete formatting implementation.

**Comparison of the roles of the interface, abstract class, and trait:**
* **Interface (`Exportable`):** Defines the public contract (`export()` and `getFileExtension()`) that any exportable class must fulfill, allowing `saveReport()` to work with any `Exportable` object.
* **Abstract class (`ReportExporter`):** Provides shared state (`$title`, `$date`), shared implementation (`final export()`, `formatFooter()`), and abstract formatting hooks for related exporters. It cannot be instantiated directly.
* **Trait (`Timestampable`):** Provides horizontal code reuse by mixing the `stamp(string $date)` helper method into `ReportExporter` without forcing an inheritance relationship.

---

## AI Tool Usage Statement

An AI assistant helped implement and document the PHP examples. The author should review the code, run each script with PHP 8.2+, and verify the outputs before submission.
# DCIT 201 Assignment 2 — OOP Principles in PHP

- **Full Name:** Jeroen Nii Atchere Cobblah
- **Student ID:** 22459513
- **Repository:** https://github.com/dev-jeroen/dcit201-assignment2-php-22459513

## How to Run Each Question

```bash
QUESTION 1:
php q1-encapsulation/index.php
OUTPUT:
Student: Jeroen Nii Atchere Cobblah (22459513)
Valid DCIT 201 (84.5): added
Valid STAT 112 (72.0): added
Score > 100 (105.0): rejected
Duplicate DCIT 201: rejected
Bad format (dcit201): rejected
Course count: 2
Average: 78.25
Grade DCIT 201: A
Grade STAT 112: B
Grade DCIT 999: N/A
Empty name rejected: Name cannot be empty.
$scores blocked: Cannot access private property StudentRecord::$scores
$studentId immutable: Cannot modify readonly property StudentRecord::$studentId


QUESTION 2:
php q2-inheritance/index.php
OUTPUT:
Sugar Bread [FOOD-001] - GHS 25.00 (expires 2026-12-30)
Bread 10% off: 22.5
Bread SKU: FOOD-001
iPhone 15 [TECH-101] - GHS 7800.00 (12m warranty)
Phone summary: iPhone 15 running iOS (12m warranty)
Phone 5% off: 7410
Phone instanceof ElectronicItem: yes
Phone instanceof Product: yes
Phone parent class: ElectronicItem
Negative price rejected: Price cannot be negative.


QUESTION 3:
php q3-polymorphism/index.php
OUTPUT: 
[Cash] Paid GHS 200.00 in cash. (Fee: GHS 0.00)
[Card (*4242)] Paid GHS 200.00 via card ending in 4242. (Fee: GHS 5.00)
[MTN MoMo (0241234567)] Paid GHS 200.00 via MTN MoMo (0241234567). (Fee: GHS 3.00)
[CalBank Transfer] Paid GHS 200.00 via CalBank transfer (ref: CAL-22459513). (Fee: GHS 5.00)
Total fees on GHS 200.00: GHS 13.00
Invalid MoMo rejected: Mobile money phone must be 10 digits starting with 0.


QUESTION 4:
php q4-abstraction/index.php
OUTPUT:
DOCUMENT SUMMARY REPORT
- [TextDocument] "DCIT 201 OOP Notes" by Jeroen Nii Atchere Cobblah (12 words, c
reated 2026-12-25)
- [SpreadsheetDocument] "Semester Scores" by Jeroen Nii Atchere Cobblah (8 words
, created 2026-12-25)
Total documents: 2 | Total words: 20

=== DCIT 201 OOP Notes ===
Abstract classes define shared state and template methods while interfaces enfor
ce contracts.

=== Semester Scores ===
Course | Score
DCIT 201 | 84.5
STAT 112 | 72

Indexed "abstract": DCIT 201 OOP Notes
Indexed "dcit": DCIT 201 OOP Notes, Semester Scores
Abstract instantiation blocked: Cannot instantiate abstract class Document


### Question 1: Encapsulation (`q1-encapsulation`)

- **`private` vs. `readonly`:** `private` controls **visibility**—only code inside the declaring class can read or write the property. `readonly` controls **mutability** (write-once semantics)—a `readonly` property can only be initialized once (typically in the constructor) and cannot be reassigned afterward. A `public readonly` property can still be read from outside the class, whereas a `private` property cannot be accessed or modified outside the class at all.
- **Why `$studentId` is `public readonly`:** A student ID (`22459513`) is an immutable identifier that callers should be able to read directly without risk of accidental or external reassignment after construction.
- **Why `$scores` is `private`:** Course scores are mutable collection state that must obey validation rules (valid course-code format, score range, and no duplicate courses) and derived calculations (`getAverage()`, `getGrade()`). Keeping `$scores` `private` forces all updates through controlled methods instead of allowing arbitrary external writes.


### Question 2: Inheritance (`q2-inheritance`)

- **Why `SmartPhone` can use `$this->name` but not `$this->sku`:** `SmartPhone` extends `ElectronicItem`, which extends `Product`. In `Product`, `$name` is `protected`, so it is inherited and accessible inside subclasses along the inheritance chain. By contrast, `$sku` is `private` to `Product`, meaning it is scoped strictly to `Product` and cannot be read or written directly by `ElectronicItem` or `SmartPhone` (callers and subclasses must use `getSku()`).
- **Overriding `final public function getSku()` in `FoodItem`:**
  ```text
  Fatal error: Cannot override final method Product::getSku() in .../q2-inheritance/FoodItem.php on line ...


  ### Question 3: Polymorphism (`q3-polymorphism`)

- **How `checkout()` produces different results without changing its code:** `checkout()` programs against the `PaymentMethod` interface rather than concrete payment classes. Inside its loop, it calls `$method->getFee($amount)`, `$method->getLabel()`, and `$method->pay($amount)`. At runtime, PHP resolves each call dynamically to the concrete class's implementation—so `CashPayment`, `CardPayment`, `MobileMoneyPayment`, and `BankTransferPayment` each compute their own fees, labels, and receipts while `checkout()` stays identical.
- **What you would need to add for a gift voucher:**
  - Create a new class (e.g., `GiftVoucherPayment.php`) implementing `PaymentMethod` with its own `pay()`, `getFee()`, and `getLabel()` logic (for example, voucher code validation and zero or capped fee).
  - Include/require that class and pass a `GiftVoucherPayment` instance inside the `$methods` array in `index.php` (or caller code).
- **What you would NOT need to change:**
  - `PaymentMethod.php` (the interface contract)
  - `checkout.php` (the polymorphic checkout loop and fee aggregation)
  - Existing payment classes (`CashPayment.php`, `CardPayment.php`, `MobileMoneyPayment.php`, `BankTransferPayment.php`) and `Network.php`


### Question 4: Abstraction (`q4-abstraction`)

- **Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract` (Template Method pattern):** `export()` defines the fixed export workflow/skeleton (ordering headers, rows, and footers or assembling the final output), so marking it `final` prevents subclasses from breaking the sequence or skipping required steps. `formatHeader()` and `formatRow()` are `abstract` because each concrete exporter/document format has its own layout rules (e.g., plain text vs. CSV/spreadsheet rows) and must supply its own implementation.
- **Roles of interface, abstract class, and trait:**
  - **Interface (e.g., `Indexable`):** Defines a pure behavioral contract ("can do") with no state; unrelated classes can implement multiple interfaces to participate in polymorphic APIs like `buildSearchIndex()`.
  - **Abstract class (e.g., `Document`):** Defines an "is-a" base type with shared state/properties, concrete helpers (`summary()`), and abstract hooks (`getType()`, `wordCount()`, `render()`) that cannot be instantiated directly.
  - **Trait:** Provides horizontal code reuse across classes without forcing single-inheritance coupling—useful for cross-cutting helpers (such as timestamp formatting, logging, or slug/keyword helpers) shared by classes that already extend different parents.
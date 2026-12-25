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

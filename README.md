# DCIT 201 Assignment 2

**Name:** Tornyo Kadmiel Elikem
**Student ID:** 22461324
**Repository:** https://github.com/22461324kadmiel/dcit201-assignment2-php-22461324

## How to run

From the main folder, go into a question folder and run index.php:

```
cd q1-encapsulation
php index.php
cd ..
```

Do the same for q2-inheritance, q3-polymorphism and q4-abstraction.

## Question 1: Encapsulation

### Output

```
Name: Ama Mensah
Average with no scores: 0
DCIT 201 (85): added
DCIT 203 (72.5): added
MATH 223 (79.5): added
DCIT 205 (105): rejected
DCIT 201 (60): rejected
dcit201 (50): rejected
Courses: 3
Average: 79
DCIT 201 score: 85
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: B+
STAT 111 grade: N/A
Student ID must be exactly 8 digits.
Name cannot be empty.
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
```

### In your README

private controls who can use a property: only code inside the class. readonly controls changes: once the property is set, it cannot be changed. $studentId is public so other code can read it, and readonly so it never changes. $scores is private so scores can only be added through addScore(), which checks them. It is not readonly because new scores must be added.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
LED TV 43 inch (EL-001) - GHS 2,500.00, warranty 24 months
Galaxy A15 (PH-001) - GHS 1,800.00, warranty 12 months, 128GB storage
FD-001 is not expired
FD-002 is expired
After 10% discount: Galaxy A15 (PH-001) - GHS 1,620.00, warranty 12 months, 128GB storage
SmartPhone instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README

$name is protected, so subclasses such as SmartPhone can use it. $sku is private, so only code in Product can use it. Subclasses call getSku() instead.

When I tried to override getSku() in FoodItem, I got:

```
Fatal error: Cannot override final method Product::getSku() in C:\Users\23355\Documents\dcit201-assignment2-php-22461324\q2-inheritance\Products.php on line 40
```

This happens because getSku() is declared final, so no subclass may replace it.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Phone number must be 10 digits starting with 0.
```

### In your README

checkout() calls getName() and getFee() on whatever object it receives. Each class has its own version of these methods, so PHP runs the one belonging to that object. To add a gift voucher, I would write a GiftVoucher class that implements PaymentMethod and create an object of it. checkout(), the interface and the other classes would not change.

## Question 4: Abstraction

### Output

```
Student,ID,Score
Ama Mensah,10912345,85
Kofi Boateng,10923456,72
Esi Owusu,10934567,64
Records: 3. Generated on 2026-12-25

Saved: output/lab-scores.csv

# Lab Scores

| Student | ID | Score |
| --- | --- | --- |
| Ama Mensah | 10912345 | 85 |
| Kofi Boateng | 10923456 | 72 |
| Esi Owusu | 10934567 | 64 |

Records: 3. Generated on 2026-12-25

Saved: output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```

### In your README

export() is final so every exporter follows the same steps: header, rows, footer. formatHeader() and formatRow() are abstract because each format must write them differently. The interface states what an exporter can do, the abstract class holds the shared steps and data, and the trait provides a reusable stamp() method.

## Use of AI

I used an AI tool (Claude). It gave me step-by-step instructions, and helped fixing errors.
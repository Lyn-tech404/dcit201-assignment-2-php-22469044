//Name: Aillyn Obeng Ansong - ID: 22469044
Link to repository: https://github.com/Lyn-tech404/dcit201-assignment-2-php-22469044.git
c.1. How to run Question 1:php index.php
   2. How to run Question 2: php index.php


d.output of question 1:Invalid ID rejected: Student ID must be exactly 8 digits.

Student: Kwame Mensah (ID: 22469044)
Initial Average (no scores): 0

Adding DCIT 201 (85.5): Success
Adding DCIT 203 (74.0): Success
Adding MATH 223 (62.5): Success

Adding score > 100 (105): Failed
Adding duplicate course (DCIT 201): Failed
Adding bad format (dcit201): Failed

Score for DCIT 201: 85.5
Score for PHYS 101: Not found
Course Count: 3
Average Score: 74

Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C
Grade for PHYS 101: N/A

Empty name rejected: Name cannot be empty.
Direct $scores access blocked: Cannot access private property StudentRecord::$scores
Modifying $studentId blocked: Cannot modify readonly property StudentRecord::$studentId
PS C:\Users\obeng\OneDrive\Desktop\DCIT 201-ASSIGNMENT 2- PHP\dcit201-assignment-2-php-22469044\Encapsulation(Student Academic Record)> 

  2. output of Question 2:=== Product Summaries ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Evaporated Milk (FD-002) - GHS 18.50 | Expires: 2026-11-30
Electric Kettle (EL-101) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-201) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB

=== Expiry Checks (Today: 2026-12-28) ===
Is Jasmine Rice expired? No
Is Evaporated Milk expired? Yes

=== Discount on SmartPhone (10% off) ===
Updated Phone Summary: Samsung Galaxy A55 (SP-201) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB

=== Inheritance Verification ===
SmartPhone instanceof ElectronicItem: True
SmartPhone instanceof Product: True
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product



e. 1. Answer to Question 1:## Question 1: Encapsulation (`private` vs `readonly`)

 Difference Between `private` and `readonly`
* **`private` (Visibility):** Controls **who** can see or change a property. Only code inside `StudentRecord` can access `$scores` or `$name`.
* **`readonly` (Mutability):** Controls **whether** a property can ever change after creation. Once `$studentId` is set in the constructor, nothing—not even the class itself—can overwrite it.

 Why `$studentId` is `public readonly` while `$scores` is `private`
* **`public readonly string $studentId`:** External code needs to read a student's ID freely, so `public` lets anyone read it without a getter method. However, an ID must never change once created, so `readonly` locks it permanently.
* **`private array $scores`:** Scores must be added over time, so `$scores` cannot be `readonly`. Making it `private` prevents external code from adding scores over 100 or malformed course codes directly, forcing all additions through `addScore()`.

  2. Answer to README for Question 2:## Question 2: Inheritance (`protected` vs `private` & `final`)

### Why `SmartPhone` can use `$this->name` but not `$this->sku`
* **`protected string $name`:** A `protected` property is accessible inside the class where it is defined (`Product`) and inside any subclass down the inheritance chain (`ElectronicItem` and `SmartPhone`), while remaining hidden from outside code.
* **`private string $sku`:** A `private` property is strictly locked to the exact class that declares it (`Product`). Subclasses like `SmartPhone` inherit it internally (which is why `parent::getSummary()` and `$phone->getSku()` still work), but they cannot read or modify `$this->sku` directly.

### Error When Overriding `getSku()` in `FoodItem`
**PHP Fatal Error:**
```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 25
Explanation:
In Product, getSku() is declared with the final keyword (final public function getSku()). Marking a method as final prevents any child class from overriding or changing its implementation, guaranteeing that every product's SKU is always retrieved in the exact same unmodified way across the entire hierarchy.

f. I used AI to help me understand some code syntaxes that were new to me and why I was getting some errors.


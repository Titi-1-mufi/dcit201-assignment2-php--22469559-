DCIT 201 Assignment 2 – Object-Oriented Programming in PHP

Student Information

- Full Name: Nantogmah Mufida Maltiti
- Student ID: 22469559
- GitHub Repository: https://github.com/Titi-1-mufi/dcit201-assignment2-php--22469559-.git

Project Description

This assignment demonstrates the four main Object-Oriented Programming principles in PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is stored in its own folder.

Folder Structure

dcit201-assignment2-php-22469559/
│
├── q1-encapsulation/
│   └── index.php
│
├── q2-inheritance/
│   └── index.php
│
├── q3-polymorphism/
│   └── index.php
│
├── q4-abstraction/
│   ├── index.php
│   └── output/
│
└── README.md

Question 1: Encapsulation – Student Academic Record

Description

This question demonstrates encapsulation using a "StudentRecord" class. It protects student information and scores using access modifiers and provides controlled methods for accessing and modifying data.

How to Run

cd q1-encapsulation
php index.php

Program Output

Student ID: 12345678
Name: Ama Mensah

ADDING SCORES
bool(true)
bool(true)
Invalid score: bool(false)
Duplicate course: bool(false)
Invalid course code: bool(false)

Average: 80
Course count: 2
DCIT 201 Grade: A
Unrecorded course: N/A
Empty name rejected: Name cannot be empty.
Student ID cannot be changed.
Private scores cannot be accessed.

Explanation

Difference between "private" and "readonly":

"private" controls access. A private property can only be accessed directly from within the class where it is declared.
"readonly" prevents a property from being changed after it has been initialized.

The "studentId" property is public and readonly because it should be accessible from outside the class but must not be changed after initialization.

The "scores" property is private because scores should only be managed through the class's methods. This protects the data from unauthorized direct modification.

Question 2: Inheritance – Campus Shop Products

Description

This question demonstrates inheritance using a parent "Product" class and child classes such as "FoodItem", "ElectronicItem", and "SmartPhone".

The child classes inherit common properties and methods from their parent classes. They can also provide their own additional features.

How to Run

cd q2-inheritance
php index.php

Program Output:

CAMPUS SHOP PRODUCTS

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-12-20
Milk (FD-002) - GHS 35.00 | Expiry Date: 2027-12-30
Headphones (EL-001) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy (PH-001) - GHS 3000.00 | Warranty: 24 months | Storage: 256GB

FOOD EXPIRY CHECK
Rice expired: bool(true)
Milk expired: bool(false)

PHONE DISCOUNT
Samsung Galaxy (PH-001) - GHS 2700.00 | Warranty: 24 months | Storage: 256GB

INHERITANCE CHECK
bool(true)
Parent class: ElectronicItem

Explanation

Why can "SmartPhone" access "$this->name" but not "$this->sku"?

The "$name" property is protected. This means it can be accessed inside the class where it is declared and by its child classes.

The "$sku" property is private. It can only be accessed directly inside the "Product" class where it was declared.

Therefore, "SmartPhone" can access "$this->name" through inheritance but cannot directly access "$this->sku".

Attempt to override "getSku()" in "FoodItem":

Fatal error: Cannot override final method Product::getSku() in C:\Users\HomePC\Desktop\amitproj\DCIT201-ASSIGNMET 2-PHP\q2-inheritance\FoodItem.php on line 29
Stack trace:
#0 C:\Users\HomePC\Desktop\amitproj\DCIT201-ASSIGNMET 2-PHP\q2-inheritance\index.php(6): require_once()
#1 {main}

Explanation of the error:

The "getSku()" method is declared as "final" in the parent "Product" class. A final method cannot be overridden by a child class. Therefore, attempting to redefine it in "FoodItem" produces an error.


Question 3: Polymorphism – Checkout Payment Methods

Description

This question demonstrates polymorphism through a common "PaymentMethod" interface implemented by different payment classes.

Each payment class provides its own implementation of the required methods. The "checkout()" function accepts any object implementing the interface and calculates the appropriate payment fee.

How to Run

cd q3-polymorphism
php index.php

Program Output

CHECKOUT SYSTEM

Amount: GHS 200.00
Method: MTN Mobile Money
Fee: GHS 2.00
Total: GHS 202.00
Amount: GHS 200.00
Method: Card ending in 3456
Fee: GHS 5.00
Total: GHS 205.00
Amount: GHS 200.00
Method: Cash
Fee: GHS 0.00
Total: GHS 200.00
Amount: GHS 200.00
Method: GCB Bank Transfer
Fee: GHS 3.50
Total: GHS 203.50

Total fees: GHS 10.50

Invalid phone rejected: Phone number must be 10 digits starting with 0.

Explanation

How does "checkout()" give a different result for each object although its code never changes?

The "checkout()" function accepts an object that implements the "PaymentMethod" interface.

Although the function remains the same, each payment object has its own implementation of methods such as "getName()" and "getFee()".

When "checkout()" calls these methods, PHP executes the implementation belonging to the actual object passed into the function. This is polymorphism.

What would be needed to support a new payment type such as a gift voucher?

A new "GiftVoucher" class would need to be created. It would implement the "PaymentMethod" interface and provide its own implementations of "getName()" and "getFee()".

What would not need to change?

The existing "checkout()" function would not need to change because it already accepts any object implementing "PaymentMethod".

The existing payment classes would also not need to be rewritten.

Question 4: Abstraction – Report Exporters

Description

This question demonstrates abstraction using an interface, a trait, an abstract class, and concrete exporter classes.

The system exports student scores into CSV and Markdown formats. Both exporters follow the same general process, but their formatting differs.

How to Run

cd q4-abstraction
php index.php

Program Output

CSV EXPORT
"Student","Lab 1","Lab 2","Total"
"Ama Mensah","18","19","37"
"Kwame Boateng","15","17","32"
"Efua Owusu","20","18","38"
"Total records: 3","Generated on 2026-12-27"

MARKDOWN EXPORT
# DCIT 201 Lab Scores

| Student | Lab 1 | Lab 2 | Total |
| --- | --- | --- | --- |
| Ama Mensah | 18 | 19 | 37 |
| Kwame Boateng | 15 | 17 | 32 |
| Efua Owusu | 20 | 18 | 38 |

_Records: 3 — Generated on 2026-12-27_

Saved CSV: output/lab_scores.csv
Saved Markdown: output/lab_scores.md

Expected error instantiating ReportExporter: Cannot instantiate abstract class ReportExporter


Generated Files

- CSV report: "output/lab_scores.csv"
- Markdown report: "output/lab_scores.md"

Explanation

Why is "export()" final while "formatHeader()" and "formatRow()" are abstract?

The "export()" method is final because the overall export process should remain consistent for every report exporter. It builds the header, processes the rows, and adds the footer.

The "formatHeader()" and "formatRow()" methods are abstract because different exporters need to format their headers and rows differently.

For example, a CSV exporter separates values using commas, while a Markdown exporter formats the information as a Markdown table.

Compare the roles of the interface, abstract class, and trait.

- Interface ("Exportable"): Defines the methods that a class must provide to be considered exportable.
- Abstract class ("ReportExporter"): Provides the shared structure and common export process. It also declares methods that child classes must implement.
- Trait ("Timestampable"): Provides reusable functionality for generating a timestamp. It allows the class to use the "stamp()" method without having to rewrite that method.

AI Tool Declaration
I used ChatGPT as an AI tool to explain PHP concepts, clarify assignment requirements, and help me understand error messages and organize this README. I wrote and tested my own PHP implementation.

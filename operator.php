<?php

// # PHP Operators: A Comprehensive Guide for Students

/*
Welcome back! In this note, we will explore PHP Operators. 
Operators are used to perform operations on variables and values. 
They are the building blocks of any PHP script, allowing you to perform everything from basic arithmetic to complex logical comparisons.
*/

// ## What are Operators?

/*
Operators are symbols that tell the PHP processor to perform certain mathematical or logical manipulations. 
PHP language supports a wide variety of operators.
*/

// ## PHP Operator Types

/*
PHP operators can be classified into the following categories:

1.  **Arithmetic Operators**
2.  **Assignment Operators**
3.  **Comparison Operators**
4.  **Increment/Decrement Operators**
5.  **Logical Operators**
6.  **String Operators**
7.  **Array Operators**
8.  **Conditional Assignment Operators**
*/

// --- Step-by-Step Exploration of Operators ---

// ### 1. Arithmetic Operators

/*
These operators are used to perform common arithmetical operations, such as addition, subtraction, multiplication etc.
*/

echo "<h1>Arithmetic Operators</h1>";

$x = 10;
$y = 5;

echo "x = $x, y = $y <br><br>";

echo "Addition (x + y): " . ($x + $y) . "<br>";       // Output: 15
echo "Subtraction (x - y): " . ($x - $y) . "<br>";     // Output: 5
echo "Multiplication (x * y): " . ($x * $y) . "<br>"; // Output: 50
echo "Division (x / y): " . ($x / $y) . "<br>";         // Output: 2
echo "Modulus (x % y): " . ($x % $y) . "<br>";           // Output: 0 (remainder of x divided by y)
echo "Exponentiation (x ** y): " . ($x ** $y) . "<br>"; // Output: 100000 (x to the power of y)


// ### 2. Assignment Operators

/*
These operators are used to assign values to variables.
The basic assignment operator is "=". The others are shorthand operators.
*/

echo "<h1>Assignment Operators</h1>";

$a = 20;
echo "Initial value of a: $a <br>";

$a += 5; // same as $a = $a + 5;
echo "a += 5: " . $a . "<br>"; // Output: 25

$a -= 10; // same as $a = $a - 10;
echo "a -= 10: " . $a . "<br>"; // Output: 15

$a *= 2; // same as $a = $a * 2;
echo "a *= 2: " . $a . "<br>"; // Output: 30

$a /= 3; // same as $a = $a / 3;
echo "a /= 3: " . $a . "<br>"; // Output: 10


// ### 3. Comparison Operators

/*
These operators are used to compare two values (number or string).
They return a boolean value (TRUE or FALSE).
*/

echo "<h1>Comparison Operators</h1>";

$p = 100;
$q = "100";

echo "p = 100, q = \"100\" <br><br>";

var_dump($p == $q);  // Equal: TRUE, because values are equal
echo "<br>";
var_dump($p === $q); // Identical: FALSE, because types are not equal (integer vs string)
echo "<br>";
var_dump($p != $q);  // Not equal: FALSE
echo "<br>";
var_dump($p !== $q); // Not identical: TRUE
echo "<br>";
var_dump($p > 50);   // Greater than: TRUE
echo "<br>";
var_dump($p < 50);   // Less than: FALSE
echo "<br>";
var_dump($p >= 100); // Greater than or equal to: TRUE
echo "<br>";
var_dump($p <= 100); // Less than or equal to: TRUE
echo "<br>";


// ### 4. Increment/Decrement Operators

/*
These operators are used to increment or decrement a variable's value.
*/

echo "<h1>Increment/Decrement Operators</h1>";

$i = 10;
echo "Initial value of i: $i <br><br>";

echo "Post-increment (i++): " . $i++ . "<br>"; // Returns $i (10), then increments $i by one.
echo "Value of i after post-increment: " . $i . "<br>"; // Output: 11

echo "Pre-increment (++i): " . ++$i . "<br>";   // Increments $i by one, then returns $i (12).
echo "<br>";

$j = 5;
echo "Initial value of j: $j <br><br>";

echo "Post-decrement (j--): " . $j-- . "<br>"; // Returns $j (5), then decrements $j by one.
echo "Value of j after post-decrement: " . $j . "<br>"; // Output: 4

echo "Pre-decrement (--j): " . --$j . "<br>";   // Decrements $j by one, then returns $j (3).


// ### 5. Logical Operators

/*
These operators are used to combine conditional statements.
*/

echo "<h1>Logical Operators</h1>";

$age = 25;
$has_license = true;

// And (&& or and): Both conditions must be true
if ($age > 18 && $has_license) {
    echo "You can drive.<br>";
}

// Or (|| or or): At least one condition must be true
if ($age < 18 || !$has_license) {
    echo "You cannot drive legally.<br>";
} else {
    echo "You can drive legally.<br>";
}

// Not (!): Inverts the boolean value
if (!$has_license) {
    echo "You need a license to drive.<br>";
}

// Xor: One of the conditions must be true, but not both
$is_raining = true;
$is_sunny = false;
if ($is_raining xor $is_sunny) {
    echo "The weather is not mixed.<br>";
}


// ### 6. String Operators

/*
PHP has two operators that are specially designed for strings.
*/

echo "<h1>String Operators</h1>";

$text1 = "Hello";
$text2 = " World!";

// Concatenation (.): Joins two strings
$full_text = $text1 . $text2;
echo "Concatenation: " . $full_text . "<br>"; // Output: Hello World!

// Concatenation assignment (.=): Appends the right side string to the left side string
$greeting = "Good";
$greeting .= " Morning!";
echo "Concatenation assignment: " . $greeting . "<br>"; // Output: Good Morning!


// ### 7. Array Operators

/*
These operators are used to compare arrays.
*/

echo "<h1>Array Operators</h1>";

$arr1 = array("a" => "apple", "b" => "banana");
$arr2 = array("c" => "cherry", "d" => "date");

// Union (+): Merges two arrays
$merged_array = $arr1 + $arr2;
print_r($merged_array);
echo "<br>";

$arr3 = array("a" => "apple", "b" => "banana");
$arr4 = array("a" => "apple", "b" => "banana");

// Equality (==): TRUE if arrays have the same key/value pairs
var_dump($arr3 == $arr4); // Output: bool(true)
echo "<br>";

// Identity (===): TRUE if arrays have the same key/value pairs in the same order and of the same types
var_dump($arr3 === $arr4); // Output: bool(true)
echo "<br>";


// ### 8. Conditional Assignment Operators

/*
These operators are used to set a value depending on conditions.
*/

echo "<h1>Conditional Assignment Operators</h1>";

// Ternary Operator (?:)
$user = "John";
$status = (empty($user)) ? "Guest" : "Logged In";
echo "Status: " . $status . "<br>"; // Output: Logged In

// Null Coalescing Operator (??)
// Returns the first operand if it exists and is not NULL; otherwise, it returns the second operand.
$color = null;
echo "Favorite color: " . ($color ?? "Blue") . "<br>"; // Output: Blue

$name = "Jane";
echo "Username: " . ($name ?? "Guest") . "<br>"; // Output: Jane


/*
This concludes our comprehensive note on PHP operators. 
Mastering these operators will give you the power to write dynamic and functional PHP code.
*/

?>

<?php

// # PHP Functions: A Comprehensive Guide for Students

/*
Welcome! In this note, we will explore functions in PHP. 
Functions are reusable blocks of code that perform a specific task. 
They are essential for organizing your code, making it more readable, and avoiding repetition.
*/

// ## What are Functions?

/*
Functions are named blocks of code that can be called (executed) from anywhere in your script. 
They may accept input values (arguments) and may return a value.
*/

// ## Why Use Functions?

/*
- **Reusability:** Write code once and use it multiple times.
- **Organization:** Break down complex tasks into smaller, manageable parts.
- **Readability:** Make your code easier to understand.
- **Maintainability:** Easier to update and debug.
*/

// ## Defining a Function

/*
**Syntax:**
function functionName(argument1, argument2, ...) {
 // code to be executed
 return value; // optional
}
*/

// ### Example: A simple function that adds two numbers

function addNumbers($num1, $num2) {
 $sum = $num1 + $num2;
 return $sum;
}


// ## Calling a Function

/*
To use a function, you must call it by its name, followed by parentheses `()`. 
If the function expects arguments, you must pass them inside the parentheses.
*/

echo "<h1>Defining and Calling Functions</h1>";

// Calling the addNumbers function
$result = addNumbers(5, 3);
echo "The sum of 5 and 3 is: " . $result . "<br><br>"; // Output: 8


// ## Function Arguments

/*
Arguments are values passed to a function when it is called. 
They are used to provide the function with the data it needs to perform its task.

PHP supports different types of arguments:

1.  **Required Arguments:** Must be passed when the function is called.
2.  **Optional Arguments:** Have default values and can be omitted when the function is called.
*/

// ### Example: Function with optional arguments

function greet($name, $greeting = "Hello") {
 return "$greeting, $name!";
}

echo "<h1>Function Arguments</h1>";

echo greet("Alice") . "<br>";      // Output: Hello, Alice!
echo greet("Bob", "Good morning") . "<br><br>"; // Output: Good morning, Bob!


// ## Return Values

/*
A function can return a value using the `return` statement. 
The returned value can be of any data type. 
If a function does not have a `return` statement, it returns `NULL` by default.
*/

// ### Example: Function that returns a string

function getFullName($firstName, $lastName) {
 return $firstName . " " . $lastName;
}

echo "<h1>Return Values</h1>";

$fullName = getFullName("John", "Doe");
echo "Full name: " . $fullName . "<br><br>"; // Output: John Doe


// ## Pass by Reference

/*
By default, function arguments are passed by value, meaning a copy of the variable is passed to the function. 
If you want a function to modify the original variable, you can pass it by reference using the `&` symbol.
*/

// ### Example: Pass by reference

function add_five(&$value) {
 $value += 5;
}

echo "<h1>Pass by Reference</h1>";

$number = 10;
add_five($number);
echo "The value of number after add_five: " . $number . "<br><br>"; // Output: 15


// ## Variadic Functions

/*
Variadic functions can accept an arbitrary number of arguments. 
This is achieved using the `...` syntax.  Inside the function, these arguments are available as an array.
*/

// ### Example: Variadic function to calculate the sum of numbers

function sum(...$numbers) {
 $total = 0;
 foreach ($numbers as $number) {
  $total += $number;
 }
 return $total;
}

echo "<h1>Variadic Functions</h1>";

echo "Sum of 1, 2, 3: " . sum(1, 2, 3) . "<br>";           // Output: 6
echo "Sum of 5, 10, 15, 20: " . sum(5, 10, 15, 20) . "<br><br>"; // Output: 50

// ## Variable Scope

/*
The scope of a variable determines where it can be accessed in your code. 
PHP has two main types of variable scope:

1.  **Local Scope:** Variables declared inside a function are local and can only be accessed within that function.
2.  **Global Scope:** Variables declared outside a function are global and can be accessed from anywhere in the script, except inside functions by default.  To access a global variable inside a function, you need to use the `global` keyword.
*/

// ### Example: Variable scope

$globalVar = "This is a global variable.";

function testScope() {
 global $globalVar; // Accessing the global variable
 $localVar = "This is a local variable.";
 echo $globalVar . "<br>"; // Output: This is a global variable.
 echo $localVar . "<br>";  // Output: This is a local variable.
}

echo "<h1>Variable Scope</h1>";

testScope();
//echo $localVar; // This would cause an error because $localVar is not accessible outside the function.
echo "<br><br>";


// ## Anonymous Functions (Closures)

/*
Anonymous functions, also known as closures, are functions without a name. 
They can be assigned to variables and passed as arguments to other functions.
*/

// ### Example: Anonymous function

$greetAnonymous = function ($name) {
 return "Hello, $name!";
};

echo "<h1>Anonymous Functions (Closures)</h1>";

echo $greetAnonymous("Jane") . "<br><br>"; // Output: Hello, Jane!


// ## Public Functions (in the context of classes)

/*
When dealing with classes in PHP (Object-Oriented Programming), functions are called methods. 
A `public` function/method means it can be accessed from anywhere - inside the class, outside the class, and by inheriting classes.

**Example:**
```php
class MyClass {
 public function myPublicFunction() {
  echo "This is a public function.";
 }
}

$obj = new MyClass();
$obj->myPublicFunction(); // Accessible from outside the class
```
*/



/*
This concludes our comprehensive note on PHP functions. 
Mastering functions will greatly improve your ability to write clean, organized, and reusable PHP code.
*/

?>

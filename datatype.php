<?php

// # PHP Data Types: A Comprehensive Guide for Students

/*
Welcome to the world of PHP! In this note, we'll explore one of the fundamental concepts of any programming language: Data Types. 
Understanding data types is crucial because it determines what kind of data you can store and manipulate in your PHP scripts.
*/

// ## What are Data Types?

/*
In simple terms, a data type is a classification of data that tells the computer how to interpret its value. 
PHP is a loosely typed language, which means you don't have to explicitly declare the data type of a variable. 
PHP automatically converts the variable to the correct data type, depending on its value.
*/

// ## PHP Data Types

/*
PHP supports the following data types:

1.  **Scalar Types (for single values):**
    *   String
    *   Integer
    *   Float (or Double)
    *   Boolean

2.  **Compound Types (for multiple values):**
    *   Array
    *   Object

3.  **Special Types:**
    *   NULL
    *   Resource
*/

// --- Step-by-Step Exploration of Data Types ---

// ### 1. String

/*
A string is a sequence of characters, like "Hello, world!". 
Strings can be enclosed in single quotes ('') or double quotes ("").
*/

// **Example:**
$greeting = "Hello, student!"; // A string in double quotes
$farewell = 'Goodbye!';      // A string in single quotes

echo "<h1>Strings</h1>";
echo $greeting;
echo "<br>";
echo $farewell;
echo "<br><br>";

// **Key Difference between Single and Double Quotes:**
// Double quotes process special characters and variables, while single quotes do not.

$name = "John";
echo "Hello, $name"; // Output: Hello, John
echo "<br>";
echo 'Hello, $name'; // Output: Hello, $name
echo "<br><br>";


// ### 2. Integer

/*
An integer is a non-decimal number. It can be positive or negative.
*/

// **Example:**
$age = 25;
$temperature = -10;

echo "<h1>Integers</h1>";
echo "Age: " . $age;
echo "<br>";
echo "Temperature: " . $temperature;
echo "<br><br>";

// We can use var_dump() to see the data type and value.
var_dump($age); // Output: int(25)
echo "<br><br>";


// ### 3. Float (or Double)

/*
A float (also known as a double) is a number with a decimal point or a number in exponential form.
*/

// **Example:**
$pi = 3.14159;
$price = 19.99;

echo "<h1>Floats</h1>";
echo "The value of Pi is: " . $pi;
echo "<br>";
echo "The price is: $" . $price;
echo "<br><br>";

var_dump($pi); // Output: float(3.14159)
echo "<br><br>";


// ### 4. Boolean

/*
A boolean represents two possible states: TRUE or FALSE. 
Booleans are often used in conditional testing.
*/

// **Example:**
$is_student = true;
$is_teacher = false;

echo "<h1>Booleans</h1>";
echo "Is a student? " . ($is_student ? 'Yes' : 'No');
echo "<br>";
echo "Is a teacher? " . ($is_teacher ? 'Yes' : 'No');
echo "<br><br>";

var_dump($is_student); // Output: bool(true)
echo "<br><br>";


// ### 5. Array

/*
An array stores multiple values in one single variable.
There are three types of arrays in PHP:
    - Indexed arrays: Arrays with a numeric index.
    - Associative arrays: Arrays with named keys.
    - Multidimensional arrays: Arrays containing one or more arrays.
*/

echo "<h1>Arrays</h1>";

// **Indexed Array:**
$colors = array("Red", "Green", "Blue");
// or using shorthand syntax: $colors = ["Red", "Green", "Blue"];
echo "The second color is: " . $colors[1]; // Output: Green
echo "<br>";

// **Associative Array:**
$student_info = array("name" => "Jane", "age" => 22, "grade" => "A");
// or using shorthand syntax: $student_info = ["name" => "Jane", "age" => 22, "grade" => "A"];
echo $student_info["name"] . " is " . $student_info["age"] . " years old."; // Output: Jane is 22 years old.
echo "<br>";

// **Multidimensional Array:**
$students = array(
    array("name" => "John", "age" => 20),
    array("name" => "Jane", "age" => 22)
);
echo $students[0]["name"]; // Output: John
echo "<br><br>";

var_dump($colors);
echo "<br><br>";


// ### 6. Object

/*
An object is an instance of a class. A class is a template for objects, and an object is a member of a class.
Objects have properties and methods.
*/

echo "<h1>Objects</h1>";

class Student {
    public $name;
    public $age;

    function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    function greet() {
        return "Hello, my name is " . $this->name;
    }
}

$student1 = new Student("Peter", 21);

echo $student1->greet(); // Output: Hello, my name is Peter
echo "<br>";
var_dump($student1);
echo "<br><br>";


// ### 7. NULL

/*
NULL is a special data type which can have only one value: NULL.
A variable of data type NULL is a variable that has no value assigned to it.
*/

echo "<h1>NULL</h1>";

$no_value = null;
var_dump($no_value); // Output: NULL
echo "<br><br>";


// ### 8. Resource

/*
A resource is a special variable, holding a reference to an external resource.
Resources are created and used by special functions. For example, a database connection.
*/

echo "<h1>Resource</h1>";
// Example of a resource (file handle)
$file_handle = fopen("datatype.php", "r");
var_dump($file_handle);
fclose($file_handle); // Close the resource
echo "<br><br>";


// ## Type Casting

/*
Sometimes you need to change the data type of a variable. This is called type casting.
*/

echo "<h1>Type Casting</h1>";

$number_string = "123.45";
$number_int = (int)$number_string; // Cast to integer
$number_val = intval($number_string); // Convert to integer using the intval() function
$number_float = (float)$number_string; // Cast to float

var_dump($number_string);
echo "<br>";
var_dump($number_int); // Output: int(123)
echo "<br>";
var_dump($number_float); // Output: float(123.45)
echo "<br><br>";

/*
This concludes our comprehensive note on PHP data types. 
Understanding these concepts is the first step to becoming a proficient PHP developer.
Keep practicing and exploring!
*/

?>
<?php

// # PHP Conditional Statements: A Comprehensive Guide for Students

/*
In this note, we'll dive into conditional statements in PHP. 
Conditional statements allow you to perform different actions for different decisions. 
They are a fundamental part of programming, enabling your scripts to respond to different situations and user inputs.
*/

// ## What are Conditional Statements?

/*
Conditional statements control the flow of your program. They execute a block of code only if a specified condition is true. 
If the condition is false, another block of code can be executed.
*/

// ## PHP Conditional Statements

/*
PHP supports the following conditional statements:

1.  **if statement:** Executes a block of code if a condition is true.
2.  **if...else statement:** Executes one block of code if a condition is true and another block if it's false.
3.  **if...elseif...else statement:** Executes different blocks of code for more than two conditions.
4.  **switch statement:** Selects one of many blocks of code to be executed.
*/

// --- Step-by-Step Exploration of Conditional Statements ---

// ### 1. The `if` Statement

/*
The `if` statement is the simplest conditional statement. 
It executes a block of code only when the specified condition is true.

**Syntax:**
if (condition) {
    // code to be executed if condition is true
}
*/

echo "<h1>The `if` Statement</h1>";

$hour = date("H"); // Get the current hour (0-23)

if ($hour < 18) {
    echo "Have a good day!";
}
echo "<br><br>";


// ### 2. The `if...else` Statement

/*
The `if...else` statement allows you to execute one block of code if the condition is true and another if it's false.

**Syntax:**
if (condition) {
    // code to be executed if condition is true
} else {
    // code to be executed if condition is false
}
*/

echo "<h1>The `if...else` Statement</h1>";

$age = 20;

if ($age >= 18) {
    echo "You are eligible to vote.";
} else {
    echo "You are not eligible to vote yet.";
}
echo "<br><br>";


// ### 3. The `if...elseif...else` Statement

/*
This statement is used when you want to check multiple conditions.

**Syntax:**
if (condition1) {
    // code to be executed if condition1 is true
} elseif (condition2) {
    // code to be executed if condition1 is false and condition2 is true
} else {
    // code to be executed if all conditions are false
}
*/

echo "<h1>The `if...elseif...else` Statement</h1>";

$score = 85;

if ($score >= 90) {
    $grade = "A";
} elseif ($score >= 80) {
    $grade = "B";
} elseif ($score >= 70) {
    $grade = "C";
} elseif ($score >= 60) {
    $grade = "D";
} else {
    $grade = "F";
}

echo "Your grade is: " . $grade;
echo "<br><br>";


// ### 4. The `switch` Statement

/*
The `switch` statement is used to perform different actions based on different conditions/values.
It is an alternative to using a long `if...elseif...else` statement.

**Syntax:**
switch (n) {
    case label1:
        // code to be executed if n=label1
        break;
    case label2:
        // code to be executed if n=label2
        break;
    case label3:
        // code to be executed if n=label3
        break;
    ...
    default:
        // code to be executed if n is different from all labels
}
*/

echo "<h1>The `switch` Statement</h1>";

$favorite_color = "red";

switch ($favorite_color) {
    case "red":
        echo "Your favorite color is red!";
        break;
    case "blue":
        echo "Your favorite color is blue!";
        break;
    case "green":
        echo "Your favorite color is green!";
        break;
    default:
        echo "Your favorite color is neither red, blue, nor green!";
}
echo "<br><br>";


// ## Shorthand `if` Statement (Ternary Operator)

/*
PHP also provides a shorthand for the `if...else` statement, known as the ternary operator (?:).
It's a concise way to write simple conditional statements.

**Syntax:**
(condition) ? (value if true) : (value if false);
*/

echo "<h1>Shorthand `if` Statement (Ternary Operator)</h1>";

$user_logged_in = true;

$message = $user_logged_in ? "Welcome back!" : "Please log in.";

echo $message;
echo "<br><br>";

/*
This concludes our comprehensive note on PHP conditional statements. 
By mastering these, you can create dynamic and intelligent web applications that respond to various scenarios.
*/

?>

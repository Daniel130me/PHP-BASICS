<?php

// # PHP Loops: A Comprehensive Guide for Students

/*
Welcome! In this note, we will explore loops in PHP. 
Loops are used to execute the same block of code repeatedly, until a certain condition is met. 
They are essential for automating repetitive tasks and processing large amounts of data.
*/

// ## What are Loops?

/*
Loops are control structures that repeat a block of code. 
Each repetition of the block is called an iteration. 
PHP offers several types of loops, each suited for different situations.
*/

// ## PHP Loop Types

/*
PHP supports the following loop types:

1.  **while loop:** Executes a block of code as long as a condition is true.
2.  **do...while loop:** Executes a block of code once, and then repeats the loop as long as a condition is true.
3.  **for loop:** Executes a block of code a specified number of times.
4.  **foreach loop:** Iterates over elements in an array.
*/

// --- Step-by-Step Exploration of Loops ---

// ### 1. The `while` Loop

/*
The `while` loop executes a block of code as long as the specified condition is true.

**Syntax:**
while (condition) {
 // code to be executed
}
*/

echo "<h1>The `while` Loop</h1>";

$x = 1;

while ($x <= 5) {
 echo "The number is: $x <br>";
 $x++;
}
echo "<br><br>";


// ### 2. The `do...while` Loop

/*
The `do...while` loop is similar to the `while` loop, except that it executes the block of code at least once, 
even if the condition is false to begin with.

**Syntax:**
do {
 // code to be executed
} while (condition);
*/

echo "<h1>The `do...while` Loop</h1>";

$y = 6;

do {
 echo "The number is: $y <br>";
 $y++;
} while ($y <= 5);
echo "<br><br>";


// ### 3. The `for` Loop

/*
The `for` loop is used when you know in advance how many times the script should run.

**Syntax:**
for (initialization; condition; increment) {
 // code to be executed
}
*/

echo "<h1>The `for` Loop</h1>";

for ($i = 0; $i <= 10; $i++) {
 echo "The number is: $i <br>";
}
echo "<br><br>";


// ### 4. The `foreach` Loop

/*
The `foreach` loop is used to iterate over arrays. 
For each element in the array, the loop executes once.

**Syntax:**
foreach ($array as $value) {
 // code to be executed
}

or

foreach ($array as $key => $value) {
 // code to be executed
}
*/

echo "<h1>The `foreach` Loop</h1>";

$colors = array("red", "green", "blue", "yellow");

foreach ($colors as $value) {
 echo "$value <br>";
}
echo "<br>";

$age = array("Peter" => "35", "Ben" => "37", "Joe" => "43");

foreach ($age as $name => $value) {
 echo "$name = $value <br>";
}
echo "<br><br>";


// ## Breaking and Continuing Loops

/*
You can control the flow of loops using `break` and `continue` statements.

- `break`: Terminates the current loop and resumes execution at the next statement after the loop.
- `continue`: Skips the rest of the current loop iteration and continues with the next iteration.
*/

echo "<h1>Breaking and Continuing Loops</h1>";

echo "<b>Break Example:</b><br>";
for ($i = 0; $i < 10; $i++) {
 if ($i == 4) {
 break;
 }
 echo "The number is: $i <br>";
}

echo "<br><b>Continue Example:</b><br>";
for ($i = 0; $i < 10; $i++) {
 if ($i == 4) {
 continue;
 }
 echo "The number is: $i <br>";
}

/*
This concludes our comprehensive note on PHP loops. 
Mastering these loop structures will enable you to write efficient and powerful PHP code.
*/

?>

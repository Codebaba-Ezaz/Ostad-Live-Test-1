<?php
// basic_operations.php
echo "<pre>";

// ✅ Define constants
define('PI', 3.1416);
define('APP_NAME', 'PHP Basics Test');

// ✅ Declare variables
$num1 = 25;
$num2 = 15;

// ✅ Perform arithmetic operations
$add = $num1 + $num2;
$sub = $num1 - $num2;
$mult = $num1 * $num2;
$div = $num1 / $num2;

// ✅ Print results using printf
printf("%.4f\n", PI);
printf("%s\n", APP_NAME);
printf("Number 1: %d\n", $num1);
printf("Number 2: %d\n\n", $num2);
printf("Addition: %d\n", $add);
printf("Subtraction : %d\n", $sub);
printf("Multiplication: %d\n", $mult);
printf("Division: %.2f\n\n", $div);

// ✅ Check which number is greater using if-else
if ($num1 > $num2) {
    printf("%d is greater than %d\n\n", $num1, $num2);
} 
else if ($num1 < $num2) 
    {
    printf("%d is greater than %d\n\n", $num2, $num1);
} 
else {
    printf("Both numbers are equal\n\n");
}

// ✅ Use ternary operator to check if sum is even or odd
$sum = $num1 + $num2;
$eo = ($sum % 2 == 0) ? "Even" : "Odd";
printf("Sum of %d and %d is %d = %s\n", $num1, $num2, $sum, $eo);

echo "</pre>";
?>

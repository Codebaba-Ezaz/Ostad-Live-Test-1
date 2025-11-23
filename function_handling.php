<?php
// function_handling.php
echo "<pre>";

// ✅ Function to add two numbers
function addNumbers($a, $b) {
    return $a + $b;
}

// ✅ Function to check even or odd
function checkEven($num) {
    if ($num % 2 == 0) {
        return "Even";
    } else {
        return "Odd";
    }
}

// ✅ Call functions and display results
$sum = addNumbers(10, 5);
echo "Sum: $sum\n";
echo "Sum is: " . checkEven($sum) . "\n";
echo "</pre>";
?>

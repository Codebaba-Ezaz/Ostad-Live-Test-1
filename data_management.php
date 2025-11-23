<?php
// data_management.php
echo "<pre>";
// ✅ Create array of fruits
$fruits = array("Apple", "Banana", "Orange");

// ✅ Loop through and display fruits
echo "Fruits List:\n";
foreach ($fruits as $fruit) {
    echo $fruit . "\n";
}

// ✅ Write fruits to a file
$filename = "fruits.txt";
$content = implode("\n", $fruits);
file_put_contents($filename, $content);
echo "\nFruits saved to $filename\n";

// ✅ Read file content and display
echo "\nReading from $filename:\n";
$fileContent = file_get_contents($filename);
echo $fileContent . "\n";
echo "</pre>";
?>

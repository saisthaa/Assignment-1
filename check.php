<?php
$number = 42;

if ($number >= 1 && $number <= 100 && $number % 2 == 0) {
    echo "$number is between 1 and 100 and is even.";
} else {
    echo "$number does not meet the conditions.";
}
?>
<?php
// ---------------------------------------------------------
// linear_search.php
// Works in browser (XAMPP) using HTML form input.
// Implements manual Linear Search with required function.
// ---------------------------------------------------------

// Linear Search Function
function linearSearch($array, $target) {
    for ($i = 0; $i < count($array); $i++) {
        if ($array[$i] == $target) {
            return $i; // Return index if found
        }
    }
    return -1; // Not found
}

// Create array of at least 10 elements
$data = [10, 25, 30, 5, 8, 15, 60, 22, 11, 90];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Linear Search</title>
</head>
<body>

<h2>Linear Search Program</h2>

<form method="POST">
    Enter value to search: 
    <input type="text" name="target" required>
    <button type="submit">Search</button>
</form>

<?php
// Check if form was submitted
if (isset($_POST['target'])) {
    $target = $_POST['target'];

    // Perform the search
    $result = linearSearch($data, $target);

    // Output result
    if ($result != -1) {
        echo "<p><strong>$target</strong> found at index <strong>$result</strong>.</p>";
    } else {
        echo "<p><strong>$target</strong> not found in the array.</p>";
    }
}
?>

</body>
</html>

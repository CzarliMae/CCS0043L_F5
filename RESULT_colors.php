<?php
session_start();
?>

<!DOCTYPE html>
<html>
<body>

<h2>My Favorite Colors</h2>

<?php
if (isset($_SESSION['colors'])) {
    $colors = $_SESSION['colors'];

    for ($i = 0; $i < count($colors); $i++) {
        $c = $colors[$i];

        echo "My Favorite Color " . ($i + 1) . ": 
        <span style='color:$c; font-weight:bold;'>$c</span><br>";
    }
} else {
    echo "No colors found.";
}
?>

</body>
</html>
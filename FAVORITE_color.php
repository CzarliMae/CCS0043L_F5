<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['colors'] = [
        $_POST['color1'],
        $_POST['color2'],
        $_POST['color3'],
        $_POST['color4'],
        $_POST['color5']
    ];

    header("Location: RESULT_colors.php");
    exit(); // IMPORTANT
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Enter your favorite colors</h2>

<form method="POST">
    Color 1: <input type="text" name="color1"><br>
    Color 2: <input type="text" name="color2"><br>
    Color 3: <input type="text" name="color3"><br>
    Color 4: <input type="text" name="color4"><br>
    Color 5: <input type="text" name="color5"><br><br>
    <input type="submit" value="Send Colors">
</form>

</body>
</html>
``
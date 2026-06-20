<!DOCTYPE html>
<html>
<body>

<h2>Enter your information</h2>

<form method="post">
    First Name: <input type="text" name="firstname"><br>
    Middle Name: <input type="text" name="middlename"><br>
    Last Name: <input type="text" name="lastname"><br>
    <input type="submit" value="Save Cookies">
</form>

<?php
// When form is submitted, set cookies
if (isset($_POST['firstname'])) {

    // Cookies will appear after specific time
    setcookie("firstname", $_POST['firstname'], time() + 10);
    setcookie("middlename", $_POST['middlename'], time() + 20);
    setcookie("lastname", $_POST['lastname'], time() + 30);

    echo "<p>Cookies are being set...</p>";
}

// Display cookies
echo "<h3>Saved Cookies:</h3>";

if (isset($_COOKIE['firstname'])) {
    echo "First Name: " . $_COOKIE['firstname'] . "<br>";
}
if (isset($_COOKIE['middlename'])) {
    echo "Middle Name: " . $_COOKIE['middlename'] . "<br>";
}
if (isset($_COOKIE['lastname'])) {
    echo "Last Name: " . $_COOKIE['lastname'] . "<br>";
}
?>

</body>
</html>
<!DOCTYPE html>
<html>
<body>

<form method="GET">
    First Name: <input type="text" name="firstname"><br>
    Middle Name: <input type="text" name="middlename"><br>
    Last Name: <input type="text" name="lastname"><br>
    Date of Birth: <input type="text" name="dob"><br>
    Address: <input type="text" name="address"><br>
    <input type="submit" value="Submit">
</form>

<?php
if (isset($_GET['firstname'])) {
    echo "<h3>Result:</h3>";
    echo "First Name: " . $_GET['firstname'] . "<br>";
    echo "Middle Name: " . $_GET['middlename'] . "<br>";
    echo "Last Name: " . $_GET['lastname'] . "<br>";
    echo "Date of Birth: " . $_GET['dob'] . "<br>";
    echo "Address: " . $_GET['address'] . "<br>";
}
?>

</body>
</html>
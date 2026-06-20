<!DOCTYPE html>
<html>
<body>

<form method="POST">
    First Name: <input type="text" name="firstname"><br>
    Middle Name: <input type="text" name="middlename"><br>
    Last Name: <input type="text" name="lastname"><br>
    Date of Birth: <input type="text" name="dob"><br>
    Address: <input type="text" name="address"><br>
    <input type="submit" value="Submit">
</form>

<?php
if (isset($_POST['firstname'])) {
    echo "<h3>Result:</h3>";
    echo "First Name: " . $_POST['firstname'] . "<br>";
    echo "Middle Name: " . $_POST['middlename'] . "<br>";
    echo "Last Name: " . $_POST['lastname'] . "<br>";
    echo "Date of Birth: " . $_POST['dob'] . "<br>";
    echo "Address: " . $_POST['address'] . "<br>";
}
?>

</body>
</html>
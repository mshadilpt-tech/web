
<html>
<head>
    <title>Student Details</title>
</head>
<body>

<h2>Student Details</h2>

<form method="post">
    Name:
    <input type="text" name="name" required><br><br>

    Email id:
    <input type="email" name="email" required><br><br>

    Address:
    <textarea name="address" rows="5" cols="25" required></textarea><br><br>

    Gender:
    <input type="radio" name="gender" value="female" required>Female
    <input type="radio" name="gender" value="male">Male
    <br><br>

    DOB:
    <input type="date" name="dob" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];

    echo "<h2>Student Details</h2>";
    echo "Name: $name<br>";
    echo "Email id: $email<br>";
    echo "Address: $address<br>";
    echo "Gender: $gender<br>";
    echo "DOB: $dob<br>";
}
?>

</body>
</html>

<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Display Biodata</title>
</head>
<body>

<h2>Student Biodata</h2>

<p>Name: <?php echo htmlspecialchars($_SESSION['nama']); ?></p>

<p>Matric Number: <?php echo htmlspecialchars($_SESSION['matrik']); ?></p>

<p>Course: <?php echo htmlspecialchars($_SESSION['kursus']); ?></p>

<p>Phone Number: <?php echo htmlspecialchars($_SESSION['telefon']); ?></p>

<p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>

<a href="index.php">Back to Form</a>

</body>
</html>

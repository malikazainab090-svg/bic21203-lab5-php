<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php
        // Store personal details in PHP variables
        $name = "Malika Zainab";
        $matric = "AI250005";
        $course = "Bachelor of Computer Science with Honours";
        $yearOfStudy = "Year 2 (Semester 3)";
        $address = "Kolej Kediaman Tun Syed Nasir, UTHM, 86400 Parit Raja, Johor";
    ?>

    <table border="1" cellpadding="6">
        <tr>
            <td><strong>Name</strong></td>
            <td><?php echo $name; ?></td>
        </tr>
        <tr>
            <td><strong>Matric number</strong></td>
            <td><?php echo $matric; ?></td>
        </tr>
        <tr>
            <td><strong>Course</strong></td>
            <td><?php echo $course; ?></td>
        </tr>
        <tr>
            <td><strong>Year of study</strong></td>
            <td><?php echo $yearOfStudy; ?></td>
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td><?php echo $address; ?></td>
        </tr>
    </table>
</body>
</html>
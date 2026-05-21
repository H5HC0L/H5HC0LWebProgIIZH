<?php
$file = 'data.txt';

if (isset($_GET['action'])) {
    $action = $_GET['action'];
} else {
    $action = 'list'; 
}

if ($action == 'store') {
    $brand = $_POST['brand'];
    $plate = $_POST['plate'];
    $string_to_save = $brand . " " . $plate;
    file_put_contents($file, $string_to_save, FILE_APPEND);
    header('Location: index.php?action=list');
}
if ($action == 'delete') {
    $id = $_GET['id'];
    $all_lines = file($file);
    unset($all_lines[$id]);
    file_put_contents($file, ""); 
    foreach ($all_lines as $line) {
        file_put_contents($file, $line, FILE_APPEND);
    }
    header('Location: index.php?action=list');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav>
        <a href="index.php?action=list">View All Cars</a> | 
        <a href="index.php?action=form">Add a Car</a>
    </nav>
    <?php if ($action == 'list') { ?>
        <h2>Car list</h2>
        <table>
            <tr>
                <th>Brand</th>
                <th>License Plate</th>
                <th>Action</th>
            </tr>
            <?php
            $lines = file($file);
            if (empty($lines)) {
                echo "<tr><td colspan='3'>No cars found in data.txt</td></tr>";
            } else {
                foreach ($lines as $key => $line) {
                    $car_data = explode("|", $line);
                    
                    echo "<tr>";
                    echo "<td>" . $car_data[0] . "</td>";
                    echo "<td>" . $car_data[1] . "</td>";
                    echo "<td><a href='index.php?action=delete&id=" . $key . "'>Delete</a></td>";
                    echo "</tr>";
                }
            }
            ?>
        </table>
    <?php } ?>
     <?php if ($action == 'form') { ?>
        
        <h2>Add a New Car</h2>
        <form action="index.php?action=store" method="POST">
            <p>
                <label>Car Brand:</label><br>
                <input type="text" name="brand">
            </p>
            <p>
                <label>License Plate:</label><br>
                <input type="text" name="plate">
            </p>
            <p>
                <input type="submit" value="Save Data">
            </p>
        </form>

    <?php } ?>

</body>
</html>
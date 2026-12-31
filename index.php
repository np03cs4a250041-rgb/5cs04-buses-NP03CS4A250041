<?php
require "connect.php";

$buses = $pdo->query("SELECT * FROM exam_buses")
             ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Buses</h1>

<form action="add.php" method="POST">

    <input type="text" name="bus name" placeholder="bus name">

    <input type="number" name="seats" placeholder="seats">

    <button type="submit">Add bus</button>

</form>

<div class="cards">
    <?php foreach ($buses as $bus) { ?>
        <div class="card">
            <p>City ID: <?php echo htmlspecialchars($book['city_id']); ?></p>
            <p>Bus name: <?php echo htmlspecialchars($book['bus_name']); ?></p>
            <p>Seats: <?php echo htmlspecialchars($book['seats']); ?></p>
        </div>
    <?php } ?>
</div>

</body>
</html>


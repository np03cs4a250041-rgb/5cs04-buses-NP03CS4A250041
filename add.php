<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $stmt = $pdo->prepare(
        "INSERT INTO exam_buses (bus name, seats)
         VALUES (?, ?)"
    );

    $stmt->execute([
        $_POST["bus name"],
        $_POST["seats"]
    ]);

    header("Location: index.php");
    exit;
}
?>

<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $service = $_POST['service'];

    addData($name, $time, $date, $service);
    header("Location: ./index.php");
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Form</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <main class="form-box">
        <h1>Tambah Jadwal</h1>
        <form action="" method="post">
            <div>
                <label for="name">Nama: </label>
                <input type="text" name="name" id="name" required>
            </div>
            <div>
                <label for="date">Tanggal: </label>
                <input type="date" name="date" id="date" required>
            </div>
            <div>
                <label for="time">Waktu: </label>
                <input type="time" name="time" id="time" required>
            </div>
            <div>
                <label for="service">Layanan: </label>
                <input type="text" name="service" id="service" required>
            </div>
            <button type="submit">Tambah</button>
        </form>

    </main>

</body>
</html>
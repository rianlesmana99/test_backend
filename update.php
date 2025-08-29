<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $service = $_POST['service'];

    updateData($id, $name, $time, $date, $service);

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
        <h1>Update Shecdule</h1>
        <?php if (isset($_GET["id"])) : ?>
            <form action method="post">
                <input type="hidden" name="id" value="<?= $_GET["id"] ?>">
                <div>
                    <label for="name">Nama: </label>
                    <input type="text" name="name" id="name" value="<?= $_GET["name"] ?>" required>
                </div>
                <div>
                    <label for="date">Tanggal: </label>
                    <input type="date" name="date" id="date" value="<?= $_GET["date"] ?>" required>
                </div>
                <div>
                    <label for="time">Waktu: </label>
                    <input type="time" name="time" id="time" value="<?= $_GET["time"] ?>" required>
                </div>
                <div>
                    <label for="service">Layanan: </label>
                    <input type="text" name="service" id="service" value="<?= $_GET["service"] ?>" required>
                </div>
                <button type="submit">Submit</button>
            </form>
        <?php endif; ?>
    </main>

</body>
</html>
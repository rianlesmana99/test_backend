<?php
require 'db.php';

$result = getAll();
$num = 1;

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $sql = "DELETE FROM books WHERE id=$id";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        header("Location: ./index.php");
    } else {
        die("Error". mysqli_connect_error());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <main class="main-box">
        <h1>Jadwal Layanan Docker</h1>
        <a href="./add.php" id="blue">Add Schedule</a>
        <table class="table-box">
            <tr class="table-head">
                <th>No</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Service</th>
                <th>Action</th>
            </tr>
            <?php while ($data = $result->fetch_object()) : ?>
                <tr class="table-data">
                    <td><?= $num ?></td>
                    <td><?= $data->name ?></td>
                    <td><?= $data->date ?></td>
                    <td><?= $data->time ?></td>
                    <td><?= $data->service ?></td>
                    <td class="action-btn">
                        <a id="red" href="./index.php?delete=<?= $data->id ?>">Delete</a>
                        <a id="green" href="./update.php?id=<?= $data->id ?>&name=<?= $data->name ?>&time=<?= $data->time ?>&service=<?= $data->service ?>&date=<?= $data->date ?>">Update</a>
                    </td>
                </tr>
            <?php $num++; ?>
            <?php endwhile; ?>
        </table>
    </main>
</body>
</html>
<?php
$host = "mysql_db";
$port =3306;
$user = "root";
$password = "1234567890";

$conn = mysqli_connect($host, $user, $password, "my_database", $port);

if (!$conn) {
    die("Error: ". mysqli_connect_error());
}

function getAll() {
    global $conn;
    $sql = "SELECT * FROM books";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        return $result;
    }
}

function addData($name, $time, $date, $service) {
    global $conn;
    $sql = "INSERT INTO books (name, time, date, service) VALUES ('$name', '$time', '$date', '$service')";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("Error". mysqli_connect_error());
    }
}

function updateData($id, $name, $time, $date, $service) {
    global $conn;
    $sql = "UPDATE books SET name='$name', time='$time', date='$date', service='$service' WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("Error". mysqli_connect_error());
    }
}
<?php
echo "PHP version: " . phpversion() . "<br>";

$conn = new mysqli("db", "root", "root", "bookstore");
if ($conn->connect_error) {
    die("Loi ket noi: " . $conn->connect_error);
}
echo "Ket noi MySQL thanh cong! MySQL version: " . $conn->server_info;
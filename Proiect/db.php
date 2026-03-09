<?php
session_start();

$conn = new mysqli("localhost", "root", "", "magazin");

if ($conn->connect_error) {
    die("Conexiune DB esuata");
}
?>
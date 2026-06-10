<?php
session_start();

function esteLogat() {
    return isset($_SESSION['user_name']);
}

function necesitaLogin() {
    if (!esteLogat()) {
        header("Location: login.php");
        exit();
    }
}
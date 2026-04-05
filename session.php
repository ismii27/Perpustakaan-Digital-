<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function isSiswa() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'siswa';
}

function redirectIfNotLoggedIn($role = null) {
    if (!isLoggedIn()) {
        header('Location: ../index.php');
        exit();
    }
    
    if ($role == 'admin' && !isAdmin()) {
        header('Location: ../index.php');
        exit();
    }
    
    if ($role == 'siswa' && !isSiswa()) {
        header('Location: ../index.php');
        exit();
    }
}
?>
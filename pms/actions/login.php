<?php
session_start();
require_once '../inc/functions.php';

if(isset($_POST['login'])){
    $users = read_json('users.json'); 
    foreach($users as $user){
        if(trim($user['email']) == trim($_POST['email']) && $user['password'] == $_POST['password']){
            $_SESSION['user'] = $user;
            header("Location: ../index.php");
            exit;
        }
    }
    header("Location: ../login.php?error=invalid");
    exit;
}
?>
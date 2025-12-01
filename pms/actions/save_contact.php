<?php
require '../inc/function.php';      

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if($name && $email && $message){
        $contacts = get_contacts();
        $contacts[] = [
            'id' => next_id($contacts),
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'date' => date('Y-m-d H:i:s')
        ];
        save_contacts($contacts);
        header('Location: ../contact.php?success=1');
        exit;
    } else {
        header('Location: ../contact.php?error=1');
        exit;
    }
} else {
    header('Location: ../contact.php');
    exit;
}
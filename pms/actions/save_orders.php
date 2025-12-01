<?php
require '../inc/function.php';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$msg = trim($_POST['message'] ?? '');
if(!$name || !$email || !$msg){ header('Location: ../contact.php'); exit; }
$contacts = get_contacts();
$contacts[] = ['id'=> next_id($contacts),'name'=>$name,'email'=>$email,'message'=>$msg,'created_at'=>date('c')];
save_contacts($contacts);
header('Location: ../contact.php?ok=1');
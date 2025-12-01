<?php
session_start();

/* ======= Paths ======= */
function users_file(){
    return __DIR__ . "/../../pms/data/users.json";
}

function products_file(){
    return __DIR__ . "/../../pms/data/products.json";
}

function orders_file(){
    return __DIR__ . "/../../pms/data/orders.json";
}

function images_folder(){
    return __DIR__. "/../../pms/assets/images/";
}

/* ======= Products CRUD ======= */
function get_products(){
    $path = products_file();
    if(!file_exists($path)) return [];
    $txt = file_get_contents($path);
    return json_decode($txt, true) ?? [];
}

function save_products($data){
    $path = products_file();
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
}

/* ======= Users CRUD ======= */
function get_users(){
    $path = users_file();
    if(!file_exists($path)) return [];
    return json_decode(file_get_contents($path), true) ?? [];
}

function save_users($data){
    $path = users_file();
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
}

function authenticate_admin($email, $password){
    $users = get_users();
    foreach($users as $u){
        if(isset($u['role']) && $u['role'] === "admin" && $u['email'] === $email && $u['password'] === $password){
            return $u;
        }
    }
    return false;
}

/* ======= Orders CRUD ======= */
function get_orders(){
    $path = orders_file();
    if(!file_exists($path)) return [];
    return json_decode(file_get_contents($path), true) ?? [];
}

function save_orders($data){
    $path = orders_file();
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
}

/* ======= Auth Admin ======= */
function current_admin(){
    return $_SESSION['admin'] ?? null;
}

function is_admin(){
    return current_admin() !== null;
}

function require_admin(){
    if(!is_admin()){
        header("Location: login.php");
        exit;
    }
}

/* ======= Helpers ======= */
function next_id($items){
    $max = 0;
    foreach($items as $i){
        if(isset($i['id']) && $i['id'] > $max){
            $max = $i['id'];
        }
    }
    return $max + 1;
}
?>
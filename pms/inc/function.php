<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ======= Paths ======= */
function data_path($file){
    return __DIR__ . "/../data/{$file}";
}

/* ======= JSON read/write ======= */
function read_json($file){
    $path = data_path($file);
    if(!file_exists($path)) return [];
    $txt = file_get_contents($path);
    $d = json_decode($txt, true);
    return $d ?? [];
}

function write_json($file, $data){
    $path = data_path($file);
    $dir = dirname($path);
    if(!is_dir($dir)) mkdir($dir, 0755, true);
    $fp = fopen($path, 'c+');
    if(!$fp) return false;
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return true;
}

/* ======= Products ======= */
function get_products(){ return read_json('products.json'); }
function save_products($arr){ return write_json('products.json', $arr); }
function find_product($id){
    foreach(get_products() as $p){
        if($p['id'] == $id) return $p;
    }
    return null;
}

/* ======= Users ======= */
function get_users(){ return read_json('users.json'); }
function save_users($arr){ return write_json('users.json', $arr); }

function current_user(){
    $u = $_SESSION['user'] ?? null;
    return is_array($u) ? $u : null;    
}

function is_admin(){
    $u = current_user();
    return $u && !empty($u['is_admin']);
}

// Auth helpers
function require_login(){
    if(!current_user()){
        header("Location: login.php");
        exit;
    }
}

function require_admin(){
    if(!is_admin()){
        header("Location: ../login.php");
        exit;
    }
}

/* ======= Cart ======= */
function get_cart(){
    if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) $_SESSION['cart'] = [];
    return $_SESSION['cart'];
}

function save_cart($c){ $_SESSION['cart'] = $c; }

function add_to_cart($id, $qty = 1){
    $cart = get_cart();
    if(isset($cart[$id])) $cart[$id] += $qty;
    else $cart[$id] = $qty;
    save_cart($cart);
}

function update_cart($id, $qty){
    $cart = get_cart();
    if($qty <= 0) unset($cart[$id]);
    else $cart[$id] = $qty;
    save_cart($cart);
}

function clear_cart(){ unset($_SESSION['cart']); }

/* ======= Orders ======= */
function get_orders(){ return read_json('orders.json'); }
function save_orders($arr){ return write_json('orders.json', $arr); }

/* ======= Contacts ======= */
function get_contacts(){ return read_json('contacts.json'); }
function save_contacts($arr){ return write_json('contacts.json', $arr); }

/* ======= Helpers ======= */
function next_id($items){
    $max = 0;
    foreach($items as $i){
        if(isset($i['id']) && $i['id'] > $max) $max = $i['id'];
    }
    return $max + 1;
}
?>
<?php
require 'inc/functions.php';

$users = get_users();
if(!empty($users)){ 
    echo "users.json already exists. Delete init.php after running."; 
    exit; 
}

$admin = [
  [
    'id' => 1,
    'name' => 'Admin',
    'email' => 'admin@rose.local',
    'password' => password_hash('admin123', PASSWORD_DEFAULT),
    'is_admin' => true
  ]
];
save_users($admin);

$products = [
  ['id'=>1, 'name'=>'12-Rose Bouquet', 'price'=>150, 'image'=>'rose1.jpg', 'description'=>'Beautiful bouquet of red roses'],
  ['id'=>2, 'name'=>'Large Mixed Bouquet', 'price'=>250, 'image'=>'rose2.jpg', 'description'=>'Assorted colorful flowers'],
  ['id'=>3, 'name'=>'White Rose Bouquet', 'price'=>180, 'image'=>'rose3.jpg', 'description'=>'Elegance and calm with white roses']
];
save_products($products);

save_contacts([]);
save_orders([]);

echo "Admin and initial files created. Email: admin@rose.local / Password: admin123";
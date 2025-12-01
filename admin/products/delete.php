<?php
require_once("../inc/function.php");
require_admin();

$id = (int)($_GET['id'] ?? 0);
$products = get_products();
$idx = null;
foreach($products as $k=>$p){ if($p['id']==$id){ $idx=$k; break; } }
if($idx!==null){
    if(!empty($products[$idx]['image']) && file_exists(images_folder().$products[$idx]['image'])){
        unlink(images_folder().$products[$idx]['image']);
    }
    array_splice($products,$idx,1);
    save_products($products);
}
header("Location: ../index.php");
exit;
?>
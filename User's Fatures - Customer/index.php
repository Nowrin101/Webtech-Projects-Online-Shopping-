<?php

    header('location: view/welcome.html');
   
include '../userModel/db_connect.php';
include 'ProductController.php';

$controller = new ProductController($conn);

// Check if delete action is requested
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $controller->deleteProduct($id);
}

// Show the product list
$controller->showProducts();
?>


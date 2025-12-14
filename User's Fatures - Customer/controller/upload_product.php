<?php
include '../userModel/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $price = trim(mysqli_real_escape_string($conn, $_POST['price']));
    $description = trim(mysqli_real_escape_string($conn, $_POST['description']));

    $errors = [];

    if (empty($name)) {
        $errors[] = "Product name is required.";
    }

    if (empty($price) || !is_numeric($price) || $price <= 0) {
        $errors[] = "A valid product price is required.";
    }

    if (!isset($_FILES["image"]) || $_FILES["image"]["error"] != UPLOAD_ERR_OK) {
        $errors[] = "Product image is required.";
    }

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
    } else {
       
        $target_dir = "../uploads/"; 
        $filename = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        $relative_path = "uploads/" . $filename; 

        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            
            $sql = "INSERT INTO product (name, price, description, image) VALUES ('$name', '$price', '$description', '$relative_path')";

            if ($conn->query($sql) === TRUE) {
                echo "Product added successfully!";
                header("Location: ../view/view_product.php"); 
                exit();
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "<p style='color: red;'>Failed to upload image.</p>";
        }
    }
}

$conn->close();
?>
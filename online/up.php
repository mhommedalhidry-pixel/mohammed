<?php
include('config.php');

if (isset($_POST['update'])) {
    $ID    = $_POST['id'];
    $NAME  = $_POST['name'];
    $PRICE = $_POST['price'];
    
    $image_location = $_FILES['image']['tmp_name'];
    $image_name     = $_FILES['image']['name'];
    $image_up       = "images/" . $image_name;

    $stmt = $con->prepare("UPDATE prod SET name = ?, price = ?, image = ? WHERE id = ?");
    
    $stmt->bind_param("sssi", $NAME, $PRICE, $image_up, $ID);

    if ($stmt->execute()) {
        // 2. Move the uploaded file
        if (move_uploaded_file($image_location, $image_up)) {
            echo "<script>
                    alert('تم تحديث المنتج بنجاح');
                    window.location.href = 'products.php';
                  </script>";
        } else {
            echo "<script>
                    alert('تم تحديث البيانات ولكن حدث مشكلة في رفع الصورة');
                    window.location.href = 'products.php';
                  </script>";
        }
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
}
?>
<?php
$connection = mysqli_connect("localhost", "root", "", "project");

$id = $_GET["id"];

// هات اسم الصورة الأول
$q = "SELECT image FROM products WHERE id = $id";
$result = mysqli_query($connection, $q);
$row = mysqli_fetch_assoc($result);
$old_image = $row['image'] ?? null;

// لو فيه صورة
if ($old_image) {
    $path = realpath(__DIR__ . "/../../images/$old_image");
    var_dump($path, file_exists($path));

    if (file_exists($path)) {
        unlink($path);
        echo "تم حذف الصورة<br>";
    } else {
        echo "الصورة مش موجودة<br>";
    }
}

// بعد كده امسح من قاعدة البيانات
$query = "DELETE FROM products WHERE id = $id";
$run = mysqli_query($connection, $query);

if ($run) {
    header("location:products.php") ; 
} else {
    echo "فشل حذف المنتج";
}
?>

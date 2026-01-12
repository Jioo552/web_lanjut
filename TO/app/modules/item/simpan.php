<?php
require_once "../../conf/config.php";

// Tangkap data form
$id = $_POST['id'] ?? 0;
$coin_id = $_POST['coin_id'] ?? 0;
$type = $_POST['type'] ?? '';

if ($type === 'pet') {
    // Handle pet data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $rarity = $_POST['rarity'];

    // Handle file upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $targetDir = "../../dist/img/pets/";
        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $fileName;
        }
    }

    if ($id > 0) {
        // Update pet
        if ($image) {
            $query = "UPDATE pets SET name = ?, description = ?, price = ?, rarity = ?, image = ? WHERE id = ?";
            $stmt = db_prepare($query);
            mysqli_stmt_bind_param($stmt, "ssdssi", $name, $description, $price, $rarity, $image, $id);
        } else {
            $query = "UPDATE pets SET name = ?, description = ?, price = ?, rarity = ? WHERE id = ?";
            $stmt = db_prepare($query);
            mysqli_stmt_bind_param($stmt, "ssdsi", $name, $description, $price, $rarity, $id);
        }
    } else {
        // Insert new pet
        $query = "INSERT INTO pets (name, description, price, rarity, image) VALUES (?, ?, ?, ?, ?)";
        $stmt = db_prepare($query);
        mysqli_stmt_bind_param($stmt, "ssdss", $name, $description, $price, $rarity, $image);
    }
} elseif ($type === 'coin') {
    // Handle coin data
    $name = $_POST['coin_name'];
    $description = $_POST['coin_description'];
    $coin_amount = $_POST['coin_amount'];
    $bonus = $_POST['bonus'] ?? 0;
    $price = $_POST['coin_price'];

    if ($coin_id > 0) {
        // Update coin
        $query = "UPDATE coins SET name = ?, description = ?, coin_amount = ?, bonus = ?, price = ? WHERE id = ?";
        $stmt = db_prepare($query);
        mysqli_stmt_bind_param($stmt, "ssiddi", $name, $description, $coin_amount, $bonus, $price, $coin_id);
    } else {
        // Insert new coin
        $query = "INSERT INTO coins (name, description, coin_amount, bonus, price) VALUES (?, ?, ?, ?, ?)";
        $stmt = db_prepare($query);
        mysqli_stmt_bind_param($stmt, "ssidd", $name, $description, $coin_amount, $bonus, $price);
    }
} else {
    header("Location: ../../main.php?module=item&status=error");
    exit;
}

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../../main.php?module=item&status=success");
} else {
    header("Location: ../../main.php?module=item&status=error");
}
exit;
?>
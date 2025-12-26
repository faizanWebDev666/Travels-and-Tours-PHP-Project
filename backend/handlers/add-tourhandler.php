<?php
include_once __DIR__ . '/../../frontend/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = trim($_POST['title']);
    $location    = trim($_POST['location']);
    $type        = $_POST['type'];
    $duration    = $_POST['duration'];
    $guests      = (int) $_POST['guests'];
    $description = trim($_POST['description']);
    $price       = (float) $_POST['price'];
    $discount    = !empty($_POST['discount']) ? (float) $_POST['discount'] : null;
    $status      = $_POST['status'];

    $features = isset($_POST['features'])
        ? implode(',', $_POST['features'])
        : '';

    $imageName = '';

    if (!empty($_FILES['image']['name'])) {

        $uploadDir = __DIR__ . '/../uploads/tours/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time() . '_' . uniqid() . '.' . $ext;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
            die("Image upload failed");
        }
    }

    $stmt = $conn->prepare("
        INSERT INTO tours
        (title, location, type, duration, max_guests, description, price, discount_price, image, features, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssidddsss",
        $title,
        $location,
        $type,
        $duration,
        $guests,
        $description,
        $price,
        $discount,
        $imageName,
        $features,
        $status
    );

    if ($stmt->execute()) {
        header("Location: ../Pages/add-tour.php");
        exit;
    } else {
        die("DB Error: " . $stmt->error);
    }
}
?>

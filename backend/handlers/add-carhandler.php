<?php
include_once __DIR__ . '/../../frontend/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /PHP_Project/backend/Pages/add-car.php?error=1');
    exit;
}

try {
    // Start transaction
    $pdo->beginTransaction();

    // ================= BASIC INFO =================
    $car_name          = trim($_POST['car_name']);
    $brand             = $_POST['brand'];
    $year              = (int) $_POST['year'];
    $car_type          = $_POST['car_type'];
    $description       = $_POST['description'];
    $short_description = $_POST['short_description'];

    // ================= SPECIFICATIONS =================
    $fuel_type        = $_POST['fuel_type'];
    $transmission     = $_POST['transmission'];
    $seating_capacity = (int) $_POST['seating_capacity'];
    $engine_size      = !empty($_POST['engine_size']) ? (int) $_POST['engine_size'] : null;
    $horsepower       = !empty($_POST['horsepower']) ? (int) $_POST['horsepower'] : null;
    $mileage          = (float) $_POST['mileage'];
    $odometer         = (int) $_POST['odometer'];
    $color            = $_POST['color'];
    $doors            = !empty($_POST['doors']) ? (int) $_POST['doors'] : 4;
    $license_plate    = $_POST['license_plate'];

    // ================= PRICING =================
    $daily_rate        = (float) $_POST['daily_rate'];
    $weekly_rate       = !empty($_POST['weekly_rate']) ? (float) $_POST['weekly_rate'] : null;
    $monthly_rate      = !empty($_POST['monthly_rate']) ? (float) $_POST['monthly_rate'] : null;
    $security_deposit  = (float) $_POST['security_deposit'];
    $extra_km_charge   = !empty($_POST['extra_km_charge']) ? (float) $_POST['extra_km_charge'] : null;
    $free_km_per_day   = !empty($_POST['free_km_per_day']) ? (int) $_POST['free_km_per_day'] : 100;
    $min_rental_days   = !empty($_POST['min_rental_days']) ? (int) $_POST['min_rental_days'] : 1;
    $max_rental_days   = !empty($_POST['max_rental_days']) ? (int) $_POST['max_rental_days'] : 30;
    $status            = $_POST['status'];
    $available_from    = !empty($_POST['available_from']) ? $_POST['available_from'] : null;

    // ================= FEATURES =================
    // Features will be stored in separate table
    $features = isset($_POST['features']) ? $_POST['features'] : [];

    // ================= LOCATION =================
    $pickup_location = $_POST['pickup_location'];
    $city            = $_POST['city'];
    $state           = !empty($_POST['state']) ? $_POST['state'] : null;
    $country         = $_POST['country'];
    $postal_code     = !empty($_POST['postal_code']) ? $_POST['postal_code'] : null;
    $latitude        = !empty($_POST['latitude']) ? (float) $_POST['latitude'] : null;
    $longitude       = !empty($_POST['longitude']) ? (float) $_POST['longitude'] : null;
    $owner_name      = !empty($_POST['owner_name']) ? $_POST['owner_name'] : null;
    $contact_phone   = !empty($_POST['contact_phone']) ? $_POST['contact_phone'] : null;

    // ================= FLAGS & ADDITIONAL INFO =================
    // NOTE: Removed rating field as per your form changes
    $is_featured     = isset($_POST['is_featured']) ? 1 : 0;
    $is_trending     = isset($_POST['is_trending']) ? 1 : 0;
    $instant_booking = isset($_POST['instant_booking']) ? 1 : 0;
    $additional_notes = !empty($_POST['additional_notes']) ? $_POST['additional_notes'] : null;
    $rental_terms     = !empty($_POST['rental_terms']) ? $_POST['rental_terms'] : null;

    // ================= IMAGE UPLOAD =================
    $featured_image_path = null;

    if (!empty($_FILES['featured_image']['name'])) {
        // Validate file
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
        $file_extension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
        $max_file_size = 5 * 1024 * 1024; // 5MB

        // Check file extension
        if (!in_array($file_extension, $allowed_extensions)) {
            throw new Exception("Only JPG, PNG, and WebP files are allowed.");
        }

        // Check file size
        if ($_FILES['featured_image']['size'] > $max_file_size) {
            throw new Exception("File size must be less than 5MB.");
        }

        // Create uploads directory if not exists
        $upload_dir = __DIR__ . '/../../uploads/cars/featured/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Generate unique filename
        $featured_image = uniqid('car_featured_') . '.' . $file_extension;
        $featured_image_path = 'uploads/cars/featured/' . $featured_image;
        $full_path = __DIR__ . '/../../' . $featured_image_path;

        // Move uploaded file
        if (!move_uploaded_file($_FILES['featured_image']['tmp_name'], $full_path)) {
            throw new Exception("Failed to upload featured image.");
        }
    } else {
        throw new Exception("Featured image is required.");
    }

    // ================= INSERT CAR =================
    $stmt = $pdo->prepare("
        INSERT INTO cars (
            car_name, brand, year, car_type,
            description, short_description,
            fuel_type, transmission, seating_capacity,
            engine_size, horsepower, mileage, odometer,
            color, doors, license_plate,
            daily_rate, weekly_rate, monthly_rate,
            security_deposit, extra_km_charge,
            free_km_per_day, min_rental_days, max_rental_days,
            status, available_from,
            pickup_location, city, state, country, postal_code,
            latitude, longitude,
            owner_name, contact_phone,
            is_featured, is_trending, instant_booking,
            additional_notes, rental_terms,
            created_at, updated_at
        ) VALUES (
            ?, ?, ?, ?,
            ?, ?,
            ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, ?,
            ?, ?, ?,
            ?, ?,
            ?, ?, ?,
            ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?,
            ?, ?,
            ?, ?, ?,
            ?, ?,
            NOW(), NOW()
        )
    ");

    $stmt->execute([
        $car_name, $brand, $year, $car_type,
        $description, $short_description,
        $fuel_type, $transmission, $seating_capacity,
        $engine_size, $horsepower, $mileage, $odometer,
        $color, $doors, $license_plate,
        $daily_rate, $weekly_rate, $monthly_rate,
        $security_deposit, $extra_km_charge,
        $free_km_per_day, $min_rental_days, $max_rental_days,
        $status, $available_from,
        $pickup_location, $city, $state, $country, $postal_code,
        $latitude, $longitude,
        $owner_name, $contact_phone,
        $is_featured, $is_trending, $instant_booking,
        $additional_notes, $rental_terms
    ]);

    $car_id = $pdo->lastInsertId();

    // ================= INSERT FEATURED IMAGE =================
    if ($featured_image_path) {
        $image_size = filesize(__DIR__ . '/../../' . $featured_image_path);
        
        $stmt = $pdo->prepare("
            INSERT INTO car_images (
                car_id, image_url, image_type, image_name, image_size, uploaded_at
            ) VALUES (?, ?, 'featured', ?, ?, NOW())
        ");
        
        $stmt->execute([
            $car_id,
            $featured_image_path,
            $_FILES['featured_image']['name'],
            $image_size
        ]);
    }

    // ================= INSERT FEATURES =================
    if (!empty($features)) {
        // Categorize features
        $feature_categories = [
            'comfort' => [
                'Air Conditioning', 'Power Windows', 'Power Steering', 'Power Seats',
                'Heated Seats', 'Ventilated Seats', 'Leather Seats', 'Sunroof/Moonroof',
                'Panoramic Roof', 'Keyless Entry', 'Push Button Start', 'Remote Start',
                'Cruise Control', 'Adaptive Cruise Control', 'Dual Zone Climate Control',
                'Auto Climate Control', 'Rear AC Vents', 'Power Adjustable Seats',
                'Memory Seats', 'Massage Seats'
            ],
            'entertainment' => [
                'Touchscreen Display', 'Navigation System', 'Apple CarPlay',
                'Android Auto', 'Bluetooth', 'USB Ports', 'AUX Input',
                'Wireless Charging', 'WiFi Hotspot', 'Premium Sound System',
                'Rear Seat Entertainment', 'Heads-Up Display', 'Digital Instrument Cluster',
                'Wireless Android Auto', 'Wireless Apple CarPlay', 'Satellite Radio',
                'HD Radio', 'CD Player', 'DVD Player', 'Multiple USB Ports'
            ],
            'safety' => [
                'ABS', 'Airbags', 'Stability Control', 'Traction Control',
                'Parking Sensors', 'Rear View Camera', '360° Camera',
                'Blind Spot Monitor', 'Lane Departure Warning', 'Lane Keep Assist',
                'Forward Collision Warning', 'Automatic Emergency Braking',
                'Adaptive Headlights', 'Rain Sensing Wipers', 'Tire Pressure Monitor',
                'ISOFIX Child Seat', 'Hill Start Assist', 'Hill Descent Control',
                'Trailer Stability Control', 'Night Vision'
            ]
        ];

        $feature_stmt = $pdo->prepare("
            INSERT INTO car_features (car_id, feature_name, feature_category)
            VALUES (?, ?, ?)
        ");

        foreach ($features as $feature) {
            $category = 'comfort'; // default
            foreach ($feature_categories as $cat => $feature_list) {
                if (in_array($feature, $feature_list)) {
                    $category = $cat;
                    break;
                }
            }
            
            $feature_stmt->execute([$car_id, $feature, $category]);
        }
    }

    // Commit transaction
    $pdo->commit();

    // Redirect with success message
    header('Location: /PHP_Project/backend/Pages/add-car.php?success=1');
    exit;

} catch (Exception $e) {
    // Rollback transaction on error
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Clean up uploaded file if error occurred
    if (isset($full_path) && file_exists($full_path)) {
        unlink($full_path);
    }
    
    // Log error (you can modify this to log to a file)
    error_log("Car addition error: " . $e->getMessage());
    
    // Redirect with error message
    header('Location: /PHP_Project/backend/Pages/add-car.php?error=' . urlencode($e->getMessage()));
    exit;
}
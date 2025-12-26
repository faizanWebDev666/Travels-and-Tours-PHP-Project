<?php 
// Include database connection
include_once __DIR__ . '/../config/db.php';

// Set default filter values
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$car_type = isset($_GET['car_type']) ? $_GET['car_type'] : '';
$brand = isset($_GET['brand']) ? $_GET['brand'] : '';
$fuel_type = isset($_GET['fuel_type']) ? $_GET['fuel_type'] : '';
$transmission = isset($_GET['transmission']) ? $_GET['transmission'] : '';
$seating_capacity = isset($_GET['seating_capacity']) ? (int)$_GET['seating_capacity'] : '';
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 10000;
$min_odometer = isset($_GET['min_odometer']) ? (int)$_GET['min_odometer'] : 0;
$max_odometer = isset($_GET['max_odometer']) ? (int)$_GET['max_odometer'] : 1000000;

// Build WHERE clause for filtering
$where = "WHERE c.status = 'available'";
$params = [];

if (!empty($search)) {
    $where .= " AND (c.car_name LIKE ? OR c.brand LIKE ? OR c.description LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($car_type)) {
    $where .= " AND c.car_type = ?";
    $params[] = $car_type;
}

if (!empty($brand)) {
    $where .= " AND c.brand = ?";
    $params[] = $brand;
}

if (!empty($fuel_type)) {
    $where .= " AND c.fuel_type = ?";
    $params[] = $fuel_type;
}

if (!empty($transmission)) {
    $where .= " AND c.transmission = ?";
    $params[] = $transmission;
}

if (!empty($seating_capacity)) {
    $where .= " AND c.seating_capacity = ?";
    $params[] = $seating_capacity;
}

$where .= " AND c.daily_rate BETWEEN ? AND ?";
$params[] = $min_price;
$params[] = $max_price;

$where .= " AND c.odometer BETWEEN ? AND ?";
$params[] = $min_odometer;
$params[] = $max_odometer;

// Get total count for pagination
$count_sql = "SELECT COUNT(*) as total FROM cars c $where";
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_cars = $count_stmt->fetchColumn();

// Pagination setup
$per_page = 6;
$total_pages = ceil($total_cars / $per_page);
$current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($current_page - 1) * $per_page;

// Get car types for filter section
$car_types_query = $pdo->query("
    SELECT car_type, COUNT(*) as count 
    FROM cars 
    WHERE status = 'available' 
    GROUP BY car_type 
    ORDER BY count DESC
");
$car_types = $car_types_query->fetchAll(PDO::FETCH_ASSOC);

// Get brands for filter section
$brands_query = $pdo->query("
    SELECT brand, COUNT(*) as count 
    FROM cars 
    WHERE status = 'available' 
    GROUP BY brand 
    ORDER BY brand ASC
");
$brands = $brands_query->fetchAll(PDO::FETCH_ASSOC);

// Get cars with their featured images
$per_page = (int)$per_page;
$offset = (int)$offset;

$sql = "
    SELECT 
        c.*,
        ci.image_url as featured_image
    FROM cars c
    LEFT JOIN car_images ci ON c.car_id = ci.car_id AND ci.image_type = 'featured'
    $where
    ORDER BY 
        CASE WHEN c.is_featured = 1 THEN 0 ELSE 1 END,
        CASE WHEN c.is_trending = 1 THEN 0 ELSE 1 END,
        c.created_at DESC
    LIMIT $per_page OFFSET $offset
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get features for each car
foreach ($cars as &$car) {
    $features_sql = "SELECT feature_name FROM car_features WHERE car_id = ?";
    $features_stmt = $pdo->prepare($features_sql);
    $features_stmt->execute([$car['car_id']]);
    $car['features'] = $features_stmt->fetchAll(PDO::FETCH_COLUMN, 0);
}
unset($car); // Break reference

// Get car statistics for "Choose type of Cars" section
$car_stats_query = $pdo->query("
    SELECT 
        car_type,
        COUNT(*) as car_count
    FROM cars 
    WHERE status = 'available'
    GROUP BY car_type
    ORDER BY car_count DESC
");
$car_stats = $car_stats_query->fetchAll(PDO::FETCH_ASSOC);

// Default car type images mapping
$car_type_images = [
    'Sedan' => 'car-01.jpg',
    'Sports' => 'car-02.jpg',
    'SUV' => 'car-03.jpg',
    'Convertible' => 'car-04.jpg',
    'Crossover' => 'car-05.jpg',
    'EV' => 'car-17.jpg',
    'Hatchback' => 'car-06.jpg',
    'Coupe' => 'car-07.jpg',
    'Van' => 'car-08.jpg',
    'Wagon' => 'car-09.jpg',
    'Pickup' => 'car-10.jpg',
    'Minivan' => 'car-11.jpg',
    'Luxury' => 'car-12.jpg'
];
?>


<?php include_once __DIR__ . '/../components/header.php'; ?>

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-03 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Cars</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Cars</li>
                            <li class="breadcrumb-item active" aria-current="page">Cars Grid</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <!-- Car Search -->
            <div class="banner-form card">
                <div class="card-body">
                    <form action="car-list.php" method="GET">
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="Cars">
                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                    <div class="d-flex align-items-center flex-wrap">
                                        <div class="form-check d-flex align-items-center me-3 mb-2">
                                            <input class="form-check-input mt-0" type="radio" name="drop" id="same-drop" value="same-drop" checked>
                                            <label class="form-check-label fs-14 ms-2" for="same-drop">
                                                Same drop-off
                                            </label>
                                        </div>
                                        <div class="form-check d-flex align-items-center me-3 mb-2">
                                            <input class="form-check-input mt-0" type="radio" name="drop" id="different-drop" value="different-drop">
                                            <label class="form-check-label fs-14 ms-2" for="different-drop">
                                                Different Drop off
                                            </label>
                                        </div>
                                    </div>
                                    <h6 class="fw-medium fs-16 mb-2">Book Car for rental</h6>
                                </div>
                                <div class="d-lg-flex">
                                    <div class="d-flex  form-info">
                                        <div class="form-item dropdown from-location">
                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                <label class="form-label fs-14 text-default mb-1">From</label>
                                                <input type="text" class="form-control" name="city" value="<?php echo htmlspecialchars($city ?? 'New York'); ?>">
                                                <p class="fs-12 mb-0"><?php echo htmlspecialchars($country ?? 'USA'); ?></p>
                                            </div>
                                        </div>
                                        <div class="form-item">
                                            <label class="form-label fs-14 text-default mb-1">Pickup Date</label>
                                            <input type="date" class="form-control" name="pickup_date" value="<?php echo date('Y-m-d'); ?>">
                                        </div>
                                        <div class="form-item return-drop">
                                            <label class="form-label fs-14 text-default mb-1">Return Date</label>
                                            <input type="date" class="form-control" name="return_date" value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>">
                                        </div>
                                        <div class="form-item">
                                            <label class="form-label fs-14 text-default mb-1">Pickup Time</label>
                                            <input type="time" class="form-control" name="pickup_time" value="09:00">
                                        </div>
                                        <div class="form-item dropoff-time">
                                            <label class="form-label fs-14 text-default mb-1">Dropoff Time</label>
                                            <input type="time" class="form-control" name="dropoff_time" value="18:00">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary search-btn rounded">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /Car Search -->

            <!-- Car Types -->
            <div class="mb-2">
                <div class="mb-3">
                    <h5 class="mb-2">Choose type of Cars you are interested</h5>
                </div>
                <div class="row">
                    <?php foreach($car_stats as $stat): 
                        $image = $car_type_images[$stat['car_type']] ?? 'car-01.jpg';
                    ?>
                    <div class="col-xxl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="d-flex align-items-center hotel-type-item mb-3">
                            <a href="car-grid.php?car_type=<?php echo urlencode($stat['car_type']); ?>" class="avatar avatar-lg">
                                <img src="assets/img/cars/<?php echo $image; ?>" class="rounded-circle" alt="<?php echo htmlspecialchars($stat['car_type']); ?>">
                            </a>
                            <div class="ms-2">
                                <h6 class="fs-16 fw-medium">
                                    <a href="car-grid.php?car_type=<?php echo urlencode($stat['car_type']); ?>">
                                        <?php echo htmlspecialchars($stat['car_type']); ?>
                                    </a>
                                </h6>
                                <p class="fs-14"><?php echo $stat['car_count']; ?> Cars</p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- /Car Types -->

            <div class="row">

                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-3 theiaStickySidebar">
                    <div class="card filter-sidebar mb-4 mb-lg-0">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5>Filters</h5>
                            <a href="car-list.php" class="fs-14 link-primary">Reset</a>
                        </div>
                        <div class="card-body p-0">
                            <form action="car-list.php" method="GET">
                                <div class="p-3 border-bottom">
                                    <label class="form-label fs-16">Search by Car Name</label>
                                    <div class="input-icon">
                                        <span class="input-icon-addon">
                                            <i class="isax isax-search-normal"></i>
                                        </span>
                                        <input type="text" class="form-control" name="search" placeholder="Search by Car Name" value="<?php echo htmlspecialchars($search); ?>">
                                    </div>
                                </div>
                                <div class="accordion accordion-list">
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-popular" aria-expanded="true" aria-controls="accordion-popular" role="button">
                                                <i class="isax isax-coin me-2 text-primary"></i>Price Per Day
                                            </div>
                                        </div>
                                        <div id="accordion-popular" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="filter-range">
                                                    <input type="hidden" id="min_price" name="min_price" value="<?php echo $min_price; ?>">
                                                    <input type="hidden" id="max_price" name="max_price" value="<?php echo $max_price; ?>">
                                                    <input type="text" id="range_03" data-min="0" data-max="10000" data-from="<?php echo $min_price; ?>" data-to="<?php echo $max_price; ?>">
                                                </div>
                                                <div class="filter-range-amount">
                                                    <p class="fs-14">Range : <span class="text-gray-9 fw-medium">$<span id="price_min_display"><?php echo $min_price; ?></span> - $<span id="price_max_display"><?php echo $max_price; ?></span></span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-hotel" aria-expanded="true" aria-controls="accordion-hotel" role="button">
                                                <i class="isax isax-car me-2 text-primary"></i>Car Brands
                                            </div>
                                        </div>
                                        <div id="accordion-hotel" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    <?php foreach($brands as $brand_item): ?>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" type="checkbox" name="brand[]" value="<?php echo htmlspecialchars($brand_item['brand']); ?>" 
                                                            id="brand_<?php echo preg_replace('/[^a-zA-Z0-9]/', '_', $brand_item['brand']); ?>"
                                                            <?php echo (isset($_GET['brand']) && in_array($brand_item['brand'], (array)$_GET['brand'])) ? 'checked' : ''; ?>>
                                                        <label class="form-check-label ms-2" for="brand_<?php echo preg_replace('/[^a-zA-Z0-9]/', '_', $brand_item['brand']); ?>">
                                                            <?php echo htmlspecialchars($brand_item['brand']); ?>
                                                            <span class="text-muted">(<?php echo $brand_item['count']; ?>)</span>
                                                        </label>
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-amenity" aria-expanded="true" aria-controls="accordion-amenity" role="button">
                                                <i class="isax isax-smart-car me-2 text-primary"></i>Car Type
                                            </div>
                                        </div>
                                        <div id="accordion-amenity" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    <?php foreach($car_types as $type): ?>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" type="checkbox" name="car_type[]" value="<?php echo htmlspecialchars($type['car_type']); ?>" 
                                                            id="type_<?php echo preg_replace('/[^a-zA-Z0-9]/', '_', $type['car_type']); ?>"
                                                            <?php echo (isset($_GET['car_type']) && in_array($type['car_type'], (array)$_GET['car_type'])) ? 'checked' : ''; ?>>
                                                        <label class="form-check-label ms-2" for="type_<?php echo preg_replace('/[^a-zA-Z0-9]/', '_', $type['car_type']); ?>">
                                                            <?php echo htmlspecialchars($type['car_type']); ?>
                                                            <span class="text-muted">(<?php echo $type['count']; ?>)</span>
                                                        </label>
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-cusine" aria-expanded="true" aria-controls="accordion-cusine" role="button">
                                                <i class="isax isax-gas-station me-2 text-primary"></i>Fuel
                                            </div>
                                        </div>
                                        <div id="accordion-cusine" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <?php 
                                                $fuel_types = ['Petrol', 'Diesel', 'Hybrid', 'Electric', 'CNG', 'LPG'];
                                                foreach($fuel_types as $fuel): 
                                                ?>
                                                <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                    <input class="form-check-input ms-0 mt-0" type="checkbox" name="fuel_type[]" value="<?php echo $fuel; ?>" 
                                                        id="fuel_<?php echo strtolower($fuel); ?>"
                                                        <?php echo (isset($_GET['fuel_type']) && in_array($fuel, (array)$_GET['fuel_type'])) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label ms-2" for="fuel_<?php echo strtolower($fuel); ?>">
                                                        <?php echo $fuel; ?>
                                                    </label>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-meal" aria-expanded="true" aria-controls="accordion-meal" role="button">
                                                <i class="isax isax-kanban me-2 text-primary"></i>Transmission
                                            </div>
                                        </div>
                                        <div id="accordion-meal" class="accordion-collapse collapse show">
                                            <div class="accordion-body pt-2">
                                                <?php 
                                                $transmissions = ['Manual', 'Automatic', 'Semi-Automatic', 'CVT'];
                                                foreach($transmissions as $trans): 
                                                ?>
                                                <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                    <input class="form-check-input ms-0 mt-0" type="checkbox" name="transmission[]" value="<?php echo $trans; ?>" 
                                                        id="trans_<?php echo strtolower($trans); ?>"
                                                        <?php echo (isset($_GET['transmission']) && in_array($trans, (array)$_GET['transmission'])) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label ms-2" for="trans_<?php echo strtolower($trans); ?>">
                                                        <?php echo $trans; ?>
                                                    </label>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-style" aria-expanded="true" aria-controls="accordion-style" role="button">
                                                <i class="isax isax-tag-user me-2 text-primary"></i>Capacity
                                            </div>
                                        </div>
                                        <div id="accordion-style" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <?php 
                                                $capacities = [2, 4, 5, 6, 7, 8];
                                                foreach($capacities as $capacity): 
                                                ?>
                                                <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                    <input class="form-check-input ms-0 mt-0" type="checkbox" name="seating_capacity[]" value="<?php echo $capacity; ?>" 
                                                        id="capacity_<?php echo $capacity; ?>"
                                                        <?php echo (isset($_GET['seating_capacity']) && in_array($capacity, (array)$_GET['seating_capacity'])) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label ms-2" for="capacity_<?php echo $capacity; ?>">
                                                        <?php echo $capacity; ?> Seater
                                                    </label>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-populars" aria-expanded="true" aria-controls="accordion-populars" role="button">
                                                <i class="isax isax-routing-2 me-2 text-primary"></i>Odometer
                                            </div>
                                        </div>
                                        <div id="accordion-populars" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="filter-range">
                                                    <input type="hidden" id="min_odometer" name="min_odometer" value="<?php echo $min_odometer; ?>">
                                                    <input type="hidden" id="max_odometer" name="max_odometer" value="<?php echo $max_odometer; ?>">
                                                    <input type="text" id="range_04" data-min="0" data-max="1000000" data-from="<?php echo $min_odometer; ?>" data-to="<?php echo $max_odometer; ?>">
                                                </div>
                                                <div class="filter-range-amount">
                                                    <p class="fs-14">Range : <span class="text-gray-9 fw-medium"><span id="odo_min_display"><?php echo number_format($min_odometer); ?></span> Km - <span id="odo_max_display"><?php echo number_format($max_odometer); ?></span> Km</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-3">
                                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-9">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <h6 class="mb-3"><?php echo number_format($total_cars); ?> Cars Found</h6>
                        <div class="d-flex align-items-center flex-wrap">
                            <div class="list-item d-flex align-items-center mb-3">
                                <a href="car-grid.php<?php echo !empty($_GET) ? '?' . http_build_query($_GET) : ''; ?>" class="list-icon me-2"><i class="isax isax-grid-1"></i></a>
                                <a href="car-list.php<?php echo !empty($_GET) ? '?' . http_build_query($_GET) : ''; ?>" class="list-icon active me-2"><i class="isax isax-firstline"></i></a>
                            </div>
                        </div>
                    </div>

                    <?php if ($total_cars == 0): ?>
                    <div class="alert alert-info">
                        <i class="isax isax-info-circle me-2"></i>No cars found matching your criteria. Try adjusting your filters.
                    </div>
                    <?php endif; ?>

                    <div class="hotel-list">
                        <div class="row justify-content-center">
                            <div class="col-md-12">
                                <?php foreach($cars as $car): 
                                    // Format odometer with commas
                                    $odometer_formatted = number_format($car['odometer']);
                                    // Get city and country
                                    $location = $car['city'] . ', ' . $car['country'];
                                ?>
                                <!-- Car List -->
                                <div class="place-item mb-4">
                                    <div class="place-img">
                                        <?php if (!empty($car['featured_image'])): ?>
                                        <div class="img-slider">
                                            <div class="slide-images">
                                                <a href="car-details.php?id=<?php echo $car['car_id']; ?>">
                                                    <img src="<?php echo htmlspecialchars($car['featured_image']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($car['car_name']); ?>">
                                                </a>
                                            </div>
                                        </div>
                                        <?php else: ?>
                                        <div class="img-slider">
                                            <div class="slide-images">
                                                <a href="car-details.php?id=<?php echo $car['car_id']; ?>">
                                                    <img src="assets/img/cars/car-01.jpg" class="img-fluid" alt="Default Car Image">
                                                </a>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        <div class="fav-item">
                                            <a href="javascript:void(0);" class="fav-icon">
                                                <i class="isax isax-heart5"></i>
                                            </a>
                                            <?php if ($car['is_trending']): ?>
                                            <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                            <?php endif; ?>
                                            <?php if ($car['is_featured']): ?>
                                            <span class="badge bg-warning d-inline-flex align-items-center"><i class="isax isax-crown-1 me-1"></i>Featured</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="place-content">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap row-gap-2 mb-3">
                                            <div class="">
                                                <div class="d-flex align-items-center mb-1">
                                                    <h5 class="text-truncate border-end pe-2 me-2">
                                                        <a href="car-details.php?id=<?php echo $car['car_id']; ?>">
                                                            <?php echo htmlspecialchars($car['car_name']); ?>
                                                        </a>
                                                    </h5>
                                                    <span class="badge badge-secondary badge-sm d-flex align-items-center">
                                                        <?php echo htmlspecialchars($car['car_type']); ?>
                                                    </span>
                                                </div>
                                                <p class="d-flex align-items-center">
                                                    <i class="isax isax-location5 me-2"></i>
                                                    <?php echo htmlspecialchars($location); ?>
                                                </p>
                                            </div>
                                        </div>
                                        <p class="fs-14 mb-3"><?php echo htmlspecialchars($car['short_description']); ?></p>
                                        <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2 me-1">
                                            <div class="p-2 border rounded d-inline-flex align-items-center">
                                                <div class="d-flex flex-wrap border-end pe-2 me-2">
                                                    <span class="fs-14 d-flex align-items-center text-gray-6 fw-normal text-nowrap me-1">
                                                        <i class="isax isax-gas-station me-1"></i>
                                                        Fuel : 
                                                    </span>
                                                    <p class="fs-14 fw-medium"><?php echo htmlspecialchars($car['fuel_type']); ?></p>
                                                </div>
                                                <div class="d-flex flex-wrap border-end pe-2 me-2">
                                                    <span class="fs-14 d-flex align-items-center text-gray-6 fw-normal text-nowrap me-1">
                                                        <i class="isax isax-kanban me-1"></i>
                                                        Gear : 
                                                    </span>
                                                    <p class="fs-14 fw-medium"><?php echo htmlspecialchars($car['transmission']); ?></p>
                                                </div>
                                                <div class="d-flex flex-wrap">
                                                    <span class="fs-14 d-flex align-items-center text-gray-6 fw-normal text-nowrap me-1">
                                                        <i class="isax isax-routing-2 me-1"></i>
                                                        Travelled : 
                                                    </span>
                                                    <p class="fs-14 fw-medium"><?php echo $odometer_formatted; ?> KM</p>
                                                </div>
                                            </div>
                                            <h5 class="text-primary text-md-end text-nowrap">
                                                $<?php echo number_format($car['daily_rate'], 2); ?> 
                                                <span class="fs-14 text-gray-6 fw-normal">/ day</span>
                                            </h5>
                                        </div>
                                        <?php if (!empty($car['features'])): ?>
                                        <div class="mt-3">
                                            <small class="text-muted">Features: </small>
                                            <?php 
                                            $feature_count = 0;
                                            foreach($car['features'] as $feature): 
                                                if ($feature_count < 5): // Show only first 5 features
                                            ?>
                                            <span class="badge bg-light text-dark me-1 mb-1"><?php echo htmlspecialchars($feature); ?></span>
                                            <?php 
                                                endif;
                                                $feature_count++;
                                            endforeach; 
                                            if ($feature_count > 5): ?>
                                            <span class="badge bg-light text-dark">+<?php echo ($feature_count - 5); ?> more</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <!-- /Car List -->
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <nav class="pagination-nav">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo ($current_page == 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?<?php 
                                    $query = $_GET;
                                    $query['page'] = $current_page - 1;
                                    echo http_build_query($query);
                                ?>" aria-label="Previous">
                                    <span aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
                                </a>
                            </li>
                            <?php for ($i = 1; $i <= $total_pages; $i++): 
                                if ($i == 1 || $i == $total_pages || ($i >= $current_page - 2 && $i <= $current_page + 2)):
                            ?>
                            <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php 
                                    $query = $_GET;
                                    $query['page'] = $i;
                                    echo http_build_query($query);
                                ?>"><?php echo $i; ?></a>
                            </li>
                            <?php elseif ($i == $current_page - 3 || $i == $current_page + 3): ?>
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                            <?php endif; ?>
                            <?php endfor; ?>
                            <li class="page-item <?php echo ($current_page == $total_pages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?<?php 
                                    $query = $_GET;
                                    $query['page'] = $current_page + 1;
                                    echo http_build_query($query);
                                ?>" aria-label="Next">
                                    <span aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                    <?php endif; ?>
                    <!-- /Pagination -->

                </div>

            </div>
        </div>
    </div>

<?php include_once __DIR__ . '/../components/footer.php'; ?>

<script>
// Price range slider
$(document).ready(function() {
    // Price range slider
    if ($('#range_03').length) {
        $('#range_03').ionRangeSlider({
            type: "double",
            min: 0,
            max: 10000,
            from: <?php echo $min_price; ?>,
            to: <?php echo $max_price; ?>,
            prefix: "$",
            onFinish: function (data) {
                $('#min_price').val(data.from);
                $('#max_price').val(data.to);
                $('#price_min_display').text(data.from);
                $('#price_max_display').text(data.to);
            }
        });
    }

    // Odometer range slider
    if ($('#range_04').length) {
        $('#range_04').ionRangeSlider({
            type: "double",
            min: 0,
            max: 1000000,
            from: <?php echo $min_odometer; ?>,
            to: <?php echo $max_odometer; ?>,
            prefix: "",
            postfix: " Km",
            decorate_both: false,
            onFinish: function (data) {
                $('#min_odometer').val(data.from);
                $('#max_odometer').val(data.to);
                $('#odo_min_display').text(data.from.toLocaleString());
                $('#odo_max_display').text(data.to.toLocaleString());
            }
        });
    }
});
</script>
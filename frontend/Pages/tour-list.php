<?php 
include_once __DIR__ . '/../components/header.php';

$configPath = __DIR__ . '/../config/db.php';
if (file_exists($configPath)) {
    include_once $configPath;
} else {
    $host = 'localhost';
    $dbname = 'php_project'; 
    $username = 'root';
    $password = '';
    
    $conn = mysqli_connect($host, $username, $password, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
}

// Fetch tours from database based on your table structure
$sql = "SELECT * FROM tours WHERE status = 'active' ORDER BY created_at DESC";

// Execute query
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Get tours and count
$tours = [];
$total_tours = 0;

if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $tours[] = $row;
    }
    $total_tours = count($tours);
} else {
    $tours = [];
    $total_tours = 0;
}

// Process search filters if any
$search_location = isset($_GET['location']) ? mysqli_real_escape_string($conn, $_GET['location']) : '';
$search_type = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : '';

// Build dynamic query if filters are applied
if (!empty($search_location) || !empty($search_type)) {
    $sql = "SELECT * FROM tours WHERE status = 'active'";
    
    $conditions = [];
    if (!empty($search_location)) {
        $conditions[] = "location LIKE '%$search_location%'";
    }
    if (!empty($search_type)) {
        $conditions[] = "type = '$search_type'";
    }
    
    if (!empty($conditions)) {
        $sql .= " AND " . implode(" AND ", $conditions);
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $tours = [];
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $tours[] = $row;
            }
        }
        $total_tours = count($tours);
    }
}

// Fetch unique tour types for dropdown
$type_sql = "SELECT DISTINCT type FROM tours WHERE type IS NOT NULL AND status = 'active'";
$type_result = mysqli_query($conn, $type_sql);
$types = [];
if ($type_result && mysqli_num_rows($type_result) > 0) {
    while($type_row = mysqli_fetch_assoc($type_result)) {
        $types[] = $type_row['type'];
    }
}
?>

<div class="breadcrumb-bar breadcrumb-bg-02 text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Tours</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="index.php"><i class="isax isax-home5"></i></a></li>
                        <li class="breadcrumb-item">Tours</li>
                        <li class="breadcrumb-item active" aria-current="page">Tour List</li>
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

        <!-- Tour Search -->
        <div class="card">
            <div class="card-body">
                <div class="banner-form">
                    <form class="d-lg-flex" method="GET" action="">
                        <div class="d-flex form-info">
                            <div class="form-item">
                                <label class="form-label fs-14 text-default mb-1">Location</label>
                                <input type="text" name="location" class="form-control" placeholder="Enter destination" 
                                       value="<?php echo htmlspecialchars($search_location); ?>">
                            </div>
                            <div class="form-item ms-3">
                                <label class="form-label fs-14 text-default mb-1">Tour Type</label>
                                <select name="type" class="form-control">
                                    <option value="">All Types</option>
                                    <?php foreach($types as $type): ?>
                                    <option value="<?php echo htmlspecialchars($type); ?>" 
                                        <?php echo ($search_type == $type) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($type); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary search-btn rounded ms-3">Search</button>
                        <?php if(!empty($search_location) || !empty($search_type)): ?>
                        <a href="tour-list.php" class="btn btn-outline-secondary ms-2">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Tour Search -->

        <!-- Tour Types -->
        <div class="mb-2">
            <div class="mb-3">
                <h5 class="mb-2">Choose type of Tours you are interested</h5>
            </div>
            <div class="row">
                <?php
                // Fetch tour types with counts
                $type_count_sql = "SELECT type, COUNT(*) as count FROM tours WHERE status = 'active' GROUP BY type";
                $type_count_result = mysqli_query($conn, $type_count_sql);
                
                $type_images = [
                    'Adventure' => 'tours-01.jpg',
                    'Family' => 'tours-02.jpg',
                    'Honeymoon' => 'tours-03.jpg',
                    'Beach' => 'tours-04.jpg',
                    'Historical' => 'tours-05.jpg',
                    'Summer' => 'tours-06.jpg',
                    'Ecotourism' => 'tours-07.jpg',
                    'Group Tours' => 'tours-08.jpg'
                ];
                
                if ($type_count_result && mysqli_num_rows($type_count_result) > 0):
                    while($type_data = mysqli_fetch_assoc($type_count_result)):
                        $image = isset($type_images[$type_data['type']]) ? $type_images[$type_data['type']] : 'tours-01.jpg';
                ?>
                <div class="col-xxl-2 col-lg-3 col-md-4 col-sm-6">
                    <div class="d-flex align-items-center hotel-type-item mb-3">
                        <a href="tour-list.php?type=<?php echo urlencode($type_data['type']); ?>" class="avatar avatar-lg">
                          <img src="/PHP_Project/backend/uploads/tours/<?php echo $image; ?>" 
     class="rounded-circle" 
     alt="<?php echo htmlspecialchars($type_data['type']); ?>">

                        </a>
                        <div class="ms-2">
                            <h6 class="fs-16 fw-medium">
                                <a href="tour-list.php?type=<?php echo urlencode($type_data['type']); ?>">
                                    <?php echo htmlspecialchars($type_data['type']); ?>
                                </a>
                            </h6>
                            <p class="fs-14"><?php echo $type_data['count']; ?> Tours</p>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="col-12">
                    <p class="text-muted">No tour types found.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- /Tour Types -->

        <div class="row">
            <!-- Sidebar -->
            <div class="col-xl-3 col-lg-3 theiaStickySidebar">
                <!-- Your existing filter sidebar code -->
                <!-- ... -->
            </div>
            <!-- /Sidebar -->

            <div class="col-xl-9 col-lg-9">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <h6 class="mb-3">
                        <?php echo $total_tours; ?> Tour<?php echo ($total_tours != 1) ? 's' : ''; ?> Found
                        <?php if(!empty($search_location) || !empty($search_type)): ?>
                        <span class="fs-14 text-muted ms-2">
                            (Filtered: 
                            <?php if(!empty($search_location)): ?>Location: <?php echo htmlspecialchars($search_location); ?><?php endif; ?>
                            <?php if(!empty($search_type)): ?><?php if(!empty($search_location)): ?>, <?php endif; ?>Type: <?php echo htmlspecialchars($search_type); ?><?php endif; ?>
                            )
                        </span>
                        <?php endif; ?>
                    </h6>
                    <!-- Sorting options -->
                    <div class="d-flex align-items-center flex-wrap">
                        <!-- Your existing sort code -->
                    </div>
                </div>
                
                <?php if($total_tours > 0): ?>
                <div class="hotel-list">
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <!-- Dynamic Tours List -->
                            <?php foreach($tours as $tour): ?>
                            <div class="place-item mb-4">
                                <div class="place-img">
                                    <!-- Tour Image -->
                            <div class="img-slider image-slide">
    <div class="slide-images tour-img-wrapper">
        <a href="tour-details.php?id=<?php echo $tour['id']; ?>">
            <?php if(!empty($tour['image'])): ?>
                <img 
                    src="/PHP_Project/backend/uploads/tours/<?php echo htmlspecialchars($tour['image']); ?>" 
                    alt="<?php echo htmlspecialchars($tour['title'] ?? 'Tour Image'); ?>"
                    class="tour-img"
                >
            <?php else: ?>
                <img 
                    src="/PHP_Project/frontend/assets/img/tours/tours-07.jpg" 
                    alt="<?php echo htmlspecialchars($tour['title'] ?? 'Default Tour Image'); ?>"
                    class="tour-img"
                >
            <?php endif; ?>
        </a>
    </div>
</div>
<style>
    /* Fixed image container */
.tour-img-wrapper {
    width: 100%;
    height: 220px;              /* SAME HEIGHT FOR ALL */
    overflow: hidden;
    border-radius: 10px;        /* optional – looks modern */
}

/* Image styling */
.tour-img {
    width: 100%;
    height: 100%;
    object-fit: cover;          /* 🔥 KEY LINE */
    display: block;
}

</style>
                                    <div class="fav-item">
                                        <a href="javascript:void(0);" class="fav-icon">
                                            <i class="isax isax-heart5"></i>
                                        </a>
                                        <?php if(!empty($tour['discount_price']) && $tour['discount_price'] > 0): ?>
                                        <span class="badge bg-danger d-inline-flex align-items-center">
                                            <i class="isax isax-tag me-1"></i>Save
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="place-content">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2 mb-3">
                                        <div>
                                            <h5 class="mb-1">
                                                <a href="tour-details.php?id=<?php echo $tour['id']; ?>">
                                                    <?php echo htmlspecialchars($tour['title'] ?? 'Untitled Tour'); ?>
                                                </a>
                                            </h5>
                                            <p class="fs-14 d-flex align-items-center">
                                                <i class="isax isax-location5 me-2"></i>
                                                <?php echo htmlspecialchars($tour['location'] ?? 'Location not specified'); ?>
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <p class="fs-14 text-gray-9 border-end pe-2 me-2 mb-0">
                                                <span class="me-1"><i class="ti ti-receipt text-primary"></i></span>
                                                <?php echo htmlspecialchars($tour['type'] ?? 'Not specified'); ?>
                                            </p>
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-1">
                                                4.5
                                            </span>
                                            <p class="fs-14">(0 Reviews)</p>
                                        </div>
                                    </div>
                                    <p class="fs-14 border-bottom pb-3 mb-3">
                                        <?php 
                                        $description = $tour['description'] ?? 'No description available.';
                                        echo htmlspecialchars(substr($description, 0, 150));
                                        if (strlen($description) > 150) echo '...';
                                        ?>
                                    </p>
                                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                        <div class="d-flex align-items-center">
                                            <span class="me-2"><i class="isax isax-calendar-tick text-gray-6"></i></span>
                                            <p class="fs-14 text-gray-9 border-end pe-2 me-2 mb-0">
                                                <?php echo htmlspecialchars($tour['duration'] ?? 'Not specified'); ?>
                                            </p>
                                            <p class="fs-14 text-gray-9 mb-0 text-truncate d-flex align-items-center">
                                                <i class="isax isax-profile-2user me-1"></i>
                                                Max <?php echo htmlspecialchars($tour['max_guests'] ?? 'N/A'); ?> Guests
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <h6 class="d-flex align-items-center text-gray-6 fs-14 fw-normal border-end pe-2 me-2">
                                                Starts From 
                                                <span class="ms-1 fs-18 fw-semibold text-primary">
                                                    $<?php 
                                                    $price = !empty($tour['discount_price']) && $tour['discount_price'] > 0 
                                                            ? $tour['discount_price'] 
                                                            : $tour['price'];
                                                    echo number_format($price, 2);
                                                    ?>
                                                </span>
                                                <?php if(!empty($tour['discount_price']) && $tour['discount_price'] > 0): ?>
                                                <span class="ms-1 fs-18 fw-semibold text-gray-3 text-decoration-line-through">
                                                    $<?php echo number_format($tour['price'], 2); ?>
                                                </span>
                                                <?php endif; ?>
                                            </h6>
                                            <!-- Guide avatar (static for now) -->
                                            <div class="avatar avatar-sm flex-shrink-0">
                                                <img src="/PHP_Project/frontend/assets/img/users/user-08.jpg" 
                                                     class="rounded-circle" 
                                                     alt="Guide">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <!-- No Tours Found -->
                <div class="alert alert-info text-center py-5">
                    <i class="isax isax-search-normal fs-48 mb-3 d-block"></i>
                    <h4>No Tours Found</h4>
                    <p class="mb-4">
                        <?php if(!empty($search_location) || !empty($search_type)): ?>
                        No tours match your search criteria. Try adjusting your filters.
                        <?php else: ?>
                        No tours are currently available. Check back soon!
                        <?php endif; ?>
                    </p>
                    <?php if(!empty($search_location) || !empty($search_type)): ?>
                    <a href="tour-list.php" class="btn btn-primary mt-2">Clear Filters</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Pagination (simplified) -->
                <?php if($total_tours > 0): ?>
                <nav class="pagination-nav">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="javascript:void(0);" aria-label="Previous">
                                <span aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="javascript:void(0);">1</a></li>
                        <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a></li>
                        <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="javascript:void(0);" aria-label="Next">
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

<?php 
// Close database connection
if (isset($conn)) {
    mysqli_close($conn);
}

include_once __DIR__ . '/../components/footer.php'; 
?>
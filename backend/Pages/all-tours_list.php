<?php include_once __DIR__ . '/../components/adminheader.php'; ?>
<?php
// Database connection - adjusted path for frontend location
$configPath = __DIR__ . '/../../config/db.php';
if (file_exists($configPath)) {
    include_once $configPath;
} else {
    // Fallback connection if config file doesn't exist
    $host = 'localhost';
    $dbname = 'php_project'; 
    $username = 'root';
    $password = '';
    
    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Fetch all tours
try {
    $stmt = $pdo->query("SELECT * FROM tours ORDER BY created_at DESC");
    $tours = $stmt->fetchAll();
    $total_tours = count($tours);
} catch (PDOException $e) {
    die("Error fetching tours: " . $e->getMessage());
}

// Handle tour status toggle
if (isset($_GET['toggle_status'])) {
    $tour_id = $_GET['toggle_status'];
    try {
        $stmt = $pdo->prepare("SELECT status FROM tours WHERE id = ?");
        $stmt->execute([$tour_id]);
        $tour = $stmt->fetch();
        
        $new_status = $tour['status'] == 'active' ? 'inactive' : 'active';
        
        $update_stmt = $pdo->prepare("UPDATE tours SET status = ? WHERE id = ?");
        $update_stmt->execute([$new_status, $tour_id]);
        
        header("Location: tours.php?success=1");
        exit();
    } catch (PDOException $e) {
        header("Location: tours.php?error=1");
        exit();
    }
}

// Handle tour deletion
if (isset($_GET['delete'])) {
    $tour_id = $_GET['delete'];
    try {
        // Get image filename to delete it from server
        $stmt = $pdo->prepare("SELECT image FROM tours WHERE id = ?");
        $stmt->execute([$tour_id]);
        $tour = $stmt->fetch();
        
        if ($tour && !empty($tour['image'])) {
            $image_path = __DIR__ . '/../../../backend/uploads/tours/' . $tour['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        // Delete tour record
        $delete_stmt = $pdo->prepare("DELETE FROM tours WHERE id = ?");
        $delete_stmt->execute([$tour_id]);
        
        header("Location: tours.php?deleted=1");
        exit();
    } catch (PDOException $e) {
        header("Location: tours.php?error=2");
        exit();
    }
}

// Check for success/error messages
$message = '';
$alert_type = '';

if (isset($_GET['success'])) {
    $message = $_GET['success'] == 1 ? 'Tour status updated successfully!' : 'Action completed successfully!';
    $alert_type = 'success';
} elseif (isset($_GET['deleted'])) {
    $message = 'Tour deleted successfully!';
    $alert_type = 'success';
} elseif (isset($_GET['error'])) {
    $error_codes = [
        1 => 'Error updating tour status',
        2 => 'Error deleting tour'
    ];
    $message = $error_codes[$_GET['error']] ?? 'An error occurred';
    $alert_type = 'danger';
}
?>

<style>
.main-panel {
    width: 80% !important;
}

.content-wrapper {
    max-width: 100% !important;
    padding-right: 20px !important;
    padding-left: 10px !important;
}

/* Page Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eaeaea;
}

.page-header h3 {
    margin: 0;
    color: #2c3e50;
    font-weight: 600;
}

/* Stats Cards */
.stats-row {
    margin-bottom: 30px;
}

.stat-card {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border: 1px solid #eef2f7;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.stat-card i {
    font-size: 28px;
    margin-bottom: 15px;
    display: inline-block;
}

.stat-card h4 {
    font-size: 24px;
    font-weight: 600;
    margin: 10px 0;
    color: #2c3e50;
}

.stat-card p {
    color: #6c757d;
    margin: 0;
    font-size: 14px;
}

/* Tour Table */
.tour-table-container {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border: 1px solid #eef2f7;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #eaeaea;
}

.table-title {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #2c3e50;
}

.table-actions {
    display: flex;
    gap: 10px;
}

.search-box {
    position: relative;
    width: 300px;
}

.search-box input {
    width: 100%;
    padding: 8px 15px 8px 40px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.search-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
}

/* Table Styling */
.table {
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.table thead th {
    background: #f8f9fa;
    border-bottom: 2px solid #eaeaea;
    padding: 15px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    padding: 15px;
    vertical-align: middle;
    border-bottom: 1px solid #f0f0f0;
}

.table tbody tr:hover {
    background-color: #f9f9f9;
}

/* Tour Image */
.tour-image {
    width: 80px;
    height: 60px;
    border-radius: 6px;
    object-fit: cover;
    border: 1px solid #eaeaea;
}

/* Status Badge */
.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-active {
    background-color: #d1fae5;
    color: #065f46;
}

.status-inactive {
    background-color: #fee2e2;
    color: #991b1b;
}

.status-draft {
    background-color: #fef3c7;
    color: #92400e;
}

/* Type Badge */
.badge {
    padding: 4px 8px;
    font-size: 11px;
    font-weight: 500;
    border-radius: 4px;
}

.bg-light {
    background-color: #f8f9fa !important;
}

.text-dark {
    color: #212529 !important;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-edit {
    background: #3b82f6;
    color: white;
    border: 1px solid #3b82f6;
}

.btn-edit:hover {
    background: #2563eb;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(59, 130, 246, 0.2);
}

.btn-delete {
    background: #ef4444;
    color: white;
    border: 1px solid #ef4444;
}

.btn-delete:hover {
    background: #dc2626;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(239, 68, 68, 0.2);
}

.btn-toggle {
    background: #10b981;
    color: white;
    border: 1px solid #10b981;
}

.btn-toggle:hover {
    background: #059669;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(16, 185, 129, 0.2);
}

.btn-view {
    background: #8b5cf6;
    color: white;
    border: 1px solid #8b5cf6;
}

.btn-view:hover {
    background: #7c3aed;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(139, 92, 246, 0.2);
}

/* Pagination */
.pagination-container {
    padding: 20px;
    background: #f8f9fa;
    border-top: 1px solid #eaeaea;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pagination-info {
    color: #6c757d;
    font-size: 14px;
}

.pagination {
    margin: 0;
}

.pagination .page-item .page-link {
    padding: 8px 15px;
    border: 1px solid #dee2e6;
    color: #3b82f6;
    font-size: 14px;
    border-radius: 6px;
    margin: 0 3px;
}

.pagination .page-item.active .page-link {
    background: #3b82f6;
    border-color: #3b82f6;
    color: white;
}

.pagination .page-item.disabled .page-link {
    color: #6c757d;
    background: #f8f9fa;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 50px 20px;
}

.empty-state i {
    font-size: 48px;
    color: #9ca3af;
    margin-bottom: 20px;
}

.empty-state h4 {
    color: #374151;
    margin-bottom: 10px;
}

.empty-state p {
    color: #6b7280;
    margin-bottom: 20px;
}

/* Alert Styling */
.alert {
    border-radius: 8px;
    border: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.alert-success {
    background-color: #d1fae5;
    color: #065f46;
    border-left: 4px solid #10b981;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

/* Responsive */
@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .table-header {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .search-box {
        width: 100%;
    }
    
    .table-responsive {
        margin: 0 -20px;
        padding: 0 20px;
    }
    
    .action-buttons {
        flex-wrap: wrap;
    }
    
    .stats-row .col-md-3 {
        margin-bottom: 15px;
    }
}

@media (max-width: 576px) {
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
    
    .btn-sm {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="main-panel">
  <div class="content-wrapper">
    
    <?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
        <i class="bi <?php echo $alert_type == 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?> me-2"></i>
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="page-header">
      <div>
        <h3>Manage Tours</h3>
        <p class="text-muted mb-0">View and manage all tour packages</p>
      </div>
      <a href="add-tour.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Add New Tour
      </a>
    </div>

    <!-- Stats Row -->
    <div class="row stats-row">
      <div class="col-md-3">
        <div class="stat-card">
          <i class="bi bi-airplane text-primary"></i>
          <h4><?php echo $total_tours; ?></h4>
          <p>Total Tours</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card">
          <i class="bi bi-check-circle text-success"></i>
          <h4>
            <?php 
            $active_tours = array_filter($tours, function($tour) {
                return $tour['status'] == 'active';
            });
            echo count($active_tours);
            ?>
          </h4>
          <p>Active Tours</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card">
          <i class="bi bi-pause-circle text-warning"></i>
          <h4>
            <?php 
            $inactive_tours = array_filter($tours, function($tour) {
                return $tour['status'] == 'inactive';
            });
            echo count($inactive_tours);
            ?>
          </h4>
          <p>Inactive Tours</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card">
          <i class="bi bi-clock-history text-info"></i>
          <h4>
            <?php 
            $draft_tours = array_filter($tours, function($tour) {
                return $tour['status'] == 'draft';
            });
            echo count($draft_tours);
            ?>
          </h4>
          <p>Draft Tours</p>
        </div>
      </div>
    </div>

    <!-- Tours Table -->
    <div class="tour-table-container">
      <div class="table-header">
        <h4 class="table-title">All Tours</h4>
        <div class="table-actions">
          <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Search tours...">
          </div>
          <select class="form-select form-select-sm w-auto" id="statusFilter">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="draft">Draft</option>
          </select>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table" id="toursTable">
          <thead>
            <tr>
              <th style="width: 60px;">#</th>
              <th style="width: 100px;">Image</th>
              <th>Tour Name</th>
              <th>Location</th>
              <th>Type</th>
              <th>Duration</th>
              <th>Price</th>
              <th>Guests</th>
              <th>Status</th>
              <th>Created</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($total_tours > 0): ?>
              <?php foreach ($tours as $index => $tour): 
                $price = !empty($tour['discount_price']) && $tour['discount_price'] > 0 
                        ? $tour['discount_price'] 
                        : $tour['price'];
                $has_discount = !empty($tour['discount_price']) && $tour['discount_price'] > 0;
              ?>
              <tr data-status="<?php echo $tour['status']; ?>">
                <td><?php echo $index + 1; ?></td>
                <td>
                  <?php if (!empty($tour['image'])): ?>
                    <img src="/PHP_Project/backend/uploads/tours/<?php echo htmlspecialchars($tour['image']); ?>" 
                         alt="<?php echo htmlspecialchars($tour['title']); ?>" 
                         class="tour-image"
                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA4MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjgwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjZjBmMGYwIi8+CjxwYXRoIGQ9Ik0yMCAyMEMxOS40Nzc5IDIwIDE4Ljk1NTkgMTkuNzg0MyAxOC41ODU4IDE5LjQxNDJDMTguMjE1NyAxOS4wNDQgMTggMTguNTIyMSAxOCAxOC4wMDAxQzE4IDE3LjQ3ODEgMTguMjE1NyAxNi45NTYxIDE4LjU4NTggMTYuNTg2QzE4Ljk1NTkgMTYuMjE1OSAxOS40Nzc5IDE2LjAwMDEgMjAgMTYuMDAwMUMyMC41MjIxIDE2LjAwMDEgMjEuMDQ0MSAxNi4yMTU5IDIxLjQxNDIgMTYuNTg2QzIxLjc4NDMgMTYuOTU2MSAyMiAxNy40NzgxIDIyIDE4LjAwMDFDMjIgMTguNTIyMSAyMS43ODQzIDE5LjA0NDEgMjEuNDE0MiAxOS40MTQyQzIxLjA0NDEgMTkuNzg0MyAyMC41MjIxIDIwIDIwIDIwWiIgZmlsbD0iIzZjNzU3ZCIvPgo8cGF0aCBkPSJNNTIgMjIuNUw0MC41IDM0TDM0IDI3LjVMMjMgMzlINDlWNDVIMzFWNTlIMTdWNDVIMTFIMTVWNDNIMTEwQzQxLjY4MzQgNDIuOTE3MiAzMSAzMi4yMzM4IDMxIDIyLjVMMzYgMTcuNUw0MC41IDIyTDQ2IDE2LjVMNTIgMjIuNVoiIGZpbGw9IiM2Yzc1N2QiLz4KPC9zdmc+Cg=='">
                  <?php else: ?>
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA4MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjgwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjZjBmMGYwIi8+CjxwYXRoIGQ9Ik0yMCAyMEMxOS40Nzc5IDIwIDE4Ljk1NTkgMTkuNzg0MyAxOC41ODU4IDE5LjQxNDJDMTguMjE1NyAxOS4wNDQgMTggMTguNTIyMSAxOCAxOC4wMDAxQzE4IDE3LjQ3ODEgMTguMjE1NyAxNi45NTYxIDE4LjU4NTggMTYuNTg2QzE4Ljk1NTkgMTYuMjE1OSAxOS40Nzc5IDE2LjAwMDEgMjAgMTYuMDAwMUMyMC41MjIxIDE2LjAwMDEgMjEuMDQ0MSAxNi4yMTU5IDIxLjQxNDIgMTYuNTg2QzIxLjc4NDMgMTYuOTU2MSAyMiAxNy40NzgxIDIyIDE4LjAwMDFDMjIgMTguNTIyMSAyMS43ODQzIDE5LjA0NDEgMjEuNDE0MiAxOS40MTQyQzIxLjA0NDEgMTkuNzg0MyAyMC41MjIxIDIwIDIwIDIwWiIgZmlsbD0iIzZjNzU3ZCIvPgo8cGF0aCBkPSJNNTIgMjIuNUw0MC41IDM0TDM0IDI3LjVMMjMgMzlINDlWNDVIMzFWNTlIMTdWNDVIMTFIMTVWNDNIMTEwQzQxLjY4MzQgNDIuOTE3MiAzMSAzMi4yMzM4IDMxIDIyLjVMMzYgMTcuNUw0MC41IDIyTDQ2IDE2LjVMNTIgMjIuNVoiIGZpbGw9IiM2Yzc1N2QiLz4KPC9zdmc+Cg==" 
                         alt="No image" 
                         class="tour-image">
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?php echo htmlspecialchars($tour['title']); ?></strong>
                  <div class="text-muted small mt-1">
                    <?php 
                    $description = $tour['description'] ?? '';
                    echo substr($description, 0, 60) . (strlen($description) > 60 ? '...' : '');
                    ?>
                  </div>
                </td>
                <td><?php echo htmlspecialchars($tour['location']); ?></td>
                <td>
                  <span class="badge bg-light text-dark">
                    <?php echo htmlspecialchars($tour['type']); ?>
                  </span>
                </td>
                <td><?php echo htmlspecialchars($tour['duration']); ?></td>
                <td>
                  <strong class="text-primary">$<?php echo number_format($price, 2); ?></strong>
                  <?php if ($has_discount): ?>
                    <div class="text-muted small text-decoration-line-through">
                      $<?php echo number_format($tour['price'], 2); ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($tour['max_guests'] ?? 'N/A'); ?></td>
                <td>
                  <span class="status-badge status-<?php echo $tour['status']; ?>">
                    <?php echo ucfirst($tour['status']); ?>
                  </span>
                </td>
                <td>
                  <small class="text-muted">
                    <?php 
                    $created_date = !empty($tour['created_at']) ? $tour['created_at'] : date('Y-m-d H:i:s');
                    echo date('M d, Y', strtotime($created_date));
                    ?>
                  </small>
                </td>
                <td>
                  <div class="action-buttons">
                    <a href="edit-tour.php?id=<?php echo $tour['id']; ?>" class="btn btn-edit btn-sm" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <a href="tour-details.php?id=<?php echo $tour['id']; ?>" class="btn btn-view btn-sm" title="View" target="_blank">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="?delete=<?php echo $tour['id']; ?>" 
                       class="btn btn-delete btn-sm"
                       title="Delete"
                       onclick="return confirm('Are you sure you want to delete this tour? This action cannot be undone.')">
                      <i class="bi bi-trash"></i>
                    </a>
                    <a href="?toggle_status=<?php echo $tour['id']; ?>" class="btn btn-toggle btn-sm" title="Toggle Status">
                      <i class="bi bi-power"></i>
                    </a>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="11">
                  <div class="empty-state">
                    <i class="bi bi-airplane"></i>
                    <h4>No Tours Found</h4>
                    <p>You haven't added any tours yet. Create your first tour to get started.</p>
                    <a href="add-tour.php" class="btn btn-primary">
                      <i class="bi bi-plus-circle me-2"></i>Add Your First Tour
                    </a>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($total_tours > 0): ?>
      <div class="pagination-container">
        <div class="pagination-info">
          Showing <?php echo min(10, $total_tours); ?> of <?php echo $total_tours; ?> tours
        </div>
        <nav aria-label="Page navigation">
          <ul class="pagination">
            <li class="page-item disabled">
              <a class="page-link" href="#" aria-label="Previous">
                <span aria-hidden="true">&laquo;</span>
              </a>
            </li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item">
              <a class="page-link" href="#" aria-label="Next">
                <span aria-hidden="true">&raquo;</span>
              </a>
            </li>
          </ul>
        </nav>
      </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const tableRows = document.querySelectorAll('#toursTable tbody tr');
    
    function filterTours() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        
        let visibleCount = 0;
        
        tableRows.forEach(row => {
            const title = row.cells[2].textContent.toLowerCase();
            const location = row.cells[3].textContent.toLowerCase();
            const type = row.cells[4].textContent.toLowerCase();
            const status = row.getAttribute('data-status');
            
            const matchesSearch = title.includes(searchTerm) || 
                                 location.includes(searchTerm) || 
                                 type.includes(searchTerm);
            
            const matchesStatus = !statusValue || status === statusValue;
            
            if (matchesSearch && matchesStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Update pagination info
        const paginationInfo = document.querySelector('.pagination-info');
        if (paginationInfo) {
            paginationInfo.textContent = `Showing ${Math.min(10, visibleCount)} of ${visibleCount} tours`;
        }
    }
    
    searchInput.addEventListener('input', filterTours);
    statusFilter.addEventListener('change', filterTours);
    
    // Confirm delete
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this tour? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
    
    // Add hover effects to table rows
    tableRows.forEach(row => {
        if (row.cells.length > 1) { // Skip empty state row
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f9f9f9';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        }
    });
    
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Add tooltips to action buttons
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
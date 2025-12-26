<?php include_once __DIR__ . '/../components/adminheader.php'; ?>
<?php
// Check for success/error parameters in URL
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Car added successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if (isset($_GET['error']) && $_GET['error'] == 1) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>There was an error adding the car.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}
?>

<style>
.main-panel {
    width: 100% !important;
}

.content-wrapper {
    max-width: 100% !important;
    padding-right: 20px !important;
    padding-left: 10px !important;
}

.row {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

.grid-margin {
    margin-right: 0 !important;
}

.stretch-card > .card {
    width: 100% !important;
}

.card {
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    border: 1px solid #eef2f7;
}

.card-body {
    padding: 2rem !important;
}

/* ================= FORM STEPS ================= */
.form-step { 
    display: none; 
    animation: fadeIn 0.3s ease-in-out;
}
.form-step.active { 
    display: block; 
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.step-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #f0f2f5;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    margin: 0 auto;
}
.step.active .step-circle {
    background: #4361ee;
    color: #fff;
    box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
}

.step-label {
    font-size: 0.85rem;
    color: #6c757d;
    margin-top: 0.5rem;
    font-weight: 500;
}
.step.active .step-label {
    color: #4361ee;
    font-weight: 600;
}

/* ================= FORM CONTROLS ================= */
.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    padding: 0.5rem 0.875rem;
    font-size: 0.9rem;
    height: calc(2.25rem + 2px);
    transition: all 0.2s;
}

.form-control:focus, .form-select:focus {
    border-color: #4361ee;
    box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.15);
}

.form-label {
    font-weight: 600;
    color: white;
    font-size: 0.9rem;
    margin-bottom: 0.4rem;
}

textarea.form-control {
    min-height: 100px;
    resize: vertical;
}

/* ================= CHECKBOXES & RADIOS ================= */
.form-check {
    padding-left: 0;
    margin-bottom: 0.75rem;
}

.form-check-input {
    width: 1.1em;
    height: 1.1em;
    margin-top: 0.15em;
    border-radius: 4px;
    border: 1px solid #adb5bd;
}

.form-check-input[type="checkbox"]:checked {
    background-color: #4361ee;
    border-color: #4361ee;
}

.form-check-input[type="radio"] {
    border-radius: 50%;
}

.form-check-label {
    font-size: 0.9rem;
    color: #495057;
    margin-left: 0.5rem;
}

.checkbox-group {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
    margin-top: 10px;
}

.radio-group {
    display: flex;
    gap: 20px;
    margin-top: 10px;
}

/* ================= BUTTONS ================= */
.btn {
    border-radius: 8px;
    padding: 0.5rem 1.5rem;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.2s;
}

.btn-primary {
    background-color: #4361ee;
    border-color: #4361ee;
}

.btn-primary:hover {
    background-color: #3a56d4;
    border-color: #3a56d4;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(67, 97, 238, 0.2);
}

.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
    padding: 0.75rem 2rem;
    font-size: 1rem;
}

.btn-success:hover {
    background-color: #218838;
    border-color: #218838;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(40, 167, 69, 0.2);
}

.btn-outline-primary {
    color: #4361ee;
    border-color: #4361ee;
}

.btn-outline-primary:hover {
    background-color: #4361ee;
    color: white;
}

/* ================= FILE INPUT ================= */
.form-control[type="file"] {
    padding: 0.375rem 0.75rem;
    height: auto;
}

.form-control[type="file"]::file-selector-button {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 0.375rem 0.75rem;
    margin-right: 1rem;
    color: #495057;
    font-size: 0.85rem;
    transition: all 0.2s;
}

.form-control[type="file"]::file-selector-button:hover {
    background-color: #e9ecef;
}

/* ================= PROGRESS BAR ================= */
.progress {
    height: 6px;
    border-radius: 3px;
    background-color: #f0f2f5;
    overflow: hidden;
}

.progress-bar {
    background-color: #4361ee;
    transition: width 0.4s ease;
}

/* ================= CARD STYLING ================= */
.card-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.card-subtitle {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 1.5rem;
}

/* ================= CAR SPECS SECTION ================= */
.car-specs-section {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #dee2e6;
}

.spec-item {
    background: white;
    border-radius: 6px;
    padding: 15px;
    border: 1px solid #e9ecef;
}

.spec-icon {
    font-size: 1.5rem;
    color: #4361ee;
    margin-bottom: 10px;
}

/* ================= RESPONSIVE ADJUSTMENTS ================= */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    .step-label {
        font-size: 0.75rem;
    }
    
    .btn {
        padding: 0.5rem 1rem;
    }
    
    .checkbox-group {
        grid-template-columns: 1fr;
    }
    
    .radio-group {
        flex-direction: column;
        gap: 10px;
    }
}

/* ================= VALIDATION STATES ================= */
.form-control.is-invalid {
    border-color: #dc3545;
}

.form-control.is-valid {
    border-color: #28a745;
}

.invalid-feedback {
    font-size: 0.8rem;
    margin-top: 0.25rem;
}

/* ================= TEXT MUTED ================= */
.text-muted {
    color: #6c757d !important;
    font-size: 0.85rem;
}

/* ================= HOVER EFFECTS ================= */
.hover-shadow:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.border-primary {
    border-color: #4361ee !important;
}

/* ================= STATUS BADGES ================= */
.status-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
}

.bg-outline-success {
    background-color: transparent;
    border: 1px solid #28a745;
    color: #28a745;
}

/* ================= PRICE DISPLAY ================= */
.price-display {
    font-size: 1.5rem;
    font-weight: 600;
    color: #4361ee;
}

.price-unit {
    font-size: 0.9rem;
    color: #6c757d;
}

/* ================= CAR TYPE BADGES ================= */
.car-type-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
    background: #e9ecef;
    color: #495057;
}

/* ================= FEATURE GRID ================= */
.feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 10px;
    margin-top: 10px;
}
</style>

<div class="main-panel">
  <div class="content-wrapper">

    <div class="row">
      <div class="col-12 p-0">
        <div class="card">
          <div class="card-body">

            <!-- PAGE TITLE -->
            <h3 class="mb-4">Add New Car</h3>
            <p class="text-muted mb-4">Fill in all required information step by step</p>

            <!-- PROGRESS BAR -->
            <div class="mb-5">
              <div class="progress" style="height:6px;">
                <div class="progress-bar bg-primary" id="progressBar" style="width:16.66%"></div>
              </div>

              <div class="d-flex justify-content-between mt-4 text-center">
                <?php 
                $steps = ['Basic Info','Specifications','Pricing & Availability','Features','Location','Finish']; 
                foreach($steps as $i=>$s): 
                ?>
                <div class="step <?= $i==0?'active':'' ?>">
                  <div class="step-circle mb-1"><?= $i+1 ?></div>
                  <small class="step-label"><?= $s ?></small>
                </div>
                <?php endforeach; ?>
              </div>
            </div>

            <form method="POST" enctype="multipart/form-data" action="/PHP_Project/backend/handlers/add-carhandler.php" id="carForm">
              
              <!-- STEP 1: BASIC INFO -->
              <div class="form-step active">
                <h4 class="mb-4">Basic Information</h4>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Car Name/Model *</label>
                    <input type="text" name="car_name" class="form-control" placeholder="e.g., Toyota Camry SE 400" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Brand *</label>
                    <select name="brand" class="form-select" required>
                      <option value="">Select Brand</option>
                      <option value="Toyota">Toyota</option>
                      <option value="Ford">Ford</option>
                      <option value="Honda">Honda</option>
                      <option value="BMW">BMW</option>
                      <option value="Mercedes-Benz">Mercedes-Benz</option>
                      <option value="Tesla">Tesla</option>
                      <option value="Audi">Audi</option>
                      <option value="Chevrolet">Chevrolet</option>
                      <option value="Nissan">Nissan</option>
                      <option value="Hyundai">Hyundai</option>
                      <option value="Kia">Kia</option>
                      <option value="Volkswagen">Volkswagen</option>
                      <option value="Lexus">Lexus</option>
                      <option value="Mazda">Mazda</option>
                      <option value="Subaru">Subaru</option>
                      <option value="Jeep">Jeep</option>
                      <option value="Land Rover">Land Rover</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Year *</label>
                    <input type="number" name="year" class="form-control" min="2000" max="<?= date('Y')+1 ?>" value="<?= date('Y') ?>" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Car Type *</label>
                    <select name="car_type" class="form-select" required>
                      <option value="">Select Type</option>
                      <option value="Sedan">Sedan</option>
                      <option value="SUV">SUV</option>
                      <option value="Sports">Sports</option>
                      <option value="Convertible">Convertible</option>
                      <option value="Crossover">Crossover</option>
                      <option value="EV">Electric Vehicle (EV)</option>
                      <option value="Hatchback">Hatchback</option>
                      <option value="Coupe">Coupe</option>
                      <option value="Van">Van</option>
                      <option value="Wagon">Wagon</option>
                      <option value="Pickup">Pickup Truck</option>
                      <option value="Minivan">Minivan</option>
                      <option value="Luxury">Luxury</option>
                    </select>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" rows="3" class="form-control" placeholder="Describe the car, its features, and driving experience..." required></textarea>
                    <small class="text-muted">This will appear in car listings</small>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Short Description *</label>
                    <textarea name="short_description" rows="2" class="form-control" placeholder="Brief description for quick view (max 150 characters)" maxlength="150" required></textarea>
                  </div>
                </div>
              </div>

              <!-- STEP 2: SPECIFICATIONS -->
              <div class="form-step">
                <h4 class="mb-4">Car Specifications</h4>
                
                <div class="car-specs-section">
                  <div class="row">
                    <div class="col-md-4 mb-3">
                      <div class="spec-item text-center">
                        <div class="spec-icon">
                          <i class="bi bi-fuel-pump"></i>
                        </div>
                        <label class="form-label">Fuel Type *</label>
                        <select name="fuel_type" class="form-select" required>
                          <option value="">Select Fuel Type</option>
                          <option value="Petrol">Petrol</option>
                          <option value="Diesel">Diesel</option>
                          <option value="Hybrid">Hybrid</option>
                          <option value="Electric">Electric (EV)</option>
                          <option value="CNG">CNG</option>
                          <option value="LPG">LPG</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4 mb-3">
                      <div class="spec-item text-center">
                        <div class="spec-icon">
                          <i class="bi bi-gear"></i>
                        </div>
                        <label class="form-label">Transmission *</label>
                        <select name="transmission" class="form-select" required>
                          <option value="">Select Transmission</option>
                          <option value="Manual">Manual</option>
                          <option value="Automatic">Automatic</option>
                          <option value="Semi-Automatic">Semi-Automatic</option>
                          <option value="CVT">CVT</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4 mb-3">
                      <div class="spec-item text-center">
                        <div class="spec-icon">
                          <i class="bi bi-people"></i>
                        </div>
                        <label class="form-label">Seating Capacity *</label>
                        <select name="seating_capacity" class="form-select" required>
                          <option value="">Select Capacity</option>
                          <option value="2">2 Seater</option>
                          <option value="4">4 Seater</option>
                          <option value="5" selected>5 Seater</option>
                          <option value="6">6 Seater</option>
                          <option value="7">7 Seater</option>
                          <option value="8">8 Seater</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  
                  <div class="row mt-3">
                    <div class="col-md-3 mb-3">
                      <label class="form-label">Engine Size (cc)</label>
                      <input type="number" name="engine_size" class="form-control" placeholder="e.g., 2000" min="0">
                    </div>
                    <div class="col-md-3 mb-3">
                      <label class="form-label">Horsepower (HP)</label>
                      <input type="number" name="horsepower" class="form-control" placeholder="e.g., 150" min="0">
                    </div>
                    <div class="col-md-3 mb-3">
                      <label class="form-label">Mileage (km/l or km/kWh) *</label>
                      <input type="number" name="mileage" class="form-control" placeholder="e.g., 15" min="0" step="0.1" required>
                    </div>
                    <div class="col-md-3 mb-3">
                      <label class="form-label">Odometer (km) *</label>
                      <input type="number" name="odometer" class="form-control" placeholder="e.g., 14000" min="0" required>
                      <small class="text-muted">Total distance traveled</small>
                    </div>
                  </div>
                  
                  <div class="row">
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Color *</label>
                      <input type="text" name="color" class="form-control" placeholder="e.g., Black, White, Red" required>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Doors</label>
                      <select name="doors" class="form-select">
                        <option value="2">2 Doors</option>
                        <option value="3">3 Doors</option>
                        <option value="4" selected>4 Doors</option>
                        <option value="5">5 Doors</option>
                      </select>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label">License Plate *</label>
                      <input type="text" name="license_plate" class="form-control" placeholder="e.g., ABC-123" required>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STEP 3: PRICING & AVAILABILITY -->
              <div class="form-step">
                <h4 class="mb-4">Pricing & Availability</h4>
                
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Daily Rate ($) *</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input type="number" name="daily_rate" class="form-control" min="0" step="0.01" placeholder="99.99" required>
                    </div>
                    <small class="text-muted">Price per day</small>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Weekly Rate ($)</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input type="number" name="weekly_rate" class="form-control" min="0" step="0.01" placeholder="599.99">
                    </div>
                    <small class="text-muted">Price per week (optional)</small>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Monthly Rate ($)</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input type="number" name="monthly_rate" class="form-control" min="0" step="0.01" placeholder="1999.99">
                    </div>
                    <small class="text-muted">Price per month (optional)</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Security Deposit ($) *</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input type="number" name="security_deposit" class="form-control" min="0" step="0.01" placeholder="500.00" required>
                    </div>
                    <small class="text-muted">Refundable deposit</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Extra KM Charge ($)</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input type="number" name="extra_km_charge" class="form-control" min="0" step="0.01" placeholder="0.25">
                    </div>
                    <small class="text-muted">Per km beyond free limit</small>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Free KM per Day</label>
                    <input type="number" name="free_km_per_day" class="form-control" min="0" value="100">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Minimum Rental Days</label>
                    <input type="number" name="min_rental_days" class="form-control" min="1" value="1">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Maximum Rental Days</label>
                    <input type="number" name="max_rental_days" class="form-control" min="1" value="30">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Car Status *</label>
                    <select name="status" class="form-select" required>
                      <option value="available" selected>Available</option>
                      <option value="rented">Rented</option>
                      <option value="maintenance">Under Maintenance</option>
                      <option value="unavailable">Temporarily Unavailable</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Availability Date</label>
                    <input type="date" name="available_from" class="form-control">
                    <small class="text-muted">When car will be available</small>
                  </div>
                </div>
              </div>

              <!-- STEP 4: FEATURES -->
              <div class="form-step">
                <h4 class="mb-4">Features & Amenities</h4>
                <p class="text-muted mb-3">Select all features available in this car</p>
                
                <div class="mb-4">
                  <h6>Comfort & Convenience</h6>
                  <div class="feature-grid">
                    <?php
                    $comfort_features = [
                      'Air Conditioning', 'Power Windows', 'Power Steering', 
                      'Power Seats', 'Heated Seats', 'Ventilated Seats',
                      'Leather Seats', 'Sunroof/Moonroof', 'Panoramic Roof',
                      'Keyless Entry', 'Push Button Start', 'Remote Start',
                      'Cruise Control', 'Adaptive Cruise Control', 'Dual Zone Climate Control',
                      'Auto Climate Control', 'Rear AC Vents', 'Power Adjustable Seats',
                      'Memory Seats', 'Massage Seats'
                    ];
                    foreach($comfort_features as $feature):
                      $id = 'comfort_' . strtolower(str_replace([' ', '/', '-'], '_', $feature));
                    ?>
                    <div class="form-check">
                      <input type="checkbox" name="features[]" value="<?= $feature ?>" id="<?= $id ?>" class="form-check-input">
                      <label class="form-check-label" for="<?= $id ?>"><?= $feature ?></label>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
                
                <div class="mb-4">
                  <h6>Entertainment & Technology</h6>
                  <div class="feature-grid">
                    <?php
                    $tech_features = [
                      'Touchscreen Display', 'Navigation System', 'Apple CarPlay',
                      'Android Auto', 'Bluetooth', 'USB Ports', 'AUX Input',
                      'Wireless Charging', 'WiFi Hotspot', 'Premium Sound System',
                      'Rear Seat Entertainment', 'Heads-Up Display', 'Digital Instrument Cluster',
                      'Wireless Android Auto', 'Wireless Apple CarPlay', 'Satellite Radio',
                      'HD Radio', 'CD Player', 'DVD Player', 'Multiple USB Ports'
                    ];
                    foreach($tech_features as $feature):
                      $id = 'tech_' . strtolower(str_replace([' ', '/', '-'], '_', $feature));
                    ?>
                    <div class="form-check">
                      <input type="checkbox" name="features[]" value="<?= $feature ?>" id="<?= $id ?>" class="form-check-input">
                      <label class="form-check-label" for="<?= $id ?>"><?= $feature ?></label>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
                
                <div class="mb-4">
                  <h6>Safety Features</h6>
                  <div class="feature-grid">
                    <?php
                    $safety_features = [
                      'ABS', 'Airbags', 'Stability Control', 'Traction Control',
                      'Parking Sensors', 'Rear View Camera', '360° Camera',
                      'Blind Spot Monitor', 'Lane Departure Warning', 'Lane Keep Assist',
                      'Forward Collision Warning', 'Automatic Emergency Braking',
                      'Adaptive Headlights', 'Rain Sensing Wipers', 'Tire Pressure Monitor',
                      'ISOFIX Child Seat', 'Hill Start Assist', 'Hill Descent Control',
                      'Trailer Stability Control', 'Night Vision'
                    ];
                    foreach($safety_features as $feature):
                      $id = 'safety_' . strtolower(str_replace([' ', '°'], '_', $feature));
                    ?>
                    <div class="form-check">
                      <input type="checkbox" name="features[]" value="<?= $feature ?>" id="<?= $id ?>" class="form-check-input">
                      <label class="form-check-label" for="<?= $id ?>"><?= $feature ?></label>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
                
                <div class="mb-4">
                  <h6>Car Images</h6>
                  <div class="row">
                    <!-- ONLY FEATURED IMAGE REMAINS - GALLERY IMAGES REMOVED -->
                    <div class="col-md-12 mb-3">
                      <label class="form-label">Featured Image *</label>
                      <input type="file" name="featured_image" class="form-control" accept="image/*" required>
                      <small class="text-muted">Main image for car listing. Max: 5MB</small>
                    </div>
                    <div class="col-12">
                      <div class="border rounded p-3 bg-light">
                        <h6><i class="bi bi-info-circle me-2"></i>Image Guidelines</h6>
                        <ul class="mb-0">
                          <li>Include exterior, interior, dashboard, and features</li>
                          <li>Featured image should show the car clearly</li>
                          <li>Recommended: 1200x800px resolution</li>
                          <li>Supported formats: JPG, PNG, WebP</li>
                          <li>Maximum file size: 5MB per image</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STEP 5: LOCATION -->
              <div class="form-step">
                <h4 class="mb-4">Location & Pickup</h4>
                
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Pickup Location *</label>
                    <input type="text" name="pickup_location" class="form-control" placeholder="e.g., Downtown, Airport, City Center" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">City *</label>
                    <input type="text" name="city" class="form-control" placeholder="e.g., New York, London" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">State/Province</label>
                    <input type="text" name="state" class="form-control" placeholder="e.g., California">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Country *</label>
                    <select name="country" class="form-select" required>
                      <option value="">Select Country</option>
                      <option value="USA">United States</option>
                      <option value="UK">United Kingdom</option>
                      <option value="Canada">Canada</option>
                      <option value="Australia">Australia</option>
                      <option value="Germany">Germany</option>
                      <option value="France">France</option>
                      <option value="Italy">Italy</option>
                      <option value="Spain">Spain</option>
                      <option value="Japan">Japan</option>
                      <option value="UAE">United Arab Emirates</option>
                      <option value="India">India</option>
                    </select>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">ZIP/Postal Code</label>
                    <input type="text" name="postal_code" class="form-control" placeholder="e.g., 10001">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Latitude (for maps)</label>
                    <input type="text" name="latitude" class="form-control" placeholder="40.7128">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Longitude (for maps)</label>
                    <input type="text" name="longitude" class="form-control" placeholder="-74.0060">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Owner/Host Name</label>
                    <input type="text" name="owner_name" class="form-control" placeholder="Car owner or host name">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Contact Phone</label>
                    <input type="tel" name="contact_phone" class="form-control" placeholder="+1 (555) 123-4567">
                  </div>
                </div>
              </div>

              <!-- STEP 6: FINISH (REVIEWS RATING REMOVED) -->
              <div class="form-step">
                <h4 class="mb-4">Finalize Car</h4>
                <div class="row">
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Featured Car</label>
                    <div class="form-check">
                      <input type="checkbox" name="is_featured" value="1" id="is_featured" class="form-check-input">
                      <label class="form-check-label" for="is_featured">Show as featured car</label>
                    </div>
                  </div>
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Trending Badge</label>
                    <div class="form-check">
                      <input type="checkbox" name="is_trending" value="1" id="is_trending" class="form-check-input">
                      <label class="form-check-label" for="is_trending">Show trending badge</label>
                    </div>
                  </div>
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Instant Booking</label>
                    <div class="form-check">
                      <input type="checkbox" name="instant_booking" value="1" id="instant_booking" class="form-check-input" checked>
                      <label class="form-check-label" for="instant_booking">Allow instant booking</label>
                    </div>
                  </div>
                  <div class="col-12 mb-4">
                    <label class="form-label">Additional Notes</label>
                    <textarea name="additional_notes" rows="3" class="form-control" placeholder="Any additional information, rules, or notes for renters..."></textarea>
                  </div>
                  <div class="col-12 mb-4">
                    <label class="form-label">Rental Terms & Conditions</label>
                    <textarea name="rental_terms" rows="4" class="form-control" placeholder="Enter rental terms and conditions...">
• Minimum age requirement: 25 years
• Valid driver's license required
• Security deposit will be refunded after inspection
• Free cancellation up to 24 hours before pickup
• No smoking in the vehicle
• Pets allowed only with prior approval
• Fuel policy: Same level return
                    </textarea>
                  </div>
                </div>
                
                <div class="border-top pt-4 mt-4">
                  <h5>Ready to publish?</h5>
                  <p class="text-muted">Review all information before submitting. You can edit this car later.</p>
                  <button type="submit" class="btn btn-success btn-lg px-4">
                    <i class="bi bi-check-circle me-2"></i>Add Car
                  </button>
                </div>
              </div>

              <!-- NAVIGATION BUTTONS -->
              <div class="d-flex justify-content-between mt-5 pt-4 border-top">
                <button type="button" class="btn btn-outline-secondary" id="prevBtn" style="display:none;">
                  <i class="bi bi-arrow-left me-2"></i>Back
                </button>
                <button type="button" class="btn btn-primary ms-auto" id="nextBtn">
                  Next Step<i class="bi bi-arrow-right ms-2"></i>
                </button>
              </div>

            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
let step = 0;
const steps = document.querySelectorAll('.form-step');
const indicators = document.querySelectorAll('.step');
const bar = document.getElementById('progressBar');
const form = document.getElementById('carForm');

function updateStep() {
  // Hide all steps
  steps.forEach(s => s.classList.remove('active'));
  indicators.forEach(i => i.classList.remove('active'));

  // Show current step
  steps[step].classList.add('active');
  indicators[step].classList.add('active');
  
  // Update progress bar
  bar.style.width = ((step + 1) / steps.length * 100) + '%';

  // Update button visibility
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  
  prevBtn.style.display = step === 0 ? 'none' : 'inline-block';
  
  if (step === steps.length - 1) {
    nextBtn.style.display = 'none';
  } else {
    nextBtn.style.display = 'inline-block';
    nextBtn.innerHTML = step === steps.length - 2 ? 'Review & Submit<i class="bi bi-check ms-2"></i>' : 'Next Step<i class="bi bi-arrow-right ms-2"></i>';
  }
}

// Validate current step before proceeding
function validateStep() {
  const currentStep = steps[step];
  const requiredInputs = currentStep.querySelectorAll('[required]');
  let isValid = true;

  // Simple validation
  for (let input of requiredInputs) {
    if (!input.value.trim()) {
      input.classList.add('is-invalid');
      isValid = false;
    } else {
      input.classList.remove('is-invalid');
    }
  }

  // Year validation for step 1
  if (step === 0) {
    const yearInput = document.querySelector('input[name="year"]');
    const currentYear = new Date().getFullYear();
    if (yearInput && (parseInt(yearInput.value) < 2000 || parseInt(yearInput.value) > currentYear + 1)) {
      alert(`Year must be between 2000 and ${currentYear + 1}`);
      yearInput.classList.add('is-invalid');
      isValid = false;
    }
  }

  // Price validation for step 3
  if (step === 2) {
    const dailyRate = document.querySelector('input[name="daily_rate"]');
    const securityDeposit = document.querySelector('input[name="security_deposit"]');
    
    if (dailyRate && parseFloat(dailyRate.value) <= 0) {
      alert('Daily rate must be greater than 0');
      dailyRate.classList.add('is-invalid');
      isValid = false;
    }
    
    if (securityDeposit && parseFloat(securityDeposit.value) < 0) {
      alert('Security deposit cannot be negative');
      securityDeposit.classList.add('is-invalid');
      isValid = false;
    }
    
    // Validate min/max rental days
    const minDays = document.querySelector('input[name="min_rental_days"]');
    const maxDays = document.querySelector('input[name="max_rental_days"]');
    
    if (minDays && maxDays && parseInt(minDays.value) > parseInt(maxDays.value)) {
      alert('Minimum rental days cannot exceed maximum rental days');
      minDays.classList.add('is-invalid');
      maxDays.classList.add('is-invalid');
      isValid = false;
    }
  }

  // Odometer validation for step 2
  if (step === 1) {
    const odometer = document.querySelector('input[name="odometer"]');
    if (odometer && parseFloat(odometer.value) < 0) {
      alert('Odometer cannot be negative');
      odometer.classList.add('is-invalid');
      isValid = false;
    }
    
    const mileage = document.querySelector('input[name="mileage"]');
    if (mileage && parseFloat(mileage.value) <= 0) {
      alert('Mileage must be greater than 0');
      mileage.classList.add('is-invalid');
      isValid = false;
    }
  }

  return isValid;
}

// Calculate weekly and monthly rates based on daily rate
document.querySelector('input[name="daily_rate"]')?.addEventListener('input', function() {
  const dailyRate = parseFloat(this.value);
  const weeklyRate = document.querySelector('input[name="weekly_rate"]');
  const monthlyRate = document.querySelector('input[name="monthly_rate"]');
  
  if (dailyRate && !isNaN(dailyRate)) {
    // Only auto-fill if fields are empty
    if (weeklyRate && !weeklyRate.value) {
      weeklyRate.value = (dailyRate * 7 * 0.85).toFixed(2); // 15% discount for weekly
    }
    if (monthlyRate && !monthlyRate.value) {
      monthlyRate.value = (dailyRate * 30 * 0.75).toFixed(2); // 25% discount for monthly
    }
  }
});

// Initialize
updateStep();

// Next button click handler
document.getElementById('nextBtn').addEventListener('click', () => {
  if (validateStep() && step < steps.length - 1) {
    step++;
    updateStep();
    // Scroll to top of form
    document.querySelector('.form-step.active').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
});

// Previous button click handler
document.getElementById('prevBtn').addEventListener('click', () => {
  if (step > 0) {
    step--;
    updateStep();
    // Scroll to top of form
    document.querySelector('.form-step.active').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
});

// Form submission
form.addEventListener('submit', function(e) {
  if (!validateStep()) {
    e.preventDefault();
    alert('Please fill all required fields correctly.');
  }
});

// Real-time validation
form.addEventListener('input', function(e) {
  if (e.target.hasAttribute('required')) {
    if (e.target.value.trim()) {
      e.target.classList.remove('is-invalid');
    }
  }
  
  // Number validation
  if (e.target.type === 'number') {
    if (parseFloat(e.target.value) >= 0) {
      e.target.classList.remove('is-invalid');
    }
  }
});

// File size validation
form.addEventListener('change', function(e) {
  if (e.target.type === 'file') {
    const files = e.target.files;
    const maxSize = 5 * 1024 * 1024; // 5MB
    
    for (let file of files) {
      if (file.size > maxSize) {
        alert(`File "${file.name}" is too large. Maximum size is 5MB.`);
        e.target.value = '';
        break;
      }
    }
  }
});

// Auto-fill current date for availability
document.querySelector('input[name="available_from"]')?.addEventListener('focus', function() {
  if (!this.value) {
    const today = new Date().toISOString().split('T')[0];
    this.value = today;
    this.min = today;
  }
});

// Character counter for short description
const shortDesc = document.querySelector('textarea[name="short_description"]');
if (shortDesc) {
  shortDesc.addEventListener('input', function() {
    const counter = document.getElementById('charCounter') || createCharCounter();
    const remaining = 150 - this.value.length;
    counter.textContent = `${remaining} characters remaining`;
    counter.className = 'text-muted fs-12 ' + (remaining < 0 ? 'text-danger' : 'text-success');
  });
  
  function createCharCounter() {
    const counter = document.createElement('small');
    counter.id = 'charCounter';
    counter.className = 'text-muted fs-12';
    counter.textContent = '150 characters remaining';
    shortDesc.parentNode.appendChild(counter);
    return counter;
  }
}

// Validate license plate format
document.querySelector('input[name="license_plate"]')?.addEventListener('blur', function() {
  const plate = this.value.trim();
  if (plate && !/^[A-Z0-9\- ]+$/i.test(plate)) {
    alert('License plate can only contain letters, numbers, hyphens, and spaces');
    this.classList.add('is-invalid');
  }
});
</script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
<?php include_once __DIR__ . '/../components/adminheader.php'; ?>
<?php
// Check for success/error parameters in URL
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Flight added successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if (isset($_GET['error']) && $_GET['error'] == 1) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>There was an error adding the flight.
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
    color: #2c3e50;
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

/* ================= FLIGHT ROUTE SECTION ================= */
.flight-route-section {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #dee2e6;
}

.route-display {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: white;
    border-radius: 8px;
    padding: 15px;
    border: 1px solid #e9ecef;
}

.route-point {
    text-align: center;
    flex: 1;
}

.route-arrow {
    font-size: 1.5rem;
    color: #4361ee;
}

/* ================= TIME INPUTS ================= */
.time-input-group {
    display: flex;
    align-items: center;
    gap: 15px;
}

.time-input {
    flex: 1;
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
    
    .route-display {
        flex-direction: column;
        gap: 15px;
    }
    
    .time-input-group {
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

/* ================= STOP SECTION ================= */
.stop-section {
    background: #f8fafc;
    border-radius: 8px;
    padding: 15px;
    margin: 15px 0;
    border-left: 3px solid #4361ee;
}
</style>

<div class="main-panel">
  <div class="content-wrapper">

    <div class="row">
      <div class="col-12 p-0">
        <div class="card">
          <div class="card-body">

            <!-- PAGE TITLE -->
            <h3 class="mb-4">Add New Flight</h3>
            <p class="text-muted mb-4">Fill in all required information step by step</p>

            <!-- PROGRESS BAR -->
            <div class="mb-5">
              <div class="progress" style="height:6px;">
                <div class="progress-bar bg-primary" id="progressBar" style="width:20%"></div>
              </div>

              <div class="d-flex justify-content-between mt-4 text-center">
                <?php 
                $steps = ['Basic Info','Route & Schedule','Seating & Pricing','Amenities','Finish']; 
                foreach($steps as $i=>$s): 
                ?>
                <div class="step <?= $i==0?'active':'' ?>">
                  <div class="step-circle mb-1"><?= $i+1 ?></div>
                  <small class="step-label"><?= $s ?></small>
                </div>
                <?php endforeach; ?>
              </div>
            </div>

            <form method="POST" enctype="multipart/form-data" action="/PHP_Project/backend/handlers/add-flighthandler.php" id="flightForm">
              
              <!-- STEP 1: BASIC INFO -->
              <div class="form-step active">
                <h4 class="mb-4">Basic Information</h4>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Flight Name/Number *</label>
                    <input type="text" name="flight_name" class="form-control" placeholder="e.g., SkyBound 102 or AI-202" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Aircraft Model *</label>
                    <input type="text" name="aircraft_model" class="form-control" placeholder="e.g., Boeing 737, Airbus A320" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Airline *</label>
                    <select name="airline" class="form-select" required>
                      <option value="">Select Airline</option>
                      <option value="American Airlines">American Airlines</option>
                      <option value="Delta Air Lines">Delta Air Lines</option>
                      <option value="Emirates">Emirates</option>
                      <option value="Air France">Air France</option>
                      <option value="Japan Airlines">Japan Airlines</option>
                      <option value="Qatar Airways">Qatar Airways</option>
                      <option value="Air Canada">Air Canada</option>
                      <option value="United Airlines">United Airlines</option>
                      <option value="Air India">Air India</option>
                      <option value="Indigo">Indigo</option>
                      <option value="British Airways">British Airways</option>
                      <option value="Lufthansa">Lufthansa</option>
                      <option value="Singapore Airlines">Singapore Airlines</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Flight Type *</label>
                    <div class="radio-group">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flight_type" id="flight_type_oneway" value="oneway" checked>
                        <label class="form-check-label" for="flight_type_oneway">One Way</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flight_type" id="flight_type_roundtrip" value="roundtrip">
                        <label class="form-check-label" for="flight_type_roundtrip">Round Trip</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flight_type" id="flight_type_multi" value="multi">
                        <label class="form-check-label" for="flight_type_multi">Multi City</label>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control" placeholder="Describe the flight experience, special features, etc."></textarea>
                    <small class="text-muted">This will appear in flight listings</small>
                  </div>
                </div>
              </div>

              <!-- STEP 2: ROUTE & SCHEDULE -->
              <div class="form-step">
                <h4 class="mb-4">Route & Schedule</h4>
                
                <div class="flight-route-section">
                  <h6 class="mb-3">Flight Route</h6>
                  <div class="route-display mb-4">
                    <div class="route-point">
                      <label class="form-label">Departure Airport *</label>
                      <input type="text" name="departure_airport" class="form-control" placeholder="e.g., JFK" required>
                      <small class="text-muted">Airport Code</small>
                    </div>
                    <div class="route-arrow">
                      <i class="bi bi-arrow-right"></i>
                    </div>
                    <div class="route-point">
                      <label class="form-label">Arrival Airport *</label>
                      <input type="text" name="arrival_airport" class="form-control" placeholder="e.g., LAX" required>
                      <small class="text-muted">Airport Code</small>
                    </div>
                  </div>
                  
                  <div class="row">
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Departure City *</label>
                      <input type="text" name="departure_city" class="form-control" placeholder="e.g., New York" required>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Arrival City *</label>
                      <input type="text" name="arrival_city" class="form-control" placeholder="e.g., Los Angeles" required>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Flight Duration (Hours) *</label>
                      <input type="number" name="duration_hours" class="form-control" min="0" step="0.5" placeholder="e.g., 5.5" required>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Departure Date *</label>
                    <input type="date" name="departure_date" class="form-control" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Return Date</label>
                    <input type="date" name="return_date" class="form-control">
                    <small class="text-muted">For round trip flights only</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Departure Time *</label>
                    <input type="time" name="departure_time" class="form-control" value="08:00" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Arrival Time *</label>
                    <input type="time" name="arrival_time" class="form-control" value="13:00" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Number of Stops</label>
                    <select name="stops" class="form-select" id="stopsSelect">
                      <option value="0">Non-stop</option>
                      <option value="1">1 Stop</option>
                      <option value="2">2 Stops</option>
                      <option value="3">3+ Stops</option>
                    </select>
                  </div>
                </div>

                <!-- Stop Details (Dynamic) -->
                <div id="stopDetails" style="display: none;">
                  <h6 class="mb-3">Stop Details</h6>
                  <div id="stopContainer">
                    <!-- Stop sections will be added here dynamically -->
                  </div>
                  <button type="button" class="btn btn-outline-primary btn-sm" id="addStopBtn">
                    <i class="bi bi-plus-circle me-2"></i>Add Stop Details
                  </button>
                </div>
              </div>

              <!-- STEP 3: SEATING & PRICING -->
              <div class="form-step">
                <h4 class="mb-4">Seating & Pricing</h4>
                
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Total Seats *</label>
                    <input type="number" name="total_seats" class="form-control" min="1" max="1000" value="180" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Available Seats *</label>
                    <input type="number" name="available_seats" class="form-control" min="0" value="20" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Baggage Allowance (kg) *</label>
                    <input type="number" name="baggage_allowance" class="form-control" min="0" value="23" required>
                  </div>
                </div>

                <h6 class="mt-4 mb-3">Cabin Class Configuration</h6>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <div class="card">
                      <div class="card-body">
                        <h6 class="mb-3">Economy Class</h6>
                        <div class="row">
                          <div class="col-6 mb-2">
                            <label class="form-label">Price ($) *</label>
                            <input type="number" name="price_economy" class="form-control" min="0" step="0.01" placeholder="299.99" required>
                          </div>
                          <div class="col-6 mb-2">
                            <label class="form-label">Seats Available</label>
                            <input type="number" name="seats_economy" class="form-control" min="0" value="150">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="card">
                      <div class="card-body">
                        <h6 class="mb-3">Business Class</h6>
                        <div class="row">
                          <div class="col-6 mb-2">
                            <label class="form-label">Price ($) *</label>
                            <input type="number" name="price_business" class="form-control" min="0" step="0.01" placeholder="799.99" required>
                          </div>
                          <div class="col-6 mb-2">
                            <label class="form-label">Seats Available</label>
                            <input type="number" name="seats_business" class="form-control" min="0" value="20">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="card">
                      <div class="card-body">
                        <h6 class="mb-3">First Class</h6>
                        <div class="row">
                          <div class="col-6 mb-2">
                            <label class="form-label">Price ($)</label>
                            <input type="number" name="price_first" class="form-control" min="0" step="0.01" placeholder="1299.99">
                          </div>
                          <div class="col-6 mb-2">
                            <label class="form-label">Seats Available</label>
                            <input type="number" name="seats_first" class="form-control" min="0" value="10">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="card">
                      <div class="card-body">
                        <h6 class="mb-3">Premium Economy</h6>
                        <div class="row">
                          <div class="col-6 mb-2">
                            <label class="form-label">Price ($)</label>
                            <input type="number" name="price_premium" class="form-control" min="0" step="0.01" placeholder="499.99">
                          </div>
                          <div class="col-6 mb-2">
                            <label class="form-label">Seats Available</label>
                            <input type="number" name="seats_premium" class="form-control" min="0" value="30">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Taxes & Fees (%)</label>
                    <input type="number" name="tax_percentage" class="form-control" min="0" max="50" step="0.1" value="7.5">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Discount Code (Optional)</label>
                    <input type="text" name="discount_code" class="form-control" placeholder="e.g., SUMMER2024">
                  </div>
                </div>
              </div>

              <!-- STEP 4: AMENITIES -->
              <div class="form-step">
                <h4 class="mb-4">Amenities & Services</h4>
                <p class="text-muted mb-3">Select all amenities available on this flight</p>
                
                <div class="mb-4">
                  <h6>In-Flight Amenities</h6>
                  <div class="checkbox-group">
                    <?php
                    $amenities = [
                      'Free WiFi', 'Charging Ports', 'Entertainment System', 
                      'Blankets & Pillows', 'Adjustable Headrests', 'Complimentary Meals',
                      'Privacy Dividers', 'Power Outlets', 'USB Ports', 'Reading Lights',
                      'Personal TV Screen', 'Noise-Cancelling Headphones', 'WiFi Onboard',
                      'Live TV', 'Seatback Entertainment', 'In-seat Power'
                    ];
                    foreach($amenities as $amenity):
                      $id = 'amenity_' . strtolower(str_replace([' ', '&'], '_', $amenity));
                    ?>
                    <div class="form-check">
                      <input type="checkbox" name="amenities[]" value="<?= $amenity ?>" id="<?= $id ?>" class="form-check-input">
                      <label class="form-check-label" for="<?= $id ?>"><?= $amenity ?></label>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
                
                <div class="mb-4">
                  <h6>Food & Beverage</h6>
                  <div class="checkbox-group">
                    <?php
                    $food_options = [
                      'Breakfast Included', 'Lunch Included', 'Dinner Included',
                      'Snacks Available', 'Complimentary Drinks', 'Alcoholic Beverages',
                      'Vegetarian Meals', 'Vegan Options', 'Special Dietary Meals',
                      'Hot Meals', 'Cold Meals', 'Dessert Service'
                    ];
                    foreach($food_options as $option):
                      $id = 'food_' . strtolower(str_replace(' ', '_', $option));
                    ?>
                    <div class="form-check">
                      <input type="checkbox" name="food_options[]" value="<?= $option ?>" id="<?= $id ?>" class="form-check-input">
                      <label class="form-check-label" for="<?= $id ?>"><?= $option ?></label>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
                
                <div class="mb-4">
                  <h6>Flight Images</h6>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Featured Image *</label>
                      <input type="file" name="featured_image" class="form-control" accept="image/*" required>
                      <small class="text-muted">Main image for flight listing. Max: 5MB</small>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Gallery Images</label>
                      <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
                      <small class="text-muted">Additional images for flight gallery</small>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STEP 5: FINISH -->
              <div class="form-step">
                <h4 class="mb-4">Finalize Flight</h4>
                <div class="row">
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Flight Status *</label>
                    <select name="status" class="form-select" required>
                      <option value="active" selected>Active</option>
                      <option value="scheduled">Scheduled</option>
                      <option value="delayed">Delayed</option>
                      <option value="cancelled">Cancelled</option>
                      <option value="completed">Completed</option>
                    </select>
                    <small class="text-muted">Active flights will be visible to users</small>
                  </div>
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Featured Flight</label>
                    <div class="form-check">
                      <input type="checkbox" name="is_featured" value="1" id="is_featured" class="form-check-input">
                      <label class="form-check-label" for="is_featured">Show as featured flight</label>
                    </div>
                  </div>
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Cheapest Badge</label>
                    <div class="form-check">
                      <input type="checkbox" name="is_cheapest" value="1" id="is_cheapest" class="form-check-input">
                      <label class="form-check-label" for="is_cheapest">Show "Cheapest" badge</label>
                    </div>
                  </div>
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Flight Rating</label>
                    <select name="rating" class="form-select">
                      <option value="5">⭐⭐⭐⭐⭐ (5.0)</option>
                      <option value="4.5">⭐⭐⭐⭐½ (4.5)</option>
                      <option value="4">⭐⭐⭐⭐ (4.0)</option>
                      <option value="3.5">⭐⭐⭐½ (3.5)</option>
                      <option value="3" selected>⭐⭐⭐ (3.0)</option>
                    </select>
                  </div>
                  <div class="col-12 mb-4">
                    <label class="form-label">Additional Notes</label>
                    <textarea name="additional_notes" rows="3" class="form-control" placeholder="Any additional information or notes..."></textarea>
                  </div>
                </div>
                
                <div class="border-top pt-4 mt-4">
                  <h5>Ready to publish?</h5>
                  <p class="text-muted">Review all information before submitting. You can edit this flight later.</p>
                  <button type="submit" class="btn btn-success btn-lg px-4">
                    <i class="bi bi-check-circle me-2"></i>Add Flight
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
const form = document.getElementById('flightForm');
let stopCount = 0;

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

  // Date validation for step 2
  if (step === 1) {
    const departureDate = document.querySelector('input[name="departure_date"]');
    const returnDate = document.querySelector('input[name="return_date"]');
    const flightType = document.querySelector('input[name="flight_type"]:checked');
    
    if (departureDate && departureDate.value) {
      const today = new Date().toISOString().split('T')[0];
      if (departureDate.value < today) {
        alert('Departure date cannot be in the past');
        departureDate.classList.add('is-invalid');
        isValid = false;
      }
    }
    
    if (returnDate && returnDate.value && flightType && flightType.value === 'roundtrip') {
      if (returnDate.value <= departureDate.value) {
        alert('Return date must be after departure date');
        returnDate.classList.add('is-invalid');
        isValid = false;
      }
    }
    
    // Time validation
    const departureTime = document.querySelector('input[name="departure_time"]');
    const arrivalTime = document.querySelector('input[name="arrival_time"]');
    
    if (departureTime && arrivalTime && departureTime.value && arrivalTime.value) {
      if (arrivalTime.value <= departureTime.value) {
        // If it's the same day, arrival must be after departure
        const depTime = new Date('2000-01-01T' + departureTime.value);
        const arrTime = new Date('2000-01-01T' + arrivalTime.value);
        if (arrTime <= depTime) {
          alert('Arrival time must be after departure time');
          arrivalTime.classList.add('is-invalid');
          isValid = false;
        }
      }
    }
  }

  // Price validation for step 3
  if (step === 2) {
    const economyPrice = document.querySelector('input[name="price_economy"]');
    const businessPrice = document.querySelector('input[name="price_business"]');
    
    if (economyPrice && parseFloat(economyPrice.value) <= 0) {
      alert('Economy price must be greater than 0');
      economyPrice.classList.add('is-invalid');
      isValid = false;
    }
    
    if (businessPrice && parseFloat(businessPrice.value) <= 0) {
      alert('Business price must be greater than 0');
      businessPrice.classList.add('is-invalid');
      isValid = false;
    }
    
    // Seat validation
    const totalSeats = document.querySelector('input[name="total_seats"]');
    const availableSeats = document.querySelector('input[name="available_seats"]');
    
    if (totalSeats && availableSeats) {
      if (parseInt(availableSeats.value) > parseInt(totalSeats.value)) {
        alert('Available seats cannot exceed total seats');
        availableSeats.classList.add('is-invalid');
        isValid = false;
      }
    }
  }

  return isValid;
}

// Handle stop selection
document.getElementById('stopsSelect').addEventListener('change', function() {
  const stopDetails = document.getElementById('stopDetails');
  const stopContainer = document.getElementById('stopContainer');
  
  if (this.value > 0) {
    stopDetails.style.display = 'block';
    stopContainer.innerHTML = '';
    stopCount = 0;
    
    // Add initial stop sections based on selected number
    for (let i = 0; i < this.value; i++) {
      addStopSection();
    }
  } else {
    stopDetails.style.display = 'none';
    stopContainer.innerHTML = '';
    stopCount = 0;
  }
});

// Add stop section
document.getElementById('addStopBtn')?.addEventListener('click', addStopSection);

function addStopSection() {
  stopCount++;
  const stopContainer = document.getElementById('stopContainer');
  const stopSection = document.createElement('div');
  stopSection.className = 'stop-section mb-3';
  stopSection.innerHTML = `
    <h6>Stop ${stopCount}</h6>
    <div class="row">
      <div class="col-md-3 mb-2">
        <label class="form-label">Airport Code</label>
        <input type="text" name="stop_airports[]" class="form-control" placeholder="e.g., DFW">
      </div>
      <div class="col-md-3 mb-2">
        <label class="form-label">City</label>
        <input type="text" name="stop_cities[]" class="form-control" placeholder="e.g., Dallas">
      </div>
      <div class="col-md-3 mb-2">
        <label class="form-label">Stop Duration (hours)</label>
        <input type="number" name="stop_durations[]" class="form-control" min="0.5" step="0.5" placeholder="2.0">
      </div>
      <div class="col-md-3 mb-2 d-flex align-items-end">
        <button type="button" class="btn btn-outline-danger btn-sm remove-stop">
          <i class="bi bi-trash me-1"></i>Remove
        </button>
      </div>
    </div>
  `;
  
  stopContainer.appendChild(stopSection);
  
  // Add remove functionality
  stopSection.querySelector('.remove-stop').addEventListener('click', function() {
    stopContainer.removeChild(stopSection);
    // Update stop numbers
    const allStops = stopContainer.querySelectorAll('.stop-section');
    allStops.forEach((stop, index) => {
      stop.querySelector('h6').textContent = `Stop ${index + 1}`;
    });
    stopCount = allStops.length;
  });
}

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

// Auto-fill arrival date for round trips
document.querySelector('input[name="departure_date"]')?.addEventListener('change', function() {
  const flightType = document.querySelector('input[name="flight_type"]:checked');
  const returnDate = document.querySelector('input[name="return_date"]');
  
  if (flightType && flightType.value === 'roundtrip' && returnDate && !returnDate.value) {
    // Set return date to 3 days after departure
    const depDate = new Date(this.value);
    depDate.setDate(depDate.getDate() + 3);
    const returnDateStr = depDate.toISOString().split('T')[0];
    returnDate.value = returnDateStr;
  }
});

// Auto-calculate duration based on times
function calculateDuration() {
  const departureTime = document.querySelector('input[name="departure_time"]');
  const arrivalTime = document.querySelector('input[name="arrival_time"]');
  const durationInput = document.querySelector('input[name="duration_hours"]');
  
  if (departureTime && arrivalTime && durationInput && departureTime.value && arrivalTime.value) {
    const depTime = new Date('2000-01-01T' + departureTime.value);
    const arrTime = new Date('2000-01-01T' + arrivalTime.value);
    
    let diff = (arrTime - depTime) / (1000 * 60 * 60); // Difference in hours
    
    // Handle overnight flights
    if (diff < 0) {
      diff += 24; // Add 24 hours for next day arrival
    }
    
    if (diff > 0) {
      durationInput.value = diff.toFixed(1);
    }
  }
}

// Add event listeners for time inputs
document.querySelector('input[name="departure_time"]')?.addEventListener('change', calculateDuration);
document.querySelector('input[name="arrival_time"]')?.addEventListener('change', calculateDuration);
</script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
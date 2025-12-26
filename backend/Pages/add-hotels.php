<?php include_once __DIR__ . '/../components/adminheader.php'; ?>
<?php
// Check for success/error parameters in URL
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Hotel added successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if (isset($_GET['error']) && $_GET['error'] == 1) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>There was an error adding the hotel.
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

/* ================= CHECKBOXES ================= */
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

.form-check-input:checked {
    background-color: #4361ee;
    border-color: #4361ee;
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

/* ================= ROOM SECTION ================= */
.room-section {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    border-left: 4px solid #4361ee;
}

.room-section h6 {
    color: #2c3e50;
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
</style>

<div class="main-panel">
  <div class="content-wrapper">

    <div class="row">
      <div class="col-12 p-0">
        <div class="card">
          <div class="card-body">

            <!-- PAGE TITLE -->
            <h3 class="mb-4">Add New Hotel</h3>
            <p class="text-muted mb-4">Fill in all required information step by step</p>

            <!-- PROGRESS BAR -->
            <div class="mb-5">
              <div class="progress" style="height:6px;">
                <div class="progress-bar bg-primary" id="progressBar" style="width:16.66%"></div>
              </div>

              <div class="d-flex justify-content-between mt-4 text-center">
                <?php 
                $steps = ['Basic Info','Location','Facilities','Rooms','Images','Finish']; 
                foreach($steps as $i=>$s): 
                ?>
                <div class="step <?= $i==0?'active':'' ?>">
                  <div class="step-circle mb-1"><?= $i+1 ?></div>
                  <small class="step-label"><?= $s ?></small>
                </div>
                <?php endforeach; ?>
              </div>
            </div>

            <form method="POST" enctype="multipart/form-data" action="/PHP_Project/backend/handlers/add-hotelhandler.php" id="hotelForm">
              
              <!-- STEP 1: BASIC INFO -->
              <div class="form-step active">
                <h4 class="mb-4">Basic Information</h4>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Hotel Name *</label>
                    <input type="text" name="hotel_name" class="form-control" placeholder="Enter hotel name" required>
                  </div>
                  <div class="col-md-3 mb-3">
                    <label class="form-label">Star Rating *</label>
                    <select name="star_rating" class="form-select" required>
                      <option value="">Select rating</option>
                      <option value="1">⭐ (1 Star)</option>
                      <option value="2">⭐⭐ (2 Stars)</option>
                      <option value="3">⭐⭐⭐ (3 Stars)</option>
                      <option value="4">⭐⭐⭐⭐ (4 Stars)</option>
                      <option value="5">⭐⭐⭐⭐⭐ (5 Stars)</option>
                    </select>
                  </div>
                  <div class="col-md-3 mb-3">
                    <label class="form-label">Hotel Type *</label>
                    <select name="hotel_type" class="form-select" required>
                      <option value="">Select type</option>
                      <option value="hotel">Hotel</option>
                      <option value="villa">Villa</option>
                      <option value="apartment">Apartment</option>
                      <option value="resort">Resort</option>
                      <option value="guest_house">Guest House</option>
                      <option value="hostel">Hostel</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Contact Email *</label>
                    <input type="email" name="email" class="form-control" placeholder="hotel@example.com" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 123-4567" required>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Describe the hotel, its features, and unique selling points..."></textarea>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Short Description *</label>
                    <textarea name="short_description" rows="2" class="form-control" placeholder="Brief description for listings (max 150 characters)" maxlength="150"></textarea>
                    <small class="text-muted">This will appear in search results and listings</small>
                  </div>
                </div>
              </div>

              <!-- STEP 2: LOCATION -->
              <div class="form-step">
                <h4 class="mb-4">Location Information</h4>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Address *</label>
                    <input type="text" name="address" class="form-control" placeholder="Street address" required>
                  </div>
                  <div class="col-md-3 mb-3">
                    <label class="form-label">City *</label>
                    <input type="text" name="city" class="form-control" placeholder="City" required>
                  </div>
                  <div class="col-md-3 mb-3">
                    <label class="form-label">State/Province</label>
                    <input type="text" name="state" class="form-control" placeholder="State">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Country *</label>
                    <select name="country" class="form-select" required>
                      <option value="">Select country</option>
                      <option value="USA">United States</option>
                      <option value="UK">United Kingdom</option>
                      <option value="Canada">Canada</option>
                      <option value="Australia">Australia</option>
                      <option value="Japan">Japan</option>
                      <option value="India">India</option>
                      <option value="Germany">Germany</option>
                      <option value="France">France</option>
                      <option value="Italy">Italy</option>
                      <option value="Spain">Spain</option>
                    </select>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">ZIP/Postal Code</label>
                    <input type="text" name="postal_code" class="form-control" placeholder="12345">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Website</label>
                    <input type="url" name="website" class="form-control" placeholder="https://example.com">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Latitude (for maps)</label>
                    <input type="text" name="latitude" class="form-control" placeholder="40.7128">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Longitude (for maps)</label>
                    <input type="text" name="longitude" class="form-control" placeholder="-74.0060">
                  </div>
                </div>
              </div>

              <!-- STEP 3: FACILITIES & AMENITIES -->
              <div class="form-step">
                <h4 class="mb-4">Facilities & Amenities</h4>
                <p class="text-muted mb-3">Select all amenities available at your hotel</p>
                
                <div class="mb-4">
                  <h6>Basic Amenities</h6>
                  <div class="checkbox-group">
                    <?php
                    $basic_amenities = [
                      'Free WiFi', 'Swimming Pool', 'Free Parking', 'Air Conditioning',
                      'Restaurant', 'Room Service', '24-Hour Front Desk', 'Elevator',
                      'Laundry Service', 'Business Center', 'Spa', 'Fitness Center',
                      'Bar/Lounge', 'Conference Rooms', 'Airport Shuttle', 'Pet Friendly'
                    ];
                    foreach($basic_amenities as $amenity):
                      $id = strtolower(str_replace(' ', '_', $amenity));
                    ?>
                    <div class="form-check">
                      <input type="checkbox" name="amenities[]" value="<?= $amenity ?>" id="amenity_<?= $id ?>" class="form-check-input">
                      <label class="form-check-label" for="amenity_<?= $id ?>"><?= $amenity ?></label>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
                
                <div class="mb-4">
                  <h6>Room Amenities</h6>
                  <div class="checkbox-group">
                    <?php
                    $room_amenities = [
                      'TV', 'Mini Bar', 'Safe', 'Coffee Maker', 'Hair Dryer',
                      'Iron', 'Balcony', 'Kitchenette', 'Bathtub', 'Desk',
                      'Sofa', 'Sea View', 'Mountain View', 'City View'
                    ];
                    foreach($room_amenities as $amenity):
                      $id = 'room_' . strtolower(str_replace(' ', '_', $amenity));
                    ?>
                    <div class="form-check">
                      <input type="checkbox" name="room_amenities[]" value="<?= $amenity ?>" id="<?= $id ?>" class="form-check-input">
                      <label class="form-check-label" for="<?= $id ?>"><?= $amenity ?></label>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
                
                <div class="mb-4">
                  <h6>Hotel Policies</h6>
                  <div class="row">
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Check-in Time *</label>
                      <input type="time" name="checkin_time" class="form-control" value="14:00" required>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Check-out Time *</label>
                      <input type="time" name="checkout_time" class="form-control" value="12:00" required>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Cancellation Policy</label>
                      <select name="cancellation_policy" class="form-select">
                        <option value="flexible">Flexible</option>
                        <option value="moderate">Moderate</option>
                        <option value="strict">Strict</option>
                        <option value="non_refundable">Non-refundable</option>
                      </select>
                    </div>
                    <div class="col-12 mb-3">
                      <label class="form-label">Additional Policies</label>
                      <textarea name="additional_policies" rows="3" class="form-control" placeholder="Any additional rules or policies..."></textarea>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STEP 4: ROOMS -->
              <div class="form-step">
                <h4 class="mb-4">Room Configuration</h4>
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Total Rooms Available *</label>
                    <input type="number" name="total_rooms" class="form-control" min="1" value="10" required>
                  </div>
                </div>
                
                <div id="roomSections">
                  <div class="room-section">
                    <h6>Room Type 1</h6>
                    <div class="row">
                      <div class="col-md-4 mb-3">
                        <label class="form-label">Room Type Name *</label>
                        <input type="text" name="room_types[]" class="form-control" placeholder="e.g., Deluxe Suite" required>
                      </div>
                      <div class="col-md-4 mb-3">
                        <label class="form-label">Max Guests *</label>
                        <input type="number" name="room_capacity[]" class="form-control" min="1" max="10" value="2" required>
                      </div>
                      <div class="col-md-4 mb-3">
                        <label class="form-label">Price per Night ($) *</label>
                        <input type="number" name="room_price[]" class="form-control" min="0" step="0.01" placeholder="199.99" required>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Bed Type</label>
                        <select name="room_bed_type[]" class="form-select">
                          <option value="king">King Bed</option>
                          <option value="queen">Queen Bed</option>
                          <option value="double">Double Bed</option>
                          <option value="twin">Twin Beds</option>
                          <option value="single">Single Bed</option>
                        </select>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Room Size (sq ft)</label>
                        <input type="number" name="room_size[]" class="form-control" placeholder="e.g., 350">
                      </div>
                      <div class="col-12 mb-3">
                        <label class="form-label">Room Description</label>
                        <textarea name="room_description[]" rows="2" class="form-control" placeholder="Describe this room type..."></textarea>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Available Quantity *</label>
                        <input type="number" name="room_quantity[]" class="form-control" min="1" value="5" required>
                      </div>
                    </div>
                  </div>
                </div>
                
                <button type="button" class="btn btn-outline-primary mb-4" id="addRoomBtn">
                  <i class="bi bi-plus-circle me-2"></i>Add Another Room Type
                </button>
              </div>

              <!-- STEP 5: IMAGES -->
              <div class="form-step">
                <h4 class="mb-4">Hotel Images</h4>
                <div class="row">
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Featured Image *</label>
                    <input type="file" name="featured_image" class="form-control" accept="image/*" required>
                    <small class="text-muted">Main image for hotel listing. Recommended: 1200x800px, Max: 5MB</small>
                  </div>
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Gallery Images</label>
                    <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
                    <small class="text-muted">Additional images for hotel gallery. Select multiple with Ctrl/Cmd</small>
                  </div>
                  <div class="col-12">
                    <div class="border rounded p-3 bg-light">
                      <h6><i class="bi bi-info-circle me-2"></i>Image Guidelines</h6>
                      <ul class="mb-0">
                        <li>Use high-quality, well-lit photos</li>
                        <li>Include exterior, lobby, rooms, and amenities</li>
                        <li>Featured image should be your best shot</li>
                        <li>Supported formats: JPG, PNG, WebP</li>
                        <li>Maximum file size: 5MB per image</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STEP 6: FINISH -->
              <div class="form-step">
                <h4 class="mb-4">Finalize Hotel</h4>
                <div class="row">
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Base Price per Night ($) *</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input type="number" name="base_price" class="form-control" min="0" step="0.01" placeholder="149.99" required>
                    </div>
                    <small class="text-muted">Starting price for the cheapest room</small>
                  </div>
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Hotel Status *</label>
                    <select name="status" class="form-select" required>
                      <option value="active" selected>Active</option>
                      <option value="draft">Draft</option>
                      <option value="maintenance">Under Maintenance</option>
                      <option value="closed">Temporarily Closed</option>
                    </select>
                    <small class="text-muted">Active hotels will be visible to users</small>
                  </div>
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Featured Hotel</label>
                    <div class="form-check">
                      <input type="checkbox" name="is_featured" value="1" id="is_featured" class="form-check-input">
                      <label class="form-check-label" for="is_featured">Show as featured property</label>
                    </div>
                  </div>
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Trending Badge</label>
                    <div class="form-check">
                      <input type="checkbox" name="is_trending" value="1" id="is_trending" class="form-check-input">
                      <label class="form-check-label" for="is_trending">Show trending badge</label>
                    </div>
                  </div>
                </div>
                
                <div class="border-top pt-4 mt-4">
                  <h5>Ready to publish?</h5>
                  <p class="text-muted">Review all information before submitting. You can edit this hotel later.</p>
                  <button type="submit" class="btn btn-success btn-lg px-4">
                    <i class="bi bi-check-circle me-2"></i>Add Hotel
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
const form = document.getElementById('hotelForm');
let roomCount = 1;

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

  // Email validation
  if (step === 0) {
    const emailInput = currentStep.querySelector('input[type="email"]');
    if (emailInput && !isValidEmail(emailInput.value)) {
      emailInput.classList.add('is-invalid');
      alert('Please enter a valid email address');
      isValid = false;
    }
  }

  // Phone validation (basic)
  if (step === 0) {
    const phoneInput = currentStep.querySelector('input[type="tel"]');
    if (phoneInput && phoneInput.value.trim().length < 5) {
      phoneInput.classList.add('is-invalid');
      alert('Please enter a valid phone number');
      isValid = false;
    }
  }

  return isValid;
}

function isValidEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

// Add new room section
document.getElementById('addRoomBtn').addEventListener('click', function() {
  roomCount++;
  const roomSections = document.getElementById('roomSections');
  const newRoomSection = document.createElement('div');
  newRoomSection.className = 'room-section';
  newRoomSection.innerHTML = `
    <h6>Room Type ${roomCount}</h6>
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">Room Type Name *</label>
        <input type="text" name="room_types[]" class="form-control" placeholder="e.g., Executive Suite" required>
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Max Guests *</label>
        <input type="number" name="room_capacity[]" class="form-control" min="1" max="10" value="2" required>
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Price per Night ($) *</label>
        <input type="number" name="room_price[]" class="form-control" min="0" step="0.01" placeholder="299.99" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Bed Type</label>
        <select name="room_bed_type[]" class="form-select">
          <option value="king">King Bed</option>
          <option value="queen">Queen Bed</option>
          <option value="double">Double Bed</option>
          <option value="twin">Twin Beds</option>
          <option value="single">Single Bed</option>
        </select>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Room Size (sq ft)</label>
        <input type="number" name="room_size[]" class="form-control" placeholder="e.g., 500">
      </div>
      <div class="col-12 mb-3">
        <label class="form-label">Room Description</label>
        <textarea name="room_description[]" rows="2" class="form-control" placeholder="Describe this room type..."></textarea>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Available Quantity *</label>
        <input type="number" name="room_quantity[]" class="form-control" min="1" value="3" required>
      </div>
      <div class="col-md-6 mb-3 d-flex align-items-end">
        <button type="button" class="btn btn-outline-danger remove-room">
          <i class="bi bi-trash me-2"></i>Remove Room
        </button>
      </div>
    </div>
  `;
  
  roomSections.appendChild(newRoomSection);
  
  // Add remove functionality
  newRoomSection.querySelector('.remove-room').addEventListener('click', function() {
    if (roomCount > 1) {
      roomSections.removeChild(newRoomSection);
      roomCount--;
    } else {
      alert('You must have at least one room type');
    }
  });
  
  // Scroll to new room
  newRoomSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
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
  
  // Email validation in real-time
  if (e.target.type === 'email') {
    if (isValidEmail(e.target.value)) {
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
</script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
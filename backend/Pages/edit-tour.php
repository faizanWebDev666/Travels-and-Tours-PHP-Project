<?php include_once __DIR__ . '/../components/adminheader.php'; ?>
<?php
// Check for success parameter in URL
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>Tour added successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if (isset($_GET['error']) && $_GET['error'] == 1) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>There was an error adding the tour.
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
    color: wheat;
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
</style>

<div class="main-panel">
  <div class="content-wrapper">

    <div class="row">
      <div class="col-12 p-0">
        <div class="card">
          <div class="card-body">

            <!-- PAGE TITLE -->
            <h3 class="mb-4">Add New Tour</h3>
            <p class="text-muted mb-4">Fill in all required information step by step</p>

            <!-- PROGRESS BAR -->
            <div class="mb-5">
              <div class="progress" style="height:6px;">
                <div class="progress-bar bg-primary" id="progressBar" style="width:20%"></div>
              </div>

              <div class="d-flex justify-content-between mt-4 text-center">
                <?php $steps = ['Basic Info','Pricing','Images','Features','Finish']; foreach($steps as $i=>$s): ?>
                <div class="step <?= $i==0?'active':'' ?>">
                  <div class="step-circle mb-1"><?= $i+1 ?></div>
                  <small class="step-label"><?= $s ?></small>
                </div>
                <?php endforeach; ?>
              </div>
            </div>

            <form method="POST" enctype="multipart/form-data" action="/PHP_Project/backend/handlers/add-tourhandler.php" id="tourForm">
              
              <!-- STEP 1: BASIC INFO -->
              <div class="form-step active">
                <h4 class="mb-4">Basic Information</h4>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Tour Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter tour title" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Location *</label>
                    <input type="text" name="location" class="form-control" placeholder="Enter destination" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Tour Type *</label>
                    <select name="type" class="form-select" required>
                      <option value="">Select type</option>
                      <option>Adventure</option>
                      <option>Family</option>
                      <option>Honeymoon</option>
                      <option>Cultural</option>
                      <option>Beach</option>
                      <option>Mountain</option>
                    </select>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Duration *</label>
                    <input type="text" name="duration" class="form-control" placeholder="e.g., 5 Days 4 Nights" value="5 Days 4 Nights">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Max Guests *</label>
                    <input type="number" name="guests" class="form-control" placeholder="e.g., 10" min="1" max="100" required>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Describe the tour experience..."></textarea>
                    <small class="text-muted">Provide detailed information about the tour</small>
                  </div>
                </div>
              </div>

              <!-- STEP 2: PRICING -->
              <div class="form-step">
                <h4 class="mb-4">Pricing Information</h4>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Original Price ($) *</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input type="number" name="price" class="form-control" placeholder="0.00" min="0" step="0.01" required>
                    </div>
                    <small class="text-muted">Base price per person</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Discount Price ($)</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input type="number" name="discount" class="form-control" placeholder="0.00" min="0" step="0.01">
                    </div>
                    <small class="text-muted">Optional discounted price</small>
                  </div>
                </div>
              </div>

              <!-- STEP 3: IMAGES -->
              <div class="form-step">
                <h4 class="mb-4">Tour Images</h4>
                <div class="row">
                  <div class="col-12 mb-3">
                    <label class="form-label">Main Tour Image *</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                    <small class="text-muted">Recommended size: 1200x800px, Max size: 5MB</small>
                  </div>
                  <div class="col-12">
                    <div class="border rounded p-3 bg-light">
                      <small class="text-muted d-block mb-2"><i class="bi bi-info-circle me-1"></i>Upload a high-quality image that represents your tour</small>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STEP 4: FEATURES -->
              <div class="form-step">
                <h4 class="mb-4">Included Features</h4>
                <p class="text-muted mb-3">Select all features included in this tour</p>
                <div class="row">
                  <?php 
                  $features = [
                    'Hotel' => 'bi-building',
                    'Guide' => 'bi-person-badge',
                    'Transport' => 'bi-truck',
                    'Meals' => 'bi-egg-fried',
                    'Insurance' => 'bi-shield-check',
                    'Drinks' => 'bi-cup-straw',
                    'WiFi' => 'bi-wifi',
                    'Activities' => 'bi-joystick'
                  ]; 
                  foreach($features as $f => $icon): ?>
                  <div class="col-md-4 mb-3">
                    <div class="form-check p-2 border rounded hover-shadow">
                      <input type="checkbox" name="features[]" value="<?= $f ?>" id="feature-<?= strtolower($f) ?>" class="form-check-input">
                      <label class="form-check-label d-flex align-items-center" for="feature-<?= strtolower($f) ?>">
                        <i class="bi <?= $icon ?> me-2"></i>
                        <?= $f ?>
                      </label>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <!-- STEP 5: FINISH -->
              <div class="form-step">
                <h4 class="mb-4">Finalize Tour</h4>
                <div class="row">
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Tour Status</label>
                    <select name="status" class="form-select">
                      <option value="active">Active</option>
                      <option value="draft">Draft</option>
                      <option value="private">Private</option>
                    </select>
                    <small class="text-muted">Active tours will be visible to users</small>
                  </div>
                </div>
                
                <div class="border-top pt-4 mt-4">
                  <h5>Ready to publish?</h5>
                  <p class="text-muted">Review all information before submitting. You can edit this tour later.</p>
                  <button type="submit" class="btn btn-success btn-lg px-4">
                    <i class="bi bi-check-circle me-2"></i>Publish Tour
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
const form = document.getElementById('tourForm');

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
    nextBtn.innerHTML = step === steps.length - 2 ? 'Review<i class="bi bi-check ms-2"></i>' : 'Next Step<i class="bi bi-arrow-right ms-2"></i>';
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

  // Special validation for checkboxes in features step
  if (step === 3) { // Features step
    const checkboxes = currentStep.querySelectorAll('input[type="checkbox"]');
    const checked = Array.from(checkboxes).some(cb => cb.checked);
    if (!checked) {
      alert('Please select at least one feature');
      isValid = false;
    }
  }

  return isValid;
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

// Add hover effect to feature checkboxes
document.addEventListener('DOMContentLoaded', function() {
  const featureCheckboxes = document.querySelectorAll('.form-check-input');
  featureCheckboxes.forEach(cb => {
    cb.addEventListener('change', function() {
      const parent = this.closest('.form-check');
      if (this.checked) {
        parent.classList.add('border-primary');
      } else {
        parent.classList.remove('border-primary');
      }
    });
  });
});
</script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
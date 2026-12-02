<!DOCTYPE html>
<html lang="en">

<head>
    <?php require 'public/includes/header.inc.php' ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
    /* Brand Accent Defaults (Overridable via parent [data-accent] or CSS variables) */
    .driver-app-section {
        --brand-primary: #0d6efd;
        --brand-rgb: 13, 110, 253;
    }
    [data-accent="emerald"] .driver-app-section,
    .driver-app-section[data-accent="emerald"] {
        --brand-primary: #10b981;
        --brand-rgb: 16, 185, 129;
    }
    [data-accent="amber"] .driver-app-section,
    .driver-app-section[data-accent="amber"] {
        --brand-primary: #d97706;
        --brand-rgb: 217, 119, 6;
    }
    [data-accent="slate"] .driver-app-section,
    .driver-app-section[data-accent="slate"] {
        --brand-primary: #475569;
        --brand-rgb: 71, 85, 105;
    }

    .driver-app-section .btn-brand {
        background-color: var(--brand-primary);
        border-color: var(--brand-primary);
        color: #fff;
    }
    .driver-app-section .btn-brand:hover,
    .driver-app-section .btn-brand:focus {
        background-color: rgba(var(--brand-rgb), 0.9);
        border-color: var(--brand-primary);
        color: #fff;
    }
    .driver-app-section .text-brand {
        color: var(--brand-primary) !important;
    }
    .driver-app-section .badge-brand {
        background-color: rgba(var(--brand-rgb), 0.12);
        color: var(--brand-primary);
    }

    .driver-app-section .form-card {
        max-width: 720px;
        margin: 0 auto;
        border: 1px solid var(--bs-border-color-translucent);
        border-radius: 1rem;
        background-color: var(--bs-body-bg);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.05);
    }

    /* Stepper Progress Styling */
    .driver-app-section .stepper-wrapper {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-bottom: 2rem;
    }
    .driver-app-section .stepper-wrapper::before {
        content: "";
        position: absolute;
        top: 20px;
        left: 12%;
        right: 12%;
        height: 3px;
        background-color: var(--bs-border-color); 
    }
    .driver-app-section .step-item {
        position: relative; 
        text-align: center;
        width: 25%;
    }
    .driver-app-section .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--bs-body-bg);
        border: 3px solid var(--bs-border-color);
        color: var(--bs-secondary-color);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.45rem;
        transition: all 0.25s ease;
    }
    .driver-app-section .step-item.active .step-circle {
        border-color: var(--brand-primary);
        background-color: var(--brand-primary);
        color: #fff;
        box-shadow: 0 0 0 4px rgba(var(--brand-rgb), 0.18);
    }
    .driver-app-section .step-item.completed .step-circle {
        border-color: #198754;
        background-color: #198754;
        color: #fff;
    }
    .driver-app-section .step-label {
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--bs-secondary-color);
    }
    .driver-app-section .step-item.active .step-label {
        color: var(--brand-primary);
        font-weight: 600;
    }
    .driver-app-section .step-item.completed .step-label {
        color: #198754;
    }

    /* Drag & Drop Upload Box */
    .driver-app-section .upload-zone {
        border: 2px dashed var(--bs-border-color);
        border-radius: 0.75rem;
        padding: 1.25rem;
        text-align: center;
        background-color: var(--bs-tertiary-bg);
        cursor: pointer;
        transition: border-color 0.2s, background-color 0.2s;
    }
    .driver-app-section .upload-zone:hover {
        border-color: var(--brand-primary);
        background-color: rgba(var(--brand-rgb), 0.05);
    }
    .driver-app-section .upload-zone.has-file {
        border-color: #198754;
        background-color: rgba(25, 135, 84, 0.06);
    }
    .driver-app-section .preview-thumb {
        max-height: 100px;
        border-radius: 0.5rem;
        object-fit: cover;
        margin-top: 0.65rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }

    .driver-app-section .form-step {
        display: none;
        animation: driverFormFadeIn 0.25s ease-in-out;
    }
    .driver-app-section .form-step.active {
        display: block;
    }
    @keyframes driverFormFadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    ::placeholder {
        color:lightgrey;
        font-size:11px;
        font-style:italic;
    }
</style>

</head>

<body class="tt-smooth-scroll">
      <!-- Preloader Start -->
  <div id="preloader">
    <svg class="truck" viewBox="0 0 48 24" width="48px" height="24px" stroke="#072D26">
      <g fill="none" stroke="currentcolor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
        transform="translate(0,2)">
        <g class="truck__body">
          <g stroke-dasharray="105 105">
            <polyline class="truck__outside1" points="2 17,1 17,1 11,5 9,7 1,39 1,39 6" />
            <polyline class="truck__outside2" points="39 12,39 17,31.5 17" />
            <polyline class="truck__outside3" points="22.5 17,11 17" />
            <polyline class="truck__window1" points="6.5 4,8 4,8 9,5 9" />
            <polygon class="truck__window2" points="10 4,10 9,14 9,14 4" />
          </g>
          <polyline class="truck__line" points="43 8,31 8" stroke-dasharray="10 2 10 2 10 2 10 2 10 2 10 26" />
          <polyline class="truck__line" points="47 10,31 10" stroke-dasharray="14 2 14 2 14 2 14 2 14 18" />
        </g>
        <g stroke-dasharray="15.71 15.71">
          <g class="truck__wheel">
            <circle class="truck__wheel-spin" r="2.5" cx="6.5" cy="17" />
          </g>
          <g class="truck__wheel">
            <circle class="truck__wheel-spin" r="2.5" cx="27" cy="17" />
          </g>
        </g>
      </g>
    </svg>
  </div>
  <!-- Preloader End -->

    <!-- Main Wrapper Start -->
    <div id="scroll-container">

        <!-- HEADER MENU START -->
        <?php require 'public/includes/navbar.inc.php' ?>
        <!-- HEADER MENU END -->

      <!-- <section class="title-banner" style="height:100px !important">  </section> -->


        <!-- .services Section Start -->
        <div class="services-sec py-80">
            <div class="container-fluid"> 


<section class="driver-app-section py-4 ">
    <div class="container px-3">
        <div class="card form-card mt-3">
            <div class="card-header bg-transparent border-bottom-0 pt-4 px-4 px-md-5 text-center" id="formHeader">
                <span class="badge badge-brand rounded-pill px-3 py-2 mb-2">
                    <!-- <i class="bi bi-truck me-1"></i>  -->
                    Driver & Rider Onboarding
                </span>
                <h3 class="fw-bold mb-1">Job Application</h3>
                <p class="text-muted small mb-0">Quick 4-step application. Have your National ID, Driver's License, and CV ready.</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <!-- Stepper Header -->
                <div class="stepper-wrapper">
                    <div class="step-item active" data-step-indicator="1">
                        <div class="step-circle">1</div>
                        <div class="step-label">Basic Info</div>
                    </div>
                    <div class="step-item" data-step-indicator="2">
                        <div class="step-circle">2</div>
                        <div class="step-label">ID & License</div>
                    </div>
                    <div class="step-item" data-step-indicator="3">
                        <div class="step-circle">3</div>
                        <div class="step-label">Fit & CV</div>
                    </div>
                    <div class="step-item" data-step-indicator="4">
                        <div class="step-circle">4</div>
                        <div class="step-label">Review</div>
                    </div>
                </div>

                <form id="driverApplicationForm" novalidate enctype="multipart/form-data">
                    
                    <!-- STEP 1: BASIC DETAILS -->
                    <div class="form-step active" data-step="1">
                        <h5 class="fw-semibold mb-3 border-bottom pb-2">1. Basic Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control-1" name="first_name" placeholder="e.g. David" required>
                                <div class="invalid-feedback">First name is required.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control-1" name="last_name" placeholder="e.g. Kamau" required>
                                <div class="invalid-feedback">Last name is required.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control-1" name="phone" placeholder="e.g. 0712 345 678" required>
                                <div class="invalid-feedback">Phone number is required.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control-1" name="email" placeholder="david@example.com" required>
                                <div class="invalid-feedback">Valid email is required.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Current Residential Area <span class="text-danger">*</span></label>
                                <input type="text" class="form-control-1" name="residence" placeholder="e.g. Kasarani, Nairobi" required>
                                <div class="invalid-feedback">Residential area is required.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Do you own a vehicle or bike? <span class="text-danger">*</span></label>
                                <select class="form-select" name="vehicle_ownership" required>
                                    <option value="" selected disabled>Select option...</option>
                                    <option value="Yes - Motorbike">Yes, I own a Motorbike</option>
                                    <option value="Yes - Van/Car">Yes, I own a Van / Car</option>
                                    <option value="No - Need Company Vehicle">No, I need a company vehicle</option>
                                </select>
                                <div class="invalid-feedback">Please select an option.</div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: ID & DRIVER'S LICENSE CAPTURE -->
                    <div class="form-step" data-step="2">
                        <h5 class="fw-semibold mb-3 border-bottom pb-2">2. Identification & Driver's License</h5>
                        
                        <!-- National ID -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">National ID Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control-1" name="national_id_number" placeholder="Enter your ID number" required>
                                <div class="invalid-feedback">National ID number is required.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">National Insurance Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control-1" name="national_insurance_number" placeholder="Enter your Insurance number" required>
                                <div class="invalid-feedback">NIN is required.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">National ID (Front) <span class="text-danger">*</span></label>
                                <div class="upload-zone" onclick="document.getElementById('idFrontInput').click()">
                                    <i class="bi bi-person-vcard fs-2 text-brand"></i>
                                    <p class="mb-1 fw-medium small">Upload ID Front</p>
                                    <span class="text-muted" style="font-size: 0.75rem;">JPG, PNG or PDF (Max 5MB)</span>
                                    <input type="file" id="idFrontInput" name="id_front" class="d-none file-preview-input" accept="image/*,.pdf" required>
                                    <div class="preview-container"></div>
                                </div>
                                <div class="invalid-feedback d-block file-error"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">National ID (Back) <span class="text-danger">*</span></label>
                                <div class="upload-zone" onclick="document.getElementById('idBackInput').click()">
                                    <i class="bi bi-card-text fs-2 text-brand"></i>
                                    <p class="mb-1 fw-medium small">Upload ID Back</p>
                                    <span class="text-muted" style="font-size: 0.75rem;">JPG, PNG or PDF (Max 5MB)</span>
                                    <input type="file" id="idBackInput" name="id_back" class="d-none file-preview-input" accept="image/*,.pdf" required>
                                    <div class="preview-container"></div>
                                </div>
                                <div class="invalid-feedback d-block file-error"></div>
                            </div>
                        </div>

                        <!-- Driver's License -->
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Driver's License Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control-1" name="license_number" placeholder="Enter your Driving License number" required>
                                <div class="invalid-feedback">Driver's license number is required.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Driver's License (Front) <span class="text-danger">*</span></label>
                                <div class="upload-zone" onclick="document.getElementById('dlFrontInput').click()">
                                    <i class="bi bi-car-front fs-2 text-brand"></i>
                                    <p class="mb-1 fw-medium small">Upload License Front</p>
                                    <span class="text-muted" style="font-size: 0.75rem;">JPG, PNG or PDF (Max 5MB)</span>
                                    <input type="file" id="dlFrontInput" name="dl_front" class="d-none file-preview-input" accept="image/*,.pdf" required>
                                    <div class="preview-container"></div>
                                </div>
                                <div class="invalid-feedback d-block file-error"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Driver's License (Back) <span class="text-danger">*</span></label>
                                <div class="upload-zone" onclick="document.getElementById('dlBackInput').click()">
                                    <i class="bi bi-card-checklist fs-2 text-brand"></i>
                                    <p class="mb-1 fw-medium small">Upload License Back</p>
                                    <span class="text-muted" style="font-size: 0.75rem;">JPG, PNG or PDF (Max 5MB)</span>
                                    <input type="file" id="dlBackInput" name="dl_back" class="d-none file-preview-input" accept="image/*,.pdf" required>
                                    <div class="preview-container"></div>
                                </div>
                                <div class="invalid-feedback d-block file-error"></div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: FIT & CV -->
                    <div class="form-step" data-step="3">
                        <h5 class="fw-semibold mb-3 border-bottom pb-2">3. Why You're a Good Fit & CV</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Years of Driving / Riding Experience <span class="text-danger">*</span></label>
                                <select class="form-select" name="experience_years" required>
                                    <option value="" selected disabled>Select experience...</option>
                                    <option value="Less than 1 year">Less than 1 year</option>
                                    <option value="1 - 2 years">1 - 2 years</option>
                                    <option value="3 - 5 years">3 - 5 years</option>
                                    <option value="5+ years">5+ years</option>
                                </select>
                                <div class="invalid-feedback">Please select your experience level.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Certificate of Good Conduct <span class="text-danger">*</span></label>
                                <select class="form-select" name="good_conduct" required>
                                    <option value="" selected disabled>Select status...</option>
                                    <option value="Valid & Available">Valid & Available</option>
                                    <option value="Applied / Processing">Applied / Processing (Receipt available)</option>
                                    <option value="Not Yet Applied">Not Yet Applied</option>
                                </select>
                                <div class="invalid-feedback">Please select your Good Conduct status.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Why do you want this role, and what makes you a good fit? <span class="text-danger">*</span></label>
                                <textarea class="form-control-1" name="motivation_fit" rows="4" placeholder="Share why you'd like to join our team, your work ethic, reliability, or past delivery/driving achievements..." required></textarea>
                                <div class="invalid-feedback">Please tell us why you are a good fit for this role.</div>
                            </div>

                            <!-- CV Upload -->
                            <div class="col-12">
                                <label class="form-label">Upload Curriculum Vitae (CV) <span class="text-danger">*</span></label>
                                <div class="form-text mt-0 mb-2">Ensure your CV includes your work history and referees.</div>
                                <div class="upload-zone" onclick="document.getElementById('cvInput').click()">
                                    <i class="bi bi-file-earmark-person fs-2 text-brand"></i>
                                    <p class="mb-1 fw-medium small">Click to attach your CV</p>
                                    <span class="text-muted" style="font-size: 0.75rem;">PDF, DOC, or DOCX (Max 5MB)</span>
                                    <input type="file" id="cvInput" name="cv_file" class="d-none file-preview-input" accept=".pdf,.doc,.docx" required>
                                    <div class="preview-container"></div>
                                </div>
                                <div class="invalid-feedback d-block file-error"></div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4: REVIEW & SUBMIT -->
                    <div class="form-step" data-step="4">
                        <h5 class="fw-semibold mb-3 border-bottom pb-2">4. Review & Submit</h5>
                        <div class="alert alert-secondary border-0 small mb-3">
                            <i class="bi bi-info-circle-fill text-brand me-1"></i>
                            Confirm your details and attached documents below before submitting.
                        </div>

                        <div id="reviewSummary" class="bg-body-tertiary rounded-3 p-3 mb-4 small border">
                            <!-- Populated dynamically via JS -->
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="declarationCheck" required>
                            <label class="form-check-label small" for="declarationCheck">
                                I confirm that the details and identification documents provided are accurate and genuine.
                            </label>
                            <div class="invalid-feedback">Please confirm the declaration to submit.</div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-outline-secondary px-4" id="prevBtn" style="display: none;">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </button>
                        <button type="button" class="btn btn-brand px-4 ms-auto" id="nextBtn">
                            Continue <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                        <button type="submit" class="btn btn-success px-4 ms-auto" id="submitBtn" style="display: none;">
                            <i class="bi bi-check-circle me-1"></i> Submit Application
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const section = document.querySelector('.driver-app-section');
    const form = document.getElementById('driverApplicationForm');
    if (!form) return;

    const steps = section.querySelectorAll('.form-step');
    const indicators = section.querySelectorAll('.step-item');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    let currentStep = 1;

    function showStep(stepNumber) {
        steps.forEach(step => {
            step.classList.toggle('active', parseInt(step.dataset.step) === stepNumber);
        });

        indicators.forEach(ind => {
            const idx = parseInt(ind.dataset.stepIndicator);
            ind.classList.remove('active', 'completed');
            if (idx === stepNumber) {
                ind.classList.add('active');
            } else if (idx < stepNumber) {
                ind.classList.add('completed');
                ind.querySelector('.step-circle').innerHTML = '<i class="bi bi-check-lg"></i>';
            } else {
                ind.querySelector('.step-circle').textContent = idx;
            }
        });

        prevBtn.style.display = stepNumber === 1 ? 'none' : 'inline-block';
        nextBtn.style.display = stepNumber === steps.length ? 'none' : 'inline-block';
        submitBtn.style.display = stepNumber === steps.length ? 'inline-block' : 'none';

        if (stepNumber === 4) {
            populateReview();
        }
    }

    function validateCurrentStep() {
        const activeStepEl = section.querySelector(`.form-step[data-step="${currentStep}"]`);
        const inputs = activeStepEl.querySelectorAll('input, select, textarea');
        let isValid = true;

        inputs.forEach(input => {
            if (input.type === 'file') {
                const errorContainer = input.closest('.col-md-6, .col-12')?.querySelector('.file-error');
                if (input.hasAttribute('required') && input.files.length === 0) {
                    isValid = false;
                    if (errorContainer) errorContainer.textContent = 'Please attach this required file.';
                } else if (errorContainer) {
                    errorContainer.textContent = '';
                }
                return;
            }

            if (!input.checkValidity()) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            }
        });

        return isValid;
    }

    form.querySelectorAll('input, select, textarea').forEach(field => {
        field.addEventListener('input', () => {
            if (field.checkValidity()) {
                field.classList.remove('is-invalid');
            }
        });
    });

    // File upload preview & validation
    section.querySelectorAll('.file-preview-input').forEach(input => {
        input.addEventListener('change', function () {
            const zone = this.closest('.upload-zone');
            const previewContainer = zone.querySelector('.preview-container');
            const errorContainer = this.closest('.col-md-6, .col-12')?.querySelector('.file-error');
            previewContainer.innerHTML = '';

            if (this.files && this.files[0]) {
                const file = this.files[0];
                if (file.size > 5 * 1024 * 1024) {
                    alert('File exceeds the 5MB limit. Please upload a smaller file.');
                    this.value = '';
                    zone.classList.remove('has-file');
                    return;
                }

                zone.classList.add('has-file');
                if (errorContainer) errorContainer.textContent = '';

                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        previewContainer.innerHTML = `
                            <img src="${e.target.result}" class="preview-thumb d-block mx-auto" alt="Preview">
                            <div class="text-success small fw-semibold mt-1"><i class="bi bi-check-circle-fill me-1"></i>${file.name}</div>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewContainer.innerHTML = `
                        <div class="badge bg-success-subtle text-success mt-2 p-2">
                            <i class="bi bi-file-earmark-check me-1"></i> ${file.name}
                        </div>
                    `;
                }
            } else {
                zone.classList.remove('has-file');
            }
        });
    });

    function populateReview() {
        const data = new FormData(form);
        const getFileName = (id) => {
            const el = document.getElementById(id);
            return el && el.files[0] ? `<span class="text-success fw-semibold">${el.files[0].name}</span>` : '<span class="text-muted">Not attached</span>';
        };

        document.getElementById('reviewSummary').innerHTML = `
            <div class="row g-2">
                <div class="col-sm-6"><strong>Full Name:</strong> ${data.get('first_name')} ${data.get('last_name')}</div>
                <div class="col-sm-6"><strong>Phone:</strong> ${data.get('phone')}</div>
                <div class="col-sm-6"><strong>Email:</strong> ${data.get('email')}</div>
                <div class="col-sm-6"><strong>Area / Vehicle:</strong> ${data.get('residence')} (${data.get('vehicle_ownership')})</div>
                <hr class="my-2">
                <div class="col-sm-6"><strong>National ID No:</strong> ${data.get('national_id_number')}</div>
                <div class="col-sm-6"><strong>License No:</strong> ${data.get('license_number')}</div>
                <div class="col-sm-6"><strong>ID Front / Back:</strong> ${getFileName('idFrontInput')} / ${getFileName('idBackInput')}</div>
                <div class="col-sm-6"><strong>DL Front / Back:</strong> ${getFileName('dlFrontInput')} / ${getFileName('dlBackInput')}</div> 
                <div class="col-sm-6"><strong>NIN No:</strong> ${data.get('national_insurance_number')}</div>
                <hr class="my-2">
                <div class="col-sm-6"><strong>Experience:</strong> ${data.get('experience_years')}</div>
                <div class="col-sm-6"><strong>Good Conduct:</strong> ${data.get('good_conduct')}</div>
                <div class="col-12"><strong>CV Attached:</strong> ${getFileName('cvInput')}</div>
                <div class="col-12"><strong>Why You're a Good Fit:</strong><br><span class="text-muted">${data.get('motivation_fit')}</span></div>
            </div>
        `;
    }

    nextBtn.addEventListener('click', () => {
        if (validateCurrentStep()) {
            currentStep++;
            showStep(currentStep);
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });

    prevBtn.addEventListener('click', () => {
        currentStep--;
        showStep(currentStep);
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!validateCurrentStep()) return;

        document.querySelector('#formHeader').classList.add('d-none');

        const formData = new FormData(form);
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';

        setTimeout(() => {
            section.querySelector('.card-body').innerHTML = `
                <div class="text-center py-5">
                    <div class="display-4 text-success mb-3"><i class="bi bi-check-circle-fill"></i></div>
                    <h4 class="fw-bold">Application Received!</h4>
                    <p class="text-muted mb-4">Thank you, <strong>${formData.get('first_name')}</strong>. We have received your ID, Driver's License, and CV and will reach out shortly.</p>
                    <button type="button" class="btn btn-outline-secondary" onclick="location.href='/careers'">Submit Another Application</button>
                </div>
            `;
        }, 1000);
    });
});
</script>
                 
                 
                 
             


               
            </div>
        </div>
        <!-- .services Section End -->

        <?php require 'public/includes/footer.inc.php' ?>
        <script>
            
         
            //attempt to override the header class on this page to avoid transparency issues with the form section
          
            // second attempt --perfect 
            const header = document.querySelector('header');
            const lockClasses = 'header bg-sec shadow';
            header.className = lockClasses;

            const observer = new MutationObserver(()=> {
                
                if (header.className !== lockClasses) {
                    header.className = lockClasses;
                }
            });
            observer.observe(header, { attributes: true, attributeFilter: ['class'] });
        </script>

</body>

</html>
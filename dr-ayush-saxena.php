<?php
/**
 * DOCTOR PROFILE PAGE TEMPLATE
 */

// Set the doctor ID - CHANGE THIS for each doctor
$doctor_id = 'dr-ayush-saxena'; // ID in doctors-data.php

// Load doctor data
include 'doctors-data.php';

$doctor = null;
foreach ($doctors as $d) {
    if ($d['id'] === $doctor_id) {
        $doctor = $d;
        break;
    }
}

// Redirect if doctor not found
if (!$doctor) {
    header("Location: find-doctor.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dr. Ayush Saxena – Pathologist in Noida | Prayag Hospital</title>
    <meta name="description" content="Consult Dr. Ayush Saxena, Consultant Pathologist (MD Pathology) at Prayag Hospital, Noida. Clinical pathology, histopathology, cytopathology, hematopathology and IHC. Call 0120-4021900.">
    <meta name="keywords" content="pathologist in noida, pathology lab in noida">

    <?php include 'header-links.php'; ?>



    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Physician",
    "name": "Dr. Ayush Saxena",
    "medicalSpecialty": "Pathology",
    "description": "2 years of experience",
    "url": "https://prayaghospital.in/dr-ayush-saxena.php",
    "worksFor": {
        "@type": "Hospital",
        "name": "Prayag Hospital",
        "address": "Noida, UP"
    }
}
    </script>
</head>

<body>

    <?php include 'header.php'; ?>

    <!-- Breadcrumb Navigation -->
    <div class="breadcrumb-wrapper">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i></a></li>
                    <li class="breadcrumb-item"><a href="find-doctor">Find a Doctor</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $doctor['name']; ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Doctor Profile Hero Section -->
    <section class="doctor-profile-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-5">
                    <div class="doctor-profile-image-container">
                        <img src="<?php echo $doctor['image']; ?>"
                            alt="<?php echo $doctor['name']; ?>" class="doctor-profile-image">
                    </div>
                </div>
                <div class="col-lg-8 col-md-7">
                    <div class="doctor-profile-header">
                        <h1 class="doctor-profile-name"><?php echo $doctor['name']; ?></h1>
                        <p class="doctor-profile-designation"><?php echo $doctor['specialty']; ?></p>
                        <p class="lead-text">
                            Dr. Ayush Saxena is a Pathologist at Prayag Hospital, Noida, who diagnoses diseases by examining blood, urine, body fluids, tissues, cells and biopsy samples.
                        </p>
                        <p>
                            With MBBS and MD (Pathology) qualifications, Dr. Saxena plays an important role in accurate disease diagnosis, early detection of serious illnesses, cancer diagnosis and monitoring of patient treatment. He contributes to the accurate diagnosis of infections, blood disorders, inflammatory conditions and various types of cancers, with special emphasis on diagnostic accuracy, quality assurance, timely reporting and coordination with treating clinicians to ensure effective patient care.
                        </p>
                        <div class="doctor-profile-stats">
                            <div class="profile-stat-item">
                                <i class="fas fa-user-md"></i>
                                <div>
                                    <strong><?php echo $doctor['experience']; ?> Years</strong>
                                    <span>Experience</span>
                                </div>
                            </div>
                        </div>

                        <div class="doctor-profile-actions">
                            <a href="#book-appointment" class="btn btn-primary-prayag">
                                <i class="fas fa-calendar-check"></i> Book Appointment
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Doctor Section -->
    <section class="doctor-about-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">

                    <!-- Education & Qualifications -->
                    <div class="content-section">
                        <h2 class="section-title">Education & Qualifications</h2>
                        <div class="education-timeline">
                            <div class="education-item">
                                <div class="education-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <div class="education-content">
                                    <h4>MBBS</h4>
                                </div>
                            </div>
                            <div class="education-item">
                                <div class="education-icon">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <div class="education-content">
                                    <h4>MD (Pathology)</h4>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Areas of Expertise -->
                    <div class="content-section">
                        <h2 class="section-title">Areas of Expertise</h2>
                        <div class="expertise-grid">
                            <div class="expertise-card">
                                <i class="fas fa-vial"></i>
                                <h4>Clinical Pathology</h4>
                                <p>Blood, Urine & Body Fluid Analysis</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-microscope"></i>
                                <h4>Histopathology</h4>
                                <p>Tissue Biopsy & Tumour Diagnosis</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-dna"></i>
                                <h4>Cytopathology</h4>
                                <p>FNAC & Pap Smear Examination</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-tint"></i>
                                <h4>Hematopathology</h4>
                                <p>Anaemia, Leukaemia & Lymphoma</p>
                            </div>

                        </div>
                    </div>
                    
                    <!-- Specializations -->
                    <div class="content-section">
                        <h2 class="section-title">Specializations & Services</h2>
                        <ul class="specialization-list">
                            <li><i class="fas fa-check-circle"></i> Clinical Pathology: Routine blood, urine and stool examination</li>
                            <li><i class="fas fa-check-circle"></i> Body Fluid Analysis and Urine Microscopy</li>
                            <li><i class="fas fa-check-circle"></i> Laboratory Diagnosis of Infections and Diseases</li>
                            <li><i class="fas fa-check-circle"></i> Histopathology: Examination of tissue biopsy samples and surgical specimens</li>
                            <li><i class="fas fa-check-circle"></i> Diagnosis of Benign and Malignant Tumours, Cancer Identification and Grading</li>
                            <li><i class="fas fa-check-circle"></i> Cytopathology: FNAC (Fine Needle Aspiration Cytology) and Pap Smear Examination</li>
                            <li><i class="fas fa-check-circle"></i> Detection of Abnormal and Cancerous Cells</li>
                            <li><i class="fas fa-check-circle"></i> Diagnosis of Thyroid, Breast and Lymph Node Lesions</li>
                            <li><i class="fas fa-check-circle"></i> Hematopathology: Diagnosis of Anaemia and Blood Disorders</li>
                            <li><i class="fas fa-check-circle"></i> Peripheral Blood Smear, Leukaemia and Lymphoma Diagnosis</li>
                            <li><i class="fas fa-check-circle"></i> Bone Marrow Examination and Interpretation</li>
                            <li><i class="fas fa-check-circle"></i> Immunohistochemistry (IHC): Identification and Classification of Cancers</li>
                            <li><i class="fas fa-check-circle"></i> Tumour Marker Evaluation and Treatment-related Biomarker Assessment</li>
                            <li><i class="fas fa-check-circle"></i> Interpretation of Laboratory Investigation Results</li>

                        </ul>
                    </div>

                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sidebar-sticky">
                        <!-- Quick Appointment Form -->
                        <div class="appointment-sidebar-card" id="book-appointment">
                            <h3>Book an Appointment with <?php echo $doctor['name']; ?></h3>
                            <script defer data-active data-widget-type="group"
                            data-person="5856289c-a991-42eb-b6e6-693a17e44e83" src="https://app.wacrs.com/install-widget/bundle.js?key=2f53d451-0b4f-4dfe-8cc3-503855eaf135"></script>
                        <div data-active id="whatapp-people-widget-5856289c-a991-42eb-b6e6-693a17e44e83"></div>
                        </div>

                        <!-- Contact Info Card -->
                        <div class="contact-info-card" id="contact">
                            <h3>Contact Information</h3>
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Phone</strong>
                                    <p><a href="tel:01204021900">0120 - 4021900</a> | <a href="tel:01204021914">4021914</a></p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-fax"></i>
                                <div>
                                    <strong>Fax</strong>
                                    <p>91 - 120 - 2574091</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <p><a href="mailto:crm@prayaghospital.in">crm@prayaghospital.in</a></p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>


    <?php include 'footer-links.php'; ?>

</body>

</html>

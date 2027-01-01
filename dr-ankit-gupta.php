<?php
/**
 * DOCTOR PROFILE PAGE TEMPLATE
 */

// Set the doctor ID - CHANGE THIS for each doctor
$doctor_id = 'dr-ankit-gupta'; // ID in doctors-data.php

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
    <title>Dr. Ankit Gupta – Cardiologist in Noida | Prayag Hospital</title>
    <meta name="description" content="Consult Dr. Ankit Gupta, Consultant Cardiologist at Prayag Hospital, Noida with 4 years of experience in heart disease, hypertension and cardiac diagnostics. Book an appointment or call 0120-4021900.">
    <meta name="keywords" content="cardiologist in noida, heart specialist in noida">

    <?php include 'header-links.php'; ?>



    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Physician",
    "name": "Dr. Ankit Gupta",
    "medicalSpecialty": "Cardiology",
    "description": "4 years of experience",
    "url": "https://prayaghospital.in/dr-ankit-gupta.php",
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
                            Dr. Ankit Gupta is a Consultant Cardiologist at Prayag Hospital, Noida, who diagnoses, treats and manages diseases related to the heart and blood vessels.
                        </p>
                        <p>
                            With MBBS, MD (General Medicine) and DM (Cardiology) qualifications, Dr. Gupta has clinical knowledge and practical experience in managing routine as well as complex cardiac conditions, including coronary artery disease, hypertension, heart failure and rhythm disorders. He is trained in cardiac diagnostic procedures such as 2D Echo, ECG, TMT and Holter monitoring, and in interventional procedures including coronary angiography, angioplasty and pacemaker implantation, with a focus on timely, evidence-based and patient-centred heart care.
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
                                    <h4>MD (General Medicine)</h4>
                                </div>
                            </div>
                            <div class="education-item">
                                <div class="education-icon">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <div class="education-content">
                                    <h4>DM (Cardiology)</h4>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Areas of Expertise -->
                    <div class="content-section">
                        <h2 class="section-title">Areas of Expertise</h2>
                        <div class="expertise-grid">
                            <div class="expertise-card">
                                <i class="fas fa-heartbeat"></i>
                                <h4>Coronary Artery Disease</h4>
                                <p>Diagnosis & Management of CAD</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-procedures"></i>
                                <h4>Heart Failure</h4>
                                <p>Cardiomyopathy & Heart Failure Care</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-file-medical-alt"></i>
                                <h4>Cardiac Diagnostics</h4>
                                <p>2D Echo, ECG, TMT & Holter</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-stethoscope"></i>
                                <h4>Hypertension</h4>
                                <p>High Blood Pressure Management</p>
                            </div>

                        </div>
                    </div>
                    
                    <!-- Specializations -->
                    <div class="content-section">
                        <h2 class="section-title">Specializations & Services</h2>
                        <ul class="specialization-list">
                            <li><i class="fas fa-check-circle"></i> Diagnosis and Management of Coronary Artery Disease (CAD)</li>
                            <li><i class="fas fa-check-circle"></i> Management of Hypertension (High Blood Pressure)</li>
                            <li><i class="fas fa-check-circle"></i> Evaluation and Treatment of Chest Pain and Angina</li>
                            <li><i class="fas fa-check-circle"></i> Management of Heart Failure and Cardiomyopathy</li>
                            <li><i class="fas fa-check-circle"></i> Management of Cardiac Risk Factors, including Diabetes and Dyslipidemia</li>
                            <li><i class="fas fa-check-circle"></i> Prevention and Management of Cardiovascular Diseases</li>
                            <li><i class="fas fa-check-circle"></i> 2D Echocardiography (2D Echo)</li>
                            <li><i class="fas fa-check-circle"></i> ECG (Electrocardiography)</li>
                            <li><i class="fas fa-check-circle"></i> Treadmill Test (TMT)</li>
                            <li><i class="fas fa-check-circle"></i> Holter Monitoring (24-hour ECG Monitoring)</li>
                            <li><i class="fas fa-check-circle"></i> Evaluation of Cardiac Function and Heart Valve Disorders</li>
                            <li><i class="fas fa-check-circle"></i> Assessment of Cardiac Rhythm Abnormalities (Arrhythmia)</li>
                            <li><i class="fas fa-check-circle"></i> Coronary Angiography</li>
                            <li><i class="fas fa-check-circle"></i> Coronary Angioplasty (PTCA) and Stent Placement</li>
                            <li><i class="fas fa-check-circle"></i> Pacemaker Implantation</li>
                            <li><i class="fas fa-check-circle"></i> Management of Acute Myocardial Infarction (Heart Attack)</li>
                            <li><i class="fas fa-check-circle"></i> Emergency Cardiac Care and Assessment of Acute Chest Pain</li>
                            <li><i class="fas fa-check-circle"></i> Management of Cardiac Arrhythmias</li>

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

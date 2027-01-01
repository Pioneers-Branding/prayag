<?php
/**
 * DOCTOR PROFILE PAGE TEMPLATE
 */

// Set the doctor ID - CHANGE THIS for each doctor
$doctor_id = 'dr-tathagat'; // ID in doctors-data.php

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
    <title>Dr. Tathagat – Orthopedic Surgeon in Noida | Prayag Hospital</title>
    <meta name="description" content="Consult Dr. Tathagat, Consultant Orthopedic Surgeon (MS Ortho, Fellowship in Joint Replacement, Diploma in Sports Medicine) at Prayag Hospital, Noida. Knee and hip replacement, arthroscopy, sports injuries. Call 0120-4021900.">
    <meta name="keywords" content="orthopedic surgeon in noida, knee replacement surgeon in noida, sports injury doctor noida">

    <?php include 'header-links.php'; ?>



    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Physician",
    "name": "Dr. Tathagat",
    "medicalSpecialty": "Orthopedics",
    "description": "4 years of experience",
    "url": "https://prayaghospital.in/dr-tathagat.php",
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
                            Dr. Tathagat is an experienced Orthopedic Surgeon at Prayag Hospital, Noida, specialising in the diagnosis, treatment, surgical management and rehabilitation of diseases and injuries related to bones, joints, muscles, ligaments, tendons and the spine.
                        </p>
                        <p>
                            With MBBS, MS (Orthopaedics), a Fellowship in Joint Replacement and a Diploma in Sports Medicine, Dr. Tathagat manages routine as well as complex orthopedic conditions, including joint disorders, sports injuries, fractures and mobility-related problems. The doctor aims to provide evidence-based orthopedic care, advanced surgical treatment, pain relief and improved mobility, helping patients return to their normal daily activities and active lifestyles.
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
                                    <h4>MS (Orthopaedics)</h4>
                                </div>
                            </div>
                            <div class="education-item">
                                <div class="education-icon">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <div class="education-content">
                                    <h4>Fellowship in Joint Replacement</h4>
                                </div>
                            </div>
                            <div class="education-item">
                                <div class="education-icon">
                                    <i class="fas fa-award"></i>
                                </div>
                                <div class="education-content">
                                    <h4>Diploma in Sports Medicine</h4>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Areas of Expertise -->
                    <div class="content-section">
                        <h2 class="section-title">Areas of Expertise</h2>
                        <div class="expertise-grid">
                            <div class="expertise-card">
                                <i class="fas fa-bone"></i>
                                <h4>Knee Replacement</h4>
                                <p>Total & Partial Knee Replacement</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-procedures"></i>
                                <h4>Hip Replacement</h4>
                                <p>Total Hip & Revision Joint Replacement</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-running"></i>
                                <h4>Arthroscopy & Sports Injuries</h4>
                                <p>ACL and PCL Reconstruction, Meniscus Repair</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-band-aid"></i>
                                <h4>Fracture & Trauma</h4>
                                <p>Complex Fracture Management</p>
                            </div>

                        </div>
                    </div>
                    
                    <!-- Specializations -->
                    <div class="content-section">
                        <h2 class="section-title">Specializations & Services</h2>
                        <ul class="specialization-list">
                            <li><i class="fas fa-check-circle"></i> Total and Partial Knee Replacement</li>
                            <li><i class="fas fa-check-circle"></i> Total Hip Replacement and Revision Joint Replacement</li>
                            <li><i class="fas fa-check-circle"></i> Arthroscopic Knee and Shoulder Surgery</li>
                            <li><i class="fas fa-check-circle"></i> ACL and PCL Reconstruction and Meniscus Repair</li>
                            <li><i class="fas fa-check-circle"></i> Sports Injuries and Ligament Reconstruction</li>
                            <li><i class="fas fa-check-circle"></i> Complex Fracture and Trauma Management</li>
                            <li><i class="fas fa-check-circle"></i> Osteoarthritis and Degenerative Joint Disorders</li>
                            <li><i class="fas fa-check-circle"></i> Shoulder, Elbow, Foot and Ankle Disorders</li>
                            <li><i class="fas fa-check-circle"></i> Non-Surgical Orthopedic Treatment and Rehabilitation</li>
                            <li><i class="fas fa-check-circle"></i> Management of Chronic Joint Pain and Mobility Disorders</li>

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

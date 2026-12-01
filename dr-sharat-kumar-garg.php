<?php
/**
 * DOCTOR PROFILE PAGE TEMPLATE
 */

// Set the doctor ID - CHANGE THIS for each doctor
$doctor_id = 'dr-sharat-kumar-garg'; // ID in doctors-data.php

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
    <title>Dr. Sharat Kumar Garg – Neurosurgeon in Noida | Prayag Hospital</title>
    <meta name="description" content="Consult Dr. Sharat Kumar Garg, Consultant Neurosurgeon at Prayag Hospital, Noida with 10 years of experience in brain tumour, spine and head injury surgery. Book an appointment or call 0120-4021900.">
    <meta name="keywords" content="neurosurgeon in noida, brain and spine surgeon in noida">

    <?php include 'header-links.php'; ?>



    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Physician",
    "name": "Dr. Sharat Kumar Garg",
    "medicalSpecialty": "Neurosurgery",
    "description": "10 years of experience",
    "url": "https://prayaghospital.in/dr-sharat-kumar-garg.php",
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
                            Dr. Sharat Kumar Garg is a Consultant Neurosurgeon at Prayag Hospital, Noida, who diagnoses and surgically treats disorders of the brain, spinal cord, spine and peripheral nerves.
                        </p>
                        <p>
                            With MBBS and DNB (Neurosurgery) qualifications and a decade of experience, Dr. Garg manages complex neurological and spinal conditions through medical evaluation, surgical procedures and post-operative care. He evaluates and treats patients suffering from brain tumours and brain injuries, head injuries and brain haemorrhage, spinal disorders and nerve compression, brain and spinal cord infections, nerve injuries, and congenital disorders affecting the brain and spine.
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
                                    <h4>DNB (Neurosurgery)</h4>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Areas of Expertise -->
                    <div class="content-section">
                        <h2 class="section-title">Areas of Expertise</h2>
                        <div class="expertise-grid">
                            <div class="expertise-card">
                                <i class="fas fa-brain"></i>
                                <h4>Brain Tumour Surgery</h4>
                                <p>Diagnosis & Surgical Treatment</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-bone"></i>
                                <h4>Spine Surgery</h4>
                                <p>Spinal Cord, Slip Disc & Sciatica</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-procedures"></i>
                                <h4>Head Injury</h4>
                                <p>Brain Haemorrhage & Trauma</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-ambulance"></i>
                                <h4>Neurosurgical Emergencies</h4>
                                <p>Round-the-clock Emergency Care</p>
                            </div>

                        </div>
                    </div>
                    
                    <!-- Specializations -->
                    <div class="content-section">
                        <h2 class="section-title">Specializations & Services</h2>
                        <ul class="specialization-list">
                            <li><i class="fas fa-check-circle"></i> Brain Tumour Surgery</li>
                            <li><i class="fas fa-check-circle"></i> Brain Haemorrhage and Head Injury Management</li>
                            <li><i class="fas fa-check-circle"></i> Spine and Spinal Cord Surgery</li>
                            <li><i class="fas fa-check-circle"></i> Slip Disc and Sciatica Management</li>
                            <li><i class="fas fa-check-circle"></i> Cervical and Lumbar Spine Disorders</li>
                            <li><i class="fas fa-check-circle"></i> Brain Aneurysm and Vascular Disorders</li>
                            <li><i class="fas fa-check-circle"></i> Hydrocephalus Management</li>
                            <li><i class="fas fa-check-circle"></i> Peripheral Nerve Disorders and Nerve Compression</li>
                            <li><i class="fas fa-check-circle"></i> Neurosurgical Trauma and Emergency Care</li>
                            <li><i class="fas fa-check-circle"></i> Brain and Spinal Cord Infections or Abnormalities</li>
                            <li><i class="fas fa-check-circle"></i> Congenital Disorders Affecting the Brain and Spine</li>
                            <li><i class="fas fa-check-circle"></i> Comprehensive Evaluation, Treatment Planning and Post-operative Care</li>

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

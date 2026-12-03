<?php
/**
 * DOCTOR PROFILE PAGE TEMPLATE
 */

// Set the doctor ID - CHANGE THIS for each doctor
$doctor_id = 'dr-deepti-sisodia'; // ID in doctors-data.php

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
    <title>Dr. Deepti Sisodia – Paediatrician in Noida | Prayag Hospital</title>
    <meta name="description" content="Consult Dr. Deepti Sisodia, Consultant Paediatrician (MBBS, MD Paediatrics) at Prayag Hospital, Noida with 5 years of experience. Book an appointment online or call 0120-4021900.">
    <meta name="keywords" content="paediatrician in noida, child specialist in noida, dr deepti sisodia">

    <?php include 'header-links.php'; ?>

    <style>
        .specialization-list li {
            align-items: flex-start;
        }
        .specialization-list li i {
            margin-top: 4px;
        }
        .specialization-list li > div {
            flex: 1;
            min-width: 0;
            line-height: 1.5;
        }
        .specialization-list li > div strong {
            display: block;
            color: #1e293b;
            margin-bottom: 4px;
        }
        @media (max-width: 991px) {
            .specialization-list {
                grid-template-columns: 1fr;
            }
        }
    </style>



    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Physician",
    "name": "Dr. Deepti Sisodia",
    "medicalSpecialty": "Paediatrics",
    "description": "5 years of experience",
    "url": "https://prayaghospital.in/dr-deepti-sisodia.php",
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
                            Dr. Deepti Sisodia is a qualified and experienced Paediatrician specializing in the healthcare, diagnosis, treatment, and overall development of infants, children, and adolescents. With a strong foundation in Paediatric Medicine, she focuses on providing comprehensive medical care for children, including preventive healthcare, childhood illnesses, nutritional guidance, and growth and developmental monitoring.
                        </p>
                        <p>
                            Her approach emphasizes early diagnosis, effective treatment, preventive care, and child-friendly medical services to ensure the healthy growth and well-being of children.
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
                                    <h4>MD (Paediatrics)</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Areas of Expertise -->
                    <div class="content-section">
                        <h2 class="section-title">Areas of Expertise</h2>
                        <div class="expertise-grid">
                            <div class="expertise-card">
                                <i class="fas fa-baby"></i>
                                <h4>Newborn & Infant Care</h4>
                                <p>Routine newborn assessment & neonatal health</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-thermometer-half"></i>
                                <h4>Childhood Infections</h4>
                                <p>Fever, cough, cold, respiratory & GI infections</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-syringe"></i>
                                <h4>Vaccination & Nutrition</h4>
                                <p>Immunization schedules & paediatric nutrition</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-child"></i>
                                <h4>Growth & Adolescent Care</h4>
                                <p>Developmental monitoring & preventive care</p>
                            </div>
                        </div>
                    </div>

                    <!-- Specializations -->
                    <div class="content-section">
                        <h2 class="section-title">Specializations & Services</h2>
                        <ul class="specialization-list">
                            <li><i class="fas fa-check-circle"></i><div><strong>Newborn and Infant Care</strong>Healthcare and management of newborn babies, including routine newborn assessment and common neonatal health concerns.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Childhood Infections</strong>Diagnosis and treatment of common childhood infections, including fever, cough, cold, respiratory infections, and gastrointestinal infections.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Growth and Development Monitoring</strong>Assessment of physical growth, developmental milestones, and nutritional status in children.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Vaccination and Immunization</strong>Providing age-appropriate vaccination and immunization guidance as per recommended schedules.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Paediatric Nutrition</strong>Nutritional counselling, breastfeeding guidance, complementary feeding, and management of nutritional deficiencies.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Respiratory Disorders</strong>Evaluation and management of childhood asthma, wheezing, bronchitis, and other respiratory conditions.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Gastrointestinal Disorders</strong>Management of diarrhoea, vomiting, constipation, abdominal pain, and digestive problems in children.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Childhood Allergies</strong>Evaluation and management of common childhood allergic conditions.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Preventive Paediatric Healthcare</strong>Routine health check-ups, disease prevention, and parental counselling.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Adolescent Healthcare</strong>Medical guidance and management of common health concerns during adolescence.</div></li>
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

<?php
/**
 * DOCTOR PROFILE PAGE TEMPLATE
 */

// Set the doctor ID - CHANGE THIS for each doctor
$doctor_id = 'dr-rajat-parashar'; // ID in doctors-data.php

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
    <title>Dr. Rajat Parashar – ENT Specialist in Noida | Prayag Hospital</title>
    <meta name="description" content="Consult Dr. Rajat Parashar, Consultant ENT Specialist (MBBS, MS ENT) at Prayag Hospital, Noida with 6 years of experience. Book an appointment online or call 0120-4021900.">
    <meta name="keywords" content="ent specialist in noida, ent surgeon in noida, dr rajat parashar">

    <?php include 'header-links.php'; ?>

    <style>
        .ent-service-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 18px 20px;
            height: 100%;
            color: #333;
            transition: all 0.3s ease;
        }
        .ent-service-card:hover {
            background: #e3f2fd;
        }
        .ent-service-card h4 {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
        }
        .ent-service-card h4 i {
            color: var(--prayag-teal);
            font-size: 16px;
            flex-shrink: 0;
        }
        .ent-service-card ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .ent-service-card ul li {
            position: relative;
            padding-left: 16px;
            font-size: 14.5px;
            line-height: 1.55;
            color: #475569;
            margin-bottom: 6px;
        }
        .ent-service-card ul li:last-child {
            margin-bottom: 0;
        }
        .ent-service-card ul li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: var(--prayag-teal);
            font-weight: 700;
        }
        .ent-subgrid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 6px 20px;
        }
        @media (max-width: 767px) {
            .ent-subgrid {
                grid-template-columns: 1fr;
            }
        }
    </style>



    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Physician",
    "name": "Dr. Rajat Parashar",
    "medicalSpecialty": "ENT",
    "description": "6 years of experience",
    "url": "https://prayaghospital.in/dr-rajat-parashar.php",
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
                            Dr. Rajat Parashar is a specialist in the diagnosis and treatment of ear, nose, and throat disorders, offering comprehensive care for patients with ENT-related conditions. His areas of clinical expertise include ear infections, hearing disorders, sinus diseases, nasal allergies, DNS, tonsillitis, voice disorders, and various ENT conditions requiring medical or surgical intervention.
                        </p>
                        <p>
                            He aims to provide accurate diagnosis, effective treatment, and compassionate patient care with a focus on improving patients' overall ENT health and quality of life.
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
                                    <h4>MS (E.N.T.)</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Areas of Expertise -->
                    <div class="content-section">
                        <h2 class="section-title">Areas of Expertise</h2>
                        <div class="expertise-grid">
                            <div class="expertise-card">
                                <i class="fas fa-deaf"></i>
                                <h4>Ear Disorders</h4>
                                <p>Ear infections, hearing loss, tinnitus & vertigo</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-head-side-mask"></i>
                                <h4>Nose & Sinus Disorders</h4>
                                <p>Sinusitis, DNS, allergies, nasal polyps & epistaxis</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-comment-medical"></i>
                                <h4>Throat Disorders</h4>
                                <p>Tonsillitis, adenoids, voice & vocal cord issues</p>
                            </div>
                            <div class="expertise-card">
                                <i class="fas fa-procedures"></i>
                                <h4>ENT Surgeries & Head/Neck</h4>
                                <p>FESS, septoplasty, tonsillectomy & neck conditions</p>
                            </div>
                        </div>
                    </div>

                    <!-- Specializations -->
                    <div class="content-section">
                        <h2 class="section-title">Specializations & Services</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="ent-service-card">
                                    <h4><i class="fas fa-check-circle"></i> Ear Disorders</h4>
                                    <ul>
                                        <li>Ear infections and ear pain</li>
                                        <li>Hearing loss and hearing assessment</li>
                                        <li>Ear discharge and eardrum perforation</li>
                                        <li>Tinnitus (ringing in the ears)</li>
                                        <li>Vertigo and balance disorders</li>
                                        <li>Wax removal and ear care</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ent-service-card">
                                    <h4><i class="fas fa-check-circle"></i> Nose and Sinus Disorders</h4>
                                    <ul>
                                        <li>Sinusitis and chronic sinus infections</li>
                                        <li>Nasal blockage and breathing difficulties</li>
                                        <li>Deviated Nasal Septum (DNS)</li>
                                        <li>Allergic rhinitis and nasal allergies</li>
                                        <li>Nasal polyps</li>
                                        <li>Recurrent nosebleeds (Epistaxis)</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ent-service-card">
                                    <h4><i class="fas fa-check-circle"></i> Throat Disorders</h4>
                                    <ul>
                                        <li>Tonsillitis and enlarged tonsils</li>
                                        <li>Adenoid-related problems</li>
                                        <li>Sore throat and voice disorders</li>
                                        <li>Hoarseness and vocal cord problems</li>
                                        <li>Difficulty in swallowing</li>
                                        <li>Recurrent throat infections</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ent-service-card">
                                    <h4><i class="fas fa-check-circle"></i> ENT Surgical Procedures</h4>
                                    <ul>
                                        <li>Tonsillectomy and Adenoidectomy</li>
                                        <li>Septoplasty (DNS correction)</li>
                                        <li>Functional Endoscopic Sinus Surgery (FESS)</li>
                                        <li>Myringoplasty and other ear surgeries</li>
                                        <li>Nasal polyp removal</li>
                                        <li>Selected head and neck surgical procedures</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="ent-service-card">
                                    <h4><i class="fas fa-check-circle"></i> Head &amp; Neck Conditions</h4>
                                    <ul class="ent-subgrid">
                                        <li>Salivary gland disorders</li>
                                        <li>Neck swellings and lumps</li>
                                        <li>Thyroid and related neck conditions (ENT evaluation)</li>
                                        <li>Benign lesions of the oral cavity and throat</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Blog | Prayag Hospital, Noida</title>
    <meta name="description" content="Read expert medical articles, health tips, and wellness insights from Prayag Hospital Noida doctors and healthcare specialists.">

    <?php include 'header-links.php'; ?>

</head>

<body>

    <?php include 'header.php'; ?>

    <!-- Breadcrumb Navigation -->
    <div class="breadcrumb-wrapper">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Health Blog</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="blog-hero-section">
        <div class="container">
            <div class="blog-hero-content">
                <h1 class="blog-hero-title">Health & Wellness Blog</h1>
                <p class="blog-hero-subtitle">Expert insights, medical guidance, and healthcare tips from the medical team at Prayag Hospital</p>

                <!-- Blog Search Bar -->
                <div class="blog-search-wrapper">
                    <div class="blog-search-input-group">
                        <i class="fas fa-search"></i>
                        <input type="text" id="blogSearch" class="blog-search-input"
                            placeholder="Search articles by title, specialty, or topic...">
                    </div>
                    <button class="btn-blog-search" type="button" id="btnSearchSubmit">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Content Section -->
    <section class="blog-content-section">
        <div class="container">
            <div class="row">
                <!-- Main Content Area -->
                <div class="col-lg-8">
                    <!-- Category Pills -->
                    <div class="category-pills-wrapper">
                        <button class="category-pill active" data-category="all">All Posts</button>
                        <button class="category-pill" data-category="mental-health">Mental Health</button>
                        <button class="category-pill" data-category="health-wellness">Health &amp; Wellness</button>
                        <button class="category-pill" data-category="orthopaedics">Bone &amp; Joint</button>
                        <button class="category-pill" data-category="respiratory">Lung &amp; Respiratory</button>
                        <button class="category-pill" data-category="womens-health">Women's Health</button>
                        <button class="category-pill" data-category="mens-health">Men's Health</button>
                        <button class="category-pill" data-category="diagnostics">Diagnostics &amp; Imaging</button>
                        <button class="category-pill" data-category="emergency-care">Emergency Care</button>
                    </div>

                    <!-- Results Info -->
                    <div class="blog-results-header">
                        <h3>Showing <span id="blogCount">16</span> Articles</h3>
                        <div class="blog-sort-wrapper">
                            <label for="blogSort">Sort by:</label>
                            <select id="blogSort" class="blog-sort-select">
                                <option value="newest">Newest First</option>
                                <option value="oldest">Oldest First</option>
                                <option value="popular">Most Popular</option>
                            </select>
                        </div>
                    </div>

                    <!-- Blog Posts Grid -->
                    <div class="blog-posts-grid" id="blogPostsGrid">
                        <?php if (time() >= strtotime('2026-12-30 00:00:00 Asia/Kolkata')): /* scheduled post */ ?>
                        <!-- Blog Post: Best Urology Doctor in Noida -->
                        <article class="blog-post-card" data-category="health-wellness" data-date="2026-12-30" data-popularity="0">
                            <a href="how-to-choose-best-urology-doctor-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/best-urology-doctor-in-noida.webp"
                                    alt="Urology doctor in Noida with a kidney model - Prayag Hospital" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Dec 30, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 10 min read</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="how-to-choose-best-urology-doctor-in-noida">Finding the Best Urology Doctor in Noida: A Comprehensive Guide to Urological Care and Kidney Stone Treatment</a>
                                </h3>
                                <p class="blog-post-excerpt">Learn how to choose the best urology doctor in Noida, explore kidney stone treatment in Noida, urinary disorders and essential hospital facilities.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Prayag Hospital" class="author-avatar">
                                        <span>Urology</span>
                                    </div>
                                    <a href="how-to-choose-best-urology-doctor-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>
                        <?php endif; ?>

                        <?php if (time() >= strtotime('2026-12-27 00:00:00 Asia/Kolkata')): /* scheduled post */ ?>
                        <!-- Blog Post: Vascular Surgery Specialists in Noida -->
                        <article class="blog-post-card" data-category="health-wellness" data-date="2026-12-27" data-popularity="0">
                            <a href="when-to-consult-vascular-surgery-specialists-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/vascular-surgery-specialists-in-noida.webp"
                                    alt="Vascular surgery specialists in Noida - Prayag Hospital" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Dec 27, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 10 min read</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="when-to-consult-vascular-surgery-specialists-in-noida">From Leg Pain to Poor Circulation: When to Consult Vascular Surgery Specialists in Noida</a>
                                </h3>
                                <p class="blog-post-excerpt">Learn when to consult vascular surgery specialists in Noida for leg pain, poor circulation, varicose veins, vascular disorders and treatment options.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Prayag Hospital" class="author-avatar">
                                        <span>Vascular Surgery</span>
                                    </div>
                                    <a href="when-to-consult-vascular-surgery-specialists-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>
                        <?php endif; ?>

                        <!-- Blog Post: When to See a Plastic Surgeon in Noida -->
                        <article class="blog-post-card" data-category="health-wellness" data-date="2026-12-24" data-popularity="0">
                            <a href="when-to-see-a-plastic-surgeon-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/plastic-surgeon-in-noida.webp"
                                    alt="Plastic surgeon in Noida - surgical team at Prayag Hospital" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Dec 24, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 7 min read</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="when-to-see-a-plastic-surgeon-in-noida">Plastic Surgery Is More Than Looks: When Should You See a Plastic Surgeon in Noida?</a>
                                </h3>
                                <p class="blog-post-excerpt">Learn when to see a plastic surgeon in Noida, explore cosmetic and reconstructive surgery, risks, recovery and how to choose the right hospital.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Prayag Hospital" class="author-avatar">
                                        <span>Plastic Surgery</span>
                                    </div>
                                    <a href="when-to-see-a-plastic-surgeon-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: Best Gynaecologist in Noida -->
                        <article class="blog-post-card" data-category="womens-health" data-date="2026-12-12" data-popularity="1640">
                            <a href="best-gynaecologist-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/Gynaecologist-for-Pregnancy-Women%E2%80%99s-Healthcare.webp"
                                    alt="Choosing the Right Gynaecologist for Pregnancy and Women's Healthcare - Prayag Hospital Noida" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Dec 12, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 8 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,640 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="best-gynaecologist-in-noida">Choosing the Right Gynaecologist for Pregnancy &amp; Women&rsquo;s Healthcare</a>
                                </h3>
                                <p class="blog-post-excerpt">Need a gynaecologist in Sector 41? Know when to consult one, what good pregnancy care involves and the maternity services at Prayag Hospital, Noida.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Obstetrics &amp; Gynaecology Dept" class="author-avatar">
                                        <span>Obstetrics &amp; Gynaecology</span>
                                    </div>
                                    <a href="best-gynaecologist-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: Orthopedic Care & Joint Replacement in Noida -->
                        <article class="blog-post-card" data-category="orthopaedics" data-date="2026-12-12" data-popularity="1630">
                            <a href="prayag-hospital-noida-orthopedic-joint-replacement" class="blog-post-image">
                                <img src="assets/images/blog/Orthopedic-Care-Joint-Replacement-at-Prayag-Hospital,-Noida.webp"
                                    alt="Orthopedic Care and Joint Replacement at Prayag Hospital, Noida" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Dec 12, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 8 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,630 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="prayag-hospital-noida-orthopedic-joint-replacement">Orthopedic Care &amp; Joint Replacement at Prayag Hospital, Noida: When Do You Need a Specialist?</a>
                                </h3>
                                <p class="blog-post-excerpt">Joint pain that won't go away? Know the warning signs, when joint replacement is needed and how to choose a hospital in Noida.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Orthopedics Dept" class="author-avatar">
                                        <span>Orthopedics</span>
                                    </div>
                                    <a href="prayag-hospital-noida-orthopedic-joint-replacement" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: Cancer Treatment in Noida -->
                        <article class="blog-post-card" data-category="health-wellness" data-date="2026-12-12" data-popularity="1620">
                            <a href="cancer-treatment-noida-chemotherapy-surgery-radiation" class="blog-post-image">
                                <img src="assets/images/blog/Cancer-Treatment-Chemotherapy,-Surgery-Radiation-Therapy.webp"
                                    alt="Understanding Cancer Treatment: Chemotherapy, Surgery and Radiation Therapy - Prayag Hospital Noida" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Dec 12, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 11 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,620 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="cancer-treatment-noida-chemotherapy-surgery-radiation">Understanding Cancer Treatment: Chemotherapy, Surgery &amp; Radiation Therapy</a>
                                </h3>
                                <p class="blog-post-excerpt">Learn how chemotherapy, surgery and radiation therapy treat cancer, when to see an oncologist and how to choose cancer treatment in Noida.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Oncology Dept" class="author-avatar">
                                        <span>Oncology</span>
                                    </div>
                                    <a href="cancer-treatment-noida-chemotherapy-surgery-radiation" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: Brain Specialist Hospital in Noida -->
                        <article class="blog-post-card" data-category="health-wellness" data-date="2026-11-28" data-popularity="1610">
                            <a href="brain-specialist-neurology-hospital-noida" class="blog-post-image">
                                <img src="assets/images/blog/Brain-Specialist-Hospital-1.webp"
                                    alt="Brain Specialist Hospital in Noida - Neurology and Neurosurgery at Prayag Hospital" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Nov 28, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 10 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,610 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="brain-specialist-neurology-hospital-noida">Neurologist or Neurosurgeon: Who Should You Consult in Noida?</a>
                                </h3>
                                <p class="blog-post-excerpt">Neurologist or neurosurgeon? Learn the difference, warning signs, tests and treatment options, and how to choose brain and spine care in Noida and Greater Noida.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Neurosciences Dept" class="author-avatar">
                                        <span>Neurosciences</span>
                                    </div>
                                    <a href="brain-specialist-neurology-hospital-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: General Anesthesia Services in Noida -->
                        <article class="blog-post-card" data-category="health-wellness" data-date="2026-11-28" data-popularity="1600">
                            <a href="general-anesthesia-services-noida" class="blog-post-image">
                                <img src="assets/images/blog/Anesthesiology-Services-at-Prayag-Hospital-1.webp"
                                    alt="General Anesthesia Services in Noida - Anesthesiology at Prayag Hospital" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Nov 28, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 9 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,600 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="general-anesthesia-services-noida">Anesthesiology Services at Prayag Hospital, Noida</a>
                                </h3>
                                <p class="blog-post-excerpt">Learn how general anesthesia services work, what a medical anesthesiologist does, the types of anesthesia, pre-surgical checks and the link with critical care.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Anesthesiology Dept" class="author-avatar">
                                        <span>Anesthesiology</span>
                                    </div>
                                    <a href="general-anesthesia-services-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: Physiotherapy in Noida -->
                        <article class="blog-post-card" data-category="orthopaedics" data-date="2026-11-28" data-popularity="1590">
                            <a href="physiotherapy-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/Physiotherapy-Services-in-Noida-1.webp"
                                    alt="Physiotherapy in Noida - Back Pain Physiotherapy at Prayag Hospital" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Nov 28, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 10 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,590 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="physiotherapy-in-noida">Physiotherapy Services in Noida – Prayag Hospital</a>
                                </h3>
                                <p class="blog-post-excerpt">Learn how physiotherapy in Noida works, from assessment to back pain physiotherapy and physical therapy treatment for lower back pain at Prayag Hospital.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Physiotherapy Dept" class="author-avatar">
                                        <span>Physiotherapy</span>
                                    </div>
                                    <a href="physiotherapy-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: ICU Support in Noida -->
                        <article class="blog-post-card" data-category="emergency-care" data-date="2026-11-11" data-popularity="1580">
                            <a href="icu-support-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/icu-support-in-noida.webp"
                                    alt="ICU Support in Noida - Critical Care and ICU Home Care at Prayag Hospital" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Nov 11, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 9 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,580 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="icu-support-in-noida">ICU Support in Noida: Understanding Critical Care Services and ICU Home Care</a>
                                </h3>
                                <p class="blog-post-excerpt">Understand ICU support in Noida, when a patient needs intensive care, what modern ICU facilities offer, and when ICU home care in Noida is a safe option.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Critical Care Dept" class="author-avatar">
                                        <span>Critical Care</span>
                                    </div>
                                    <a href="icu-support-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: Kidney stone treatment -->
                        <article class="blog-post-card" data-category="health-wellness" data-date="2027-01-02" data-popularity="0">
                            <a href="kidney-stone-treatment-in-noida" class="blog-post-image">
                                <img src="assets/images/urology-main.webp" alt="Urology care at Prayag Hospital" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Jan 02, 2027</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 4 min read</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="kidney-stone-treatment-in-noida">Kidney Stone Treatment in Noida: Options and Recovery</a>
                                </h3>
                                <p class="blog-post-excerpt">When a stone passes on its own, when it needs treatment, and how to avoid another one.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="" class="author-avatar">
                                        <span>Urology</span>
                                    </div>
                                    <a href="kidney-stone-treatment-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: CT Scan Types, Uses, Preparation and Safety -->
                        <article class="blog-post-card" data-category="diagnostics" data-date="2026-11-03" data-popularity="1570">
                            <a href="ct-scan-types-uses-preparation-safety" class="blog-post-image">
                                <img src="assets/images/blog/ct-scan-type.webp"
                                    alt="CT Scan: Types, Uses, Preparation and Safety - Prayag Hospital Noida" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Nov 03, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 9 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,570 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="ct-scan-types-uses-preparation-safety">CT Scan: Types, Uses, Preparation and Safety</a>
                                </h3>
                                <p class="blog-post-excerpt">Learn about CT scans, their types, uses, preparation, contrast safety and reports. Get a CT scan in Noida at Prayag Hospital.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Radiology Dept" class="author-avatar">
                                        <span>Radiology</span>
                                    </div>
                                    <a href="ct-scan-types-uses-preparation-safety" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: Air Pollution in Delhi NCR -->
                        <article class="blog-post-card" data-category="respiratory" data-date="2026-10-26" data-popularity="1560">
                            <a href="air-pollution-in-delhi-ncr" class="blog-post-image">
                                <img src="assets/images/blog/Air_Pollution_Delhi_NCR.webp"
                                    alt="Air Pollution in Delhi NCR - Health Risks and Protection Tips" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Oct 26, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 7 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,560 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="air-pollution-in-delhi-ncr">Air Pollution in Delhi NCR: How It Affects Your Health and How to Protect Your Family</a>
                                </h3>
                                <p class="blog-post-excerpt">Rising AQI in Noida and Delhi NCR affects lungs, heart and children. Doctors at Prayag Hospital, Sector 41 Noida, explain warning signs and how to stay safe.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/doctors/Dr-Ajay-Garg.webp" alt="Dr. Ajay Garg" class="author-avatar">
                                        <span>Dr. Ajay Garg</span>
                                    </div>
                                    <a href="air-pollution-in-delhi-ncr" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post: Knee Replacement Surgery in Noida -->
                        <article class="blog-post-card" data-category="orthopaedics" data-date="2026-10-26" data-popularity="1550">
                            <a href="knee-replacement-surgery-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/knee-replacement-in-noida.webp"
                                    alt="Knee Replacement Surgery in Noida - Prayag Hospital Sector 41" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Oct 26, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 7 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,550 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="knee-replacement-surgery-in-noida">Knee Replacement Surgery in Noida: Who Needs It, Recovery Time and What to Expect</a>
                                </h3>
                                <p class="blog-post-excerpt">Considering knee replacement in Noida? Learn who needs it, what happens during surgery, recovery time and what to expect at Prayag Hospital, Sector 41.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/doctors/dr-sunil-kumar.webp" alt="Dr. Sunil Kumar Sharma" class="author-avatar">
                                        <span>Dr. Sunil Kumar Sharma</span>
                                    </div>
                                    <a href="knee-replacement-surgery-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post 1: Viral Flu Treatment in Noida -->
                        <article class="blog-post-card" data-category="health-wellness" data-date="2026-10-13" data-popularity="1510">
                            <a href="viral-flu-treatment-prayag-hospital-noida" class="blog-post-image">
                                <img src="assets/images/blog/Viral-Flu-Treatment-in-Noida.webp"
                                    alt="Viral Flu Treatment in Noida - Prayag Hospital Sector 41" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Oct 13, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 5 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,510 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="viral-flu-treatment-prayag-hospital-noida">Viral Flu Treatment in Noida: A Guide for Families From Prayag Hospital, Sector 41</a>
                                </h3>
                                <p class="blog-post-excerpt">Fever, cough and body ache? Learn viral flu symptoms, cold vs flu differences, warning signs, and comprehensive family care at Prayag Hospital, Noida Sector 41.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Internal Medicine Dept" class="author-avatar">
                                        <span>Internal Medicine</span>
                                    </div>
                                    <a href="viral-flu-treatment-prayag-hospital-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post 2: Anxiety and Depression Treatment in Noida -->
                        <article class="blog-post-card" data-category="mental-health" data-date="2026-10-13" data-popularity="1420">
                            <a href="anxiety-depression-treatment-noida" class="blog-post-image">
                                <img src="assets/images/blog/Anxiety-and-depression-Treatment-in-Noida.webp"
                                    alt="Anxiety and depression treatment in Noida - Prayag Hospital Sector 41" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Oct 13, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 6 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,420 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="anxiety-depression-treatment-noida">Anxiety and Depression Treatment in Noida: When to See a Doctor and What to Expect</a>
                                </h3>
                                <p class="blog-post-excerpt">Discover the warning signs of anxiety and depression, why urban stress in Noida demands timely medical care, and how integrated treatment works at Prayag Hospital Sector 41.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/doctors/dr-ashish-shah.webp" alt="Dr. Ashish Kumar Shah" class="author-avatar">
                                        <span>Dr. Ashish Kumar Shah</span>
                                    </div>
                                    <a href="anxiety-depression-treatment-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post 2: Why Do We Fall Sick When the Weather Changes? -->
                        <article class="blog-post-card" data-category="health-wellness" data-date="2026-10-05" data-popularity="1150">
                            <a href="why-do-we-fall-sick-when-weather-changes" class="blog-post-image">
                                <img src="assets/images/blog/why-do-we-fall-sick.webp"
                                    alt="Seasonal illness during weather change in Noida" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Oct 05, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 5 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,150 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="why-do-we-fall-sick-when-weather-changes">Why Do We Fall Sick When the Weather Changes?</a>
                                </h3>
                                <p class="blog-post-excerpt">Learn why weather changes trigger seasonal illnesses, common symptoms of viral fever, dengue and flu, and when to see a doctor at Prayag Hospital Noida.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Prayag Hospital" class="author-avatar">
                                        <span>Prayag Hospital</span>
                                    </div>
                                    <a href="why-do-we-fall-sick-when-weather-changes" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post 2: When Should You See a Gynaecologist? -->
                        <article class="blog-post-card" data-category="womens-health" data-date="2026-09-25" data-popularity="1280">
                            <a href="when-should-you-see-a-gynaecologist" class="blog-post-image">
                                <img src="assets/images/blog/when-should-you-see-a-gynecologist.webp"
                                    alt="Gynaecologist consultation and women's health care in Noida" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Sep 25, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 6 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,280 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="when-should-you-see-a-gynaecologist">When Should You See a Gynaecologist? Signs Every Woman Should Know</a>
                                </h3>
                                <p class="blog-post-excerpt">Learn the key signs that mean you should consult a gynaecologist—from irregular periods and heavy bleeding to PCOS, fertility, and menopause care.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Dr. Garima Srivastav" class="author-avatar">
                                        <span>Dr. Garima Srivastav</span>
                                    </div>
                                    <a href="when-should-you-see-a-gynaecologist" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post 3: Frequent Urination at Night? It Could Be Your Prostate -->
                        <article class="blog-post-card" data-category="mens-health" data-date="2026-09-15" data-popularity="1340">
                            <a href="frequent-urination-at-night" class="blog-post-image">
                                <img src="assets/images/blog/frequent-urination-at-night.webp"
                                    alt="Frequent urination at night and enlarged prostate symptoms in men" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Sep 15, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 5 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,340 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="frequent-urination-at-night">Frequent Urination at Night? It Could Be Your Prostate</a>
                                </h3>
                                <p class="blog-post-excerpt">Waking up frequently at night to urinate? Learn about enlarged prostate (BPH) symptoms, nocturia causes, and advanced treatments at Prayag Hospital Noida.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Dr. Nrapendra Sharma" class="author-avatar">
                                        <span>Dr. Nrapendra Sharma</span>
                                    </div>
                                    <a href="frequent-urination-at-night" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post 4: 10 Things Every Woman Should Know -->
                        <article class="blog-post-card" data-category="womens-health" data-date="2026-08-24" data-popularity="1020">
                            <a href="10-things-every-woman-should-know-about-choosing-a-gynecologist-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/10-things-every-women-should-know.webp"
                                    alt="10 Things Every Woman Should Know About Choosing a Gynecologist in Noida" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Aug 24, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 6 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 1,020 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="10-things-every-woman-should-know-about-choosing-a-gynecologist-in-noida">10 Things Every Woman Should Know About Choosing a Gynecologist in Noida</a>
                                </h3>
                                <p class="blog-post-excerpt">Choosing the right gynecologist is vital. Discover 10 essential factors every woman should consider—from expertise & safety to affordable ultrasound & maternity care.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Prayag Hospital" class="author-avatar">
                                        <span>Prayag Hospital</span>
                                    </div>
                                    <a href="10-things-every-woman-should-know-about-choosing-a-gynecologist-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post 2: Ultrasound in Noida -->
                        <article class="blog-post-card" data-category="diagnostics" data-date="2026-08-17" data-popularity="960">
                            <a href="ultrasound-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/ultrasound-in-noida.webp"
                                    alt="Ultrasound in Noida: Types, Uses, Preparation" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Aug 17, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 6 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 960 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="ultrasound-in-noida">Ultrasound in Noida: Types, Uses, Preparation & When You May Need One</a>
                                </h3>
                                <p class="blog-post-excerpt">Looking for an ultrasound in Noida? Learn about scan types (2D, 3D, 4D, Color Doppler), preparation tips, and pregnancy ultrasound care at Prayag Hospital.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Prayag Hospital" class="author-avatar">
                                        <span>Prayag Hospital</span>
                                    </div>
                                    <a href="ultrasound-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post 3: Emergency Hospital in Noida -->
                        <article class="blog-post-card" data-category="emergency-care" data-date="2026-08-10" data-popularity="990">
                            <a href="emergency-hospital-in-noida" class="blog-post-image">
                                <img src="assets/images/blog/emergency-hospital-in-noida.webp"
                                    alt="Emergency Hospital in Noida" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Aug 10, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 5 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 990 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="emergency-hospital-in-noida">Emergency Hospital in Noida: 10 Warning Signs You Should Never Ignore</a>
                                </h3>
                                <p class="blog-post-excerpt">Know the 10 critical warning signs that need an emergency hospital in Noida. Learn how acting quickly saves lives and what to do in medical emergencies.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Prayag Hospital" class="author-avatar">
                                        <span>Prayag Hospital</span>
                                    </div>
                                    <a href="emergency-hospital-in-noida" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Post 4: When Should You See a Gynaecologist -->
                        <article class="blog-post-card" data-category="womens-health" data-date="2026-08-03" data-popularity="980">
                            <a href="when-should-you-see-a-gynaecologist" class="blog-post-image">
                                <img src="assets/images/blog/best-gynocologist-in-india.webp"
                                    alt="When Should You See a Gynaecologist" loading="lazy">
                            </a>
                            <div class="blog-post-content">
                                <div class="blog-post-meta">
                                    <span class="meta-item"><i class="far fa-calendar"></i> Aug 03, 2026</span>
                                    <span class="meta-item"><i class="far fa-clock"></i> 6 min read</span>
                                    <span class="meta-item"><i class="far fa-eye"></i> 980 views</span>
                                </div>
                                <h3 class="blog-post-title">
                                    <a href="when-should-you-see-a-gynaecologist">When Should You See a Gynaecologist? Key Signs & Symptoms</a>
                                </h3>
                                <p class="blog-post-excerpt">Wondering when to consult a gynecologist in Noida? Learn the signs, screenings, PCOS guidance and life stages that need a gynecologist visit.</p>
                                <div class="blog-post-footer">
                                    <div class="author-info">
                                        <img src="assets/images/favicon.png" alt="Prayag Hospital" class="author-avatar">
                                        <span>Prayag Hospital</span>
                                    </div>
                                    <a href="when-should-you-see-a-gynaecologist" class="btn-read-more">Read Article <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <!-- No Results Message -->
                    <div class="blog-no-results" id="blogNoResults" style="display: none;">
                        <i class="fas fa-search"></i>
                        <h3>No Articles Found</h3>
                        <p>Try different keywords or browse our categories below.</p>
                    </div>

                    <!-- Pagination -->
                    <div class="blog-pagination" id="blogPagination">
                        <button class="pagination-btn" disabled><i class="fas fa-chevron-left"></i> Previous</button>
                        <div class="pagination-numbers">
                            <button class="pagination-number active">1</button>
                        </div>
                        <button class="pagination-btn" disabled>Next <i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="blog-sidebar">
                        <!-- Popular Posts -->
                        <div class="sidebar-widget">
                            <h3 class="widget-title">Featured Articles</h3>
                            <div class="popular-posts-list">
                                <?php if (time() >= strtotime('2026-12-30 00:00:00 Asia/Kolkata')): /* scheduled post */ ?>
                                <a href="how-to-choose-best-urology-doctor-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/best-urology-doctor-in-noida.webp" alt="Best Urology Doctor in Noida">
                                    <div class="popular-post-content">
                                        <h4>Finding the Best Urology Doctor in Noida: Kidney Stone Care Guide</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Dec 30, 2026</span>
                                    </div>
                                </a>
                                <?php endif; ?>
                                <?php if (time() >= strtotime('2026-12-27 00:00:00 Asia/Kolkata')): /* scheduled post */ ?>
                                <a href="when-to-consult-vascular-surgery-specialists-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/vascular-surgery-specialists-in-noida.webp" alt="Vascular Surgery Specialists in Noida">
                                    <div class="popular-post-content">
                                        <h4>From Leg Pain to Poor Circulation: When to See a Vascular Specialist</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Dec 27, 2026</span>
                                    </div>
                                </a>
                                <?php endif; ?>
                                <a href="when-to-see-a-plastic-surgeon-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/plastic-surgeon-in-noida.webp" alt="Plastic Surgeon in Noida">
                                    <div class="popular-post-content">
                                        <h4>Plastic Surgery Is More Than Looks: When to See a Plastic Surgeon</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Dec 24, 2026</span>
                                    </div>
                                </a>
                                <a href="best-gynaecologist-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/Gynaecologist-for-Pregnancy-Women%E2%80%99s-Healthcare.webp" alt="Best Gynaecologist in Noida">
                                    <div class="popular-post-content">
                                        <h4>Choosing the Right Gynaecologist for Pregnancy &amp; Women&rsquo;s Healthcare</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Dec 12, 2026</span>
                                    </div>
                                </a>
                                <a href="prayag-hospital-noida-orthopedic-joint-replacement" class="popular-post-item">
                                    <img src="assets/images/blog/Orthopedic-Care-Joint-Replacement-at-Prayag-Hospital,-Noida.webp" alt="Orthopedic Care and Joint Replacement in Noida">
                                    <div class="popular-post-content">
                                        <h4>Orthopedic Care &amp; Joint Replacement: When to See a Specialist</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Dec 12, 2026</span>
                                    </div>
                                </a>
                                <a href="cancer-treatment-noida-chemotherapy-surgery-radiation" class="popular-post-item">
                                    <img src="assets/images/blog/Cancer-Treatment-Chemotherapy,-Surgery-Radiation-Therapy.webp" alt="Cancer Treatment in Noida">
                                    <div class="popular-post-content">
                                        <h4>Cancer Treatment: Chemotherapy, Surgery &amp; Radiation Therapy</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Dec 12, 2026</span>
                                    </div>
                                </a>
                                <a href="brain-specialist-neurology-hospital-noida" class="popular-post-item">
                                    <img src="assets/images/blog/Brain-Specialist-Hospital-1.webp" alt="Brain Specialist Hospital in Noida">
                                    <div class="popular-post-content">
                                        <h4>Neurologist or Neurosurgeon: Who Should You Consult in Noida?</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Nov 28, 2026</span>
                                    </div>
                                </a>
                                <a href="general-anesthesia-services-noida" class="popular-post-item">
                                    <img src="assets/images/blog/Anesthesiology-Services-at-Prayag-Hospital-1.webp" alt="General Anesthesia Services in Noida">
                                    <div class="popular-post-content">
                                        <h4>General Anesthesia Services in Noida: Anesthesiology Guide</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Nov 28, 2026</span>
                                    </div>
                                </a>
                                <a href="physiotherapy-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/Physiotherapy-Services-in-Noida-1.webp" alt="Physiotherapy in Noida">
                                    <div class="popular-post-content">
                                        <h4>Physiotherapy in Noida: Back Pain &amp; Rehabilitation Guide</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Nov 28, 2026</span>
                                    </div>
                                </a>
                                <a href="icu-support-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/icu-support-in-noida.webp" alt="ICU Support in Noida">
                                    <div class="popular-post-content">
                                        <h4>ICU Support in Noida: Critical Care &amp; ICU Home Care</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Nov 11, 2026</span>
                                    </div>
                                </a>
                                <a href="ct-scan-types-uses-preparation-safety" class="popular-post-item">
                                    <img src="assets/images/blog/ct-scan-type.webp" alt="CT Scan: Types, Uses, Preparation and Safety">
                                    <div class="popular-post-content">
                                        <h4>CT Scan: Types, Uses, Preparation and Safety</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Nov 03, 2026</span>
                                    </div>
                                </a>
                                <a href="air-pollution-in-delhi-ncr" class="popular-post-item">
                                    <img src="assets/images/blog/Air_Pollution_Delhi_NCR.webp" alt="Air Pollution in Delhi NCR">
                                    <div class="popular-post-content">
                                        <h4>Air Pollution in Delhi NCR: Health Risks &amp; Protection Tips</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Oct 26, 2026</span>
                                    </div>
                                </a>
                                <a href="knee-replacement-surgery-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/knee-replacement-in-noida.webp" alt="Knee Replacement Surgery in Noida">
                                    <div class="popular-post-content">
                                        <h4>Knee Replacement Surgery in Noida: Recovery &amp; What to Expect</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Oct 26, 2026</span>
                                    </div>
                                </a>
                                <a href="viral-flu-treatment-prayag-hospital-noida" class="popular-post-item">
                                    <img src="assets/images/blog/Viral-Flu-Treatment-in-Noida.webp" alt="Viral Flu Treatment in Noida">
                                    <div class="popular-post-content">
                                        <h4>Viral Flu Treatment in Noida: Guide for Families</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Oct 13, 2026</span>
                                    </div>
                                </a>
                                <a href="anxiety-depression-treatment-noida" class="popular-post-item">
                                    <img src="assets/images/blog/Anxiety-and-depression-Treatment-in-Noida.webp" alt="Anxiety and Depression Treatment in Noida">
                                    <div class="popular-post-content">
                                        <h4>Anxiety and Depression Treatment in Noida</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Oct 13, 2026</span>
                                    </div>
                                </a>
                                <a href="why-do-we-fall-sick-when-weather-changes" class="popular-post-item">
                                    <img src="assets/images/blog/why-do-we-fall-sick.webp" alt="Why Do We Fall Sick When Weather Changes">
                                    <div class="popular-post-content">
                                        <h4>Why Do We Fall Sick When the Weather Changes?</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Oct 05, 2026</span>
                                    </div>
                                </a>
                                <a href="when-should-you-see-a-gynaecologist" class="popular-post-item">
                                    <img src="assets/images/blog/when-should-you-see-a-gynecologist.webp" alt="When Should You See a Gynaecologist">
                                    <div class="popular-post-content">
                                        <h4>When Should You See a Gynaecologist? Signs to Know</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Sep 25, 2026</span>
                                    </div>
                                </a>
                                <a href="frequent-urination-at-night" class="popular-post-item">
                                    <img src="assets/images/blog/frequent-urination-at-night.webp" alt="Frequent Urination at Night">
                                    <div class="popular-post-content">
                                        <h4>Frequent Urination at Night? It Could Be Your Prostate</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Sep 15, 2026</span>
                                    </div>
                                </a>
                                <a href="10-things-every-woman-should-know-about-choosing-a-gynecologist-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/10-things-every-women-should-know.webp" alt="Choosing a Gynecologist">
                                    <div class="popular-post-content">
                                        <h4>10 Things Every Woman Should Know About Choosing a Gynecologist</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Aug 24, 2026</span>
                                    </div>
                                </a>
                                <a href="ultrasound-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/ultrasound-in-noida.webp" alt="Ultrasound in Noida">
                                    <div class="popular-post-content">
                                        <h4>Ultrasound in Noida: Types, Uses, Preparation & Guide</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Aug 17, 2026</span>
                                    </div>
                                </a>
                                <a href="emergency-hospital-in-noida" class="popular-post-item">
                                    <img src="assets/images/blog/emergency-hospital-in-noida.webp" alt="Emergency Hospital in Noida">
                                    <div class="popular-post-content">
                                        <h4>Emergency Hospital in Noida: 10 Warning Signs You Should Never Ignore</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Aug 10, 2026</span>
                                    </div>
                                </a>
                                <a href="when-should-you-see-a-gynaecologist" class="popular-post-item">
                                    <img src="assets/images/blog/best-gynocologist-in-india.webp" alt="When Should You See a Gynaecologist">
                                    <div class="popular-post-content">
                                        <h4>When Should You See a Gynecologist? Key Signs & Advice</h4>
                                        <span class="popular-post-date"><i class="far fa-calendar"></i> Aug 03, 2026</span>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Categories -->
                        <div class="sidebar-widget">
                            <h3 class="widget-title">Categories</h3>
                            <ul class="categories-list">
                                <li>
                                    <a href="#" class="sidebar-category-link" data-category="mental-health">
                                        <span><i class="fas fa-brain"></i> Mental Health &amp; Psychiatry</span>
                                        <span>1</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="sidebar-category-link" data-category="health-wellness">
                                        <span><i class="fas fa-heartbeat"></i> Health &amp; Wellness</span>
                                        <span><?php echo 6 + (int) (time() >= strtotime('2026-12-27 00:00:00 Asia/Kolkata')) + (int) (time() >= strtotime('2026-12-30 00:00:00 Asia/Kolkata')); ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="sidebar-category-link" data-category="orthopaedics">
                                        <span><i class="fas fa-bone"></i> Bone &amp; Joint</span>
                                        <span>2</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="sidebar-category-link" data-category="respiratory">
                                        <span><i class="fas fa-lungs"></i> Lung &amp; Respiratory</span>
                                        <span>1</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="sidebar-category-link" data-category="womens-health">
                                        <span><i class="fas fa-female"></i> Women's Health</span>
                                        <span>3</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="sidebar-category-link" data-category="mens-health">
                                        <span><i class="fas fa-male"></i> Men's Health</span>
                                        <span>1</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="sidebar-category-link" data-category="diagnostics">
                                        <span><i class="fas fa-x-ray"></i> Diagnostics &amp; Imaging</span>
                                        <span>2</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="sidebar-category-link" data-category="emergency-care">
                                        <span><i class="fas fa-ambulance"></i> Emergency Care</span>
                                        <span>2</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Newsletter Subscribe -->
                        

                        <!-- Tags Cloud -->
                        <div class="sidebar-widget">
                            <h3 class="widget-title">Popular Topics</h3>
                            <div class="tags-cloud">
                                <a href="#" class="tag-item" data-tag="flu">Viral Flu</a>
                                <a href="#" class="tag-item" data-tag="influenza">Influenza Treatment</a>
                                <a href="#" class="tag-item" data-tag="anxiety">Anxiety Treatment</a>
                                <a href="#" class="tag-item" data-tag="depression">Depression</a>
                                <a href="#" class="tag-item" data-tag="mental">Mental Health</a>
                                <a href="#" class="tag-item" data-tag="psychiatry">Psychiatry</a>
                                <a href="#" class="tag-item" data-tag="prostate">Prostate Health</a>
                                <a href="#" class="tag-item" data-tag="urology">Urology</a>
                                <a href="#" class="tag-item" data-tag="bph">BPH</a>
                                <a href="#" class="tag-item" data-tag="gynaecologist">Gynaecologist</a>
                                <a href="#" class="tag-item" data-tag="women">Women's Health</a>
                                <a href="#" class="tag-item" data-tag="pcos">PCOS Treatment</a>
                                <a href="#" class="tag-item" data-tag="pregnancy">Pregnancy Care</a>
                                <a href="#" class="tag-item" data-tag="menopause">Menopause</a>
                                <a href="#" class="tag-item" data-tag="seasonal">Seasonal Illness</a>
                                <a href="#" class="tag-item" data-tag="viral">Viral Fever</a>
                                <a href="#" class="tag-item" data-tag="dengue">Dengue</a>
                                <a href="#" class="tag-item" data-tag="ultrasound">Ultrasound</a>
                                <a href="#" class="tag-item" data-tag="emergency">Emergency Care</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <!-- Blog Filtering and Search Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const blogPosts = document.querySelectorAll('.blog-post-card');
            const searchInput = document.getElementById('blogSearch');
            const btnSearchSubmit = document.getElementById('btnSearchSubmit');
            const categoryPills = document.querySelectorAll('.category-pill');
            const sidebarCatLinks = document.querySelectorAll('.sidebar-category-link');
            const tagItems = document.querySelectorAll('.tag-item');
            const sortSelect = document.getElementById('blogSort');
            const blogCount = document.getElementById('blogCount');
            const noResults = document.getElementById('blogNoResults');
            let activeCategory = 'all';

            function filterBlogPosts() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;

                blogPosts.forEach(post => {
                    const category = post.dataset.category;
                    const title = post.querySelector('.blog-post-title').textContent.toLowerCase();
                    const excerpt = post.querySelector('.blog-post-excerpt').textContent.toLowerCase();

                    const matchesSearch = searchTerm === '' || title.includes(searchTerm) || excerpt.includes(searchTerm);
                    const matchesCategory = activeCategory === 'all' || activeCategory === category;

                    if (matchesSearch && matchesCategory) {
                        post.style.display = 'flex';
                        visibleCount++;
                    } else {
                        post.style.display = 'none';
                    }
                });

                blogCount.textContent = visibleCount;
                noResults.style.display = visibleCount === 0 ? 'block' : 'none';
                const pagination = document.getElementById('blogPagination');
                if (pagination) {
                    pagination.style.display = visibleCount === 0 ? 'none' : 'flex';
                }
            }

            function setCategory(cat) {
                activeCategory = cat;
                categoryPills.forEach(p => {
                    if (p.dataset.category === cat) {
                        p.classList.add('active');
                    } else {
                        p.classList.remove('active');
                    }
                });
                filterBlogPosts();
            }

            // Search input typing
            searchInput.addEventListener('input', filterBlogPosts);
            if (btnSearchSubmit) {
                btnSearchSubmit.addEventListener('click', filterBlogPosts);
            }

            // Category pills filtering
            categoryPills.forEach(pill => {
                pill.addEventListener('click', function () {
                    setCategory(this.dataset.category);
                });
            });

            // Sidebar category links
            sidebarCatLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    setCategory(this.dataset.category);
                    window.scrollTo({ top: document.querySelector('.blog-content-section').offsetTop - 80, behavior: 'smooth' });
                });
            });

            // Tag clicks
            tagItems.forEach(tag => {
                tag.addEventListener('click', function (e) {
                    e.preventDefault();
                    const tagVal = this.dataset.tag || this.textContent.trim();
                    searchInput.value = tagVal;
                    filterBlogPosts();
                    window.scrollTo({ top: document.querySelector('.blog-content-section').offsetTop - 80, behavior: 'smooth' });
                });
            });

            // Sorting functionality
            sortSelect.addEventListener('change', function () {
                const sortValue = this.value;
                const grid = document.getElementById('blogPostsGrid');
                const postsArray = Array.from(blogPosts);

                postsArray.sort((a, b) => {
                    if (sortValue === 'newest') {
                        return new Date(b.dataset.date) - new Date(a.dataset.date);
                    } else if (sortValue === 'oldest') {
                        return new Date(a.dataset.date) - new Date(b.dataset.date);
                    } else if (sortValue === 'popular') {
                        return parseInt(b.dataset.popularity) - parseInt(a.dataset.popularity);
                    }
                });

                postsArray.forEach(post => grid.appendChild(post));
            });

            // Newsletter form submit
            const newsletterForm = document.getElementById('newsletterForm');
            if (newsletterForm) {
                newsletterForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    alert('Thank you for subscribing to Prayag Hospital insights!');
                    this.reset();
                });
            }

            // Check URL query parameters for category
            const urlParams = new URLSearchParams(window.location.search);
            const initialCat = urlParams.get('category');
            if (initialCat) {
                setCategory(initialCat);
            } else {
                filterBlogPosts();
            }
        });
    </script>

    <?php include 'footer-links.php'; ?>

</body>

</html>
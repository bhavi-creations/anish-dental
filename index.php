<?php
require_once __DIR__ . '/includes/form_security.php';
require_once __DIR__ . '/includes/page_content.php';
$page_title = "Anish Dental | Dental Hospital in Kakinada";
$page_description = "Dental hospital near RTC Complex, Kakinada. Root canal treatment, children's dentistry, aligners, implants and routine dental care. Call 73962 56474.";
$page_url = "https://anishdental.in/";
$preload_image = './assets/img/index-bg-image.webp';
include 'header.php';
?>

<!-- HERO SECTION CONTENT -->
<!-- <section class="index_first_section_wrapper">
    <div class="container-fluid p-0">
        <div class="row g-0 align-items-center">

         
            <div class="col-md-6 col-12 index_first_section_content_col">

                <div class="index_first_section_tagline">
                    ADVANCED CARE &bull; GENTLE TOUCH &bull; HEALTHY SMILES
                </div>

                <h1 class="index_first_section_main_heading">Dental Hospital in Kakinada</h1>

              
                <div class="index_first_section_script_title">Start Here</div>

               
                <p class="index_first_section_description">
                    Root canal treatment, children's dentistry, aligners, implants and everyday dental care near RTC Complex, Kakinada.
                </p>

               
                <div class="index_first_section_action_area">
                    <div class="index_first_section_btn_container">
                        <a href="appointment.php" class="index_first_section_btn_primary">
                            <i class="fa-regular fa-calendar-days"></i> BOOK APPOINTMENT
                        </a>
                        <a href="treatments.php" class="index_first_section_btn_secondary">
                            OUR TREATMENTS <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="index_first_section_badge_wrapper">
                        <div class="index_first_section_animated_badge">
                            <div class="index_first_section_badge_inner">
                                <i class="fa-solid fa-tooth index_first_section_badge_icon"></i>
                                <span>100% Care</span>
                            </div>
                        </div>
                    </div>
                </div>

               
                <div class="index_first_section_features_grid">

                    <div class="index_first_section_feature_item">
                        <div class="index_first_section_feature_icon">
                            <i class="fa-solid fa-tooth"></i>
                        </div>
                        <p class="index_first_section_feature_text">Multi-speciality<br>Dental Care</p>
                    </div>

                    <div class="index_first_section_feature_item">
                        <div class="index_first_section_feature_icon">
                            <i class="fa-solid fa-microscope"></i>
                        </div>
                        <p class="index_first_section_feature_text">Advanced<br>Technology</p>
                    </div>

                    <div class="index_first_section_feature_item">
                        <div class="index_first_section_feature_icon">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>
                        <p class="index_first_section_feature_text">Experienced<br>Doctors</p>
                    </div>

                    <div class="index_first_section_feature_item">
                        <div class="index_first_section_feature_icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <p class="index_first_section_feature_text">Safe & Hygienic<br>Environment</p>
                    </div>

                </div>

            </div>

          
            <div class="col-md-6 col-12 index_first_section_image_col">
                <div class="index_first_section_image_wrapper">

                   
                    <svg class="index_first_section_curved_divider" viewBox="0 0 100 800" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 0 C60 200, 60 600, 0 800 L0 0 Z" fill="#ffffff" />
                        <path d="M0 0 C60 200, 60 600, 0 800" stroke="#e29b27" stroke-width="4" fill="none" />
                    </svg>

                </div>
            </div>

        </div>
    </div>
</section> -->



<!-- HERO SECTION CONTENT -->
<section class="index_first_section_wrapper">

    <div class="container-fluid p-0">

        <div class="index_first_section_inner">

            <div class="row g-0 index_first_section_main_row">

                <!-- =========================
                     LEFT CONTENT
                ========================== -->
                <div class="col-xl-5 col-lg-5 col-md-12 index_first_section_content_col">
                    <!-- Right side background tooth icon -->
                    <div class="doctors-premium-bg-tooth">
                        <i class="fa-solid fa-tooth"></i>
                    </div>

                    <!-- Small Tagline -->
                    <div class="index_first_section_tagline">
                        ADVANCED CARE. HEALTHY SMILES. HAPPIER LIVES.
                    </div>

                    <!-- Main Heading -->
                    <h1 class="index_first_section_main_heading">
                        Dental Hospital in Kakinada
                    </h1>

                    <!-- Script Heading -->
                    <div class="index_first_section_script_title">
                        Start Here
                    </div>

                    <!-- Description -->
                    <p class="index_first_section_description">
                        Root canal treatment, children's dentistry, aligners, implants and everyday dental care near RTC Complex, Kakinada.
                    </p>


                    <!--FEATURES-->
                    <div class="index_first_section_features_grid">

                        <!-- Feature 1 -->
                        <div class="index_first_section_feature_item">
                            <div class="index_first_section_feature_icon">
                                <i class="fa-solid fa-tooth"></i>
                            </div>

                            <p class="index_first_section_feature_text">
                                Advanced<br>
                                Technology
                            </p>
                        </div>

                        <!-- Feature 2 -->
                        <div class="index_first_section_feature_item">
                            <div class="index_first_section_feature_icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <p class="index_first_section_feature_text">
                                Safe & Hygienic<br>
                                Environment
                            </p>
                        </div>

                        <!-- Feature 3 -->
                        <div class="index_first_section_feature_item">
                            <div class="index_first_section_feature_icon">
                                <i class="fa-solid fa-user-doctor"></i>
                            </div>

                            <p class="index_first_section_feature_text">
                                Experienced<br>
                                Dental Team
                            </p>
                        </div>

                    </div>


                    <div class="index_first_section_direction_wrap">

                        <a href="https://www.google.com/maps/search/?api=1&query=Anish+Multispeciality+Dental+Hospital+Kakinada"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="index_first_section_direction_btn">

                            <span>Get Directions</span>
                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>

                </div>


                <!-- =========================
                     RIGHT HERO IMAGE
                ========================== -->
                <div class="col-xl-7 col-lg-7 col-md-12 index_first_section_image_col">

                    <div class="index_first_section_image_wrapper">

                        <!-- Gold Curved Border -->
                        <div class="index_first_section_gold_curve"></div>


                        <!-- =========================
                             PAIN FREE CARD
                        ========================== -->
                        <div class="index_first_section_pain_card">

                            <div class="index_first_section_pain_icon">
                                <i class="fa-solid fa-shield-heart"></i>
                            </div>

                            <div class="index_first_section_pain_content">

                                <h6>Gentle Dentistry</h6>

                                <p>
                                    Your comfort is<br>
                                    our priority.
                                </p>

                                <div class="index_first_section_rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>

                            </div>

                        </div>


                        <!-- =========================
                             APPOINTMENT FORM
                        ========================== -->
                        <div class="index_first_section_appointment_card">

                            <div class="index_first_section_calendar_icon">
                                <i class="fa-regular fa-calendar-days"></i>
                            </div>

                            <h3 class="index_first_section_appointment_title">
                                Book Your Appointment
                            </h3>

                            <p class="index_first_section_appointment_subtitle">
                                We're here to make you smile.
                            </p>


                            <form action="contactform.php" method="post" role="form" class="php-email-form" data-form-protected>

                                <!-- Name -->
                                <div class="index_first_section_form_group">

                                    <i class="fa-regular fa-user"></i>

                                    <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required style="padding: 10px; border-radius: 5px;">

                                </div>


                                <!-- Phone -->
                                <div class="index_first_section_form_group">

                                    <i class="fa-solid fa-phone"></i>

                                    <input type="tel" class="form-control" id="contact-number" name="number" placeholder="Your Number" required style="padding: 10px; border-radius: 5px;">


                                </div>


                                <!-- Date -->
                                <div class="index_first_section_form_group">

                                    <i class="fa-regular fa-calendar"></i>

                                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required style="padding: 10px; border-radius: 5px;">


                                </div>
                                <!-- Date -->
                                <div class="index_first_section_form_group">

                                    <i class="fa-regular fa-calendar"></i>

                                    <input type="text" class="form-control" id="meassage" name="message" placeholder="Your Message" required style="padding: 10px; border-radius: 5px;">


                                </div>





                                <?php dental_form_fields('contact'); ?>

                                <!-- Submit -->
                                <button
                                    type="submit"
                                    class="index_first_section_btn_primary">
                                    BOOK APPOINTMENT

                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =========================
                 BOTTOM STATISTICS BAR
            ========================== -->
            <!-- <div class="index_first_section_stats_wrapper">

                
                <div class="index_first_section_stat_item">

                    <div class="index_first_section_stat_icon">
                        <i class="fa-solid fa-award"></i>
                    </div>

                    <div class="index_first_section_stat_content">
                        <h4>15+</h4>
                        <p>Years of Care</p>
                    </div>

                </div>


                
                <div class="index_first_section_stat_item">

                    <div class="index_first_section_stat_icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div class="index_first_section_stat_content">
                        <h4>20K+</h4>
                        <p>Happy Patients</p>
                    </div>

                </div>


             
                <div class="index_first_section_stat_item">

                    <div class="index_first_section_stat_icon">
                        <i class="fa-solid fa-tooth"></i>
                    </div>

                    <div class="index_first_section_stat_content">
                        <h4>25K+</h4>
                        <p>Successful Treatments</p>
                    </div>

                </div>


              
                <div class="index_first_section_stat_item">

                    <div class="index_first_section_stat_icon">
                        <i class="fa-regular fa-face-smile"></i>
                    </div>

                    <div class="index_first_section_stat_content">
                        <h4>98%</h4>
                        <p>Patient Satisfaction</p>
                    </div>

                </div>

            </div> -->

        </div>

    </div>

</section>



<section class="">
    <div class="container">
        <!-- Main Stats Marquee Section -->
        <div class="stats-card-wrapper py-2">
            <div class="marquee-track">

                <!-- Original 4 Items -->
                <div class="stat-item">
                    <i class="fa-solid fa-tooth stat-icon"></i>
                    <span class="stat-number">10000+</span>
                    <span class="stat-text">RCT's</span>
                </div>

                <div class="stat-item">
                    <img loading="lazy" decoding="async" src="./assets/img/icons/dentalimplants_new.webp" alt="" style="width: 50px; height: 50px;">
                    <span class="stat-number">100+</span>
                    <span class="stat-text">IMPLANTS</span>
                </div>

                <div class="stat-item">
                    <img loading="lazy" decoding="async" src="./assets/img/icons/aligners-icon.webp" alt="" style="width: 50px; height: 50px;">
                    <span class="stat-number">500+</span>
                    <span class="stat-text">ALIGNERS</span>
                </div>

                <div class="stat-item">
                    <i class="fa-solid fa-users stat-icon"></i>
                    <span class="stat-number">5000+</span>
                    <span class="stat-text">PTS</span>
                </div>

                <!-- Duplicated Items for Seamless Loop -->
                <div class="stat-item">
                    <i class="fa-solid fa-tooth stat-icon"></i>
                    <span class="stat-number">10000+</span>
                    <span class="stat-text">RCT's</span>
                </div>

                <div class="stat-item">
                    <img loading="lazy" decoding="async" src="./assets/img/icons/dentalimplants_new.webp" alt="" style="width: 50px; height: 50px;">
                    <span class="stat-number">100+</span>
                    <span class="stat-text">IMPLANTS</span>
                </div>

                <div class="stat-item">
                    <img loading="lazy" decoding="async" src="./assets/img/icons/aligners-icon.webp" alt="" style="width: 50px; height: 50px;">
                    <span class="stat-number">500+</span>
                    <span class="stat-text">ALIGNERS</span>
                </div>

                <div class="stat-item">
                    <i class="fa-solid fa-users stat-icon"></i>
                    <span class="stat-number">5000+</span>
                    <span class="stat-text">PTS</span>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- <section class="treatment_new_section py-5 bg-light">
    <div class="container">

      
        <div class="treatments_secound_section_header">
            <span class="treatments_secound_section_subtitle">OUR TREATMENTS</span>
            <h2 class="treatments_secound_section_title">
                Specialized Dental Care Just For You
            </h2>

            
            <div class="treatments_secound_section_divider">
                <span class="treatments_secound_section_divider_line"></span>
                <i class="fa-solid fa-diamond treatments_secound_section_divider_diamond"></i>
                <span class="treatments_secound_section_divider_line"></span>
            </div>
        </div>

        <div class="row g-4">

           
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card treatment-card h-100 border-0 shadow-sm rounded-4 p-3 text-center">
                    <div class="card-img-wrapper mb-3">
                        <img src="./assets/img/Dental-implants-bg.webp" class="card-img-top img-fluid rounded-3" alt="Root Canal">
                    </div>
                    <div class="card-body p-0 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold text-dark mb-2">Dental Implants</h5>
                            <p class="card-text text-secondary small mb-4">
                                A fixed replacement for missing teeth.
                            </p>
                        </div>
                        <div>
                            <a href="dental-implants.php" class="btn btn-primary read-more-btn fw-semibold px-4 py-2 border-0">Read More...</a>
                        </div>
                    </div>
                </div>
            </div>

          
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card treatment-card h-100 border-0 shadow-sm rounded-4 p-3 text-center">
                    <div class="card-img-wrapper mb-3">
                        <img src="./assets/img/aligners.webp" class="card-img-top img-fluid rounded-3" alt="Dental Braces">
                    </div>
                    <div class="card-body p-0 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold text-dark mb-2">Aligners</h5>
                            <p class="card-text text-secondary small mb-4">
                                Clear aligners gently straighten misaligned teeth.
                            </p>
                        </div>
                        <div>
                            <a href="aligners.php" class="btn btn-primary read-more-btn fw-semibold px-4 py-2 border-0">Read More...</a>
                        </div>
                    </div>
                </div>
            </div>

        
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card treatment-card h-100 border-0 shadow-sm rounded-4 p-3 text-center">
                    <div class="card-img-wrapper mb-3">
                        <img src="./assets/img/Dental-Veneers-111.webp" class="card-img-top img-fluid rounded-3" alt="Dental Implants">
                    </div>
                    <div class="card-body p-0 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold text-dark mb-2">Dental Veneers</h5>
                            <p class="card-text text-secondary small mb-4">
                                Dental veneers improve tooth shape and color.
                            </p>
                        </div>
                        <div>
                            <a href="dental-veneers.php" class="btn btn-primary read-more-btn fw-semibold px-4 py-2 border-0">Read More...</a>
                        </div>
                    </div>
                </div>
            </div>

           
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card treatment-card h-100 border-0 shadow-sm rounded-4 p-3 text-center">
                    <div class="card-img-wrapper mb-3">
                        <img src="./assets/img/root-canal.webp" class="card-img-top img-fluid rounded-3" alt="Tooth Crowns & Bridges">
                    </div>
                    <div class="card-body p-0 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold text-dark mb-2">Root Canal Treatment</h5>
                            <p class="card-text text-secondary small mb-4">
                                Relieve pain and save your natural tooth.
                            </p>
                        </div>
                        <div>
                            <a href="root-canal.php" class="btn btn-primary read-more-btn fw-semibold px-4 py-2 border-0">Read More...</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <a href="treatments.php" class="index_fourth_section_btn">
                    MORE SERVICES <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

    </div>
</section> -->

<!-- OUR TREATMENTS SECTION -->
<section class="treatment_new_section py-5">

    <!-- Premium top-left gold curve decoration -->
    <div class="treatment-premium-top-curve"></div>
    <!-- Right side background tooth icon -->
    <div class="doctors-premium-bg-tooth">
        <i class="fa-solid fa-tooth"></i>
    </div>
    <div class="container">

        <!-- Section Header -->
        <div class="treatments_secound_section_header text-center mb-5">
            <span class="treatments_secound_section_subtitle">— OUR TREATMENTS —</span>
            <h2 class="treatments_secound_section_title">
                Specialized Dental <br class="d-none d-md-block">
                <span class="text-gold">Care Just For You</span>
            </h2>

            <!-- Gold Diamond Divider -->
            <div class="treatments_secound_section_divider">
                <span class="treatments_secound_section_divider_line"></span>
                <i class="fa-solid fa-diamond treatments_secound_section_divider_diamond"></i>
                <span class="treatments_secound_section_divider_line"></span>
            </div>

            <p class="treatments_secound_section_desc">
                Advanced technology. Compassionate care. Personalized for your perfect smile.
            </p>
        </div>

        <div class="row g-4">

            <!-- Card 1: Dental Implants -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card treatment-card h-100 p-3 text-center">
                    <a href="dental-implants-treatment-in-kakinada.php" aria-label="Dental Implants" class="text-decoration-none">
                        <div class="card-img-wrapper mb-0">
                            <img loading="lazy" decoding="async" src="./assets/img/Dental-implants-bg.webp" class="card-img-top img-fluid" alt="Dental Implants">
                        </div>

                        <!-- Floating Icon Badge -->
                        <div class="card-icon-badge">
                            <img loading="lazy" decoding="async" src="./assets/img/icons/dental_implants1.webp" class="img-fluid" alt="" style="width: 40px; height: 40px;">
                        </div>

                        <div class="card-body p-0 d-flex flex-column justify-content-between mt-5">
                            <div>
                                <h5 class="card-title mb-2">Dental Implants</h5>
                                <p class="card-text small mb-4">
                                    A fixed replacement for missing teeth.
                                </p>
                            </div>
                            <div>
                                <span class="btn-appointment-custom d-flex justify-content-center service-button">
                                    Learn More <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Card 2: Aligners -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card treatment-card h-100 p-3 text-center">
                    <a href="clear-aligners-treatment-in-kakinada.php" aria-label="Clear Aligners" class="text-decoration-none">
                        <div class="card-img-wrapper mb-0">
                            <img loading="lazy" decoding="async" src="./assets/img/aligners.webp" class="card-img-top img-fluid" alt="Aligners">
                        </div>

                        <!-- Floating Icon Badge -->
                        <div class="card-icon-badge">
                            <img loading="lazy" decoding="async" src="./assets/img/icons/aligners-icon.webp" class="img-fluid" alt="" style="width: 40px; height: 40px;">

                        </div>

                        <div class="card-body p-0 d-flex flex-column justify-content-between mt-5">
                            <div>
                                <h5 class="card-title mb-2">Aligners</h5>
                                <p class="card-text small mb-4">
                                    Clear aligners gently straighten misaligned teeth.
                                </p>
                            </div>
                            <div>
                                <span class="btn-appointment-custom d-flex justify-content-center service-button">
                                    Learn More <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Card 3: Dental Veneers -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card treatment-card h-100 p-3 text-center">

                    <a href="dental-veneers-treatment-in-kakinada.php" aria-label="Dental Veneers" class="text-decoration-none">
                        <div class="card-img-wrapper mb-0">
                            <img loading="lazy" decoding="async" src="./assets/img/Dental-Veneers-111.webp" class="card-img-top img-fluid" alt="Dental Veneers">
                        </div>

                        <!-- Floating Icon Badge -->
                        <div class="card-icon-badge">
                            <img loading="lazy" decoding="async" src="./assets/img/icons/dental-veneer.webp" class="img-fluid" alt="" style="width: 40px; height: 40px;">
                        </div>

                        <div class="card-body p-0 d-flex flex-column justify-content-between mt-5">
                            <div>
                                <h5 class="card-title mb-2">Dental Veneers</h5>
                                <p class="card-text small mb-4">
                                    Dental veneers improve tooth shape and color.
                                </p>
                            </div>
                            <div>
                                <span class="btn-appointment-custom d-flex justify-content-center service-button">
                                    Learn More <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Card 4: Root Canal Treatment -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card treatment-card h-100 p-3 text-center">

                    <a href="root-canal-treatment-in-kakinada.php" aria-label="Root Canal Treatment" class="text-decoration-none">
                        <div class="card-img-wrapper mb-0">
                            <img loading="lazy" decoding="async" src="./assets/img/root-canal.webp" class="card-img-top img-fluid" alt="Root Canal Treatment">
                        </div>

                        <!-- Floating Icon Badge -->
                        <div class="card-icon-badge">
                            <img loading="lazy" decoding="async" src="./assets/img/icons/root-canal.webp" class="img-fluid" alt="" style="width: 40px; height: 40px;">
                            <!-- <i class="fa-solid fa-tooth"></i> -->
                        </div>

                        <div class="card-body p-0 d-flex flex-column justify-content-between mt-5">
                            <div>
                                <h5 class="card-title mb-2">Root Canal Treatment</h5>
                                <p class="card-text small mb-4">
                                    Relieve pain and save your natural tooth.
                                </p>
                            </div>
                            <div>
                                <span class="btn-appointment-custom d-flex justify-content-center service-button">
                                    Learn More <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

        </div>

        <!-- Bottom Button -->
        <div class="text-center mt-5">
            <a href="treatments.php" class="btn-more-services">
                <i class="fa-solid fa-tooth me-2"></i> MORE SERVICES <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>

    </div>
</section>















<!-- <div class="icons_image d-none d-md-block">
    <img src="./assets/img/tooth-treatment.gif" alt="" class="img-fluid">

</div> -->


<!-- MEET OUR DENTAL SPECIALISTS SECTION -->
<!-- <section class="about-third-section">
    <div class="container">

      
        <div class="text-center">
            <span class="section-subtitle">OUR DOCTORS</span>
            <h2 class="section-title">Experienced Dental Specialists</h2>

            
            <div class="divider-container">
                <div class="divider-line"></div>
                <div class="divider-diamond"></div>
                <div class="divider-line"></div>
            </div>
        </div>

       
        <div class="row g-4">

            
            <div class="col-lg-6">
                <div class="doctor-card">
                    <div class="row g-4 align-items-center">
                       
                        <div class="col-sm-5">
                            <div class="doctor-img-box">
                                <img src="./assets/img/ai-doctor-img.webp" alt="Dr. Anish Kumar Lagisetti" class="img-fluid">
                            </div>
                        </div>
                        
                        <div class="col-sm-7">
                            <h3 class="doctor-name">Dr. Anish Kumar Lagisetti</h3>
                            <div class="doctor-degree">B.D.S, M.D.S (Conservative Dentistry & Endodontics)</div>
                            <div class="doctor-title">Conservative Dentist & Endodontist</div>

                            <ul class="doctor-features">
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <span>8+ Years Experience in Dentistry</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <span>44th Rank in All India Masters Examination</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <span>Special Interest in Smile Designing & Veneers</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <span>Advanced Courses in Impactions & Implants</span>
                                </li>
                            </ul>

                            <a href="doctor.php" class="btn btn-view-profile d-inline-flex align-items-center gap-2">
                                VIEW PROFILE <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

           
            <div class="col-lg-6">
                <div class="doctor-card">
                    <div class="row g-4 align-items-center">
                       
                        <div class="col-sm-5">
                            <div class="doctor-img-box">
                                <img src="./assets/img/ai-doctor.webp" alt="Dr. Puja Devi Lagisetti" class="img-fluid">
                            </div>
                        </div>
                       
                        <div class="col-sm-7">
                            <h3 class="doctor-name">Dr. Puja Devi Lagisetti</h3>
                            <div class="doctor-degree">B.D.S, M.D.S (Paedodontics & Preventive Dentistry)</div>
                            <div class="doctor-title">Paedodontist & Preventive Dentist</div>

                            <ul class="doctor-features">
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <span>6 Years Experience in Dentistry</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <span>Specialist in Paedodontics & Preventive Dentistry</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <span>Special Interest in Conscious Sedation</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <span>Special Interest in Child Management</span>
                                </li>
                            </ul>


                            <a href="doctor.php" class="btn btn-view-profile d-inline-flex align-items-center gap-2">
                                VIEW PROFILE <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section> -->

<!-- OUR DOCTORS SECTION -->
<section class="about-third-section py-5">

    <!-- Premium top-left gold curve decoration -->
    <div class="doctors-premium-top-curve"></div>

    <!-- Right side background tooth icon -->
    <div class="doctors-premium-bg-tooth">
        <i class="fa-solid fa-tooth"></i>
    </div>

    <div class="container">

        <!-- Section Header -->
        <div class="text-center mb-5">

            <span class="section-subtitle">— OUR DOCTORS —</span>
            <div class="header-tooth-icon text-gold my-1">
                <i class="fa-solid fa-tooth"></i>
            </div>
            <h2 class="section-title">Experienced Dental Specialists</h2>

            <!-- Gold Divider with Four-Point Star -->
            <div class="divider-container">
                <div class="divider-line"></div>
                <div class="divider-diamond"><i class="fa-solid fa-star-of-life"></i></div>
                <div class="divider-line"></div>
            </div>
        </div>

        <!-- Doctor Cards Row -->
        <div class="row g-4">


            <!-- Card 1: Dr. Anish Kumar Lagisetti -->
            <div class="col-lg-6">
                <div class="doctor-card h-100 p-4">
                    <div class="row g-4 align-items-center">

                        <!-- Image Box -->
                        <div class="col-sm-5">
                            <div class="doctor-img-box">
                                <img loading="lazy" decoding="async" src="./assets/img/ai-doctor-img.webp" alt="Dr. Anish Kumar Lagisetti" class="img-fluid">
                            </div>
                        </div>

                        <!-- Content Box -->
                        <div class="col-sm-7">
                            <div class="doctor-badge-icon mb-2">
                                <i class="fa-solid fa-tooth"></i>
                            </div>

                            <h3 class="doctor-name">Dr. Anish Kumar Lagisetti</h3>
                            <div class="doctor-degree">B.D.S, M.D.S (Conservative Dentistry & Endodontics)</div>
                            <div class="doctor-title">Conservative Dentist & Endodontist</div>

                            <ul class="doctor-features">
                                <li>
                                    <span class="feature-icon"><i class="fa-regular fa-calendar-check"></i></span>
                                    <span>8+ Years Experience in Dentistry</span>
                                </li>
                                <li>
                                    <span class="feature-icon"><i class="fa-solid fa-award"></i></span>
                                    <span>44th Rank in All India Masters Examination</span>
                                </li>
                                <li>
                                    <span class="feature-icon"><i class="fa-solid fa-tooth"></i></span>
                                    <span>Special Interest in Smile Designing & Veneers</span>
                                </li>
                                <li>
                                    <span class="feature-icon"><i class="fa-regular fa-lightbulb"></i></span>
                                    <span>Advanced Courses in Impactions & Implants</span>
                                </li>
                            </ul>

                            <a href="doctor.php" class="btn btn-view-profile">
                                VIEW PROFILE <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Card 2: Dr. Puja Devi Lagisetti -->
            <div class="col-lg-6">
                <div class="doctor-card h-100 p-4">
                    <div class="row g-4 align-items-center">

                        <!-- Image Box -->
                        <div class="col-sm-5">
                            <div class="doctor-img-box">
                                <img loading="lazy" decoding="async" src="./assets/img/ai-doctor.webp" alt="Dr. Puja Devi Lagisetti" class="img-fluid">
                            </div>
                        </div>

                        <!-- Content Box -->
                        <div class="col-sm-7">
                            <div class="doctor-badge-icon mb-2">
                                <i class="fa-solid fa-face-smile"></i>
                            </div>

                            <h3 class="doctor-name">Dr. Puja Devi Lagisetti</h3>
                            <div class="doctor-degree">B.D.S, M.D.S (Paedodontics & Preventive Dentistry)</div>
                            <div class="doctor-title">Paedodontist & Preventive Dentist</div>

                            <ul class="doctor-features">
                                <li>
                                    <span class="feature-icon"><i class="fa-regular fa-calendar-check"></i></span>
                                    <span>6 Years Experience in Dentistry</span>
                                </li>
                                <li>
                                    <span class="feature-icon"><i class="fa-solid fa-shield-halved"></i></span>
                                    <span>Specialist in Paedodontics & Preventive Dentistry</span>
                                </li>
                                <li>
                                    <span class="feature-icon"><i class="fa-solid fa-spa"></i></span>
                                    <span>Special Interest in Conscious Sedation</span>
                                </li>
                                <li>
                                    <span class="feature-icon"><i class="fa-solid fa-users"></i></span>
                                    <span>Special Interest in Child Management</span>
                                </li>
                            </ul>

                            <a href="doctor.php" class="btn btn-view-profile">
                                VIEW PROFILE <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- WHY CHOOSE US SECTION -->
<!-- <section class="index_fourth_section_wrapper">
    <div class="container">
        <div class="row align-items-center">

         
            <div class="col-lg-5 col-12 index_fourth_section_content_col">
                <span class="index_fourth_section_subtitle">WHY CHOOSE US?</span>
                <h2 class="index_fourth_section_title">Your Smile Is Our Priority</h2>

                <p class="index_fourth_section_desc">
                    At Anish Dental, an endodontist and a children's dentist work together. We explain the problem, the options and the cost before treatment starts.
                </p>

                
                <ul class="index_fourth_section_list">
                    <li class="index_fourth_section_list_item">
                        <i class="fa-solid fa-circle-check index_fourth_section_list_icon"></i>
                        <span>Advanced Dental Equipment</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <i class="fa-solid fa-circle-check index_fourth_section_list_icon"></i>
                        <span>High Quality Dental Materials</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <i class="fa-solid fa-circle-check index_fourth_section_list_icon"></i>
                        <span>Portable X-Ray Machine</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <i class="fa-solid fa-circle-check index_fourth_section_list_icon"></i>
                        <span>Digital X-Ray Technology</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <i class="fa-solid fa-circle-check index_fourth_section_list_icon"></i>
                        <span>UV-Light Room Disinfection</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <i class="fa-solid fa-circle-check index_fourth_section_list_icon"></i>
                        <span>3 Step Sterilization of Instruments</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <i class="fa-solid fa-circle-check index_fourth_section_list_icon"></i>
                        <span>Quality Treatment by Specialists</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <i class="fa-solid fa-circle-check index_fourth_section_list_icon"></i>
                        <span>High Priority Patient Care</span>
                    </li>
                </ul>

               
                <a href="about.php" class="index_fourth_section_btn">
                    KNOW MORE ABOUT US <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            
            <div class="col-lg-7 col-12">
                <div class="index_fourth_section_gallery_container">

                    
                    <div class="row mb-3 g-3">
                        <div class="col-12">
                            <img src="./assets/img/12121212.webp" alt="Dental Treatment Room" class="index_fourth_section_img_top">
                        </div>
                    </div>

                   
                    <div class="row g-3">
                        <div class="col-4">
                            <img src="./assets/img/root-canal (1).png" alt="Waiting Area" class="index_fourth_section_img_bottom" style="width: 700px; height: auto;">
                        </div>
                        <div class="col-4">
                            <img src="./assets/img/dental-implants.png" alt="Reception Desk" class="index_fourth_section_img_bottom">
                        </div>
                        <div class="col-4">
                            <img src="./assets/img/orthodontic-braces.png" alt="Consultation Room" class="index_fourth_section_img_bottom">
                        </div>
                    </div>

                   
                    <div class="index_fourth_section_dots">
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                        <span class="index_fourth_section_dot"></span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section> -->

<!-- WHY CHOOSE US SECTION -->
<section class="index_fourth_section_wrapper py-5">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Left Content Column -->
            <div class="col-lg-5 col-12 index_fourth_section_content_col">

                <!-- Subtitle with Gold Lines and Sparkle -->
                <div class="subtitle-wrapper mb-2">
                    <span class="subtitle-line"></span>
                    <span class="index_fourth_section_subtitle">WHY CHOOSE US?</span>
                    <span class="subtitle-line"></span>
                    <i class="fa-solid fa-star-of-life sparkle-icon"></i>
                </div>

                <!-- Main Section Title -->
                <h2 class="index_fourth_section_title">
                    Your Smile <br>
                    Is Our <span class="title-cursive-gold">Priority</span>
                    <i class="fa-solid fa-star-of-life sparkle-icon-sm"></i>
                </h2>

                <p class="index_fourth_section_desc">
                    At Anish Dental, an endodontist and a children's dentist work together. We explain the problem, the options and the cost before treatment starts.
                </p>

                <!-- Icon Badge Feature List -->
                <ul class="index_fourth_section_list">
                    <li class="index_fourth_section_list_item">
                        <div class="list-icon-badge">
                            <i class="fa-solid fa-chair"></i>
                        </div>
                        <i class="fa-solid fa-star-of-life list-star-icon"></i>
                        <span>Advanced Dental Equipment</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <div class="list-icon-badge">
                            <i class="fa-solid fa-tooth"></i>
                        </div>
                        <i class="fa-solid fa-star-of-life list-star-icon"></i>
                        <span>High Quality Dental Materials</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <div class="list-icon-badge">
                            <i class="fa-solid fa-x-ray"></i>
                        </div>
                        <i class="fa-solid fa-star-of-life list-star-icon"></i>
                        <span>Portable X-Ray Machine</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <div class="list-icon-badge">
                            <i class="fa-solid fa-teeth"></i>
                        </div>
                        <i class="fa-solid fa-star-of-life list-star-icon"></i>
                        <span>Digital X-Ray Technology</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <div class="list-icon-badge">
                            <i class="fa-solid fa-shield-virus"></i>
                        </div>
                        <i class="fa-solid fa-star-of-life list-star-icon"></i>
                        <span>UV-Light Room Disinfection</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <div class="list-icon-badge">
                            <i class="fa-solid fa-pump-soap"></i>
                        </div>
                        <i class="fa-solid fa-star-of-life list-star-icon"></i>
                        <span>3 Step Sterilization of Instruments</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <div class="list-icon-badge">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>
                        <i class="fa-solid fa-star-of-life list-star-icon"></i>
                        <span>Quality Treatment by Specialists</span>
                    </li>
                    <li class="index_fourth_section_list_item">
                        <div class="list-icon-badge">
                            <i class="fa-solid fa-hands-holding-child"></i>
                        </div>
                        <i class="fa-solid fa-star-of-life list-star-icon"></i>
                        <span>High Priority Patient Care</span>
                    </li>
                </ul>

                <!-- Dark Green Pill Button -->
                <a href="about.php" class="index_fourth_section_btn">
                    KNOW MORE ABOUT US <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>

            <!-- Right Gallery / Feature Cards Column -->
            <div class="col-lg-7 col-12">
                <div class="index_fourth_section_gallery_container">

                    <!-- Top Main Hero Image (Hospital Exterior) -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="main-hospital-img-box">
                                <img loading="lazy" decoding="async" src="./assets/img/12121212.webp" alt="Anish Dental Hospital Exterior" class="img-fluid w-100">
                            </div>
                        </div>
                    </div>

                    <!-- Bottom 3 Google Review Cards -->
                    <div class="row g-3">

                        <!-- ================= CARD 1 ================= -->
                        <div class="col-md-4 col-12">

                            <div class="feature-card gmd_review_card">

                                <div class="gmd_review_body">

                                    <!-- Reviewer -->
                                    <div class="gmd_review_header">

                                        <div class="gmd_review_avatar gmd_review_avatar_1">
                                            n
                                        </div>

                                        <div class="gmd_review_user_details">
                                            <h5 class="gmd_review_name">
                                                nagarjun kumar
                                            </h5>

                                            <span class="gmd_review_count">
                                                6 reviews
                                            </span>
                                        </div>

                                        <span class="gmd_review_menu">
                                            &#8942;
                                        </span>

                                    </div>


                                    <!-- Stars + Date -->
                                    <div class="gmd_review_rating_row">

                                        <div class="gmd_review_stars">
                                            ★★★★★
                                        </div>

                                        <span class="gmd_review_date">
                                            3 months ago
                                        </span>

                                    </div>


                                    <!-- Review -->
                                    <p class="gmd_review_text">
                                        The staff were friendly and welcoming. The doctor patiently
                                        explained everything and fixed my front teeth so naturally
                                        that they look just like my original teeth. Very happy with
                                        the treatment and overall experience. Definitely recommend.
                                    </p>


                                    <!-- Owner Reply -->
                                    <div class="gmd_review_reply">

                                        <div class="gmd_review_reply_header">

                                            <div class="gmd_review_owner_avatar">
                                                <i class="fa-solid fa-user"></i>
                                            </div>

                                            <div class="gmd_review_owner_details">

                                                <h6>
                                                    Anish Multispeciality Dental Hospital
                                                    <span>(owner)</span>
                                                </h6>

                                                <small>
                                                    2 months ago
                                                </small>

                                            </div>

                                        </div>

                                        <p>
                                            Thank you so much sir. Your kind words motivate our team
                                            to continue providing excellent care.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <!-- ================= CARD 2 ================= -->
                        <div class="col-md-4 col-12">

                            <div class="feature-card gmd_review_card">

                                <div class="gmd_review_body">

                                    <!-- Reviewer -->
                                    <div class="gmd_review_header">

                                        <div class="gmd_review_avatar gmd_review_avatar_2">
                                            M
                                        </div>

                                        <div class="gmd_review_user_details">

                                            <h5 class="gmd_review_name">
                                                MrBijjala
                                            </h5>

                                            <span class="gmd_review_count">
                                                11 reviews
                                            </span>

                                        </div>

                                        <span class="gmd_review_menu">
                                            &#8942;
                                        </span>

                                    </div>


                                    <!-- Stars + Date -->
                                    <div class="gmd_review_rating_row">

                                        <div class="gmd_review_stars">
                                            ★★★★★
                                        </div>

                                        <span class="gmd_review_date">
                                            2 months ago
                                        </span>

                                    </div>


                                    <!-- Review -->
                                    <p class="gmd_review_text">
                                        Doctor Anish garu explained my condition very nicely and
                                        made me comfortable. Excellent dental care treatment in
                                        Kakinada. I strongly recommend this clinic. Thank you for
                                        the support and treatment.
                                    </p>


                                    <!-- Owner Reply -->
                                    <div class="gmd_review_reply">

                                        <div class="gmd_review_reply_header">

                                            <div class="gmd_review_owner_avatar">
                                                <i class="fa-solid fa-user"></i>
                                            </div>

                                            <div class="gmd_review_owner_details">

                                                <h6>
                                                    Anish Multispeciality Dental Hospital
                                                    <span>(owner)</span>
                                                </h6>

                                                <small>
                                                    2 months ago
                                                </small>

                                            </div>

                                        </div>

                                        <p>
                                            Thank you so much sir.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <!-- ================= CARD 3 ================= -->
                        <div class="col-md-4 col-12">

                            <div class="feature-card gmd_review_card">

                                <div class="gmd_review_body">

                                    <!-- Reviewer -->
                                    <div class="gmd_review_header">

                                        <div class="gmd_review_avatar gmd_review_avatar_3">
                                            A
                                        </div>

                                        <div class="gmd_review_user_details">

                                            <h5 class="gmd_review_name">
                                                Amu Sasha
                                            </h5>

                                            <span class="gmd_review_count">
                                                1 review
                                            </span>

                                        </div>

                                        <span class="gmd_review_menu">
                                            &#8942;
                                        </span>

                                    </div>


                                    <!-- Stars + Date -->
                                    <div class="gmd_review_rating_row">

                                        <div class="gmd_review_stars">
                                            ★★★★★
                                        </div>

                                        <span class="gmd_review_date">
                                            a year ago
                                        </span>

                                    </div>


                                    <!-- Review -->
                                    <p class="gmd_review_text">
                                        I visited Anish Dental Clinic for a root canal treatment
                                        and was impressed by the professional, well-organized and
                                        comforting experience. The procedure was completely painless
                                        and smooth.
                                    </p>


                                    <!-- Owner Reply -->
                                    <div class="gmd_review_reply">

                                        <div class="gmd_review_reply_header">

                                            <div class="gmd_review_owner_avatar">
                                                <i class="fa-solid fa-user"></i>
                                            </div>

                                            <div class="gmd_review_owner_details">

                                                <h6>
                                                    Anish Multispeciality Dental Hospital
                                                    <span>(owner)</span>
                                                </h6>

                                                <small>
                                                    a year ago
                                                </small>

                                            </div>

                                        </div>

                                        <p>
                                            Thank you for your feedback! It means a lot to know you
                                            had a comfortable and positive experience.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- ==========================================================
     INDEX FIFTH SECTION - TESTIMONIALS & CTA
=========================================================== -->

<section class="index_fifth_section_wrapper">

    <div class="container">

        <!-- ======================================================
             SECTION HEADER
        ======================================================= -->
        <div class="index_fifth_section_header">

            <!-- Top Tooth Ornament -->
            <div class="index_fifth_section_top_icon">

                <span class="index_fifth_section_top_line"></span>

                <span class="index_fifth_section_tooth_circle">
                    <i class="fa-solid fa-tooth"></i>
                </span>

                <span class="index_fifth_section_top_line"></span>

            </div>


            <span class="index_fifth_section_subtitle">
                WHAT OUR PATIENTS SAY
            </span>


            <h2 class="index_fifth_section_title">

                <span class="index_fifth_section_title_white">
                    Trusted by Thousands
                </span>

                <span class="index_fifth_section_title_script">
                    of Happy Smiles
                </span>

            </h2>


            <!-- Gold Decorative Divider -->
            <div class="index_fifth_section_divider">

                <span class="index_fifth_section_divider_line"></span>

                <i class="fa-solid fa-diamond index_fifth_section_divider_diamond"></i>

                <span class="index_fifth_section_divider_line"></span>

            </div>


            <p class="index_fifth_section_header_desc">
                Real stories. Real smiles. Real trust.
            </p>

        </div>



        <!-- ======================================================
             TESTIMONIAL AREA
        ======================================================= -->
        <div class="position-relative index_fifth_section_cards_area">


            <!-- Large Decorative Quote -->
            <div class="index_fifth_section_quote_icon">
                <i class="fa-solid fa-quote-left"></i>
            </div>


            <div class="row g-4">


                <!-- ==================================================
                     TESTIMONIAL 1
                =================================================== -->
                <div class="col-lg-4 col-md-6 col-12">

                    <div class="index_fifth_section_card">

                        <!-- Floating Quote Circle -->
                        <div class="index_fifth_section_card_quote">
                            <i class="fa-solid fa-quote-left"></i>
                        </div>


                        <div>

                            <!-- Stars -->
                            <div class="index_fifth_section_stars">

                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>

                            </div>


                            <!-- Review -->
                            <p class="index_fifth_section_text">

                                Doctor Anish garu explained very nicely regarding
                                my condition and made me comfortable. Excellence
                                dental care treatment in Kakinada. I strongly
                                recommend my friends to this dental clinic.
                                Tq u for support and treatment sir.

                            </p>

                        </div>


                        <!-- User -->
                        <div class="index_fifth_section_user">

                            <div class="index_fifth_section_avatar">
                                <i class="fa-solid fa-user"></i>
                            </div>


                            <span class="index_fifth_section_username">
                                Mr. Bijjala
                            </span>


                            <span class="index_fifth_section_verified">

                                <i class="fa-solid fa-check"></i>

                            </span>

                        </div>

                    </div>

                </div>



                <!-- ==================================================
                     TESTIMONIAL 2
                =================================================== -->
                <div class="col-lg-4 col-md-6 col-12">

                    <div class="index_fifth_section_card">

                        <div class="index_fifth_section_card_quote">
                            <i class="fa-solid fa-quote-left"></i>
                        </div>


                        <div>

                            <div class="index_fifth_section_stars">

                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>

                            </div>


                            <p class="index_fifth_section_text">

                                The best treatment I have ever seen, painless and
                                very pleasant atmosphere, great treatment.
                                Thank you Dr. Anish garu. I highly recommend
                                this hospital ❤️

                            </p>

                        </div>


                        <div class="index_fifth_section_user">

                            <div class="index_fifth_section_avatar">
                                <i class="fa-solid fa-user"></i>
                            </div>


                            <span class="index_fifth_section_username">
                                royal rajesh
                            </span>


                            <span class="index_fifth_section_verified">

                                <i class="fa-solid fa-check"></i>

                            </span>

                        </div>

                    </div>

                </div>



                <!-- ==================================================
                     TESTIMONIAL 3
                =================================================== -->
                <div class="col-lg-4 col-md-6 col-12">

                    <div class="index_fifth_section_card">

                        <div class="index_fifth_section_card_quote">
                            <i class="fa-solid fa-quote-left"></i>
                        </div>


                        <div>

                            <div class="index_fifth_section_stars">

                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>

                            </div>


                            <p class="index_fifth_section_text">

                                I have got cleaned my teeth with very clean and
                                smooth way. Dr Anish garu have taken very smooth
                                care without any pain during the treatment.

                            </p>

                        </div>


                        <div class="index_fifth_section_user">

                            <div class="index_fifth_section_avatar">
                                <i class="fa-solid fa-user"></i>
                            </div>


                            <span class="index_fifth_section_username">
                                Anand Travels
                            </span>


                            <span class="index_fifth_section_verified">

                                <i class="fa-solid fa-check"></i>

                            </span>

                        </div>

                    </div>

                </div>


            </div>



            <!-- ==================================================
                 VIDEO TESTIMONIAL BUTTON
            =================================================== -->
            <div class="text-center index_fifth_section_video_wrapper">

                <a href="happy-smile.php"
                    class="index_fourth_section_btn">

                    <span class="index_fifth_section_video_play">
                        <i class="fa-solid fa-play"></i>
                    </span>

                    <span>
                        VIDEO TESTIMONIALS
                    </span>

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>



        <!-- ======================================================
             BOTTOM APPOINTMENT CTA
        ======================================================= -->
        <div class="index_fifth_section_cta_box">

            <div class="row align-items-center g-4">


                <!-- ==================================================
                     LEFT
                =================================================== -->
                <div class="col-xl-6 col-lg-5 col-12">

                    <div class="index_fifth_section_cta_left">

                        <!-- Calendar Circle -->
                        <div class="index_fifth_section_cta_icon_box">

                            <i class="fa-regular fa-calendar-check"></i>

                        </div>


                        <!-- Text -->
                        <div>

                            <span class="index_fifth_section_cta_tag">
                                READY FOR A HEALTHIER SMILE?
                            </span>


                            <h3 class="index_fifth_section_cta_title">
                                Book Your Appointment Today!
                            </h3>


                            <p class="index_fifth_section_cta_desc">
                                We're here to help you smile brighter every day.
                            </p>

                        </div>

                    </div>

                </div>



                <!-- ==================================================
                     CENTER BUTTON
                =================================================== -->
                <div class="col-xl-3 col-lg-3 col-md-6 col-12">

                    <div class="index_fifth_section_cta_btn_wrapper">

                        <a href="appointment.php"
                            class="index_fifth_section_cta_btn">

                            <i class="fa-regular fa-calendar-plus"></i>

                            <span>
                                BOOK APPOINTMENT NOW
                            </span>

                        </a>

                    </div>

                </div>



                <!-- ==================================================
                     PHONE
                =================================================== -->
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">

                    <div class="index_fifth_section_cta_phone_container">


                        <div class="index_fifth_section_cta_phone_icon">

                            <i class="fa-solid fa-phone-volume"></i>

                        </div>


                        <div>

                            <a href="tel:+917396256474"
                                class="index_fifth_section_cta_phone_num">

                                +91 73962 56474

                            </a>


                            <div class="index_fifth_section_cta_phone_sub">
                                Call Us Anytime
                            </div>

                        </div>


                    </div>

                </div>


            </div>

        </div>

    </div>

</section>





<section class="container py-5 clinic-faq">
    <h2>Common questions about Anish Dental</h2>
    <?php renderFaq([
        "Where is Anish Dental in Kakinada?" =>
            "Anish Dental is on RTC Complex Road at Kokila Junction, Kakinada 533003. It is on the 1st floor above Vantillu, beside Carewell Hospital.",
        "Who are the dentists at Anish Dental?" =>
            "Dr. Anish Kumar Lagisetti is an endodontist with an MDS in Conservative Dentistry and Endodontics. Dr. Puja Devi Lagisetti is a children's dentist with an MDS in Paedodontics and Preventive Dentistry.",
        "Which treatments are available?" =>
            "The clinic provides check-ups, cleaning, fillings, root canal treatment, children's dentistry, gum treatment, clear aligners, implants, bridges, dentures, veneers, whitening and tooth removal.",
        "How can I book an appointment?" =>
            "Call or WhatsApp 73962 56474, or send a request from the appointment page of this website.",
        "What should I bring for my first visit?" =>
            "Bring your old dental X-rays and reports if you have them, and a list of the medicines you take. Tell the dentist about allergies, diabetes, heart problems or pregnancy.",
    ], false); ?>
</section>

<?php include 'footer.php'; ?>
<?php
$page_title = $page_title ?? 'Anish Dental | Dental Hospital in Kakinada';
$page_description = $page_description ?? 'Dental hospital near RTC Complex, Kakinada. Call 73962 56474.';
$page_url = $page_url ?? 'https://anishdental.in/';
$analytics_id = getenv('ANISH_GA4_ID') ?: '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($preload_image)): ?>
    <link rel="preload" as="image" href="<?= htmlspecialchars($preload_image) ?>" type="image/webp" fetchpriority="high">
    <?php endif; ?>
    <title><?= htmlspecialchars($page_title) ?></title>
    <?php if (isset($page_base)): ?>
    <base href="<?= htmlspecialchars($page_base) ?>">
    <?php endif; ?>
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($page_url) ?>">
    <meta property="og:type" content="<?= htmlspecialchars($og_type ?? 'website') ?>">
    <meta property="og:site_name" content="Anish Dental">
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($page_url) ?>">
    <?php if (is_file(__DIR__ . '/assets/img/share-image.jpg')): ?>
    <meta property="og:image" content="https://anishdental.in/assets/img/share-image.jpg">
    <meta property="og:image:width" content="900">
    <meta property="og:image:height" content="500">
    <meta property="og:image:alt" content="Treatment room at Anish Dental, Kakinada">
    <?php endif; ?>
    <link rel="stylesheet" href="./assets/style.css">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="icon" href="./assets/img/favicon-logo.png" type="image/x-icon">
    <!-- Google Fonts for Hero Section -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Font Awesome -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Dentist",
  "@id": "https://anishdental.in/#dentist",
  "name": "Anish Dental",
  "url": "https://anishdental.in/",
  "email": "anishdentalhospital@gmail.com",
  "telephone": "+917396256474",
  "alternateName": "Anish Multispeciality Dental Hospital",
  "hasMap": "https://www.google.com/maps/search/?api=1&query=Anish+Dental+Kakinada",
  "geo": { "@type": "GeoCoordinates", "latitude": 16.9700312, "longitude": 82.2400098 },
  "employee": [
    { "@type": "Person", "name": "Dr. Anish Kumar Lagisetti", "jobTitle": "Endodontist" },
    { "@type": "Person", "name": "Dr. Puja Devi Lagisetti", "jobTitle": "Paedodontist" }
  ],
  "priceRange": "₹₹",
  "medicalSpecialty": "Dentistry",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "1st Floor, Kokila Junction, RTC Complex Rd, above Vantillu, beside Carewell Hospital, G O Colony",
    "addressLocality": "Kakinada",
    "addressRegion": "Andhra Pradesh",
    "postalCode": "533003",
    "addressCountry": "IN"
  },
  "areaServed": {
    "@type": "City",
    "name": "Kakinada"
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": [
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday"
      ],
      "opens": "09:00",
      "closes": "21:00"
    },
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": "Sunday",
      "opens": "10:00",
      "closes": "12:00"
    }
  ],
  "sameAs": [
    "https://www.facebook.com/p/Anish-Dental-100071175949729/",
    "https://www.instagram.com/anish_dental/"
  ]
}
</script>

  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17599051962"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17599051962');
  <?php if (preg_match('/^G-[A-Z0-9]+$/D', $analytics_id)): ?>
  gtag('config', <?= json_encode($analytics_id) ?>);
  <?php endif; ?>
</script>    

<!-- Event snippet for Submit lead form conversion page -->
<script>
  gtag('event', 'conversion', {
      'send_to': 'AW-17599051962/qFfuCISFpKIdELrx8MdB',
      'value': 1.0,
      'currency': 'INR'
  });
</script>

</head>

<body>

   <!-- 1. TOP INFORMATION BAR -->
  <div class="top-bar-bg d-none d-lg-block">
    <div class="container-fluid px-lg-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between top-bar-content">

            <!-- Left Details (Location, Phone, Email) -->
            <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 gap-lg-4">
                <a href="https://share.google/fEYS5GnsmuhLRFoaB" target="_blank">
                    <div class="top-info-item">
                        <i class="fa-solid fa-location-dot icon-gold"></i>
                        <span>Kokila Junction, Kakinada</span>
                    </div>
                </a>
                <div class="top-info-item">
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:+917396256474">+91 73962 56474</a>
                </div>
                <div class="top-info-item">
                    <i class="fa-regular fa-envelope"></i>
                    <a href="mailto:anishdentalhospital@gmail.com">anishdentalhospital@gmail.com</a>
                </div>
            </div>

            <!-- Right Details (Timing & Social Icons) -->
            <div class="d-flex align-items-center justify-content-center gap-3 mt-1 mt-lg-0">
                <div class="top-info-item">
                    <i class="fa-regular fa-clock"></i>
                    <span>Mon - Sat: 9:00 AM - 9:00 PM</span>
                </div>
                <div class="social-icons d-flex align-items-center">
                     <a href="https://www.facebook.com/p/Anish-Dental-100071175949729/" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/anish_dental/" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://api.whatsapp.com/send?phone=917396256474" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="marquee-section">
    <marquee behavior="" direction="" class="top-info-item d-block d-lg-none">
        <div class="top-info-item">
            <i class="fa-solid fa-location-dot icon-gold"></i>
            <span>Kokila Junction, Kakinada</span>
        </div>
        &nbsp; &nbsp; / &nbsp; &nbsp;
        <div class="top-info-item">
            <i class="fa-solid fa-phone"></i>
            <a href="tel:+917396256474" style="color:white">+91 73962 56474</a>
        </div>
        &nbsp; &nbsp; / &nbsp; &nbsp;
        <div class="top-info-item">
            <i class="fa-regular fa-envelope"></i>
            <a href="mailto:anishdentalhospital@gmail.com" style="color:white">anishdentalhospital@gmail.com</a>
        </div>
    </marquee>
</div>

<!-- 2. MAIN NAVIGATION BAR -->
<nav class="navbar navbar-expand-lg main-header-navbar sticky-top">
    <div class="container-fluid px-lg-5">

        <!-- Brand Logo & Title
        <a class="brand-logo-container" href="#">
            <div class="d-flex align-items-center logo-section">
                <img src="./assets/img/Anish Logo 1224 X 260@3x.webp" alt="logo" height="48">
            </div>
        </a> -->
        <div class="anish_reusable_logo anish_reusable_logo_header">

        <img
            src="./assets/img/Anish Logo 1224 X 260@3x.webp"
            alt="Anish Dental"
            class="anish_reusable_logo_source"
        >

        <canvas
            class="anish_reusable_logo_canvas">
        </canvas>

    </div>

         
        <!-- Mobile Responsive Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#anishHeaderNav" aria-controls="anishHeaderNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse justify-content-end" id="anishHeaderNav">
            <ul class="navbar-nav align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">HOME</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">ABOUT US</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link" href="treatments.php">TREATMENTS</a>
                    <!-- <ul class="dropdown-menu border-0 shadow" aria-labelledby="treatmentsMenu">
                        <li><a class="dropdown-item" href="root-canal.php">Root Canal Treatment</a></li>
                        <li><a class="dropdown-item" href="dental-implants.php">Dental Implants</a></li>
                        <li><a class="dropdown-item" href="teeth-whitening.php">Teeth Whitening</a></li>
                        <li><a class="dropdown-item" href="aligners.php">Aligners</a></li>
                    </ul> -->
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="doctor.php">DOCTORS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gallery.php">GALLERY</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="blog.php">BLOGS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="happy-smile.php">HAPPY SMILE</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">CONTACT US</a>
                </li>
            </ul>

            <!-- Book Appointment Button -->
            <a href="appointment.php" class="btn-appointment-custom">
                <i class="fa-regular fa-calendar-days"></i> BOOK APPOINTMENT
            </a>
        </div>

    </div>
</nav>



<?php
http_response_code(404);
$page_title = 'Page not found | Anish Dental';
$page_description = 'Find dental treatments or contact Anish Dental in Kakinada.';
$page_url = 'https://anishdental.in/404.php';
$page_base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
include __DIR__ . '/header.php';
?>
<main class="container text-center py-5">
    <h1 class="mb-4">This page is not available</h1>
    <div class="d-flex justify-content-center flex-wrap gap-3">
        <a class="btn-appointment-custom" href="./">Home</a>
        <a class="btn-appointment-custom" href="treatments.php">Treatments</a>
        <a class="btn-appointment-custom" href="contact.php">Contact</a>
    </div>
</main>
<?php include __DIR__ . '/footer.php'; ?>

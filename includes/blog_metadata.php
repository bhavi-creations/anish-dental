<?php
// Public blog URLs use the English title and numeric ID, even on older databases without a slug.
function blogSlug(array $blog): string
{
    $base = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', strip_tags($blog['title'])), '-'));
    return ($base !== '' ? $base . '-' : '') . $blog['id'];
}

function blogTopic(string $slug): ?array
{
    static $topics = [
        'root-canal-treatment-in-kakinada-signs-procedure-benefits-recovery-7' => [
            'description' => "Tooth pain that keeps coming back? Learn the signs that may mean a root canal is needed, how it is done, and how to care for the tooth later.",
            'treatment' => 'root-canal-treatment-in-kakinada.php',
            'label' => 'root canal treatment at Anish Dental',
        ],
        '7-things-you-must-know-before-starting-invisalign-6' => [
            'description' => "Before you start Invisalign, know about daily wearing time, attachments, eating, speech, cleaning and retainers.",
            'treatment' => 'clear-aligners-treatment-in-kakinada.php',
            'label' => 'clear aligners at Anish Dental',
        ],
        'professional-dental-cleaning-why-regular-scaling-matters-for-your-oral-health-5' => [
            'description' => "Does scaling damage enamel? How often do you need it? Simple answers about professional teeth cleaning, tartar and bleeding gums.",
            'treatment' => 'general-dentistry-treatment-in-kakinada.php',
            'label' => 'dental check-ups and cleaning at Anish Dental',
        ],
        'missing-a-tooth-know-your-dental-replacement-options-4' => [
            'description' => "Lost a tooth? Compare dental bridges and dental implants, and see what your dentist checks before suggesting one.",
            'treatment' => 'dental-bridge-treatment-in-kakinada.php',
            'label' => 'dental bridges at Anish Dental',
        ],
    ];
    return $topics[$slug] ?? null;
}

function blogDescription(array $blog): string
{
    $description = trim($blog['meta_description'] ?? '');
    if ($description !== '') {
        return $description;
    }
    $topic = blogTopic(blogSlug($blog));
    if ($topic) {
        return $topic['description'];
    }

    $summary = html_entity_decode(strip_tags($blog['main_content']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $summary = trim(preg_replace('/\s+/u', ' ', $summary));
    return mb_substr($summary ?: strip_tags($blog['title']), 0, 160);
}

function blogImageUrl(?string $filename): string
{
    $name = basename(str_replace('\\', '/', $filename ?? ''));
    if (preg_match('/^([a-f0-9]+_[0-9]+)\.png$/i', $name, $matches)) {
        $optimized = 'assets/img/articles/' . $matches[1] . '.jpg';
        if (is_file(__DIR__ . '/../' . $optimized)) {
            return $optimized;
        }
    }

    if ($name !== '' && is_file(__DIR__ . '/../admin/uploads/photos/' . $name)) {
        return 'admin/uploads/photos/' . rawurlencode($name);
    }

    return 'assets/img/blogs-img.webp';
}

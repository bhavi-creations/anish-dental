<?php
// Use the same text for the visible content and the search engine data.
function renderFaq(array $questions, bool $accordion = true): void
{
    $entities = [];
    foreach ($questions as $question => $answer) {
        $entities[] = [
            '@type' => 'Question',
            'name' => $question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
        ];
        if ($accordion): ?>
            <div class="rootcanal_fifth_section_faq_item">
                <button type="button" class="faq_question_row" onclick="toggleFAQ(this)" aria-expanded="false">
                    <span class="rootcanal_fifth_section_faq_question"><?= htmlspecialchars($question) ?></span>
                    <span class="rootcanal_fifth_section_faq_plus" aria-hidden="true">+</span>
                </button>
                <div class="faq_answer"><?= htmlspecialchars($answer) ?></div>
            </div>
        <?php else: ?>
            <h3 class="h5 mt-4"><?= htmlspecialchars($question) ?></h3>
            <p><?= htmlspecialchars($answer) ?></p>
        <?php endif;
    }
    ?>
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $entities,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
    </script>
    <?php
}

function renderTreatmentPath(string $name, string $pageUrl): void
{
    ?>
    <nav class="container small py-2" aria-label="Page path">
        <a href="./">Home</a> / <a href="treatments.php">Treatments</a> /
        <span aria-current="page"><?= htmlspecialchars($name) ?></span>
    </nav>
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://anishdental.in/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Treatments', 'item' => 'https://anishdental.in/treatments.php'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $name, 'item' => $pageUrl],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
    </script>
    <?php
}

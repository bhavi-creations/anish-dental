<?php
// Run once before using the new admin fields, e.g. php database/migrate_blog_descriptions.php localhost
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (!in_array($argv[1] ?? '', ['localhost', 'anishdental.in'], true)) {
    exit("Specify the site host (localhost or anishdental.in).\n");
}
$_SERVER['SERVER_NAME'] = $argv[1];
require __DIR__ . '/../db.connection/db_connection.php';
require __DIR__ . '/../includes/blog_metadata.php';

if (!$conn->query("SHOW COLUMNS FROM blogs LIKE 'meta_description'")->num_rows) {
    $conn->query('ALTER TABLE blogs ADD COLUMN meta_description VARCHAR(320) NULL');
    echo "Added blogs.meta_description.\n";
}

// Match on the complete public slug, so unrelated local articles with the same ID are untouched.
$rows = $conn->query("SELECT id, title FROM blogs WHERE meta_description IS NULL OR meta_description = ''");
$update = $conn->prepare("UPDATE blogs SET meta_description = ? WHERE id = ? AND (meta_description IS NULL OR meta_description = '')");
$updated = 0;
while ($row = $rows->fetch_assoc()) {
    $topic = blogTopic(blogSlug($row));
    if ($topic) {
        $update->bind_param('si', $topic['description'], $row['id']);
        $update->execute();
        $updated += $update->affected_rows;
    }
}
echo "Filled $updated matching article descriptions.\n";

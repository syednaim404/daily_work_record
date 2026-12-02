
<?php
include 'connect.php';
include 'function.php';
include 'basicinfo.php';
include 'header.php';
include 'navbar.php';
?>

<?php
$media = get_posts(
    'gallery',
    'id, title, album, category, alt, file',
    '',
    '',
    array()
);

$gallery = [];

while ($row = mysqli_fetch_array($media['query'])) {
    $gallery[] = [
        'title'    => $row['title'],
        'album'    => $row['album'],
        'category' => $row['category'],
        'alt'      => $row['alt'],
        'file'     => $row['file'],
    ];
}
?>

<!-- Gallery Heading -->
<section class="py-5 text-center">
    <div class="container">
        <span class="badge bg-primary rounded-pill px-3 py-2">
            Our Collection
        </span>

        <h1 class="display-5 fw-bold mt-3">Photo Gallery</h1>

        <p class="text-secondary">
            Explore our beautiful collection of Govt. Syed Hatem Ali College photos.
        </p>
    </div>
</section>

<!-- Campus Gallery -->
<div class="campus-gallery" id="gallery">
    <div class="container">
        <div class="gallery-grid">

            <?php foreach ($gallery as $index => $item): ?>

                <div class="gallery-item" data-index="<?= $index ?>">
                    <div style="width: 100%; height: 100%;">

                        <img
    src="view-file.php?file=<?= rawurlencode($item['file']); ?>"
    alt="<?= htmlspecialchars($item['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
>
                    </div>

                    <div class="gallery-overlay">
                        <h6><?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h6>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

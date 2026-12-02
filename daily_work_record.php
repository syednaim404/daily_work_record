
<?php
include 'connect.php';
include 'function.php';
include 'basicinfo.php';
include 'header.php';
include 'navbar.php';

// ================= Gallery Data =================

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
        'id'       => $row['id'],
        'title'    => $row['title'],
        'album'    => $row['album'],
        'category' => $row['category'],
        'alt'      => $row['alt'],
        'file'     => $row['file'],
    ];
}

// ================= Album Data =================

$albums = [];

foreach ($gallery as $item) {

    $album_name = trim($item['album']);

    if ($album_name == '') {
        $album_name = 'Other Photos';
    }

    if (!isset($albums[$album_name])) {

        $albums[$album_name] = [
            'name'   => $album_name,
            'cover'  => $item['file'],
            'total'  => 0,
            'images' => []
        ];
    }

    $albums[$album_name]['total']++;

    $albums[$album_name]['images'][] = $item;
}

// ================= Selected Album =================

$selected_album = isset($_GET['album'])
    ? trim($_GET['album'])
    : '';

$selected_images = [];

$show_album = (
    $selected_album != '' &&
    isset($albums[$selected_album])
);

if ($show_album) {
    $selected_images = $albums[$selected_album]['images'];
}

?>

<!-- ================= Gallery Heading ================= -->

<section class="py-5 text-center">
    <div class="container">

        <span class="badge bg-primary rounded-pill px-3 py-2">
            Our Collection
        </span>

        <h1 class="display-5 fw-bold mt-3">
            Photo Gallery
        </h1>

        <p class="text-secondary">
            Explore our beautiful collection of Govt. Syed Hatem Ali College photos.
        </p>

    </div>
</section>


<!-- ================= Album Folder View ================= -->

<?php if (!$show_album): ?>

<section class="pb-5">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4 class="fw-bold mb-0">
                <i class="fa-solid fa-folder-open text-warning me-2"></i>
                Photo Albums
            </h4>

            <span class="text-secondary">
                <?= count($albums); ?> Albums
            </span>

        </div>

        <div class="row g-4">

            <?php foreach ($albums as $album): ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <a
                        href="gallery.php?album=<?= rawurlencode($album['name']); ?>"
                        class="text-decoration-none"
                    >

                        <div class="gallery-folder">

                            <!-- Folder Tab -->
                            <div class="folder-tab"></div>

                            <!-- Folder Body -->
                            <div class="folder-body">

                                <!-- Folder Preview -->
                                <div class="folder-preview">

                                    <img
                                        src="view-file.php?file=<?= rawurlencode($album['cover']); ?>"
                                        alt="<?= htmlspecialchars($album['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                    >

                                    <div class="folder-icon">
                                        <i class="fa-solid fa-folder-open"></i>
                                    </div>

                                </div>

                                <!-- Folder Information -->
                                <div class="folder-info">

                                    <h6>
                                        <?= htmlspecialchars($album['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </h6>

                                    <span>
                                        <i class="fa-solid fa-images me-1"></i>
                                        <?= $album['total']; ?> Photos
                                    </span>

                                </div>

                            </div>

                        </div>

                    </a>

                </div>

            <?php endforeach; ?>

            <?php if (empty($albums)): ?>

                <div class="col-12 text-center py-5">

                    <i class="fa-solid fa-folder-open fa-3x text-secondary mb-3"></i>

                    <h5>No Albums Found</h5>

                </div>

            <?php endif; ?>

        </div>

    </div>
</section>


<!-- ================= Album Image Gallery ================= -->

<?php else: ?>

<div class="campus-gallery pb-5" id="gallery">

    <div class="container">

        <!-- Album Header -->

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>

                <a href="gallery.php" class="btn btn-outline-primary btn-sm mb-3">

                    <i class="fa-solid fa-arrow-left me-1"></i>
                    All Albums

                </a>

                <h4 class="fw-bold mb-1">

                    <i class="fa-solid fa-folder-open text-warning me-2"></i>

                    <?= htmlspecialchars($selected_album, ENT_QUOTES, 'UTF-8'); ?>

                </h4>

                <p class="text-secondary mb-0">
                    <?= count($selected_images); ?> Photos
                </p>

            </div>

        </div>


        <!-- Gallery Grid -->

        <div class="gallery-grid">

            <?php foreach ($selected_images as $index => $item): ?>

                <div class="gallery-item" data-index="<?= $index ?>">

                    <div style="width: 100%; height: 100%;">

                        <img
                            src="view-file.php?file=<?= rawurlencode($item['file']); ?>"
                            alt="<?= htmlspecialchars($item['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        >

                    </div>

                    <div class="gallery-overlay">

                        <h6>
                            <?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                        </h6>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>


        <?php if (empty($selected_images)): ?>

            <div class="text-center py-5">
                <h5>No Photos Found In This Album</h5>
            </div>

        <?php endif; ?>

    </div>

</div>


<!-- ================= Image Lightbox ================= -->

<div id="galleryLightbox" class="gallery-lightbox">

    <!-- Close Button -->
    <button type="button" class="lightbox-close" onclick="closeLightbox()">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <!-- Previous Button -->
    <button type="button" class="lightbox-prev" onclick="changeImage(-1)">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <!-- Image Content -->
    <div class="lightbox-content">

        <img id="lightboxImage" src="" alt="">

        <div class="lightbox-caption">

            <h6 id="lightboxTitle"></h6>

            <span id="lightboxCounter"></span>

        </div>

    </div>

    <!-- Next Button -->
    <button type="button" class="lightbox-next" onclick="changeImage(1)">
        <i class="fa-solid fa-chevron-right"></i>
    </button>

</div>

<?php endif; ?>


<!-- ================= All CSS ================= -->

<style>

/* ================= Folder Design ================= */

.gallery-folder {
    position: relative;
    padding-top: 12px;
    transition: 0.3s ease;
}

.folder-tab {
    width: 38%;
    height: 13px;
    background: #e9ad35;
    border-radius: 7px 7px 0 0;
    margin-left: 12px;
    position: relative;
    z-index: 1;
}

.folder-body {
    background: #ffc94d;
    padding: 7px;
    border-radius: 5px 10px 10px 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.10);
    transition: 0.3s ease;
}

.folder-preview {
    position: relative;
    height: 145px;
    overflow: hidden;
    border-radius: 6px;
    background: #fff;
}

.folder-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s ease;
}

.folder-icon {
    position: absolute;
    right: 10px;
    bottom: 10px;
    font-size: 27px;
    color: #fff;
    background: rgba(0, 0, 0, 0.45);
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
}

.folder-info {
    padding: 12px 7px 8px;
}

.folder-info h6 {
    color: #292929;
    font-weight: 700;
    font-size: 15px;
    margin-bottom: 5px;
    overflow-wrap: anywhere;
}

.folder-info span {
    color: #674d1d;
    font-size: 12px;
}

.gallery-folder:hover {
    transform: translateY(-6px);
}

.gallery-folder:hover .folder-body {
    background: #ffbd2e;
    box-shadow: 0 10px 22px rgba(0, 0, 0, 0.15);
}

.gallery-folder:hover .folder-preview img {
    transform: scale(1.06);
}


/* ================= Image Lightbox ================= */

.gallery-lightbox {
    display: none;
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    z-index: 99999;
    align-items: center;
    justify-content: center;
    padding: 60px 70px;
}

.gallery-lightbox.active {
    display: flex;
}

.lightbox-content {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.lightbox-content img {
    max-width: 100%;
    max-height: calc(100% - 65px);
    object-fit: contain;
    border-radius: 5px;
}

.lightbox-caption {
    color: #fff;
    text-align: center;
    padding-top: 15px;
}

.lightbox-caption h6 {
    margin-bottom: 5px;
    font-size: 16px;
}

.lightbox-caption span {
    color: #bbb;
    font-size: 13px;
}


/* ================= Lightbox Buttons ================= */

.lightbox-close,
.lightbox-prev,
.lightbox-next {
    position: absolute;
    border: none;
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    font-size: 20px;
    cursor: pointer;
    transition: 0.3s;
    z-index: 2;
}

.lightbox-close:hover,
.lightbox-prev:hover,
.lightbox-next:hover {
    background: #0d6efd;
}

.lightbox-close {
    top: 20px;
    right: 25px;
}

.lightbox-prev {
    left: 20px;
}

.lightbox-next {
    right: 20px;
}


/* ================= Mobile Responsive ================= */

@media(max-width: 576px) {

    .gallery-lightbox {
        padding: 55px 45px;
    }

    .lightbox-prev {
        left: 5px;
    }

    .lightbox-next {
        right: 5px;
    }

    .lightbox-close {
        right: 12px;
        top: 12px;
    }

    .lightbox-prev,
    .lightbox-next,
    .lightbox-close {
        width: 38px;
        height: 38px;
        font-size: 16px;
    }

}

</style>


<!-- ================= All JavaScript ================= -->

<?php if ($show_album): ?>

<script>

// ================= Gallery Lightbox =================

const galleryItems = document.querySelectorAll('.gallery-item');

const lightbox = document.getElementById('galleryLightbox');
const lightboxImage = document.getElementById('lightboxImage');
const lightboxTitle = document.getElementById('lightboxTitle');
const lightboxCounter = document.getElementById('lightboxCounter');

let currentImage = 0;

const galleryImages = [];


// Collect Gallery Images

galleryItems.forEach((item, index) => {

    const img = item.querySelector('img');
    const title = item.querySelector('.gallery-overlay h6');

    galleryImages.push({
        src: img.src,
        alt: img.alt,
        title: title ? title.textContent.trim() : ''
    });

    item.style.cursor = 'pointer';

    item.addEventListener('click', function () {
        openLightbox(index);
    });

});


// Open Lightbox

function openLightbox(index) {

    currentImage = index;

    showLightboxImage();

    lightbox.classList.add('active');

    document.body.style.overflow = 'hidden';

}


// Show Current Image

function showLightboxImage() {

    if (!galleryImages.length) return;

    const image = galleryImages[currentImage];

    lightboxImage.src = image.src;
    lightboxImage.alt = image.alt;

    lightboxTitle.textContent = image.title;

    lightboxCounter.textContent =
        (currentImage + 1) + ' / ' + galleryImages.length;

}


// Next / Previous Image

function changeImage(direction) {

    if (!galleryImages.length) return;

    currentImage += direction;

    if (currentImage >= galleryImages.length) {
        currentImage = 0;
    }

    if (currentImage < 0) {
        currentImage = galleryImages.length - 1;
    }

    showLightboxImage();

}


// Close Lightbox

function closeLightbox() {

    lightbox.classList.remove('active');

    document.body.style.overflow = '';

}


// Keyboard Controls

document.addEventListener('keydown', function (e) {

    if (!lightbox.classList.contains('active')) return;

    if (e.key === 'ArrowRight') {
        changeImage(1);
    }

    if (e.key === 'ArrowLeft') {
        changeImage(-1);
    }

    if (e.key === 'Escape') {
        closeLightbox();
    }

});


// Close When Clicking Outside Image

lightbox.addEventListener('click', function (e) {

    if (e.target === lightbox) {
        closeLightbox();
    }

});


// Mobile Swipe Support

let touchStartX = 0;
let touchEndX = 0;

lightbox.addEventListener('touchstart', function (e) {

    touchStartX = e.changedTouches[0].screenX;

}, { passive: true });


lightbox.addEventListener('touchend', function (e) {

    touchEndX = e.changedTouches[0].screenX;

    let difference = touchStartX - touchEndX;

    if (Math.abs(difference) > 50) {

        if (difference > 0) {
            changeImage(1);
        } else {
            changeImage(-1);
        }

    }

}, { passive: true });

</script>

<?php endif; ?>


<?php include 'footer.php'; ?>

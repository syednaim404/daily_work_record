<!-- Slider & Gallery Section Start  -->
<?php
$media = get_posts(
    'gallery',
    'file, category, alt',
    '',
    'category IN (?, ?)',
    array('Slide', 'Gallery')
);

$slide   = [];
$gallery = [];

while ($row = mysqli_fetch_array($media['query'])) {

    if ($row['category'] == 'Slide') {
        $slide[] = [
            'file'  => $row['file'],
            'alt'   => $row['alt'],
        ];
    }
    if ($row['category'] == 'Gallery') {
        $gallery[] = [
            'file'  => $row['file'],
            'alt'   => $row['alt'],
        ];
    }
}
?>


<!-- Principal & Vice-Principal Section Start  -->
<?php
$data = get_posts(
    'ckpost',
    'id, category, extra, tumbnail, url_title',
    '',
    'url_title IN (?, ?)',
    array('principal_message', 'vice_principal_message')
);

$principal      = [];
$vice_principal = [];

while ($row = mysqli_fetch_assoc($data['query'])) {

    if ($row['url_title'] == 'principal_message') {
        $principal = $row;
    }
    if ($row['url_title'] == 'vice_principal_message') {
        $vice_principal = $row;
    }
}
?>


<!-- Notice Section Start -->
<?php
$notice = get_posts(
    'notices',
    'nid, file, name, type, date',
    '',
    'type IN (?, ?)',
    array('General Notice', 'Office Order'),
    '',
    '',
    'date DESC'
);

$all_notice     = [];
$general_notice = [];
$office_order   = [];

while ($row = mysqli_fetch_assoc($notice['query'])) {

    $all_notice[] = [
        'id'   => $row['id'],
        'file' => $row['file'],
        'name' => $row['name'],
        'type' => $row['type'],
        'date' => $row['date'],
    ];

    if ($row['type'] == 'General Notice') {
        $general_notice[] = [
            'id'   => $row['id'],
            'file' => $row['file'],
            'name' => $row['name'],
            'type' => $row['type'],
            'date' => $row['date'],
        ];
    }

    if ($row['type'] == 'Office Order') {
        $office_order[] = [
            'id'   => $row['id'],
            'file' => $row['file'],
            'name' => $row['name'],
            'type' => $row['type'],
            'date' => $row['date'],
        ];
    }
}

?>


<!-- Teacher Section Start -->
<?php
$teachers = get_posts(
    'teachers',
    'name, designation, subject, photo, status, actype, seniority',
    '',
    'actype = ? AND status = ?',
    array('teacher', 'Active'),
    '',
    '',
    'seniority ASC'
);

$teacher_list = [];

while ($row = mysqli_fetch_assoc($teachers['query'])) {
    $teacher_list[] = [
        'name'        => $row['name'],
        'designation' => $row['designation'],
        'subject'     => $row['subject'],
        'photo'       => $row['photo'],
        'status'      => $row['status'],
        'actype'      => $row['actype'],
        'seniority'   => $row['seniority'],
    ];
}
?>


<!-- Scroll-Text, Emergency-Number, Important-links, Info-Cards,  Section -->
<?php
$card_categories = array(
    'Admission',
    'Examination',
    'Form Fill-up',
    'Academic',
    
    'Citizen Charter',
    'Career Development',
    'Blood Donors Club',
    'Footer Notice',
    'Statistics'
);
$emergency_category = 'Emergency Numbers';
$links_category     = 'Important Links';
$scroll_category    = 'Scroll Text';

$category_items     = array_merge($card_categories, array($emergency_category, $links_category, $scroll_category));

$category_icons = array(
    'Admission'                  => 'bi-mortarboard-fill',
    'Examination'                => 'bi-journal-check',
    'Form Fill-up'               => 'bi-file-earmark-text',
    'Academic'                   => 'bi-book-half',
  
    'Citizen Charter'             => 'bi-shield-check',
    'Career Development'          => 'bi-briefcase-fill',
    'Blood Donors Club'           => 'bi-droplet-fill',
    'Footer Notice'               => 'bi-shield-check',
    'Statistics'                  => 'bi-bar-chart-line',
);

$placeholders = implode(', ', array_fill(0, count($category_items), '?'));

$special_div = get_posts(
    'special_div',
    'id, category, title, title_bn, show_item, url, status, this_order',
    '',
    "category IN ($placeholders)",
    $category_items
);

$grouped = array_fill_keys($category_items, []);

while ($row = mysqli_fetch_array($special_div['query'])) {


    if (isset($grouped[$row['category']])) {
        $grouped[$row['category']][] = [
            'id'         => $row['id'],
            'title'      => $row['title'],
            'title_bn'   => $row['title_bn'],
            'url'        => $row['url'],
            'status'     => $row['status'],
            'this_order' => (int)$row['this_order'],
        ];
    }
}

foreach ($grouped as $cat => $items) {
    usort($items, function ($a, $b) {
        return $a['this_order'] <=> $b['this_order'];
    });
    $grouped[$cat] = $items;
}

function bn_digits($str)
{
    return strtr($str, array(
        '0' => '০',
        '1' => '১',
        '2' => '২',
        '3' => '৩',
        '4' => '৪',
        '5' => '৫',
        '6' => '৬',
        '7' => '৭',
        '8' => '৮',
        '9' => '৯',
    ));
}
$emergency_items = $grouped[$emergency_category];
$important_links = $grouped[$links_category];
$scroll_items    = $grouped[$scroll_category];
?>

<!-- ===================== Hero Slider ===================== -->
<div class="hero-section" id="home">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

        <!-- Indicators (স্লাইডের সংখ্যা অনুযায়ী) -->
        <div class="carousel-indicators">
            <?php foreach ($slide as $index => $item): ?>
                <button type="button"
                    data-bs-target="#heroCarousel"
                    data-bs-slide-to="<?= $index ?>"
                    class="<?= $index === 0 ? 'active' : '' ?>"></button>
            <?php endforeach; ?>
        </div>

        <!-- Slides -->
        
        <div class="carousel-inner">
            <?php foreach ($slide as $index => $item): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <img
    src="view-file.php?file=<?= rawurlencode($item['file']); ?>"
    alt="<?= htmlspecialchars($item['alt'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
>
                </div>
            <?php endforeach; ?>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>


<!-- Notice Update Bar -->
<?php if (!empty($scroll_items)): ?>
    <div class="notice-update">
        <div class="container">
            <div class="notice-scroll">
                <strong>NOTICE UPDATE:</strong>&nbsp;&nbsp;
                <span>
                    <?php foreach ($scroll_items as $index => $item): ?>
                        <?php
                        $text = $item['title_bn'] ?: $item['title'];
                        $link = trim((string)$item['url']);
                        ?>
                        <?php if ($index > 0): ?> | <?php endif; ?>
                        <?php if ($link !== ''): ?>
                            <a href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>" style="color:inherit;text-decoration:none;"><?= htmlspecialchars($text, ENT_QUOTES, 'UTF-8') ?></a>
                        <?php else: ?>
                            <?= htmlspecialchars($text, ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </span>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Notice Board -->
<div class="notice-board" id="notice">
    <div class="container">
        <div class="row">
            <div class="col-md-8">

                <div class="section-title">NOTICE BOARD</div>

                <div class="notice-filters">
                    <button class="notice-filter-btn active" data-filter="all">All</button>
                    <button class="notice-filter-btn" data-filter="general-notice">General Notice</button>
                    <button class="notice-filter-btn" data-filter="office-order">Office Order</button>


                </div>

                <div class="notice-list">

                    <?php foreach ($all_notice as $item) :
                        $timestamp = strtotime($item['date']);
                        $day = date('d', $timestamp);
                        $month = date('M Y', $timestamp);
                    ?>

                        <div class="notice-item p-2" data-category="news">

                            <div class="notice-date p-1">
                                <span class="day fs-5">
                                    <?= $day; ?>
                                </span>

                                <span class="month small">
                                    <?= $month; ?>
                                </span>
                            </div>

                            <div class="notice-content">
                                <h5 class="fs-6 lh-sm mb-1">
                                    <?= htmlspecialchars($item['name']); ?>
                                </h5>

                                <a href="view-file.php?file=<?= urlencode($item['file']); ?>"
                                    target="_blank"
                                    class="notice-badge small text-decoration-none">
                                    READ MORE
                                </a>
                            </div>

                        </div>

                    <?php endforeach; ?>
                </div>
            </div>


            <div class="col-md-4">

                <!-- Principal -->
                <div class="message-card">
                    <div class="message-avatar">
                        <img src="<?= !empty($principal['tumbnail']) ? htmlspecialchars($principal['tumbnail'], ENT_QUOTES, 'UTF-8') : 'https://cdn.pixabay.com/photo/2023/02/18/11/00/icon-7797704_1280.png'; ?>"
                            alt="Principal">
                    </div>

                    <h6 class="text-secondary">
                        <?= htmlspecialchars($principal['extra'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                    </h6>

                    <a href="single.php?action=<?= htmlspecialchars($principal['url_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="text-decoration-none">
                        <div class="message-title text-uppercase">
                            Principal <i class="fa-solid fa-arrow-right"></i>
                        </div>
                    </a>
                </div>

                <!-- Vice Principal -->
                <div class="message-card">
                    <div class="message-avatar ">
                        <img src="<?= !empty($vice_principal['tumbnail']) ? htmlspecialchars($vice_principal['tumbnail'], ENT_QUOTES, 'UTF-8') : 'https://cdn.pixabay.com/photo/2023/02/18/11/00/icon-7797704_1280.png'; ?>"
                            alt="Vice Principal">
                    </div>

                    <h6 class="text-secondary">
                        <?= htmlspecialchars($vice_principal['extra'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                    </h6>

                    <a href="single.php?action=<?= htmlspecialchars($vice_principal['url_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="text-decoration-none">
                        <div class="message-title text-uppercase">
                            Vice Principal <i class="fa-solid fa-arrow-right"></i>
                        </div>
                    </a>
                </div>

                <!-- Social Media -->
                <div class="social-media d-flex justify-content-center gap-2">
                    <a href="<?= htmlspecialchars($fbpage ?? '#', ENT_QUOTES, 'UTF-8'); ?>"
                        class="btn btn-primary w-50">
                        <i class="bi bi-facebook"></i> Facebook
                    </a>

                    <a href="#"
                        class="btn btn-danger w-50">
                        <i class="bi bi-youtube"></i> YouTube
                    </a>
                </div>

            </div>



        </div>
    </div>


<!-- Info Cards Grid -->
<div class="info-cards" id="academics">
    <div class="container">
        <div class="row">

            <!-- Academic Info Cards -->
            <div class="col-md-8">
                <div class="container">
                    <div class="row">

                        <?php foreach ($card_categories as $category): ?>
                            <?php $items = $grouped[$category]; ?>
                            <?php if (empty($items)) continue; ?>

                            <div class="col-md-4 info-card-item">
                                <div class="info-card">

                                    <div class="info-card-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 60">
                                            <circle cx="30" cy="30" r="25" fill="#4CAF50" />
                                            <rect x="20" y="15" width="20" height="25" fill="white" rx="2" />
                                            <rect x="23" y="20" width="5" height="5" fill="#4CAF50" />
                                            <rect x="32" y="20" width="5" height="5" fill="#4CAF50" />
                                            <rect x="23" y="28" width="5" height="5" fill="#4CAF50" />
                                            <rect x="32" y="28" width="5" height="5" fill="#4CAF50" />
                                        </svg>

                                        <i class="bi <?= htmlspecialchars($category_icons[$category] ?? 'bi-bus-front', ENT_QUOTES, 'UTF-8') ?>"></i>
                                    </div>

                                    <h4><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></h4>

                                    <ul>
                                        <?php foreach ($items as $item): ?>
                                            <li>
                                                <a href="<?= htmlspecialchars($item['url'] ?: '#', ENT_QUOTES, 'UTF-8') ?>">
                                                    <?= htmlspecialchars($item['title_bn'] ?: $item['title'], ENT_QUOTES, 'UTF-8') ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>

                                </div>
                            </div>

                        <?php endforeach; ?>

                        <!-- See More / See Less Button -->
                        <div class="col-12 text-center mt-4" id="seeMoreContainer">
                            <button type="button" id="seeMoreBtn" class="btn btn-primary px-4">
                                See More <i class="bi bi-chevron-down ms-1"></i>
                            </button>
                        </div>

                    </div>
                </div>
            </div>


            <!-- Right Sidebar -->
            <div class="col-md-4">

                <!-- Emergency Numbers -->
                <?php if (!empty($emergency_items)): ?>
                    <div class="sidebar-item">
                        <h5>
                            <i class="fas fa-video me-2"></i>জরুরি নম্বর
                        </h5>

                        <?php foreach ($emergency_items as $item): ?>
                            <?php
                            $number = preg_replace('/^tel:/', '', $item['url']);
                            ?>

                            <div class="d-flex justify-content-between py-2 border-bottom">

                                <span>
                                    <?= htmlspecialchars($item['title_bn'] ?: $item['title'], ENT_QUOTES, 'UTF-8') ?>
                                </span>

                                <strong class="text-primary">
                                    <a href="tel:<?= htmlspecialchars($number, ENT_QUOTES, 'UTF-8') ?>"
                                       class="text-decoration-none">

                                        <?= htmlspecialchars(bn_digits($number), ENT_QUOTES, 'UTF-8') ?>

                                    </a>
                                </strong>

                            </div>
                        <?php endforeach; ?>

                    </div>
                <?php endif; ?>


                <!-- Important Links -->
                <?php if (!empty($important_links)): ?>
                    <div class="sidebar-item">

                        <h5>
                            <i class="bi bi-link-45deg me-2"></i>জরুরি লিংক
                        </h5>

                        <?php foreach ($important_links as $item): ?>
                            <a href="<?= htmlspecialchars($item['url'] ?: '#', ENT_QUOTES, 'UTF-8') ?>"
                               class="d-block py-2 border-bottom text-decoration-none">

                                <i class="bi bi-arrow-right-circle text-primary me-2"></i>

                                <?= htmlspecialchars($item['title_bn'] ?: $item['title'], ENT_QUOTES, 'UTF-8') ?>

                            </a>
                        <?php endforeach; ?>

                    </div>
                <?php endif; ?>


                <!-- Video Gallery Section -->
                <div class="container-fluid p-3" style="background: #5b50a3; border-radius: 10px;">

                    <h4 class="text-white fw-bold mb-3">
                        <i class="fa-solid fa-video"></i>
                        Video Gallery
                    </h4>

                    <div class="youtube-container">
                        <iframe
                            src="https://www.youtube.com/embed/<?php echo htmlspecialchars($video_id); ?>"
                            title="YouTube Video"
                            allowfullscreen
                            loading="lazy">
                        </iframe>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>


<!-- See More / See Less JavaScript -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const cards = document.querySelectorAll(".info-card-item");
    const button = document.getElementById("seeMoreBtn");

    const initialCards = 6;
    let expanded = false;

    function showCards() {

        cards.forEach((card, index) => {

            if (expanded || index < initialCards) {
                card.style.display = "";
            } else {
                card.style.display = "none";
            }

        });

        if (cards.length <= initialCards) {
            button.style.display = "none";
        } else {
            button.style.display = "inline-block";

            button.innerHTML = expanded
                ? 'See Less <i class="bi bi-chevron-up ms-1"></i>'
                : 'See More <i class="bi bi-chevron-down ms-1"></i>';
        }

    }

    if (button) {

        button.addEventListener("click", function () {

            expanded = !expanded;

            showCards();

        });

        showCards();

    }

});
</script>

    <!-- Teachers Section -->
    <div class="teachers-section" id="faculty">
        <div class="container">
            <div class="section-title">Teachers</div>

            <div class="teacher-slider-wrap">
                <button class="slider-btn prev-btn" id="teacherPrev"><i class="fa fa-chevron-left"></i></button>

                <div class="teacher-slider">
                    <div class="teacher-track" id="teacherTrack">

                        <?php foreach ($teacher_list as $teacher) { ?>

                            <div class="teacher-slide">
                                <div class="teacher-card">

                                    <div class="teacher-avatar">
                                        <?php if (!empty($teacher['photo'])) { ?>
                                            <img
                                                src="<?= $default_file_location.htmlspecialchars($teacher['photo'], ENT_QUOTES, 'UTF-8'); ?>"
                                                alt="<?= htmlspecialchars($teacher['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                                style="width:100%;height:100%;object-fit:cover;">
                                        <?php } ?>
                                    </div>

                                    <div class="teacher-name">
                                        <?= htmlspecialchars($teacher['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </div>

                                    <div class="teacher-dept">
                                        Department:
                                        <?= htmlspecialchars($teacher['subject'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </div>

                                </div>
                            </div>

                        <?php } ?>



                        <!-- আরও শিক্ষক কার্ড যোগ করলে এখানে একইভাবে .teacher-slide দিয়ে বসবে -->

                    </div>
                </div>

                <button class="slider-btn next-btn" id="teacherNext"><i class="fa fa-chevron-right"></i></button>
            </div>
        </div>
    </div>

 
<!-- Campus Gallery -->
<style>
.gallery-item {
    cursor: pointer;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-modal {
    display: none;
    position: fixed;
    z-index: 99999;
    inset: 0;
    background: rgba(0, 0, 0, 0.9);
    align-items: center;
    justify-content: center;
}

.gallery-modal.show {
    display: flex;
}

.gallery-modal-content {
    text-align: center;
    max-width: 90%;
}

.gallery-modal-content img {
    max-width: 100%;
    max-height: 85vh;
    object-fit: contain;
}

.modal-caption {
    color: white;
    margin-top: 10px;
}

.modal-close,
.modal-prev,
.modal-next {
    position: absolute;
    color: white;
    font-size: 35px;
    cursor: pointer;
    user-select: none;
}

.modal-close {
    top: 10px;
    right: 25px;
}

.modal-prev {
    left: 20px;
}

.modal-next {
    right: 20px;
}
</style>

<div class="campus-gallery" id="gallery">
    <div class="container">
        <div class="section-title">CAMPUS GALLERY</div>

        <div class="gallery-grid">

            <?php foreach ($gallery as $index => $item): ?>
                <div class="gallery-item" data-index="<?= $index ?>">
                    <div style="width:100%;height:100%;">
                        <img
                            src="view-file.php?file=<?= rawurlencode($item['file']); ?>"
                            alt="<?= htmlspecialchars($item['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        >
                    </div>

                    <div class="gallery-overlay">
                        <h6><?= htmlspecialchars($item['alt'] ?? '', ENT_QUOTES, 'UTF-8') ?></h6>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

<!-- Gallery Modal -->
<div id="galleryModal" class="gallery-modal">

    <span class="modal-close">&times;</span>

    <span class="modal-prev">&#10094;</span>
    <span class="modal-next">&#10095;</span>

    <div class="gallery-modal-content">
        <img id="modalImage" src="" alt="Gallery Image">
        <div id="modalCaption" class="modal-caption"></div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const galleryItems = document.querySelectorAll('.gallery-item');
    const modal = document.getElementById('galleryModal');
    const modalImage = document.getElementById('modalImage');
    const modalCaption = document.getElementById('modalCaption');

    const closeBtn = document.querySelector('.modal-close');
    const prevBtn = document.querySelector('.modal-prev');
    const nextBtn = document.querySelector('.modal-next');

    let currentIndex = 0;

    const images = Array.from(galleryItems).map(item => ({
        src: item.querySelector('img').src,
        alt: item.querySelector('img').alt
    }));

    function showImage(index) {
        if (!images.length) return;

        currentIndex = (index + images.length) % images.length;

        modalImage.src = images[currentIndex].src;
        modalImage.alt = images[currentIndex].alt;
        modalCaption.textContent = images[currentIndex].alt;
    }

    galleryItems.forEach((item, index) => {
        item.addEventListener('click', function () {
            showImage(index);
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        });
    });

    nextBtn.addEventListener('click', function () {
        showImage(currentIndex + 1);
    });

    prevBtn.addEventListener('click', function () {
        showImage(currentIndex - 1);
    });

    closeBtn.addEventListener('click', function () {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    });

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });

    document.addEventListener('keydown', function (e) {
        if (!modal.classList.contains('show')) return;

        if (e.key === 'ArrowRight') {
            showImage(currentIndex + 1);
        }

        if (e.key === 'ArrowLeft') {
            showImage(currentIndex - 1);
        }

        if (e.key === 'Escape') {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });

});
</script>

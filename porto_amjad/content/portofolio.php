<?php


// ambil data portofolio dari database
$query = "SELECT * FROM portofolio ORDER BY dibuat_pada DESC";
$result = mysqli_query($koneksi, $query);
?>

<!-- Portfolio Section -->
<section id="portfolio" class="portfolio section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
        <p>Kumpulan project yang pernah saya buat.</p>
    </div><!-- End Section Title -->

    <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

            <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
                <li data-filter="*" class="filter-active">Project</li>
            </ul><!-- End Portfolio Filters -->

            <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                        <img src="admin/uploads/<?= $row['gambar']; ?>" class="img-fluid" alt="<?= $row['judul']; ?>">
                        <div class="portfolio-info">
                            <h4><?= $row['judul']; ?></h4>
                            <p><?= $row['deskripsi']; ?></p>
                            <a href="admin/uploads/<?= $row['gambar']; ?>"
                                title="<?= $row['judul']; ?>"
                                data-gallery="portfolio-gallery-app"
                                class="glightbox preview-link">
                                <i class="bi bi-zoom-in"></i>
                            </a>
                            <?php if (!empty($row['link_demo'])) : ?>
                                <a href="<?= $row['link_demo']; ?>" target="_blank" title="More Details" class="details-link">
                                    <i class="bi bi-link-45deg"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div><!-- End Portfolio Item -->
                <?php endwhile; ?>

            </div><!-- End Portfolio Container -->

        </div>

    </div>

</section><!-- /Portfolio Section -->
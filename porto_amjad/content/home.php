<!-- Hero Section -->
<section id="hero" class="hero section">

    <img src="admin/uploads/<?php echo $rowAbout['image'] ?>" alt="" data-aos="fade-in">

    <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2><?php echo $rowAbout['title'] ?></h2>
                <p><?php echo $rowAbout['content'] ?></p>
                <a href="?page=about" class="btn-get-started">About Me</a>
            </div>
        </div>
    </div>

</section>
<!-- /Hero Section -->
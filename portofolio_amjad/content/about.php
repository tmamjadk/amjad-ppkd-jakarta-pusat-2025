    <section class="site-section" id="section-about">
      <div class="container">
        <div class="row mb-5 align-items-center">
          <?php foreach ($rowAbout as $key => $rb): ?>
            <div class="col-lg-7 pr-lg-5 mb-5 mb-lg-0">
              <img
                src="admin/uploads/<?php echo $rb['image']; ?>"
                alt="Image placeholder"
                class="img-fluid" />
            </div>
            <div class="col-lg-5 pl-lg-5">
              <div class="section-heading">
                <h2><strong><?php echo $rb['big_title']; ?></strong></h2>
              </div>
              <p class="lead">
                <?php echo $rb['title']; ?>
              </p>
              <p class="mb-5">
                <?php echo $rb['description']; ?>
              </p>

              <p>
                <a
                  href="#section-contact"
                  class="btn btn-primary px-4 py-2 btn-sm smoothscroll">Hire Me</a>
                <a href="#" class="btn btn-secondary px-4 py-2 btn-sm">Download CV</a>
              </p>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    </section>
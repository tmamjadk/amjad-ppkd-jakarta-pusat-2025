    <section class="site-section" id="section-portfolio">
      <div class="container">
        <div class="row">
          <div class="section-heading text-center col-md-12">
            <h2><strong>Portofolio</strong></h2>
          </div>
        </div>

        <div class="filters-content">
          <div class="row  justify-content-center">
            <?php foreach ($rowPortofolio as $key => $rp): ?>
              <div class="single-portfolio col-sm-4 all mockup">
              <div class="relative">
                <div class="thumb">
                  <div class="overlay overlay-bg"></div>
                  <img class="image img-fluid" style="height: 300px; width: 350px; max-width: 100%;" src="admin/uploads/<?php echo $rp['image']; ?>" alt="" />
                </div>
                <a href="images/p1.jpg" class="img-pop-up">
                  <div class="middle">
                    <div class="text align-self-center d-flex">
                      <img src="assets/images/preview.png" alt="" />
                    </div>
                  </div>
                </a>
              </div>
              <div class="p-inner">
                <h4><?php echo $rp['title']; ?></h4>
                <div class="cat"><?php echo $rp['description']; ?></div>
              </div>
              </div>
            <?php endforeach ?>
          </div>
        </div>
      </div>
    </section>
    <!-- .section -->
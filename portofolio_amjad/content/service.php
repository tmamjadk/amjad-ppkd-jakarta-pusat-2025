    <section class="site-section pb-0" id="section-services">
      <div class="container">
        <div class="row mb-4">
          <div class="col-md-12">
            <div class="section-heading text-center">
              <h2>My <strong>Services</strong></h2>
            </div>
          </div>
        </div>
        <div class="row">
          <?php foreach ($rowSkills as $key => $rs): ?>
          <div class="col-md-6 col-lg-4 text-center mb-5">
            <div
              class="site-service-item site-animate"
              data-animate-effect="fadeIn"
            >
              <span class="icon">
                <img class="img-fluid w-75 pt-2" src="admin/uploads/<?php echo $rs['image'] ?>" alt="">
              </span>
              <h3 class="mb-4"><?php echo $rs['title'] ?></h3>
              <p>
                <?php echo $rs['content'] ?>
              </p>
              <p>
                <a href="#" class="site-link"
                  >Learn More <i class="icon-chevron-right"></i
                ></a>
              </p>
            </div>
          </div>
          <?php endforeach ?>
        </div>
      </div>
    </section>
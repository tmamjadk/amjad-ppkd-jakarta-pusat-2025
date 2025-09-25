    <section
      class="site-hero"
      style="background-image: url(admin/uploads/<?php echo $rowHero['image'] ?>)"
      id="section-home"
      data-stellar-background-ratio="0.5"
    >
      <div class="container">
        <div class="row intro-text align-items-center justify-content-center">
          <div class="col-md-10 text-center pt-5">
            <h1 class="site-heading site-animate">
              <?php echo $rowHero['title'] ?> <strong class="d-block"><?php echo $rowHero['big_title'] ?></strong>
            </h1>
            <strong class="d-block text-white text-uppercase letter-spacing"
              ><?php echo $rowHero['description'] ?></strong
            >
          </div>
        </div>
      </div>
    </section>
    <!-- section -->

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

    <section class="site-section" id="section-about">
      <div class="container">
        <div class="row mb-5 align-items-center">
          <?php foreach ($rowAbout as $key => $rb): ?>
          <div class="col-lg-7 pr-lg-5 mb-5 mb-lg-0">
            <img
              src="admin/uploads/<?php echo $rb['image']; ?>"
              alt="Image placeholder"
              class="img-fluid"
            />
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
                class="btn btn-primary px-4 py-2 btn-sm smoothscroll"
                >Hire Me</a
              >
              <a href="#" class="btn btn-secondary px-4 py-2 btn-sm"
                >Download CV</a
              >
            </p>
          </div>
          <?php endforeach ?>
        </div>
      </div>
    </section>

    <section class="site-section" id="section-testimoni">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md-12">
            <div class="section-heading text-center">
              <h2>Client <strong>Testimonial</strong></h2>
            </div>
          </div>
        </div>
        <div class="row">
          <?php foreach ($rowTestimoni as $key => $rt): ?>
          <div class="col-md-6">
            <div class="block-47 d-flex mb-5">
              <div class="block-47-image">
                <img
                  src="admin/uploads/<?php echo $rt['image']; ?>"
                  alt="Image placeholder"
                  class="img-fluid"
                />
              </div>
              <blockquote class="block-47-quote">
                <p>
                  &ldquo;<?php echo $rt['content']; ?>&rdquo;
                </p>
                <cite class="block-47-quote-author"
                  >&mdash; <?php echo $rt['name']; ?><a href="#"> | <?php echo $rt['title']; ?></a></cite
                >
              </blockquote>
            </div>
          </div>
          <?php endforeach ?>
        </div>
      </div>
    </section>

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

    <section class="site-section" id="section-blog">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-5">
            <div class="section-heading text-center">
              <h2>Blog on <strong>Medium</strong></h2>
            </div>
          </div>
        </div>

        <div class="row">
          <?php foreach ($rowBlog as $key => $rl): ?>
          <div class="col-sm-6 col-lg-4 mb-4">
            <div class="blog-entry">
              <a href="#"
                ><img
                  src="admin/uploads/<?php echo $rl['image'] ?>"
                  alt="Image placeholder"
                  class="img-fluid"
              /></a>
              <div class="blog-entry-text">
                <h3><a href="#"><?php echo $rl['title'] ?></a></h3>
                <p class="mb-4">
                  <?php echo $rl['content'] ?>
                </p>

                <div class="meta">
                  <a href="#"
                    ><span class="icon-calendar"></span> <?php echo date("d-m-Y", strtotime($rl['created_at'])); ?></a
                  >
                  <a href="#"><span class="icon-pencil"></span> <?php echo $rl['penulis'] ?></a>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach ?>
        </div>
      </div>
    </section>

    <section class="site-section" id="section-contact">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-5">
            <div class="section-heading text-center">
              <h2>Get <strong>In Touch</strong></h2>
            </div>
          </div>

          <div class="col-md-7 mb-5 mb-md-0">
            <form action="" class="site-form">
              <h3 class="mb-5">Get In Touch</h3>
              <div class="form-group">
                <input
                  type="text"
                  class="form-control px-3 py-4"
                  placeholder="Your Name"
                />
              </div>
              <div class="form-group">
                <input
                  type="email"
                  class="form-control px-3 py-4"
                  placeholder="Your Email"
                />
              </div>
              <div class="form-group">
                <input
                  type="email"
                  class="form-control px-3 py-4"
                  placeholder="Your Phone"
                />
              </div>
              <div class="form-group mb-5">
                <textarea
                  class="form-control px-3 py-4"
                  cols="30"
                  rows="10"
                  placeholder="Write a Message"
                ></textarea>
              </div>
              <div class="form-group">
                <input
                  type="submit"
                  class="btn btn-primary px-4 py-3"
                  value="Send Message"
                />
              </div>
            </form>
          </div>

          <?php foreach ($rowContact as $key => $rc): ?>
          <div class="col-md-5 pl-md-5">
            <h3 class="mb-5"><?php echo $rc['title'] ?></h3>
            <ul class="site-contact-details">
              <li>
                <span class="text-uppercase">Email</span>
                <?php echo $rc['email'] ?>
              </li>
              <li>
                <span class="text-uppercase">Phone</span>
                <?php echo $rc['phone'] ?>
              </li>
              <li>
                <span class="text-uppercase">Fax</span>
                <?php echo $rc['fax'] ?>
              </li>
              <li>
                <span class="text-uppercase">Address</span>
                <?php echo $rc['address'] ?>
              </li>
            </ul>
          </div>
          <?php endforeach ?>
        </div>
      </div>
    </section>
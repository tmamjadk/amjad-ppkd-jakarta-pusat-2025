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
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
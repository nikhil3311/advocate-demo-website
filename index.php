<?php
$pageTitle = 'Home';
include 'includes/header.php';
?>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">Trusted Advocates Since 1999</span>
      <h1>Justice, Integrity and Results You Can Rely On</h1>
      <p>Full-service law firm offering strategic representation in criminal, civil, family, corporate and property matters.</p>
      <div class="actions">
        <a href="contact.php" class="btn btn-gold">Book Free Consultation</a>
        <a href="practice-areas.php" class="btn btn-outline">Our Practice Areas</a>
      </div>
      <div class="hero-trust">
        <span>District Courts</span>
        <span>High Courts</span>
        <span>Supreme Court</span>
      </div>
    </div>
    <aside class="hero-panel reveal" aria-label="Consultation highlights">
      <span class="panel-label">Legal counsel</span>
      <strong>Clear advice.<br>Decisive action.</strong>
      <div class="panel-rule"></div>
      <p>Confidential guidance for your most important legal matters.</p>
      <a href="contact.php">Speak with an advocate <span>&rarr;</span></a>
    </aside>
  </div>
</section>

<section class="stats">
  <div class="container stats-grid">
    <div class="stat"><b data-count="25" data-suffix="+">0</b><span>Years of Experience</span></div>
    <div class="stat"><b data-count="3500" data-suffix="+">0</b><span>Cases Handled</span></div>
    <div class="stat"><b data-count="92" data-suffix="%">0</b><span>Success Rate</span></div>
    <div class="stat"><b data-count="12">0</b><span>Expert Advocates</span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">What We Do</span>
      <h2>Our Practice Areas</h2>
      <p>Comprehensive legal services tailored to individuals, families and businesses.</p>
    </div>
    <div class="grid g3">
      <?php foreach ($practice as $p): ?>
      <div class="card reveal">
        <div class="icon"><?= $p['icon'] ?></div>
        <h3><?= $p['title'] ?></h3>
        <p><?= $p['desc'] ?></p>
        <a class="more" href="practice-areas.php#<?= $p['slug'] ?>">Learn more &rarr;</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container split">
    <div class="reveal">
      <span class="eyebrow">Why Choose Us</span>
      <h2>A Firm Built on Trust and Strategy</h2>
      <p>We combine deep legal knowledge with a client-first approach, so you always know where your case stands.</p>
      <ul class="ticks">
        <li>Transparent communication and fee structure</li>
        <li>Appearances in District Courts, High Courts and Supreme Court</li>
        <li>Strict confidentiality and ethical practice</li>
        <li>Online and in-person consultations</li>
      </ul>
      <a href="about.php" class="btn btn-navy">About Our Firm</a>
    </div>
    <div class="visual reveal">&#9878;</div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Testimonials</span>
      <h2>What Our Clients Say</h2>
    </div>
    <div class="grid g3">
      <?php foreach ($testimonials as $t): ?>
      <div class="card testi reveal">
        <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p>&ldquo;<?= $t['text'] ?>&rdquo;</p>
        <b>- <?= $t['name'] ?></b>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Latest Articles</span>
      <h2>Legal Insights</h2>
    </div>
    <div class="grid g3">
      <?php foreach (array_slice($posts, 0, 3) as $p): ?>
      <article class="card reveal">
        <span class="tag"><?= $p['cat'] ?></span>
        <h3><?= $p['title'] ?></h3>
        <p><?= $p['text'] ?></p>
        <p class="date"><?= $p['date'] ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container faq" style="max-width:800px">
    <div class="section-head"><span class="eyebrow">FAQ</span><h2>Common Questions</h2></div>
    <?php foreach ($faqs as $f): ?>
    <details><summary><?= $f['q'] ?></summary><p><?= $f['a'] ?></p></details>
    <?php endforeach; ?>
  </div>
</section>

<section class="cta">
  <div class="container">
    <h2>Need Legal Help? Speak to an Advocate Today.</h2>
    <p>Confidential, no-obligation first discussion.</p>
    <a href="contact.php" class="btn btn-gold">Schedule a Consultation</a>
  </div>
</section>
<?php include 'includes/footer.php'; ?>

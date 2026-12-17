<?php
$pageTitle = 'Practice Areas';
include 'includes/header.php';
?>
<section class="page-hero"><div class="container"><h1>Practice Areas</h1><p>Specialised expertise across key areas of law.</p></div></section>
<section class="section">
  <div class="container grid g2">
    <?php foreach ($practice as $p): ?>
    <div class="card reveal" id="<?= $p['slug'] ?>">
      <div class="icon"><?= $p['icon'] ?></div>
      <h3><?= $p['title'] ?></h3>
      <p><?= $p['desc'] ?></p>
      <a class="more" href="contact.php?area=<?= $p['slug'] ?>">Consult on this matter &rarr;</a>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<section class="cta"><div class="container"><h2>Not Sure Which Service You Need?</h2><p>Tell us about your situation and we will guide you.</p><a href="contact.php" class="btn btn-gold">Get in Touch</a></div></section>
<?php include 'includes/footer.php'; ?>

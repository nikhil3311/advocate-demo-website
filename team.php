<?php
$pageTitle = 'Our Team';
include 'includes/header.php';
?>
<section class="page-hero"><div class="container"><h1>Our Advocates</h1><p>Experienced, dedicated and approachable.</p></div></section>
<section class="section">
  <div class="container grid g4">
    <?php foreach ($team as $m):
      $parts = explode(' ', str_replace('Adv. ', '', $m['name']));
      $initials = strtoupper($parts[0][0] . end($parts)[0]);
    ?>
    <div class="card reveal">
      <div class="avatar"><?= $initials ?></div>
      <h3><?= $m['name'] ?></h3>
      <div class="role"><?= $m['role'] ?> &middot; <?= $m['exp'] ?></div>
      <p><?= $m['bio'] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>

<?php
$pageTitle = 'Contact';
include 'includes/header.php';
$sel = $_GET['area'] ?? '';
?>
<section class="page-hero"><div class="container"><h1>Book a Consultation</h1><p>We usually respond within one business day.</p></div></section>
<section class="section">
  <div class="container grid g2" style="align-items:start">
    <div>
      <h2 style="margin-bottom:22px">Get in Touch</h2>
      <div class="info-item"><i>&#128205;</i><div><b>Office</b><br><?= $site['address'] ?></div></div>
      <div class="info-item"><i>&#9742;</i><div><b>Phone</b><br><?= $site['phone'] ?></div></div>
      <div class="info-item"><i>&#9993;</i><div><b>Email</b><br><?= $site['email'] ?></div></div>
      <div class="info-item"><i>&#128339;</i><div><b>Working Hours</b><br><?= $site['hours'] ?></div></div>
      <div class="map">Map Image (demo)</div>
    </div>
    <form class="form" id="consultForm" novalidate>
      <div class="row">
        <div><label for="name">Full Name</label><input id="name" name="name" required><div class="err"></div></div>
        <div><label for="phone">Phone</label><input id="phone" name="phone" type="tel" required><div class="err"></div></div>
      </div>
      <div><label for="email">Email</label><input id="email" name="email" type="email" required><div class="err"></div></div>
      <div>
        <label for="area">Area of Law</label>
        <select id="area" name="area">
          <?php foreach ($practice as $p): ?>
          <option value="<?= $p['slug'] ?>"<?= $sel === $p['slug'] ? ' selected' : '' ?>><?= $p['title'] ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label for="date">Preferred Date</label><input id="date" name="date" type="date"></div>
      <div><label for="msg">Briefly describe your matter</label><textarea id="msg" name="msg" rows="4" required></textarea><div class="err"></div></div>
      <button class="btn btn-gold" type="submit">Request Consultation</button>
      <div class="alert" id="formAlert" role="status"></div>
    </form>
  </div>
</section>
<?php include 'includes/footer.php'; ?>

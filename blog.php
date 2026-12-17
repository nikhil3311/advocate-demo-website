<?php
$pageTitle = 'Legal Insights';
include 'includes/header.php';
$cats = array_unique(array_column($posts, 'cat'));
?>
<section class="page-hero"><div class="container"><h1>Legal Insights</h1><p>Practical articles to help you understand your rights.</p></div></section>
<section class="section">
  <div class="container">
    <div class="filters">
      <button class="on" data-f="all">All</button>
      <?php foreach ($cats as $c): ?><button data-f="<?= $c ?>"><?= $c ?></button><?php endforeach; ?>
    </div>
    <div class="grid g3">
      <?php foreach ($posts as $p): ?>
      <article class="card" data-cat="<?= $p['cat'] ?>">
        <span class="tag"><?= $p['cat'] ?></span>
        <h3><?= $p['title'] ?></h3>
        <p><?= $p['text'] ?></p>
        <p class="date"><?= $p['date'] ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>

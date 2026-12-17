</main>
<footer class="footer">
  <div class="container footer-grid">
    <div class="reveal">
      <h3><?= $site['name'] ?></h3>
      <p>Trusted legal counsel with integrity, dedication and results since 1999.</p>
    </div>
    <div class="reveal">
      <h4>Quick Links</h4>
      <a href="about.php">About Us</a>
      <a href="practice-areas.php">Practice Areas</a>
      <a href="team.php">Our Team</a>
      <a href="blog.php">Legal Insights</a>
      <a href="contact.php">Contact</a>
    </div>
    <div class="reveal">
      <h4>Practice Areas</h4>
      <?php foreach (array_slice($practice, 0, 5) as $p): ?>
        <a href="practice-areas.php#<?= $p['slug'] ?>"><?= $p['title'] ?></a>
      <?php endforeach; ?>
    </div>
    <div class="reveal">
      <h4>Contact</h4>
      <p><?= $site['address'] ?></p>
      <p><?= $site['phone'] ?></p>
      <p><?= $site['email'] ?></p>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <p><strong>Disclaimer:</strong> This website is for demo illustration purposes only. All names, contact details and content are fictitious.</p>
      <p>&copy; <?= date('Y') ?> Nikhil Patil - All Rights Reserved. | Designed & Developed by Nikhil Patil. For Contact Visit : <a href="https://developwithnikhil.com" target="_blank" rel="noopener">developwithnikhil.com</a> </p>
    </div>
  </div>
</footer>
<button id="toTop" aria-label="Back to top">&uarr;</button>
<script src="assets/js/main.js"></script>
</body>
</html>

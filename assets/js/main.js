(function () {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.getElementById('nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open);
    });
  }

  const toTop = document.getElementById('toTop');
  if (toTop) {
    window.addEventListener('scroll', () => toTop.classList.toggle('show', window.scrollY > 400));
    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  }), { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach((el, index) => {
    const siblings = el.parentElement ? Array.from(el.parentElement.children).filter(child => child.classList.contains('reveal')) : [];
    const siblingIndex = siblings.indexOf(el);
    el.style.setProperty('--reveal-delay', `${Math.min(siblingIndex < 0 ? index : siblingIndex, 5) * 90}ms`);
    io.observe(el);
  });

  document.querySelectorAll('[data-count]').forEach(el => {
    const target = +el.dataset.count;
    const co = new IntersectionObserver(([e]) => {
      if (!e.isIntersecting) return;
      let n = 0; const step = Math.max(1, Math.ceil(target / 60));
      const t = setInterval(() => {
        n = Math.min(target, n + step);
        el.textContent = n.toLocaleString() + (el.dataset.suffix || '');
        if (n >= target) clearInterval(t);
      }, 25);
      co.disconnect();
    });
    co.observe(el);
  });

  const filters = document.querySelectorAll('.filters button');
  filters.forEach(b => b.addEventListener('click', () => {
    filters.forEach(x => x.classList.remove('on'));
    b.classList.add('on');
    document.querySelectorAll('[data-cat]').forEach(c => {
      c.style.display = (b.dataset.f === 'all' || c.dataset.cat === b.dataset.f) ? '' : 'none';
    });
  }));

  const form = document.getElementById('consultForm');
  if (form) {
    form.addEventListener('submit', e => {
      e.preventDefault();
      let ok = true;
      form.querySelectorAll('[required]').forEach(f => {
        const err = f.parentElement.querySelector('.err');
        let msg = '';
        if (!f.value.trim()) msg = 'This field is required.';
        else if (f.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.value)) msg = 'Enter a valid email.';
        else if (f.name === 'phone' && !/^[+\d][\d\s-]{8,14}$/.test(f.value)) msg = 'Enter a valid phone number.';
        err.textContent = msg;
        if (msg) ok = false;
      });
      const alertBox = document.getElementById('formAlert');
      if (ok) {
        alertBox.style.display = 'block';
        alertBox.textContent = 'Thank you! This is a demo form - no data was sent or stored.';
        form.reset();
      } else {
        alertBox.style.display = 'none';
      }
    });
  }
})();

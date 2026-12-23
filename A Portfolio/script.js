document.addEventListener('DOMContentLoaded', () => {
  const menuButton = document.getElementById('menuBtn');
  const nav = document.getElementById('navLinks');
  if (menuButton && nav) {
    menuButton.addEventListener('click', () => {
      const opened = nav.classList.toggle('open');
      menuButton.setAttribute('aria-expanded', String(opened));
      menuButton.textContent = opened ? '✕' : '☰';
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      nav.classList.remove('open');
      menuButton.setAttribute('aria-expanded', 'false');
      menuButton.textContent = '☰';
    }));
  }

  const typing = document.getElementById('typing');
  if (typing) {
    const labels = ['Web Developer', 'PHP Developer', 'Creative Coder'];
    let word = 0, character = 0, deleting = false;
    function tick() {
      const current = labels[word];
      character += deleting ? -1 : 1;
      typing.textContent = current.slice(0, character);
      let delay = deleting ? 55 : 95;
      if (!deleting && character >= current.length) { deleting = true; delay = 1200; }
      if (deleting && character <= 0) { deleting = false; word = (word + 1) % labels.length; delay = 350; }
      window.setTimeout(tick, delay);
    }
    tick();
  }
  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();
});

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

  const contactDialog = document.getElementById('contact-dialog');
  const contactForm = document.getElementById('contact-form');
  const contactStatus = document.getElementById('contact-form-status');
  const submitButton = document.getElementById('contact-form-submit');

  if (contactDialog) {
    document.querySelectorAll('[data-open-contact-dialog]').forEach(trigger => {
      trigger.addEventListener('click', event => {
        event.preventDefault();
        if (!contactDialog.open) contactDialog.showModal();
        const nameField = document.getElementById('contact-name');
        if (nameField) nameField.focus();
      });
    });

    const closeButton = contactDialog.querySelector('.dialog-close');
    if (closeButton) closeButton.addEventListener('click', () => contactDialog.close());

    contactDialog.addEventListener('click', event => {
      if (event.target === contactDialog) contactDialog.close();
    });
  }

  if (contactForm && contactStatus && submitButton) {
    contactForm.addEventListener('submit', async event => {
      event.preventDefault();
      contactStatus.textContent = 'Sending your message…';
      contactStatus.className = 'form-status';
      submitButton.disabled = true;

      try {
        const body = new URLSearchParams();
        for (const [name, value] of new FormData(contactForm)) {
          if (typeof value === 'string') body.append(name, value);
        }

        const response = await fetch(contactForm.action, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
          },
          body
        });
        let result;

        try {
          result = await response.json();
        } catch {
          throw new Error(`FormSubmit returned an invalid response (HTTP ${response.status}).`);
        }

        if (!response.ok || (result.success !== true && result.success !== 'true')) {
          const reason = typeof result.message === 'string' && result.message.trim()
            ? result.message
            : `FormSubmit rejected the message (HTTP ${response.status}).`;
          throw new Error(reason);
        }

        contactStatus.textContent = 'Thanks! Your message has been sent.';
        contactStatus.classList.add('success');
        contactForm.reset();
      } catch (error) {
        console.error('FormSubmit contact form error:', error);
        const reason = error instanceof Error ? error.message : 'Unknown FormSubmit error.';
        contactStatus.textContent = `Message not sent: ${reason} If this is the first submission, confirm FormSubmit's activation email. You can also email `;
        const emailLink = document.createElement('a');
        emailLink.href = 'mailto:aysssss12@gmail.com';
        emailLink.textContent = 'aysssss12@gmail.com';
        contactStatus.append(emailLink, '.');
        contactStatus.classList.add('error');
      } finally {
        submitButton.disabled = false;
      }
    });
  }
});

document.querySelectorAll('form[data-konfirmasi]').forEach(form => {
  form.addEventListener('submit', ev => {
    if (!confirm(form.dataset.konfirmasi)) ev.preventDefault();
  });
});

// kelopak sakura berjatuhan
for (let i = 0; i < 25; i++) {
  const k = document.createElement('span');
  k.className = 'kelopak';
  k.style.left = Math.random() * 100 + 'vw';
  k.style.animationDuration = 7 + Math.random() * 8 + 's';
  k.style.animationDelay = -Math.random() * 15 + 's';
  k.style.opacity = 0.5 + Math.random() * 0.5;
  document.body.appendChild(k);
}

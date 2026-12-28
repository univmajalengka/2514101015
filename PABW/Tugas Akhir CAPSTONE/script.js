document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.nav-toggle');
  const menu = document.querySelector('.nav-menu');
  if (toggle && menu) toggle.addEventListener('click', () => menu.classList.toggle('open'));

  const form = document.getElementById('bookingForm');
  if (!form) return;
  const duration = document.getElementById('duration');
  const participants = document.getElementById('participants');
  const totalEl = document.getElementById('estimateTotal');
  const noteEl = document.getElementById('estimateNote');
  const checks = [...form.querySelectorAll('input[name="services[]"]')];
  const money = n => new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR', maximumFractionDigits:0}).format(n);

  function updateEstimate() {
    const selected = checks.filter(c => c.checked);
    const rate = selected.reduce((sum, c) => sum + Number(c.dataset.price || 0), 0);
    const days = Math.max(0, Number(duration?.value || 0));
    const people = Math.max(0, Number(participants?.value || 0));
    totalEl.textContent = money(rate * days * people);
    noteEl.textContent = `${selected.length} layanan × ${days} hari × ${people} peserta`;
  }
  checks.forEach(c => c.addEventListener('change', updateEstimate));
  duration?.addEventListener('input', updateEstimate);
  participants?.addEventListener('input', updateEstimate);
  updateEstimate();
});

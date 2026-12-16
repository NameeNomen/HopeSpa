// ---- halaman admin/edit ----
{
const p = document.getElementById('p'), c = document.getElementById('c');
const sync = () => c.hidden = p.value === 'TF';
p?.addEventListener('change', sync); if (p) sync();
}

// ---- halaman admin/folder ----
{
const picks = [...document.querySelectorAll('.pick')];
document.getElementById('all')?.addEventListener('change', (e) => picks.forEach((p) => p.checked = e.target.checked));
document.getElementById('copy')?.addEventListener('click', async (e) => {
  const text = picks.filter((p) => p.checked).map((p) => p.closest('.card').querySelector('.isi').textContent).join('\n\n');
  if (!text) return alert('Centang dulu format yang mau disalin.');
  try { await navigator.clipboard.writeText(text); e.target.textContent = 'Tersalin ✓'; }
  catch { prompt('Salin manual:', text); }
  setTimeout(() => e.target.textContent = 'Salin yang dipilih', 1500);
});
}

// ---- halaman admin/settings ----
{
document.getElementById('g')?.addEventListener('click', () => navigator.geolocation?.getCurrentPosition(
  (p) => { document.getElementById('lat').value = p.coords.latitude; document.getElementById('lng').value = p.coords.longitude; },
  () => alert('Lokasi tidak terbaca. Buka lewat https dan izinkan lokasi.'),
  { enableHighAccuracy: true }));
}

// ---- halaman terapis/home ----
{
const b = document.getElementById('b');
b?.addEventListener('click', () => {
  const s = document.getElementById('s'), f = document.getElementById('f');
  const fail = (t) => { s.textContent = t; b.disabled = false; };
  if (!navigator.geolocation || !window.isSecureContext) return fail('Lokasi butuh alamat https.');
  b.disabled = true; s.textContent = 'Mencari lokasi...';
  navigator.geolocation.getCurrentPosition((p) => {
    f.lat.value = p.coords.latitude; f.lng.value = p.coords.longitude; f.accuracy.value = p.coords.accuracy;
    f.submit();
  }, () => fail('Lokasi tidak terbaca. Izinkan akses lokasi di browser, lalu coba lagi.'),
  { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 });
});
}

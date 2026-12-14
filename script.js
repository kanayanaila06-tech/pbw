function perbaruiTanggalJam() {
    const elemen = document.getElementById('tanggalJam');
    if (!elemen) return;

    const sekarang = new Date();
    elemen.textContent = sekarang.toLocaleString('id-ID', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
        hour: '2-digit', minute: '2-digit', second: '2-digit'
    });
}
perbaruiTanggalJam();
setInterval(perbaruiTanggalJam, 1000);

const tombolDark = document.getElementById('tombolDark');
const tombolLight = document.getElementById('tombolLight');
if (tombolDark) tombolDark.addEventListener('click', () => document.body.classList.add('dark-mode'));
if (tombolLight) tombolLight.addEventListener('click', () => document.body.classList.remove('dark-mode'));

const tombolScroll = document.getElementById('scrollTop');
if (tombolScroll) {
    window.addEventListener('scroll', () => {
        tombolScroll.style.display = window.scrollY > 250 ? 'block' : 'none';
    });
    tombolScroll.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

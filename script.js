// ===== Halaman depan: Sinchan, ketuk 2x =====
const intro = document.getElementById('h-intro');
const sinchan = document.getElementById('sinchan');
const musik = document.getElementById('musik'), tmusik = document.getElementById('tombol-musik');
let ketukTerakhir = 0, sudahBuka = false;

function resetSinchan() {
  sudahBuka = false; ketukTerakhir = 0;
  sinchan.classList.remove('buka', 'goyang');
  intro.classList.remove('dibuka');
}

function bukaKado() {
  sudahBuka = true;
  sinchan.classList.remove('goyang');
  sinchan.classList.add('buka');
  intro.classList.add('dibuka');
  if (musik) { musik.play().catch(() => {}); tmusik.hidden = false; }
  setTimeout(() => pergi(1), 600);
}

// Deteksi ketuk 2x sendiri (lebih andal di HP daripada dblclick)
sinchan.addEventListener('pointerup', () => {
  if (sudahBuka) return;
  const t = performance.now();
  if (t - ketukTerakhir < 450) return bukaKado();
  ketukTerakhir = t;
  sinchan.classList.remove('goyang');
  void sinchan.offsetWidth;
  sinchan.classList.add('goyang');
});
sinchan.addEventListener('animationend', e => {
  if (e.animationName === 'goyangkado') sinchan.classList.remove('goyang');
});
sinchan.addEventListener('dblclick', e => e.preventDefault());

const pemutar = document.getElementById('pemutar');
if (musik) {
  musik.addEventListener('play',  () => pemutar.classList.add('main'));
  musik.addEventListener('pause', () => pemutar.classList.remove('main'));
  tmusik.addEventListener('click', () => musik.paused ? musik.play() : musik.pause());
}

// ===== Navigasi antar halaman =====
const halaman = [...document.querySelectorAll('.halaman')];
const bar = document.getElementById('progres');
let ke = 0;

function pergi(n) {
  if (n < 0 || n >= halaman.length) return;
  halaman.forEach((h, i) => {
    h.classList.toggle('aktif', i === n);
    h.classList.toggle('lewat', i < n);
  });
  halaman[n].scrollTop = 0;
  ke = n;
  bar.style.width = (n / (halaman.length - 1) * 100) + '%';
  if (n === 0) resetSinchan();
}
document.querySelectorAll('[data-lanjut]').forEach(b => b.addEventListener('click', () => pergi(ke + 1)));
document.querySelectorAll('[data-ulang]').forEach(b => b.addEventListener('click', () => pergi(0)));
pergi(0);

// ===== Kuis =====
// ===== Kuis =====
const kuisEl = document.getElementById('kuis');
const soal = JSON.parse(kuisEl.dataset.kuis), isi = document.getElementById('kuis-isi');
const lanjutKuis = document.getElementById('lanjut-kuis');
const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let no = 0;

function tampil() {
    if (no >= soal.length) {
    isi.innerHTML = `<p class="kuis-hasil">${esc(kuisEl.dataset.penutup)}</p>`;
    lanjutKuis.hidden = false;
    const maskot = document.querySelector('#h-kuis .maskot');
    if (maskot) {
      const im = maskot.querySelector('img');
      if (im) im.src = 'foto/sinchanokok.png';
      const g = document.getElementById('gelembung');
      if (g) g.style.display = 'none';
      maskot.classList.add('ok');
    }
    return;
  }
  const q = soal[no];
  isi.innerHTML = `<p class="kuis-tanya"><b>${no + 1}/${soal.length}</b> ${esc(q.tanya)}</p>
    <div class="kuis-area"></div>
    <p class="balasan" hidden></p>
    <button class="tombol" id="kuis-next" type="button" hidden>Berikutnya</button>`;
  const area = isi.querySelector('.kuis-area'), balasan = isi.querySelector('.balasan'), next = isi.querySelector('#kuis-next');

  const selesai = teks => {
    balasan.textContent = teks;
    balasan.hidden = false;
    next.hidden = false;
    next.onclick = () => { no++; tampil(); };
  };

      if (q.tipe === 'pilihan') {
    area.className = 'kuis-area opsi';
    q.opsi.forEach((o, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.innerHTML = `<b>${'ABCD'[i]}</b><span>${esc(o.teks)}</span>`;
      b.onclick = () => {
        area.querySelectorAll('button').forEach(x => x.classList.remove('dipilih'));
        b.classList.add('dipilih');
        selesai(o.balas);
      };
      area.appendChild(b);
    });
  } else {
    area.innerHTML = `<textarea placeholder="Tulis jawabanmu di sini..." rows="4"></textarea>
      <button class="tombol" type="button">Kirim jawaban</button>`;
    const ta = area.querySelector('textarea'), kirim = area.querySelector('button');
    kirim.onclick = () => {
           if (!ta.value.trim()) { ta.focus(); return; }
      fetch('simpan.php', { method: 'POST', body: new URLSearchParams({ tanya: q.tanya, jawab: ta.value }) }).catch(() => {});
      ta.disabled = true; kirim.hidden = true;
      selesai(q.balas);
    };
  }
}
tampil();

// ===== Botol sifat =====
(function () {
  const botol = document.getElementById('botol');
  const wadah = document.getElementById('catatan-botol');
  const sumber = document.getElementById('sifat');
  if (!botol || !wadah || !sumber) return;

  const data = JSON.parse(sumber.dataset.sifat);
  const modal = document.getElementById('modal-sifat');
  const noEl = document.getElementById('no-sifat');
  const judulEl = document.getElementById('judul-sifat');
  const ceritaEl = document.getElementById('cerita-sifat');
  const tutup = document.getElementById('tutup-sifat');
  const hitung = document.getElementById('terbuka');
  const selesai = document.getElementById('selesai');
  const tombol = document.getElementById('tombol-kocok');

  const warna = ['#fff3d6', '#8a9a5b', '#f7c6d0', '#ffffff', '#c9d4a0', '#e8b4c0'];
  const rand = (a, b) => a + Math.random() * (b - a);

  // isi botol: kertas kecil menumpuk di dasar
  const notes = data.map((_, i) => {
    const el = document.createElement('span');
    el.className = 'catatan';
    const baris = Math.floor(i / 5), kolom = i % 5;
    el.style.cssText =
      `--c:${warna[i % warna.length]};` +
      `--x:${6 + kolom * 17 + rand(-3, 3)}%;` +
      `--y:${2 + baris * 12 + rand(-2, 2)}%;` +
      `--r:${rand(-40, 40)}deg;--dx:${rand(-12, 12)}px;`;
    wadah.appendChild(el);
    return el;
  });

  let sisa = data.map((_, i) => i);
  let sibuk = false;

  botol.addEventListener('animationend', e => {
    if (e.animationName === 'kocok-botol') botol.classList.remove('kocok');
  });

  function kocok() {
    if (sibuk || !sisa.length) return;
    sibuk = true;
    botol.classList.remove('kocok');
    void botol.offsetWidth;
    botol.classList.add('kocok');

    setTimeout(() => {
      const idx = sisa.splice(Math.floor(Math.random() * sisa.length), 1)[0];
      const el = notes[idx];
      el.classList.add('keluar');
      setTimeout(() => { el.remove(); tampilkan(idx); }, 850);
    }, 700);
  }
  botol.addEventListener('click', kocok);
  tombol.addEventListener('click', kocok);

  function tampilkan(idx) {
    const [judul, cerita] = data[idx];
    const dibuka = data.length - sisa.length;
    hitung.textContent = dibuka;
    noEl.textContent = `Sifat ke-${dibuka}`;
    judulEl.textContent = judul;
    ceritaEl.textContent = cerita;
    tutup.textContent = sisa.length ? 'shake again!' : 'finish 🌷';
    modal.hidden = false;
  }

  tutup.addEventListener('click', () => {
    modal.hidden = true;
    sibuk = false;
    if (!sisa.length) {
      selesai.hidden = false;
      tombol.hidden = true;
      botol.disabled = true;
      botol.classList.add('kosong');
    }
  });
})();

// ===== Surat: amplop + ketik =====
const surat = document.getElementById('surat'), amplop = document.getElementById('amplop');
amplop.addEventListener('click', () => {
  amplop.hidden = true;
  document.getElementById('kertas').hidden = false;
  const teks = surat.dataset.teks, el = document.getElementById('teks-surat');
  let i = 0;
  (function ketik() {
    el.textContent = teks.slice(0, ++i);
    if (i < teks.length) setTimeout(ketik, 35);
    else document.getElementById('lanjut-surat').hidden = false;
  })();
});

// ===== Confetti (halaman 2-8) =====
(function () {
  const warna = ['#F7C6D0', '#D9577A', '#FFE9A8', '#ffffff', '#3a6496'];
  ['h-hero','h-kuis','h-kenal','h-sifat','h-kenang','h-harap','h-surat'].forEach(id => {
    const hal = document.getElementById(id);
    if (!hal) return;
    const wadah = document.createElement('div');
    wadah.className = 'konfeti';
    for (let i = 0; i < 24; i++) {
      const s = document.createElement('span');
      s.style.cssText =
        `left:${Math.random() * 100}%;` +
        `background:${warna[i % warna.length]};` +
        `width:${6 + Math.random() * 6}px;height:${10 + Math.random() * 8}px;` +
        `animation-duration:${5 + Math.random() * 5}s;` +
        `animation-delay:${-Math.random() * 8}s`;
      wadah.appendChild(s);
    }
    hal.prepend(wadah);
  });
})();


// ===== Kartu surat: muncul saat di-scroll =====
(function () {
  const hal = document.getElementById('h-harap');
  if (!hal) return;
  const items = [...hal.querySelectorAll('.kartu-merah')];
  hal.classList.add('siap');

  const cek = () => {
    if (!hal.classList.contains('aktif')) return;
    items.forEach(el => {
      if (el.getBoundingClientRect().top < window.innerHeight * 0.92) el.classList.add('tampak');
    });
  };
  hal.addEventListener('scroll', cek, { passive: true });
  window.addEventListener('resize', cek);
  new MutationObserver(() => setTimeout(cek, 50)).observe(hal, { attributes: true, attributeFilter: ['class'] });
  setTimeout(cek, 300);
})();
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event Scheduler Pro</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root { --primary: #6366f1; --primary-dark: #4f46e5; --danger: #ef4444; }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Poppins',sans-serif; background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); min-height:100vh; color:white; }
    .container { max-width:1100px; margin:0 auto; padding:20px; }

    .hero { text-align:center; padding:100px 20px; }
    .hero h1 { font-size:4rem; font-weight:700; background:linear-gradient(120deg,#fff,#ddd6fe); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }

    .btn-create {
      position:fixed; bottom:30px; right:30px; z-index:999;
      display:flex; align-items:center; gap:12px; background:white; color:var(--primary-dark);
      font-size:1.2rem; font-weight:700; padding:18px 32px; border-radius:50px;
      box-shadow:0 15px 40px rgba(0,0,0,0.4); cursor:pointer; transition:all .3s;
    }
    .btn-create:hover { transform:scale(1.1); }

    /* Modal + Scroll */
    .modal { position:fixed; inset:0; background:rgba(0,0,0,0.9); display:flex; align-items:flex-start; justify-content:center; padding:20px; overflow-y:auto; opacity:0; visibility:hidden; transition:all .4s; z-index:1000; }
    .modal.active { opacity:1; visibility:visible; }
    .modal-content { background:white; color:#333; border-radius:28px; width:100%; max-width:560px; max-height:95vh; overflow:hidden; box-shadow:0 30px 80px rgba(0,0,0,0.5); display:flex; flex-direction:column; }
    .modal-header { padding:30px 30px 0; text-align:center; position:relative; }
    .modal-header h2 { font-size:2rem; color:var(--primary); }
    .close-btn { position:absolute; top:15px; right:20px; font-size:2.5rem; cursor:pointer; color:#999; }
    .modal-body { flex:1; overflow-y:auto; padding:20px 30px; padding-top:10px; }
    .modal-footer { padding:20px 30px 30px; background:white; border-top:1px solid #eee; }

    .input-group { margin-bottom:22px; }
    label { font-weight:600; margin-bottom:8px; display:block; }
    input, textarea { width:100%; padding:14px 18px; border:2px solid #e2e8f0; border-radius:14px; font-size:1rem; }
    input:focus, textarea:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 5px rgba(99,102,241,0.2); }

    .location-options { display:grid; grid-template-columns:repeat(2,1fr); gap:16px; margin:15px 0 10px; }
    @media (min-width:768px) { .location-options { grid-template-columns:repeat(3,1fr); } }

    .location-card {
      position:relative; border-radius:20px; overflow:hidden; cursor:zoom-in; box-shadow:0 8px 25px rgba(0,0,0,0.2);
      height:160px; transition:all .3s;
    }
    .location-card img { width:100%; height:100%; object-fit:cover; transition:transform .5s; }
    .location-card:hover img { transform:scale(1.2); }
    .location-card .overlay {
      position:absolute; inset:0; background:linear-gradient(transparent,rgba(0,0,0,0.8));
      display:flex; flex-direction:column; justify-content:end; padding:15px;
      color:white; font-weight:700; font-size:1.2rem; text-shadow:0 2px 8px rgba(0,0,0,0.8);
    }
    .location-card .capacity {
      font-size:0.9rem; opacity:0.9; margin-top:4px;
    }
    .location-card.selected { outline:6px solid var(--primary); outline-offset:-6px; }

    .lightbox { position:fixed; inset:0; background:rgba(0,0,0,0.95); display:flex; align-items:center; justify-content:center; opacity:0; visibility:hidden; transition:all .4s; z-index:2000; cursor:zoom-out; }
    .lightbox.active { opacity:1; visibility:visible; }
    .lightbox img { max-width:92%; max-height:92vh; border-radius:20px; box-shadow:0 20px 60px rgba(0,0,0,0.7); }
    .lightbox-close { position:absolute; top:30px; right:40px; font-size:3rem; color:white; cursor:pointer; }

    .btn-submit { width:100%; background:linear-gradient(120deg,var(--primary),var(--primary-dark)); color:white; border:none; padding:18px; border-radius:16px; font-size:1.3rem; font-weight:600; cursor:pointer; }
    .btn-submit:hover { transform:translateY(-3px); }

    .loading-overlay { position:absolute; inset:0; background:rgba(255,255,255,0.97); border-radius:28px; display:none; align-items:center; justify-content:center; flex-direction:column; color:var(--primary); font-size:1.3rem; gap:25px; z-index:10; }
    .spinner { width:60px; height:60px; border:7px solid #f0f0f0; border-top:7px solid var(--primary); border-radius:50%; animation:spin 1s linear infinite; }
    @keyframes spin { to { transform:rotate(360deg); } }

    .events-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(340px,1fr)); gap:30px; margin-top:60px; padding-bottom:120px; }
    .event-card { background:rgba(255,255,255,0.2); backdrop-filter:blur(15px); border-radius:28px; padding:32px; border:1px solid rgba(255,255,255,0.3); transition:all .4s; }
    .event-card:hover { transform:translateY(-12px); }
    .capacity-info { font-size:1rem; color:#fff; margin:10px 0; font-weight:600; }
    .full { color:#ff6b6b !important; }
  </style>
</head>
<body>

  <div class="container">
    <div class="hero">
      <h1>Event Scheduler</h1>
      <p>Atur jadwal rapat dengan kapasitas kantor</p>
    </div>
    <div class="events-grid" id="eventsContainer"></div>
  </div>

  <div class="btn-create" onclick="openModal()">
    Buat Acara Baru
  </div>

  <!-- Modal -->
  <div class="modal" id="eventModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Buat Acara Baru</h2>
        <span class="close-btn" onclick="closeModal()">x</span>
      </div>

      <div class="modal-body">
        <div class="input-group">
          <label>Nama Acara</label>
          <input type="text" id="eventName" placeholder="Rapat Bulanan, Workshop, dll">
        </div>

        <div class="input-group">
          <label>Tanggal & Waktu</label>
          <input type="datetime-local" id="eventDateTime">
        </div>

        <div class="input-group">
          <label>Pilih Kantor (Klik gambar untuk preview)</label>
          <div class="location-options">
            <div class="location-card selected" data-location="Kantor 1" onclick="selectLocation(this); showLightbox('assets/kantor 1.jpg')">
              <img src="assets/kantor 1.jpg" alt="Kantor 1">
              <div class="overlay">Kantor 1<div class="capacity">Maks. 20 peserta</div></div>
            </div>
            <div class="location-card" data-location="Kantor 2" onclick="selectLocation(this); showLightbox('assets/kantor 2.jpg')">
              <img src="assets/kantor 2.jpg" alt="Kantor 2">
              <div class="overlay">Kantor 2<div class="capacity">Maks. 25 peserta</div></div>
            </div>
            <div class="location-card" data-location="Kantor 3" onclick="selectLocation(this); showLightbox('assets/kantor 3.jpg')">
              <img src="assets/kantor 3.jpg" alt="Kantor 3">
              <div class="overlay">Kantor 3<div class="capacity">Maks. 15 peserta</div></div>
            </div>
            <div class="location-card" data-location="Kantor 4" onclick="selectLocation(this); showLightbox('assets/kantor 4.jpg')">
              <img src="assets/kantor 4.jpg" alt="Kantor 4">
              <div class="overlay">Kantor 4<div class="capacity">Maks. 25 peserta</div></div>
            </div>
            <div class="location-card" data-location="Kantor 5" onclick="selectLocation(this); showLightbox('assets/kantor 5.jpg')">
              <img src="assets/kantor 5.jpg" alt="Kantor 5">
              <div class="overlay">Kantor 5<div class="capacity">Maks. 10 peserta</div></div>
            </div>
            <div class="location-card" data-location="Kantor 6" onclick="selectLocation(this); showLightbox('assets/kantor 6.jpg')">
              <img src="assets/kantor 6.jpg" alt="Kantor 6">
              <div class="overlay">Kantor 6<div class="capacity">Maks. 10 peserta</div></div>
            </div>
          </div>
        </div>

        <div class="input-group">
          <label>Catatan (opsional)</label>
          <textarea id="eventDesc" rows="3" placeholder="Ruangan, lantai, atau info penting..."></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn-submit" onclick="addEvent()">Simpan Acara</button>
      </div>

      <div class="loading-overlay" id="loading">
        <div class="spinner"></div>
        <div>Menyimpan acara...</div>
      </div>
    </div>
  </div>

  <!-- Lightbox -->
  <div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <span class="lightbox-close" onclick="closeLightbox()">x</span>
    <img id="lightboxImg" src="" alt="Preview">
  </div>

  <script>
    // Kapasitas maksimal tiap kantor (ubah sesuai kebutuhan)
    const kapasitas = {
      "Kantor 1": 20,
      "Kantor 2": 25,
      "Kantor 3": 15,
      "Kantor 4": 25,
      "Kantor 5": 10,
      "Kantor 6": 10
    };

    let selectedLocation = "Kantor 1";

    function selectLocation(el) {
      document.querySelectorAll('.location-card').forEach(c => c.classList.remove('selected'));
      el.classList.add('selected');
      selectedLocation = el.getAttribute('data-location');
    }

    function showLightbox(src) {
      document.getElementById('lightboxImg').src = src;
      document.getElementById('lightbox').classList.add('active');
    }
    function closeLightbox() { document.getElementById('lightbox').classList.remove('active'); }
    function openModal() { document.getElementById('eventModal').classList.add('active'); }
    function closeModal() { document.getElementById('eventModal').classList.remove('active'); }

    window.onclick = e => {
      if (e.target === document.getElementById('eventModal')) closeModal();
      if (e.target === document.getElementById('lightbox')) closeLightbox();
    };

    function hitungPeserta(kantor) {
      let events = JSON.parse(localStorage.getItem('events') || '[]');
      return events.filter(e => e.location === kantor).length;
    }

    function addEvent() {
      const name = document.getElementById('eventName').value.trim();
      const dateTime = document.getElementById('eventDateTime').value;
      const desc = document.getElementById('eventDesc').value.trim();

      if (!name || !dateTime) {
        alert('Nama acara dan waktu wajib diisi!');
        return;
      }

      const jumlahSekarang = hitungPeserta(selectedLocation);
      if (jumlahSekarang >= kapasitas[selectedLocation]) {
        alert(`Maaf, ${selectedLocation} sudah penuh! (Maksimal ${kapasitas[selectedLocation]} peserta)`);
        return;
      }

      document.getElementById('loading').style.display = 'flex';

      setTimeout(() => {
        const event = { id: Date.now(), name, dateTime, location: selectedLocation, desc: desc || '-' };
        let events = JSON.parse(localStorage.getItem('events') || '[]');
        events.push(event);
        localStorage.setItem('events', JSON.stringify(events));

        // Reset form
        document.getElementById('eventName').value = '';
        document.getElementById('eventDateTime').value = '';
        document.getElementById('eventDesc').value = '';
        document.querySelectorAll('.location-card').forEach(c => c.classList.remove('selected'));
        document.querySelector('.location-card').classList.add('selected');
        selectedLocation = "Kantor 1";

        document.getElementById('loading').style.display = 'none';
        closeModal();
        loadEvents();
      }, 1400);
    }

    function loadEvents() {
      const container = document.getElementById('eventsContainer');
      let events = JSON.parse(localStorage.getItem('events') || '[]')
        .sort((a,b) => new Date(a.dateTime) - new Date(b.dateTime));

      if (events.length === 0) {
        container.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:120px;font-size:1.6rem;opacity:0.8;">
          Belum ada acara.<br><small>Gunakan tombol di kanan bawah untuk mulai!</small>
        </div>`;
        return;
      }

      container.innerHTML = '';
      events.forEach(ev => {
        const jumlah = hitungPeserta(ev.location);
        const max = kapasitas[ev.location];
        const d = new Date(ev.dateTime).toLocaleString('id-ID', {
          weekday:'long', day:'numeric', month:'long', year:'numeric', hour:'2-digit', minute:'2-digit'
        });

        const div = document.createElement('div');
        div.className = 'event-card';
        div.innerHTML = `
          <h3 style="font-size:1.6rem;margin-bottom:12px;">${ev.name}</h3>
          <p style="font-weight:600;margin:10px 0;">${d}</p>
          <p class="capacity-info ${jumlah >= max ? 'full' : ''}">
            Kantor: ${ev.location} • ${jumlah} / ${max} peserta
          </p>
          <p style="margin:12px 0;opacity:0.9;line-height:1.6;">${ev.desc}</p>
          <button onclick="deleteEvent(${ev.id})" style="background:#ef4444;color:white;border:none;padding:12px 24px;border-radius:14px;cursor:pointer;font-weight:600;">
            Hapus Acara
          </button>
        `;
        container.appendChild(div);
      });
    }

    function deleteEvent(id) {
      if (confirm('Yakin ingin menghapus acara ini?')) {
        let events = JSON.parse(localStorage.getItem('events') || '[]');
        events = events.filter(e => e.id !== id);
        localStorage.setItem('events', JSON.stringify(events));
        loadEvents();
      }
    }

    document.addEventListener('DOMContentLoaded', loadEvents);
  </script>
</body>
</html>
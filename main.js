document.addEventListener("DOMContentLoaded", function () {
  // =========================================================
  // 1. LOGIC BACKGROUND SLIDESHOW (LOGIN & REGISTER)
  // =========================================================
  const layer1 = document.getElementById("bgLayer1");
  const layer2 = document.getElementById("bgLayer2");

  if (layer1 && layer2) {
    // --- KONFIGURASI GAMBAR ---
    // Pastikan path ini sesuai dengan lokasi gambar Anda.
    // Jika gambar ada di folder assets/img/, gunakan: 'assets/img/namafile.jpg'
    const img1 = "png/teloo.jpg";
    const img2 = "png/telkk.jpg";

    // Set gambar awal agar tidak kosong saat load
    layer1.style.backgroundImage = `url('${img1}')`;
    layer2.style.backgroundImage = `url('${img2}')`;

    let currentLayer = 1;

    // Ganti gambar setiap 5 detik (5000ms)
    setInterval(() => {
      if (currentLayer === 1) {
        // Fade In Layer 2, Fade Out Layer 1
        layer2.style.opacity = 1;
        layer1.style.opacity = 0;
        currentLayer = 2;
      } else {
        // Fade In Layer 1, Fade Out Layer 2
        layer1.style.opacity = 1;
        layer2.style.opacity = 0;
        currentLayer = 1;
      }
    }, 5000);
  }

  // =========================================================
  // 2. LOGIC SEARCH & FILTER TABLE (DASHBOARD)
  // =========================================================
  window.filterTable = function () {
    const inputName = document.getElementById("searchInput");
    const selectJurusan = document.getElementById("jurusanFilter");

    // Jika elemen search/filter tidak ada (misal di halaman login), hentikan fungsi
    if (!inputName || !selectJurusan) return;

    const filterName = inputName.value.toUpperCase();
    const filterJurusan = selectJurusan.value.toUpperCase();

    const table = document.getElementById("alumniTable");
    if (!table) return;

    const tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
      // Index kolom berdasarkan struktur HTML Dashboard:
      // 0=No, 1=Foto, 2=Nama, 3=Angkatan, 4=Jurusan, 5=Pekerjaan, 6=Kontak

      let tdNama = tr[i].getElementsByTagName("td")[2];
      let tdJurusan = tr[i].getElementsByTagName("td")[4];

      if (tdNama && tdJurusan) {
        let txtNama = tdNama.textContent || tdNama.innerText;
        let txtJurusan = tdJurusan.textContent || tdJurusan.innerText;

        // Logika Filter:
        // 1. Nama harus mengandung kata kunci pencarian
        // 2. Jurusan harus sama dengan pilihan dropdown (atau tampilkan semua jika dropdown kosong)

        const matchName = txtNama.toUpperCase().indexOf(filterName) > -1;
        const matchJurusan =
          filterJurusan === "" ||
          txtJurusan.toUpperCase().indexOf(filterJurusan) > -1;

        if (matchName && matchJurusan) {
          tr[i].style.display = ""; // Tampilkan baris
        } else {
          tr[i].style.display = "none"; // Sembunyikan baris
        }
      }
    }
  };
});

// Inisialisasi array keranjang dan elemen produk
const keranjang = [];
const produkEls = document.querySelectorAll(".produk");

// fungsi tambah ke keranjang
function tambahKeranjang(index) {
  const itemEl = produkEls[index];
  const btn = itemEl.querySelector(".btn-primary");
  const nama = itemEl.querySelector("h3").textContent;

  console.log(`Menambahkan ${nama} ke keranjang`); // Tambahkan log

  // Cek apakah sudah ada di keranjang
  if (btn.dataset.inCart === "1") {
    Swal.fire({
      icon: "error",
      title: "Waduh...",
      text: `Menu "${nama}" udah masuk keranjang nih...`,
    });
    return;
  }

  // Ambil harga produk
  const hargaText = itemEl.querySelector(".price").textContent;
  const harga = parseInt(hargaText.replace(/\D/g, ""), 10);

  // Tambahkan ke keranjang
  keranjang.push({ nama, harga, index });

  // Item hanya bisa ditambahkan sekali
  btn.dataset.inCart = "1";

  // Update tampilan keranjang
  renderKeranjang();
}

// Fungsi render keranjang
function renderKeranjang() {
  const list = document.getElementById("keranjang-list");
  list.innerHTML = "";
  let total = 0;

  // loop tiap item di keranjang
  keranjang.forEach((item, idx) => {
    // buat elemen list item
    const li = document.createElement("li");
    li.style.display = "flex";
    li.style.justifyContent = "space-between";
    li.style.alignItems = "center";
    li.style.padding = "6px 0";

    // nama dan harga
    const text = document.createElement("span");
    text.textContent = `${item.nama} - Rp ${item.harga.toLocaleString("id-ID")}`;

    // tombol hapus
    const btn = document.createElement("button");
    btn.textContent = "Hapus";
    btn.onclick = () => hapusKeranjangConfirm(idx);
    btn.style.marginLeft = "8px";
    btn.className = "btn-danger";

    // gabungkan elemen ke list keranjang
    li.appendChild(text);
    li.appendChild(btn);
    list.appendChild(li);

    // hitung total
    total += item.harga;
  });

  // update total harga
  document.getElementById("total-harga").textContent = `Total: Rp ${total.toLocaleString("id-ID")}`;
}

// fungsi hapus dari keranjang
function hapusKeranjang(index) {
  if (index >= 0 && index < keranjang.length) {
    // hapus item dari keranjang
    const removed = keranjang.splice(index, 1)[0];

    // reset tombol produk yang dihapus
    const prodBtn = produkEls[removed.index].querySelector(".btn-primary");
    if (prodBtn) {
      prodBtn.dataset.inCart = "0";
      prodBtn.textContent = "Tambah ke Keranjang";
      prodBtn.disabled = false;
      prodBtn.style.opacity = "";
    }
    renderKeranjang();
  }
}

// fungsi konfirmasi hapus
function hapusKeranjangConfirm(index) {
  const item = keranjang[index];
  if (!item) return;

  // tampilkan konfirmasi dengan SweetAlert2
  Swal.fire({
    title: `Mau hapus "${item.nama}" dari keranjang?`,
    icon: "question",
    showCancelButton: true,
    confirmButtonText: "Hapus",
    cancelButtonText: "Batal",
    reverseButtons: true,
  }).then((result) => {
    if (result.isConfirmed) {
      hapusKeranjang(index);
      // tampilkan notifikasi berhasil dihapus
      Swal.fire({
        icon: "success",
        title: "Dihapus",
        text: `"${item.nama}" udah dihapus dari keranjang.`,
        timer: 1400,
        showConfirmButton: false,
      });
    }
  });
}

// fungsi filter produk
function filterProduk(kategori) {
  produkEls.forEach((el) => {
    const match = kategori === "Semua" || el.dataset.kategori === kategori;
    el.style.display = match ? "flex" : "none";
  });
}

// Tombol filter produk
const btnSemua = document.getElementById('btn-semua');
const btnMakanan = document.getElementById('btn-makanan');
const btnMinuman = document.getElementById('btn-minuman');
const buttons = [btnSemua, btnMakanan, btnMinuman];

const produkItems = document.querySelectorAll('.produk-item');

function setActiveButton(targetBtn) {
  buttons.forEach(btn => {
    btn.classList.remove('active', 'btn-primary');
    btn.classList.add('btn-outline-primary');
  });
  targetBtn.classList.remove('btn-outline-primary');
  targetBtn.classList.add('btn-primary', 'active');
}

function filterProduk(kategori) {
  produkItems.forEach(item => {
    if (kategori === 'Semua' || item.dataset.kategori === kategori) {
      item.style.display = '';
    } else {
      item.style.display = 'none';
    }
  });
}

btnSemua.addEventListener('click', () => {
  setActiveButton(btnSemua);
  filterProduk('Semua');
});
btnMakanan.addEventListener('click', () => {
  setActiveButton(btnMakanan);
  filterProduk('Makanan');
});
btnMinuman.addEventListener('click', () => {
  setActiveButton(btnMinuman);
  filterProduk('Minuman');
});

window.addEventListener('DOMContentLoaded', () => {
  setActiveButton(btnSemua);
  filterProduk('Semua');
});

const products = window.products || [];

// Keranjang dari localStorage
let cart = JSON.parse(localStorage.getItem('cart')) || [];
const listKeranjang = document.getElementById('cart-items');
const totalHargaEl = document.getElementById('cart-total');

function simpanKeranjang() {
  localStorage.setItem('cart', JSON.stringify(cart));
}

function updateKeranjang() {
  listKeranjang.innerHTML = '';
  let total = 0;

  if (cart.length === 0) {
    listKeranjang.innerHTML = '<li class="list-group-item">Keranjang kosong.</li>';
    totalHargaEl.innerText = '0';
    return;
  }

  cart.forEach(item => {
    const product = products.find(p => p.id === item.id);
    const subtotal = product.harga * item.qty;
    total += subtotal;

    const li = document.createElement('li');
    li.classList.add('list-group-item', 'd-flex', 'justify-content-between', 'align-items-center');

    const textSpan = document.createElement('span');
    textSpan.textContent = `${product.nama} (x${item.qty})`;

    const subtotalSpan = document.createElement('span');
    subtotalSpan.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

    // Tombol batalkan (dengan SweetAlert2)
    const btnBatalkan = document.createElement('button');
    btnBatalkan.classList.add('btn', 'btn-sm', 'btn-danger', 'ms-3');
    btnBatalkan.textContent = 'Batalkan';

    btnBatalkan.addEventListener('click', () => {
      Swal.fire({
        title: "Apakah kamu yakin akan menghapus produk ini?",
        showDenyButton: true,
        showCancelButton: false, 
        confirmButtonText: "Hapus",
        denyButtonText: "Batalkan",
      }).then((result) => {
        if (result.isConfirmed) {
          // Jika klik "Hapus", baru hapus item
          cart = cart.filter(ci => ci.id !== item.id);
          simpanKeranjang();
          updateKeranjang();
          Swal.fire("Produk berhasil dihapus!", "", "success");
        }
      });
    });

    li.appendChild(textSpan);
    li.appendChild(subtotalSpan);
    li.appendChild(btnBatalkan);

    listKeranjang.appendChild(li);
  });

  totalHargaEl.innerText = total.toLocaleString('id-ID');
}

function tambahKeranjang(id) {
  const index = cart.findIndex(item => item.id === id);
  if (index !== -1) {
    // SweetAlert2 
    Swal.fire({
      icon: "error",
      title: "Oops...",
      text: "Produk yang kamu pilih sudah ada dalam keranjang!",
    });
  } else {
    cart.push({ id: id, qty: 1 });
    simpanKeranjang();
    updateKeranjang();
  }
}

document.querySelectorAll('.btn-tambah-keranjang').forEach(button => {
  button.addEventListener('click', () => {
    const idProduk = parseInt(button.getAttribute('data-id'));
    tambahKeranjang(idProduk);
  });
});

updateKeranjang();
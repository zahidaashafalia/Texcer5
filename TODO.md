# Texcer Hot - TODO Profile Modern (Texcer Hot Premium)

## Plan (Update sesuai Task Besar Texcer Hot)

### Step 0 — Refactor HOME (card + modal detail + reviews)
- [ ] Perbaiki `index.php`: hilangkan tulisan loading.
- [ ] Perbaiki `assets/js/app.js`: card modern (rating, detail, add cart) + modal memakai `api/product_detail.php`.
- [ ] Perbaiki `assets/css/style.css`: styling card grid, hover glow, skeleton shimmer, rating stars, modal zoom/animation.

### Step 1 — Reviews (hanya boleh jika order delivered)
- [ ] Update `api/reviews.php`: validasi `orders.status = delivered`.
- [ ] Pastikan `api/product_detail.php` menampilkan ulasan + avg rating.

### Step 2 — Alamat (default wajib dipakai saat checkout)
- [ ] Update `checkout.php` supaya otomatis select alamat default dan validasi wajib.
- [ ] Pastikan `api/checkout.php` sudah memaksa `address_id` dan validasi user ownership (sudah sebagian).

### Step 3 — Admin shipping (tracking/timeline + notifications)
- [ ] Update `admin/orders.php`: saat status diubah, juga update tabel `shipments` (tracking_code, status) dan insert timeline (via shipments.updated_at).
- [ ] Update notifications: insert ke `notifications` saat status berubah.

### Step 4 — Database schema/relasi
- [ ] Update `database.sql` sesuai requirement tambahan: pastikan `orders.tracking_code`, tabel `shipments` sesuai snippet, dan relasi.
- [ ] Pastikan relasi user -> orders, orders -> order_items, orders -> shipments, users -> addresses, users -> reviews.

### Step 5 — Uji manual
- [ ] Home: kategori sesuai jumlah (Mie 2, Dimsum 3, Mercon 2, Minuman 5).
- [ ] Modal detail tampil: level pedas, topping, stok, rating, ulasan.
- [ ] Review submit hanya setelah delivered.
- [ ] Checkout pakai alamat default.
- [ ] Admin update status memicu notifications user.


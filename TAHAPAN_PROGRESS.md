# Progress & Rincian Tahapan Kegiatan WebGIS Kelapa Jambi

**Kelompok 4:** Alif Aditya, Muhammad Reyhan, Husnul Hotimah  
**Topik:** WebGIS Pemetaan Sebaran dan Produktivitas Perkebunan Kelapa di Provinsi Jambi  
**Stack:** CodeIgniter 4 + Template SB Admin + Leaflet.js

---

## Status Progress Keseluruhan

- [x] **Video 01:** Persiapan Tools (VS Code, Laragon, Composer, SB Admin, CodeIgniter 4)
- [x] **Video 02:** Setup Proyek `webgis-kelapa-jambi`, `.env`, `$baseURL`, integrasi `v-template.php`, `Home.php`
- [x] **Video 03:** Pemasangan Leaflet.js & Pembuatan **View Map** (Terpusat di Provinsi Jambi)
- [x] **Video 04:** Pembuatan **Base Map** (Fitur Ganti Tema Peta: Standar OSM, Satelit, Gelap, Terang, Topografi)
- [x] **Video 05:** Pembuatan **Marker** Sebaran Kebun Kelapa Jambi + Popup Informasi
- [x] **Video 08:** Pembuatan **Polygon** Areal Kebun + Perhitungan Produktivitas Kelapa (ton/ha) & Klasifikasi
- [x] **Video 09:** Integrasi **GeoJSON** Wilayah/Zona Kebun Kelapa (`public/geojson/kebun_kelapa_jambi.geojson`)
- [ ] **Video 10–14:** Interaksi Lanjutan (Get Koordinat klik peta, Radius, Geolocation, Rute)
- [ ] **Video 15–18:** Integrasi Database MySQL & CRUD Data Lokasi/Produktivitas Kebun Kelapa

---

## Rincian Tahapan Kegiatan ke-3 (Video 3: View Map)

1. **Pemasangan Library Leaflet.js pada Template Utama (`app/Views/v-template.php`)**
   - Menambahkan link CSS Leaflet (`leaflet@1.9.4/dist/leaflet.css`) dan script JS Leaflet (`leaflet@1.9.4/dist/leaflet.js`) pada bagian `<head>` di `app/Views/v-template.php` agar dapat digunakan oleh seluruh halaman view.
   - Menyesuaikan judul halaman dinamis (`<?= esc($judul ?? 'WebGIS') ?> | WebGIS Kelapa Jambi`) dan nama aplikasi pada navbar menjadi **WebGIS Kelapa Jambi**.
2. **Pembuatan Peta Dasar di `app/Views/v_view_map.php`**
   - Membuat elemen kontainer `<div id="map">` dengan tinggi `550px`.
   - Menginisialisasi objek peta Leaflet (`L.map('map')`) dengan titik koordinat tengah **Provinsi Jambi** `[-1.6101, 103.6131]` dan zoom level `8`.
   - Menambahkan *tile layer* OpenStreetMap sebagai peta dasar.

---

## Rincian Tahapan Kegiatan ke-4 (Video 4: Base Map / Ganti Tema Peta)

1. **Pembuatan Helper Tema Peta (`public/js/basemaps.js`)**
   - Membuat fungsi `initBasemapLayers(map, defaultTheme)` yang menyediakan 5 pilihan tema peta:
     - **OpenStreetMap (Standar)**
     - **Satelit (Esri World Imagery)** — optimal untuk melihat tutupan lahan perkebunan kelapa
     - **Tema Gelap (CartoDB Dark)**
     - **Tema Terang (CartoDB Light)**
     - **Topografi (OpenTopoMap)**
   - Menambahkan kontrol layer bawaan Leaflet (`L.control.layers`) di pojok kanan atas peta.
2. **Implementasi Halaman `app/Views/v_base_map.php`**
   - Menambahkan tombol cepat ganti tema peta pada header card serta kontrol layer di peta agar pengguna dapat mengganti tema peta secara langsung.

---

## Rincian Tahapan Kegiatan ke-5 (Video 5: Marker Sebaran)

1. **Penambahan Method `Marker()` di `app/Controllers/Home.php` & Link Sidebar**
   - Menambahkan method `Marker()` pada Controller `Home` yang memanggil view `v_marker`.
   - Memperbarui menu sidebar *Tanpa Database* di `app/Views/v-template.php` agar mengarah ke `base_url('Home/Marker')`.
2. **Implementasi `app/Views/v_marker.php`**
   - Menampilkan titik sebaran kebun kelapa di sentra perkebunan kelapa Provinsi Jambi (Tanjung Jabung Barat, Tanjung Jabung Timur, Muaro Jambi, Batanghari, Tebo).
   - Setiap marker dilengkapi popup informasi: Nama Kebun, Kabupaten, Luas Lahan (ha), Produksi Kelapa (ton), dan Produktivitas (ton/ha).

---

## Rincian Tahapan Kegiatan ke-8 & ke-9 (Polygon & GeoJSON Produktivitas)

1. **Pembuatan Halaman `app/Views/v_polygon.php` (Video 8 - Polygon)**
   - Menggambar area poligon perkebunan kelapa dengan klasifikasi warna berdasarkan produktivitas (`Produksi Kelapa / Luas Lahan`):
     - **Tinggi** ($\ge 1.8$ ton/ha): Hijau
     - **Sedang** ($1.2 - 1.79$ ton/ha): Kuning
     - **Rendah** ($< 1.2$ ton/ha): Merah
   - Dilengkapi badge legenda di header dan popup detail saat poligon diklik.
2. **Pembuatan File & Halaman GeoJSON (`public/geojson/kebun_kelapa_jambi.geojson` & `app/Views/v_geojson.php`) (Video 9 - GeoJSON)**
   - Membuat dataset spasial berformat `.geojson` berisi zona perkebunan kelapa per kabupaten di Jambi.
   - Memuat data `.geojson` secara asinkron menggunakan `fetch()` dan menampilkannya dengan `L.geoJSON()` lengkap dengan styling otomatis berdasarkan klasifikasi hasil panen.

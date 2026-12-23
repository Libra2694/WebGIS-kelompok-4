<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-map-marker-alt me-1"></i>
        Sebaran Titik Perkebunan Kelapa di Provinsi Jambi (Tahap Video 05 - Marker)
    </div>
    <div class="card-body">
        <div id="map" style="width: 100%; height: 550px; border-radius: 6px;"></div>
    </div>
</div>

<script src="<?= base_url('js/basemaps.js') ?>"></script>
<script>
    const map = L.map('map').setView([-1.45, 103.55], 8);
    initBasemapLayers(map, 'osm');

    const kebunKelapa = [
        {
            nama: 'Sentra Kelapa Kuala Tungkal',
            kabupaten: 'Tanjung Jabung Barat',
            lat: -0.8214,
            lng: 103.4612,
            luas: 12500,
            produksi: 24500
        },
        {
            nama: 'Perkebunan Kelapa Mendahara',
            kabupaten: 'Tanjung Jabung Timur',
            lat: -1.0452,
            lng: 103.6584,
            luas: 14800,
            produksi: 29600
        },
        {
            nama: 'Kebun Kelapa Nipah Panjang',
            kabupaten: 'Tanjung Jabung Timur',
            lat: -1.0695,
            lng: 104.1842,
            luas: 9200,
            produksi: 16560
        },
        {
            nama: 'Kebun Kelapa Kumpeh Ulu',
            kabupaten: 'Muaro Jambi',
            lat: -1.6185,
            lng: 103.7512,
            luas: 3400,
            produksi: 5100
        },
        {
            nama: 'Kebun Kelapa Betara',
            kabupaten: 'Tanjung Jabung Barat',
            lat: -1.0085,
            lng: 103.3215,
            luas: 7600,
            produksi: 13680
        },
        {
            nama: 'Kebun Kelapa Muara Bulian',
            kabupaten: 'Batanghari',
            lat: -1.7154,
            lng: 103.2718,
            luas: 1850,
            produksi: 2035
        },
        {
            nama: 'Kebun Kelapa Rimbo Bujang',
            kabupaten: 'Tebo',
            lat: -1.3519,
            lng: 102.1184,
            luas: 1200,
            produksi: 1440
        }
    ];

    kebunKelapa.forEach(item => {
        const produktivitas = (item.produksi / item.luas).toFixed(2);
        L.marker([item.lat, item.lng])
            .addTo(map)
            .bindPopup(`
                <div style="min-width: 210px;">
                    <h6 class="mb-1 fw-bold">${item.nama}</h6>
                    <small class="text-muted d-block mb-2">${item.kabupaten}, Jambi</small>
                    <table class="table table-sm table-borderless mb-0" style="font-size: 12px;">
                        <tr><td>Luas Lahan</td><td>: <strong>${item.luas.toLocaleString('id-ID')} ha</strong></td></tr>
                        <tr><td>Produksi Kelapa</td><td>: <strong>${item.produksi.toLocaleString('id-ID')} ton</strong></td></tr>
                        <tr><td>Produktivitas</td><td>: <strong>${produktivitas} ton/ha</strong></td></tr>
                    </table>
                </div>
            `);
    });
</script>

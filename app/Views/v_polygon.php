<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <i class="fas fa-draw-polygon me-1"></i>
            Pemetaan Polygon Areal &amp; Klasifikasi Produktivitas Kelapa (Tahap Video 08 - Polygon)
        </div>
        <div class="small">
            <span class="badge bg-success">Tinggi (&ge; 1.8 ton/ha)</span>
            <span class="badge bg-warning text-dark">Sedang (1.2 - 1.79 ton/ha)</span>
            <span class="badge bg-danger">Rendah (&lt; 1.2 ton/ha)</span>
        </div>
    </div>
    <div class="card-body">
        <div id="map" style="width: 100%; height: 550px; border-radius: 6px;"></div>
    </div>
</div>

<script src="<?= base_url('js/basemaps.js') ?>"></script>
<script>
    const map = L.map('map').setView([-1.35, 103.55], 8);
    initBasemapLayers(map, 'satellite');

    const areaKelapa = [
        {
            nama: 'Blok A - Mendahara (Tanjab Timur)',
            luas: 14800,
            produksi: 29600,
            coords: [
                [-0.98, 103.58],
                [-0.98, 103.74],
                [-1.12, 103.74],
                [-1.12, 103.58]
            ]
        },
        {
            nama: 'Blok B - Kuala Tungkal (Tanjab Barat)',
            luas: 12500,
            produksi: 24500,
            coords: [
                [-0.76, 103.38],
                [-0.76, 103.54],
                [-0.90, 103.54],
                [-0.90, 103.38]
            ]
        },
        {
            nama: 'Blok C - Nipah Panjang (Tanjab Timur)',
            luas: 9200,
            produksi: 16560,
            coords: [
                [-1.00, 104.10],
                [-1.00, 104.26],
                [-1.14, 104.26],
                [-1.14, 104.10]
            ]
        },
        {
            nama: 'Blok D - Kumpeh Ulu (Muaro Jambi)',
            luas: 3400,
            produksi: 5100,
            coords: [
                [-1.55, 103.67],
                [-1.55, 103.83],
                [-1.69, 103.83],
                [-1.69, 103.67]
            ]
        },
        {
            nama: 'Blok E - Muara Bulian (Batanghari)',
            luas: 1850,
            produksi: 2035,
            coords: [
                [-1.65, 103.19],
                [-1.65, 103.35],
                [-1.79, 103.35],
                [-1.79, 103.19]
            ]
        }
    ];

    function getKlasifikasi(produktivitas) {
        if (produktivitas >= 1.8) return { label: 'Tinggi', color: '#198754' };
        if (produktivitas >= 1.2) return { label: 'Sedang', color: '#ffc107' };
        return { label: 'Rendah', color: '#dc3545' };
    }

    areaKelapa.forEach(area => {
        const prod = area.produksi / area.luas;
        const kelas = getKlasifikasi(prod);

        L.polygon(area.coords, {
            color: kelas.color,
            fillColor: kelas.color,
            fillOpacity: 0.45,
            weight: 2
        })
        .addTo(map)
        .bindPopup(`
            <div style="min-width: 210px;">
                <h6 class="mb-1 fw-bold">${area.nama}</h6>
                <span class="badge mb-2" style="background-color: ${kelas.color};">Produktivitas ${kelas.label}</span>
                <table class="table table-sm table-borderless mb-0" style="font-size: 12px;">
                    <tr><td>Luas Lahan</td><td>: <strong>${area.luas.toLocaleString('id-ID')} ha</strong></td></tr>
                    <tr><td>Produksi Kelapa</td><td>: <strong>${area.produksi.toLocaleString('id-ID')} ton</strong></td></tr>
                    <tr><td>Produktivitas</td><td>: <strong>${prod.toFixed(2)} ton/ha</strong></td></tr>
                </table>
            </div>
        `);
    });
</script>

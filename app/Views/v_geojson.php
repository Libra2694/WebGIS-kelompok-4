<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <i class="fas fa-map-marked-alt me-1"></i>
            Peta GeoJSON Zona Perkebunan Kelapa Jambi (Tahap Video 09 - GeoJSON)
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
    initBasemapLayers(map, 'osm');

    function styleByKlasifikasi(klasifikasi) {
        if (klasifikasi === 'Tinggi') return '#198754';
        if (klasifikasi === 'Sedang') return '#ffc107';
        return '#dc3545';
    }

    fetch('<?= base_url('geojson/kebun_kelapa_jambi.geojson') ?>')
        .then(res => res.json())
        .then(data => {
            L.geoJSON(data, {
                style: feature => {
                    const color = styleByKlasifikasi(feature.properties.klasifikasi);
                    return {
                        color: color,
                        fillColor: color,
                        fillOpacity: 0.45,
                        weight: 2
                    };
                },
                onEachFeature: (feature, layer) => {
                    const p = feature.properties;
                    const prod = (p.produksi_ton / p.luas_ha).toFixed(2);
                    layer.bindPopup(`
                        <div style="min-width: 210px;">
                            <h6 class="mb-1 fw-bold">${p.nama}</h6>
                            <small class="text-muted d-block mb-2">Kab. ${p.kabupaten}</small>
                            <table class="table table-sm table-borderless mb-0" style="font-size: 12px;">
                                <tr><td>Luas Lahan</td><td>: <strong>${p.luas_ha.toLocaleString('id-ID')} ha</strong></td></tr>
                                <tr><td>Produksi Kelapa</td><td>: <strong>${p.produksi_ton.toLocaleString('id-ID')} ton</strong></td></tr>
                                <tr><td>Produktivitas</td><td>: <strong>${prod} ton/ha</strong></td></tr>
                                <tr><td>Klasifikasi</td><td>: <strong>${p.klasifikasi}</strong></td></tr>
                            </table>
                        </div>
                    `);
                }
            }).addTo(map);
        })
        .catch(err => console.error('Gagal memuat GeoJSON:', err));
</script>

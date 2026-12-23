<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <i class="fas fa-layer-group me-1"></i>
            Pengaturan Tema Peta 
        </div>
        <div class="btn-group btn-group-sm" role="group" aria-label="Pilih Tema Peta">
            <button type="button" class="btn btn-outline-primary active" onclick="switchTheme('osm', this)">Standar (OSM)</button>
            <button type="button" class="btn btn-outline-success" onclick="switchTheme('satellite', this)">Satelit</button>
            <button type="button" class="btn btn-outline-dark" onclick="switchTheme('dark', this)">Gelap (Dark)</button>
            <button type="button" class="btn btn-outline-secondary" onclick="switchTheme('light', this)">Terang (Light)</button>
            <button type="button" class="btn btn-outline-warning" onclick="switchTheme('topo', this)">Topografi</button>
        </div>
    </div>
    <div class="card-body">
        <p class="text-muted small mb-2">
            Pilih tema peta melalui tombol di atas atau ikon layer di pojok kanan atas peta. Tema <strong>Satelit</strong> sangat direkomendasikan untuk mengamati tutupan lahan perkebunan kelapa sawit di Provinsi Jambi.
        </p>
        <div id="map" style="width: 100%; height: 550px; border-radius: 6px;"></div>
    </div>
</div>

<script src="<?= base_url('js/basemaps.js') ?>"></script>
<script>
    const map = L.map('map').setView([-1.6101, 103.6131], 8);
    const { themes } = initBasemapLayers(map, 'osm');

    function switchTheme(themeKey, btn) {
        Object.values(themes).forEach(layer => {
            if (map.hasLayer(layer)) {
                map.removeLayer(layer);
            }
        });
        if (themes[themeKey]) {
            themes[themeKey].addTo(map);
        }
        document.querySelectorAll('[aria-label="Pilih Tema Peta"] .btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
    }
</script>

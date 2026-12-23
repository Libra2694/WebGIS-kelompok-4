<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-map me-1"></i>
        Peta Dasar 
    </div>
    <div class="card-body">
        <div id="map" style="width: 100%; height: 550px; border-radius: 6px;"></div>
    </div>
</div>

<script>
    // Inisialisasi View Map terpusat di Provinsi Jambi
    const map = L.map('map').setView([-1.6101, 103.6131], 8);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
</script>

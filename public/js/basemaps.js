/**
 * Helper Basemap (Tema Peta) untuk Leaflet.js
 * Digunakan agar seluruh halaman peta mendukung fitur ganti tema.
 */
function initBasemapLayers(map, defaultTheme = 'osm') {
    const themes = {
        osm: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }),
        satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics'
        }),
        dark: L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap &copy; CARTO'
        }),
        light: L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap &copy; CARTO'
        }),
        topo: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
            maxZoom: 17,
            attribution: 'Map data: &copy; OpenStreetMap, SRTM | Map style: &copy; OpenTopoMap'
        })
    };

    const baseMaps = {
        'OpenStreetMap (Standar)': themes.osm,
        'Satelit (Esri Imagery)': themes.satellite,
        'Tema Gelap (Dark)': themes.dark,
        'Tema Terang (Light)': themes.light,
        'Topografi (Terrain)': themes.topo
    };

    const activeLayer = themes[defaultTheme] || themes.osm;
    activeLayer.addTo(map);
    L.control.layers(baseMaps, null, { position: 'topright' }).addTo(map);

    return { themes, baseMaps };
}

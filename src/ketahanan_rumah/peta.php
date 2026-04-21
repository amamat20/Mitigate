<?php
// Baca data RW dari file JSON
$rw_file = __DIR__ . '/rw_data.json';
$rw_data = [];
if (file_exists($rw_file)) {
    $rw_data = json_decode(file_get_contents($rw_file), true);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta Ketahanan Rumah - Sekeloa</title>

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        body { margin: 0; padding: 0; }
        #map { height: 100vh; width: 100%; }
        .legend {
            background: white;
            line-height: 1.5;
            padding: 8px;
            border-radius: 5px;
            box-shadow: 0 0 6px rgba(0,0,0,0.3);
            font-size: 14px;
        }
        .legend i {
            width: 18px;
            height: 18px;
            float: left;
            margin-right: 8px;
            opacity: 0.7;
        }
    </style>
</head>
<body>

<div id="map"></div>

<script>
// Inisialisasi peta
var map = L.map('map').setView([-6.891569, 107.621975],16);

// Tambahkan tile peta dasar
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '© OpenStreetMap'
}).addTo(map);

// Data RW score dari PHP
var rwData = <?php echo json_encode($rw_data); ?>;

// Fungsi pewarnaan polygon
function getColor(score) {
    if (score >= 0.7) return "#2ecc71"; // hijau
    if (score >= 0.4) return "#f1c40f"; // kuning
    return "#e74c3c";                   // merah
}

// Style tiap feature polygon
function style(feature) {
    var rw = feature.properties.rw;
    var rwInfo = rwData[rw];

    if (rwInfo) {
        return {
            fillColor: getColor(rwInfo.average_score),
            weight: 1,
            opacity: 1,
            color: '#333',
            fillOpacity: 0.6
        };
    } else {
        return {
            fillColor: '#bdc3c7', // abu-abu jika belum ada data
            weight: 1,
            opacity: 1,
            color: '#999',
            fillOpacity: 0.4
        };
    }
}

// Popup info
function onEachFeature(feature, layer) {
    var rw = feature.properties.rw;
    var rwInfo = rwData[rw];

    var popup = "<b>RW " + rw + "</b><br>";
    if (rwInfo) {
        popup += "Rata-rata skor: <b>" + rwInfo.average_score.toFixed(2) + "</b><br>";
        popup += "Jumlah rumah: " + rwInfo.count;
    } else {
        popup += "<i>Belum ada data</i>";
    }
    layer.bindPopup(popup);
}

// Load GeoJSON file
fetch('sekeloa_rw.geojson')
    .then(response => response.json())
    .then(data => {
        L.geoJSON(data, {
            style: style,
            onEachFeature: onEachFeature
        }).addTo(map);
    });

// Legenda
var legend = L.control({position: 'bottomright'});
legend.onAdd = function (map) {
    var div = L.DomUtil.create('div', 'legend');
    div.innerHTML += '<i style="background:#2ecc71"></i> Tahan (≥ 0.7)<br>';
    div.innerHTML += '<i style="background:#f1c40f"></i> Sedang (0.4–0.69)<br>';
    div.innerHTML += '<i style="background:#e74c3c"></i> Rawan (< 0.4)<br>';
    div.innerHTML += '<i style="background:#bdc3c7"></i> Belum ada data';
    return div;
};
legend.addTo(map);
</script>

</body>
</html>

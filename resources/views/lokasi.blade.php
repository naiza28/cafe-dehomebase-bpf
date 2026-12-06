@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <div class="card">
        <h2>📍 Lokasi Café De'Homebase</h2>
        <p style="margin-bottom: 15px; color: #555;">
            Alamat: <strong>Jl. Asrama Tribrata, Duri, Kec. Mandau, Kabupaten Bengkalis, Riau</strong>
        </p>
        <div id="map" style="height: 450px; border-radius: 10px;"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([1.2587, 101.2015], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        L.marker([1.2587, 101.2015]).addTo(map)
            .bindPopup('<b>☕ Café De\'Homebase</b><br>Jl. Asrama Tribrata, Duri, Riau')
            .openPopup();
    </script>
@endsection

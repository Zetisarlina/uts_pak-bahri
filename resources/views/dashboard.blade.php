<!DOCTYPE html>
<html>
<head>
    <title>Dashboard GIS Lansia</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        body{
            margin:0;
            font-family:Arial;
            display:flex;
            background:#f4f6f9;
        }

        /* ================= SIDEBAR ================= */
        .sidebar{
            width:220px;
            background:#2c3e50;
            color:white;
            height:100vh;
            padding:20px;
        }

        /* LOGO */
        .logo{
            text-align:center;
            margin-bottom:20px;
        }

        .logo img{
            width:80px;
            height:80px;
            border-radius:50%;
            object-fit:cover;
            margin-bottom:10px;
        }

        .logo h2{
            font-size:16px;
            margin:0;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:10px;
            margin:5px 0;
            border-radius:5px;
        }

        .sidebar a:hover{
            background:#34495e;
        }

        /* dropdown */
        .menu-group{
            margin-top:10px;
        }

        .menu-title{
            color:white;
            padding:10px;
            cursor:pointer;
            background:#34495e;
            border-radius:5px;
            margin-top:5px;
        }

        .menu-title:hover{
            background:#3d566e;
        }

        .submenu{
            margin-left:10px;
            display:none;
        }

        .submenu a{
            display:block;
            color:white;
            text-decoration:none;
            padding:8px;
            border-radius:5px;
            margin:3px 0;
            background:#2c3e50;
        }

        .submenu a:hover{
            background:#1abc9c;
        }

        /* ================= MAIN ================= */
        .main{
            flex:1;
        }

        .navbar{
            background:white;
            padding:15px 25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }

        .content{
            padding:20px;
        }

        /* ================= CARD ================= */
        .cards{
            display:grid;
            grid-template-columns:repeat(4, 1fr);
            gap:15px;
            margin-bottom:20px;
        }

        .card{
            background:white;
            padding:20px;
            border-radius:12px;
            box-shadow:0 4px 10px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card h3{
            font-size:14px;
            color:#7f8c8d;
        }

        .card h1{
            font-size:28px;
            margin:0;
            color:#2c3e50;
        }

        .card.green{ border-left:5px solid #2ecc71; }
        .card.blue{ border-left:5px solid #3498db; }
        .card.red{ border-left:5px solid #e74c3c; }
        .card.yellow{ border-left:5px solid #f1c40f; }

        /* MAP */
        #map{
            height:450px;
            border-radius:10px;
            margin-top:10px;
        }

        @media(max-width:800px){
            .cards{
                grid-template-columns:repeat(2,1fr);
            }
        }
    </style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar">

    <div class="logo">
    <img src="{{ asset('images/Logo Lombok Tengah.jpg') }}" alt="Logo">
    <h2>GIS LANSIA</h2>
</div>

    <a href="/dashboard">🏠 Dashboard</a>

    <!-- DATA -->
    <div class="menu-group">
        <div class="menu-title">📁 Data ▾</div>
        <div class="submenu">
            <a href="/lansia">👴 Lansia</a>
        </div>
    </div>

    <!-- HAK AKSES -->
    <div class="menu-group">
        <div class="menu-title">🔐 Hak Akses ▾</div>
        <div class="submenu">
            <a href="/pengguna">👤 Pengguna</a>
            <a href="/peran">🛡️ Peran & Izin</a>
        </div>
    </div>

</div>

<!-- ================= MAIN ================= -->
<div class="main">

    <!-- NAVBAR -->
    <div class="navbar">
        <div>Dashboard</div>
        <div>
            👤 {{ session('user') }}
            <a href="/logout" style="margin-left:10px;">Logout</a>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- CARD -->
        <div class="cards">

            <div class="card green">
                <h3>Dikonfirmasi</h3>
                <h1>{{ $total }}</h1>
            </div>

            <div class="card blue">
                <h3>Menunggu Konfirmasi</h3>
                <h1>{{ $total }}</h1>
            </div>

            <div class="card red">
                <h3>Ditolak</h3>
                <h1>{{ $total }}</h1>
            </div>

            <div class="card yellow">
                <h3>Meninggal</h3>
                <h1>{{ $total }}</h1>
            </div>

        </div>

        <!-- MAP -->
        <h3>Peta Lokasi</h3>
        <div id="map"></div>

    </div>

</div>

<!-- ================= SCRIPT ================= -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    // dropdown
    document.querySelectorAll('.menu-title').forEach(function(item){
        item.addEventListener('click', function(){
            let submenu = this.nextElementSibling;
            submenu.style.display = (submenu.style.display === "block") ? "none" : "block";
        });
    });

    // map
    var data = @json($data ?? []);

    var map = L.map('map').setView([-8.65, 116.32], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    data.forEach(function(d){
        if(d.latitude && d.longitude){
            L.marker([d.latitude, d.longitude])
            .addTo(map)
            .bindPopup(d.nama ?? 'Lansia');
        }
    });
</script>

</body>
</html>
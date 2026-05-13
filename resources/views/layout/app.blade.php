<!DOCTYPE html>
<html>
<head>
    <title>GIS Lansia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        body { display:flex; }

        .sidebar {
            width:250px;
            height:100vh;
            background:#0d6efd;
            color:white;
            padding:20px;
        }

        .sidebar a {
            color:white;
            display:block;
            margin:10px 0;
            text-decoration:none;
        }

        .content {
            flex:1;
            padding:20px;
            background:#f1f2f6;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h4>GIS Lansia</h4>
    <a href="/dashboard">Dashboard</a>
    <a href="/lansia">Data Lansia</a>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
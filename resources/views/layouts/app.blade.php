<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Inventaris</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background-color: #f5f6fa;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #2f3e9e;
            color: white;
            position: fixed;
            padding: 20px;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .content {
            margin-left: 250px;
        }

        .header {
            background-image: url('{{ asset('images/banner.jpg') }}');
            background-size: cover;
            background-position: center;
            height: 220px;
            color: white;
            padding: 20px;
            position: relative;
        }

        .header-card {
            position: absolute;
            bottom: 50px;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
        }

        .header-box {
            background: white;
            color: black;
            padding: 16px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .profile {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 8px 10px;
            border-radius: 6px;
        }

        .profile:hover {
            background: #f1f1f1;
        }

        .dropdown-menu-custom {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            padding: 10px;
            min-width: 140px;
            z-index: 999;
        }

        .dropdown-menu-custom a {
            text-decoration: none;
            color: black;
            display: block;
            padding: 5px;
        }

        .dropdown-menu-custom a:hover {
            background: #f5f5f5;
        }

        .dropdown:hover .dropdown-menu-custom {
            display: block;
        }

        .card {
            border-radius: 10px;
        }

        .table th {
            font-weight: 600;
        }

        .table th,
        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .sidebar-dropdown {
            position: relative;
        }

        .sidebar-link {
            color: white;
            display: block;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar-submenu {
            display: none;
            padding-left: 20px;
            margin-top: 5px;
            transition: 0.3s;
        }

        .sidebar-dropdown:hover .sidebar-submenu {
            display: block;
        }

        .sidebar-submenu a {
            display: block;
            font-size: 14px;
            padding: 6px 10px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.2s;
        }

        .sidebar-submenu a:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar-dropdown .bi-chevron-right {
            transition: 0.3s;
        }

        .sidebar-dropdown:hover .bi-chevron-right {
            transform: rotate(90deg);
        }

        .arrow-icon {
            transition: 0.3s;
        }

        .dropdown:hover .arrow-icon {
            transform: rotate(180deg);
        }
    </style>

</head>

<body>

    @include('components.sidebar')

    <div class="content">
        @include('components.header')

        <div class="p-3">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
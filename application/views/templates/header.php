<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?? 'Happy Kost'; ?> - Happy Kost</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="<?= base_url('assets/css/nucleo-icons.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/css/nucleo-svg.css'); ?>" rel="stylesheet" />
    <link id="pagestyle" href="<?= base_url('assets/css/argon-dashboard.css'); ?>" rel="stylesheet" />

    <style>
        body { background-color: #dde1e6 !important; }
        .sidenav { background-color: #eef0f3 !important; box-shadow: 0 4px 12px rgba(0,0,0,0.10); }
        .navbar-main { background-color: transparent !important; box-shadow: none !important; }
        .card { box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: none; }

        /* Bar menu sidebar biru muda */
        .sidenav .nav-link {
            background-color: #dbeafe !important;
            border-radius: 0.5rem;
            margin: 2px 8px;
        }
        .sidenav .nav-link:hover { background-color: #bfdbfe !important; }
        .sidenav .nav-link.active {
            background-color: #93c5fd !important;
            color: #1e3a8a !important;
            font-weight: 700;
        }

        /* Kepala tabel biru muda */
        .table thead th {
            background-color: #dbeafe !important;
            color: #1e3a8a !important;
        }
        .table tbody tr:hover { background-color: #eff6ff !important; }
    </style>
</head>
<body class="g-sidenav-show">
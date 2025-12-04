<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* --- Palet Warna Bersih --- */
        :root {
            --primary-color: #3498db; /* Biru terang */
            --secondary-color: #2c3e50; /* Biru tua/Navy */
            --background-light: #f4f6f9; /* Latar belakang sangat terang */
            --card-bg: #ffffff; /* Latar belakang card putih */
            --text-dark: #333333;
            --shadow-subtle: 0 4px 6px rgba(0, 0, 0, 0.08);
            --shadow-deep: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        /* Reset dan Full Layar */
        html, body {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: var(--background-light); /* Menggunakan warna baru */
            color: var(--text-dark);
        }

        .dashboard-container {
            width: 100%;
            min-height: 100vh;
            background-color: var(--background-light);
            padding: 20px;
            box-sizing: border-box;
        }

        /* --- HEADER & NAVIGASI (Dipercantik & Diperlebar) --- */
        .dashboard-header {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 10px 0;
            margin-bottom: 30px; /* Jarak bawah diperbesar */
            position: relative; 
        }

        .nav-center-wrapper {
            display: flex ;
            justify-content: center;
            width: 100%;
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .nav-links {
            display: flex;
            gap: 20px; /* Jarak antar tombol sedikit diperbesar */
        }
        
        .nav-item {
            /* LEBAR TOMBOL DIPERBESAR MELALUI PADDING HORIZONTAL */
            padding: 10px 35px; /* Ditingkatkan dari 8px 20px */
            border: none; /* Hilangkan border */
            border-radius: 8px; /* Sudut lebih lembut */
            cursor: pointer;
            background-color: var(--primary-color); /* Warna Biru Utama */
            color: white; /* Teks putih */
            font-size: 14px;
            font-weight: bold;
            box-shadow: var(--shadow-subtle); /* Efek bayangan ringan */
            transition: background-color 0.3s;
        }

        .nav-item:hover {
            background-color: #2980b9; /* Biru lebih gelap saat hover */
        }

        .notification-icon {
            font-size: 24px;
            color: var(--secondary-color);
            cursor: pointer;
            z-index: 10;
        }

        /* --- KOTAK BESAR (FOTO) --- */
        .large-card {
            height: 300px;
            border: none;
            border-radius: 12px; /* Sudut lebih besar */
            background-color: var(--card-bg);
            margin-top: 50px; 
            box-shadow: var(--shadow-deep); /* Bayangan lebih dalam */
            
            /* Foto */
            background-image: url('https://picsum.photos/1200/600?random=1');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 24px;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.8);
        }

        /* --- SUB-CONTENT (LIST TIGA KOLOM) --- */
        .sub-content-area {
            padding: 40px 0 0; /* Jarak atas diperbesar */
        }

        .content-columns {
            display: flex;
            gap: 20px; 
        }

        .column {
            flex: 1; 
            display: flex;
            flex-direction: column;
            gap: 15px;
            background-color: var(--card-bg); /* Beri background putih pada kolom */
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); /* Bayangan ringan */
        }

        .list-item {
            display: flex;
            align-items: center;
            gap: 8px; /* Jarak antar item sedikit disesuaikan */
            border-bottom: 1px solid #f0f0f0; /* Pemisah baris halus */
            padding: 5px 0;
        }
        
        .list-item:last-child {
            border-bottom: none;
        }


        .indicator.red-square {
            width: 8px;
            height: 8px;
            background-color: #e74c3c;
            border-radius: 50%; /* Bulat (untuk estetika) */
        }

        .item-icon-box {
            width: 45px; /* Ukuran kotak ikon sedikit diperbesar */
            height: 45px;
            border: 2px solid var(--primary-color); /* Border berwarna */
            border-radius: 6px;
            overflow: hidden;
            
            /* Foto Kecil (Kotak) */
            background-image: url('https://picsum.photos/45?random=2');
            background-size: cover;
            background-position: center;
        }

        .item-icon-box.round-icon {
            border-radius: 50%;
            /* Foto Kecil (Bulat) */
            background-image: url('https://picsum.photos/45?random=3');
        }

        .item-text {
            flex-grow: 1;
            font-size: 13px; /* Ukuran font disesuaikan */
        }
        
        .item-text small {
            font-size: 11px;
            color: #7f8c8d;
        }

        .view-button {
            padding: 5px 8px; 
            background-color: #bdc3c7; /* Warna abu-abu tombol */
            color: var(--secondary-color);
            border: none;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap; 
            transition: background-color 0.3s;
        }

        .view-button:hover {
             background-color: #95a5a6;
        }
        
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <div class="nav-center-wrapper">
                <div class="nav-links">
                    <button class="nav-item">Link 1</button>
                    <button class="nav-item">Link 2</button>
                    <button class="nav-item"><a href="http://127.0.0.1:8000/">Logout</a></button>
                </div>
                
            </div>
            <div class="notification-icon">
                <i class="fas fa-bell"></i>
            </div>
        </header>

        <section class="main-content-area">
            <div class="large-card">
                AREA FOTO UTAMA
            </div>
        </section>

        <section class="sub-content-area">
            <div class="content-columns">
                <div class="column">
                    <div class="list-item">
                        <div class="indicator red-square"></div>
                        <div class="item-icon-box"></div>
                        <div class="item-text">Teks 1a<br><small>Subteks 1a</small></div>
                        <button class="view-button">DETAIL</button>
                    </div>
                    <div class="list-item">
                        <div class="indicator red-square"></div>
                        <div class="item-icon-box"></div>
                        <div class="item-text">Teks 2a<br><small>Subteks 2a</small></div>
                        <button class="view-button">DETAIL</button>
                    </div>
                    <div class="list-item">
                        <div class="indicator red-square"></div>
                        <div class="item-icon-box round-icon"></div>
                        <div class="item-text">Teks 3a<br><small>Subteks 3a</small></div>
                        <button class="view-button">DETAIL</button>
                    </div>
                </div>

                <div class="column">
                    <div class="list-item">
                        <div class="indicator red-square"></div>
                        <div class="item-icon-box"></div>
                        <div class="item-text">Teks 1b<br><small>Subteks 1b</small></div>
                        <button class="view-button">DETAIL</button>
                    </div>
                    <div class="list-item">
                        <div class="indicator red-square"></div>
                        <div class="item-icon-box"></div>
                        <div class="item-text">Teks 2b<br><small>Subteks 2b</small></div>
                        <button class="view-button">DETAIL</button>
                    </div>
                    <div class="list-item">
                        <div class="indicator red-square"></div>
                        <div class="item-icon-box round-icon"></div>
                        <div class="item-text">Teks 3b<br><small>Subteks 3b</small></div>
                        <button class="view-button">DETAIL</button>
                    </div>
                </div>

                <div class="column">
                    <div class="list-item">
                        <div class="indicator red-square"></div>
                        <div class="item-icon-box"></div>
                        <div class="item-text">Teks 1c<br><small>Subteks 1c</small></div>
                        <button class="view-button">DETAIL</button>
                    </div>
                    <div class="list-item">
                        <div class="indicator red-square"></div>
                        <div class="item-icon-box"></div>
                        <div class="item-text">Teks 2c<br><small>Subteks 2c</small></div>
                        <button class="view-button">DETAIL</button>
                    </div>
                    <div class="list-item">
                        <div class="indicator red-square"></div>
                        <div class="item-icon-box round-icon"></div>
                        <div class="item-text">Teks 3c<br><small>Subteks 3c</small></div>
                        <button class="view-button">DETAIL</button>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html> -->
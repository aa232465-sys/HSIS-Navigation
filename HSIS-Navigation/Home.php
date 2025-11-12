<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Navigasi Digital Hospital Sultan Idris Shah</title>
    <!-- Muatkan Tailwind CSS untuk ikon dan beberapa utiliti asas yang diintegrasikan dengan stail kustom -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Tetapan Font dan Layout Asas */
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            background-color: #f0f2f5; /* Light grey background */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        /* Header Bar */
        .header {
            background-color: #00bcd4; /* Light blue */
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            height: 80px; /* Tinggi header */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header .logo img { 
            height: 60px; /* Sesuaikan saiz imej */
            width: auto;
            vertical-align: middle;
        }
        .lang-switch {
            font-size: 16px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
        }
        /* Tajuk Utama */
        .main-title {
            text-align: center;
            margin: 30px 0;
            color: #00bcd4; /* Light blue */
            font-size: 32px;
            font-weight: bold;
        }
        /* Container Utama */
        .container {
            width: 80%;
            max-width: 1200px;
            margin: 0 auto 50px auto;
            padding: 0 15px;
        }
        /* Kotak Carian dan Penapis Aras */
        .search-container {
            background-color: #2c3e50; /* Dark blue-grey */
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .search-input-group {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #5d7488;
            margin-bottom: 15px;
        }
        .search-input-group svg {
            color: #ccc;
            margin-right: 15px;
            font-size: 20px;
        }
        .search-container input[type="text"] {
            flex-grow: 1;
            background: none;
            border: none;
            outline: none;
            color: white;
            font-size: 18px;
            padding: 10px 0;
        }
        .search-container input[type="text"]::placeholder {
            color: #ccc;
        }
        /* Butang Penapis Aras */
        .floor-filters {
            display: flex;
            gap: 10px;
        }
        .floor-button {
            background-color: #5d7488; /* Warna butang tidak aktif */
            color: white;
            border: none;
            border-radius: 20px;
            padding: 8px 18px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.1s ease;
        }
        .floor-button:hover {
            background-color: #7a8e9e;
        }
        .floor-button.active {
            background-color: #00bcd4; /* Warna butang aktif */
            font-weight: bold;
        }
        .floor-button:active {
            transform: scale(0.98);
        }
        
        /* Grid Kad Lokasi */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding-bottom: 50px;
        }
        
        /* Kad Lokasi Individu */
        .card {
            background-color: #2c3e50; /* Dark blue-grey */
            border-radius: 12px;
            padding: 20px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 6px 10px rgba(0,0,0,0.2);
            opacity: 1;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .card.hidden {
            display: none; /* Sembunyikan kad yang tidak sepadan */
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .card-header .loc-icon {
            color: #00bcd4; /* Light blue icon */
            margin-right: 10px;
            font-size: 24px;
        }
        .card-title {
            font-size: 20px;
            font-weight: bold;
        }
        .card-location {
            font-size: 14px;
            color: #ccc;
            margin-bottom: 20px;
            padding-left: 34px; /* Align with title */
        }
        .card-location span {
            /* Teks lokasi Aras */
            background-color: #00bcd4;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
            margin-top: 5px;
        }
        /* Butang Navigasi */
        .navigate-button {
            background-color: #00bcd4; /* Light blue */
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 189, 212, 0.4);
        }
        .navigate-button:hover {
            background-color: #0097a7; /* Darker blue on hover */
            box-shadow: 0 6px 10px rgba(0, 189, 212, 0.6);
        }
        .navigate-button svg {
            margin-right: 8px;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .header {
                padding: 10px 20px;
            }
            .main-title {
                font-size: 24px;
                margin: 20px 0;
            }
            .container {
                width: 95%;
            }
            .search-container {
                padding: 15px;
            }
            .cards-grid {
                grid-template-columns: 1fr; /* Stack cards on mobile */
            }
            .floor-filters {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">
            <!-- Gantikan dengan imej logo sebenar anda -->
            <img src="../HSIS-Navigation/Asset/logo2.png" alt="Logo HSIS">
        </div>
        <a href="#" class="lang-switch" id="language-switcher">
            EN
        </a>
    </div>

    <div class="main-title">
        Sistem Navigasi Digital Hospital Sultan Idris Shah
    </div>

    <div class="container">
        <!-- Kotak Carian dan Penapis Aras -->
        <div class="search-container">
            <div class="search-input-group">
                <!-- Icon Cari -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                </svg>
                <input type="text" id="search-input" placeholder="Cari..." onkeyup="filterLocations()">
            </div>
            
            <div class="floor-filters">
                <button class="floor-button active" data-floor="Semua" onclick="filterByFloor(this, 'Semua')">Semua Aras</button>
                <button class="floor-button" data-floor="1" onclick="filterByFloor(this, '1')">Aras 1</button>
                <button class="floor-button" data-floor="2" onclick="filterByFloor(this, '2')">Aras 2</button>
                <button class="floor-button" data-floor="3" onclick="filterByFloor(this, '3')">Aras 3</button>
            </div>
        </div>
        
        <!-- Grid Kad Lokasi -->
        <div class="cards-grid" id="locations-grid">
            <!-- Kad-kad akan dijana oleh JavaScript dari data di bawah -->
        </div>
    </div>

    <script>
        
                let locationsData = [];

document.addEventListener('DOMContentLoaded', async () => {
    try {
        const res = await fetch('locations.php'); // ambil data dari DB
        const data = await res.json();
        locationsData = data;
        renderLocations();
    } catch (err) {
        console.error('Gagal ambil data:', err);
        document.getElementById('locations-grid').innerHTML =
            '<p class="text-center text-gray-500">Gagal memuatkan data lokasi.</p>';
    }
});


        let currentFloorFilter = 'Semua';
        let currentSearchQuery = '';

        // --- Fungsi Utama untuk Menjana dan Menapis Kad ---
        
        /**
         * Menjana HTML untuk kad lokasi.
         * @param {Object} location - Objek lokasi dari locationsData.
         * @returns {string} HTML string of the card.
         */
        function generateCardHtml(location) {
            return `
                <div class="card" data-floor="${location.floor}" data-name="${location.location_name.toLowerCase()}">
                    <div>
                        <div class="card-header">
                            <!-- Icon Lokasi -->
                            <svg class="loc-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                            </svg>
                            <div class="card-title">${location.location_name}</div>
                        </div>
                        <div class="card-location">
                            Lokasi : <span>Aras ${location.floor}</span>
                            <p class="text-xs text-gray-300 mt-1">${location.description}</p>
                        </div>
                    </div>
                    <!-- Butang Navigasi ke Sini -->
                   <button class="navigate-button" onclick="navigateToLocation('${location.location_ame}', ${location.location_id})">

                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                            <path d="m9.764 5.577-2.618 1.62L1 3l8.764 2.577zM10.609 7.764l-1.93-1.895L15 2.126l-4.391 5.638zm-1.394 1.34-2.618 1.62.612 4.414L9.215 9.104zM4.391 13.874 1 10.236l6.195-3.834 1.897 2.434-5.26 5.038z"/>
                        </svg>
                        Navigasi ke Sini
                    </button>
                </div>
            `;
        }

        /**
         * Mengemaskini paparan kad berdasarkan penapis aras dan carian.
         */
        function renderLocations() {
            const grid = document.getElementById('locations-grid');
            grid.innerHTML = '';
            
            const filteredLocations = locationsData.filter(location => {
                const floorMatch = currentFloorFilter === 'Semua' || location.floor === currentFloorFilter;
                const searchMatch = location.location_name.toLowerCase().includes(currentSearchQuery.toLowerCase());
                return floorMatch && searchMatch;
            });

            if (filteredLocations.length === 0) {
                 grid.innerHTML = '<p class="text-lg text-gray-600 text-center col-span-full">Tiada lokasi ditemui untuk carian ini.</p>';
            } else {
                filteredLocations.forEach(location => {
                    grid.innerHTML += generateCardHtml(location);
                });
            }
        }
        
        // --- Fungsi Interaksi Pengguna ---

        /**
         * Menapis kad lokasi berdasarkan aras (floor).
         * @param {HTMLElement} button - Butang yang diklik.
         * @param {string} floor - Nilai aras ('1', '2', '3', 'Semua').
         */
        function filterByFloor(button, floor) {
            // Mengemaskini kelas butang aktif
            document.querySelectorAll('.floor-button').forEach(btn => {
                btn.classList.remove('active');
            });
            button.classList.add('active');
            
            currentFloorFilter = floor;
            renderLocations();
        }

        /**
         * Menapis kad lokasi berdasarkan input carian.
         */
        function filterLocations() {
            const searchInput = document.getElementById('search-input');
            currentSearchQuery = searchInput.value.trim();
            renderLocations();
        }

        /**
         * Fungsi yang dipanggil apabila butang "Navigasi ke Sini" diklik.
         * Di sini anda akan melaksanakan logik navigasi sebenar (cth: bawa ke halaman peta).
         * @param {string} name - Nama lokasi.
         * @param {string} floor - Aras lokasi.
         */
function navigateToLocation(name, id) {
    window.location.href = `detail.php?id=${id}`;
}


        // Jalankan sekali semasa memuatkan halaman untuk memaparkan semua kad
        document.addEventListener('DOMContentLoaded', renderLocations);

        // Placeholder untuk fungsi tukar bahasa
        document.getElementById('language-switcher').addEventListener('click', function(e) {
            e.preventDefault();
            const switcher = e.target;
            if (switcher.textContent.trim() === 'EN') {
                switcher.textContent = 'BM';
                // Implement logic to change all text to Bahasa Melayu
                document.querySelector('.main-title').textContent = 'Sistem Navigasi Digital Hospital Sultan Idris Shah (BM)';
            } else {
                switcher.textContent = 'EN';
                // Implement logic to change all text back to English
                document.querySelector('.main-title').textContent = 'Digital Navigation System Hospital Sultan Idris Shah (EN)';
            }
        });

    </script>
</body>
</html>

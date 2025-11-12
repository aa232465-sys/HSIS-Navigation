<?php
// detail.php
// sambung ke DB (pastikan db_connect.php set $conn = new mysqli(...))
include 'db_connect.php';

// semak id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Tiada ID lokasi atau ID tidak sah.";
    exit;
}
$location_id = (int) $_GET['id'];

// dapatkan info lokasi dari table locations
$loc_stmt = $conn->prepare("SELECT location_id, location_name, floor, map_image, description FROM locations WHERE location_id = ?");
$loc_stmt->bind_param("i", $location_id);
$loc_stmt->execute();
$loc_res = $loc_stmt->get_result();

if ($loc_res->num_rows === 0) {
    echo "Lokasi tidak ditemui.";
    exit;
}
$location = $loc_res->fetch_assoc();
$loc_stmt->close();

// dapatkan semua langkah untuk lokasi ini dari details
$details_stmt = $conn->prepare("SELECT id, step_no, description, image FROM details WHERE location_id = ? ORDER BY step_no ASC");
$details_stmt->bind_param("i", $location_id);
$details_stmt->execute();
$details_res = $details_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($location['location_name']) ?> — HSIS Navigation</title>
    <style>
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
            padding: 8px 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            height: 63px; /* Tinggi header */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header .logo img { 
            height: 120px; /* Sesuaikan saiz imej */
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
    .main-title {
        text-align: center;
        color: #0097a7;
        margin: 28px 0;
        font-size: 28px;
        font-weight: 600;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        gap: 28px;
        flex-wrap: wrap;
    }

    .left-panel, .right-panel {
        background: #fff;
        padding: 22px;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }

    .left-panel {
        flex: 2;
        min-width: 300px;
    }

    .right-panel {
        flex: 1;
        min-width: 280px;
    }

    a.back-button {
        display: inline-block;
        margin-bottom: 14px;
        color: #007c91;
        text-decoration: none;
        font-weight: 500;
    }

    a.back-button:hover {
        text-decoration: underline;
    }

    .steps ol {
        list-style-type: decimal;
        padding-left: 20px;
    }

    .steps li {
        background: #f1f9fa;
        padding: 12px 14px;
        margin-bottom: 12px;
        border-radius: 8px;
        border-left: 4px solid #00bcd4;
    }

    .steps img {
        margin-top: 10px;
        width: 100%;
        max-width: 360px;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .map-display {
        text-align: center;
    }

    .map-display img {
        width: 100%;
        max-width: 520px;
        height: auto;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        object-fit: contain;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container {
            flex-direction: column;
        }

        .left-panel, .right-panel {
            width: 100%;
        }

        .main-title {
            font-size: 24px;
        }
    }
</style>

<body>

<div class="header">
    <div class="logo"><img src="Asset/logo2.png" alt="logo" style="height:40px"></div>
    <div><a href="home.php" style="color:#fff;text-decoration:underline">Kembali ke Papan Pemuka</a></div>
</div>

<div class="main-title">Sistem Navigasi Digital Hospital Sultan Idris Shah</div>

<div class="container">
    <div class="left-panel">
        <a class="back-button" href="home.php">← Kembali ke Papan Pemuka</a>

        <h2><?= htmlspecialchars($location['location_name']) ?></h2>
        <p style="color:#666">Aras: <?= htmlspecialchars($location['floor']) ?></p>
        <?php if (!empty($location['description'])): ?>
            <p><?= nl2br(htmlspecialchars($location['description'])) ?></p>
        <?php endif; ?>

        <h3>Langkah-langkah Arah</h3>
        <div class="steps">
            <ol style="padding-left:20px;">
                <?php if ($details_res->num_rows > 0): ?>
                    <?php while ($step = $details_res->fetch_assoc()): ?>
                        <li>
                            <strong>Langkah <?= htmlspecialchars($step['step_no']) ?>:</strong>
                            <div><?= nl2br(htmlspecialchars($step['description'])) ?></div>
                            <?php if (!empty($step['image'])): ?>
                                <div style="margin-top:8px;"><img src="<?= htmlspecialchars($step['image']) ?>" alt="step image" style="max-width:320px;border-radius:6px"></div>
                            <?php endif; ?>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li>Tiada langkah disimpan untuk lokasi ini.</li>
                <?php endif; ?>
            </ol>
        </div>
    </div>

    <div class="right-panel">
        <h4>Peta Lokasi</h4>
        <div class="map-display">
            <?php
            // Jika dalam DB kau simpan "Asset/dewan_bersalin.png" gunakan terus
            if (!empty($location['map_image'])): ?>
                <img src="<?= htmlspecialchars($location['map_image']) ?>" alt="Peta <?= htmlspecialchars($location['location_name']) ?>">
            <?php else: ?>
                <p style="color:#ccc">Tiada peta tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
<?php
// tutup statement / connection
$details_stmt->close();
$conn->close();
?>

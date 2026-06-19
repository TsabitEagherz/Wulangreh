<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Etika Komunikasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6f9;
            margin: 0;
            padding: 20px;
            color: #1f2937;
        }

        .card {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .score-list {
            line-height: 1.7;
        }

        .advice {
            margin-top: 18px;
            padding: 16px;
            border-radius: 10px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
        }

        .advice h3 {
            margin: 0 0 8px;
            color: #9a3412;
        }

        .advice p {
            margin: 0 0 10px;
            line-height: 1.6;
        }

        .advice ul {
            margin: 0;
            padding-left: 20px;
        }

        .advice li {
            margin-bottom: 8px;
            line-height: 1.55;
        }

        .map-panel {
            margin: 18px 0;
            padding: 12px;
            border-radius: 10px;
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
        }

        .map-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
            color: #14532d;
            font-size: 14px;
            font-weight: 700;
        }

        .map-track {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 8px;
        }

        .map-node {
            min-height: 34px;
            border-radius: 8px;
            border: 1px solid #86efac;
            background: #bbf7d0;
            color: #166534;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .button {
            display: inline-block;
            margin-top: 16px;
            padding: 12px 16px;
            background: #1976d2;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
        }

        @media (max-width: 640px) {
            body {
                padding: 12px;
            }

            .card {
                padding: 16px;
            }

            .map-track {
                grid-template-columns: repeat(6, 1fr);
                gap: 6px;
            }

            .map-node {
                min-height: 30px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Hasil Etika Komunikasi</h2>

    <h3><?= html_escape($ending['judul']); ?></h3>
    <p><?= html_escape($ending['deskripsi']); ?></p>

    <div class="map-panel" aria-label="Peta perjalanan selesai">
        <div class="map-title">
            <span>Peta Pos Selesai</span>
            <span><?= html_escape((string) $map_progress['current']); ?>/<?= html_escape((string) $map_progress['total']); ?></span>
        </div>
        <div class="map-track">
            <?php foreach ($map_progress['items'] as $map_item): ?>
                <div class="map-node">
                    <?= html_escape($map_item['label']); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="score-list">
        Santun: <?= html_escape((string) $skor['santun']); ?>/<?= html_escape((string) $skor_maksimal['santun']); ?><br>
        Jujur informasi: <?= html_escape((string) $skor['jujur_informasi']); ?>/<?= html_escape((string) $skor_maksimal['jujur_informasi']); ?><br>
        Kendali diri: <?= html_escape((string) $skor['kendali_diri']); ?>/<?= html_escape((string) $skor_maksimal['kendali_diri']); ?>
    </div>

    <div class="advice">
        <h3><?= html_escape($saran['judul']); ?></h3>
        <p><?= html_escape($saran['pembuka']); ?></p>
        <ul>
            <?php foreach ($saran['items'] as $item): ?>
                <li><?= html_escape($item); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <a class="button" href="<?= site_url('game'); ?>">Main Lagi</a>
</div>

</body>
</html>

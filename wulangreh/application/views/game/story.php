<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= html_escape($story->judul); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6f9;
            margin: 0;
            padding: 20px;
        }

        .card {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .story-text {
            line-height: 1.6;
        }

        .story-image {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 16px;
            background: #e5e7eb;
        }

        .map-panel {
            margin-bottom: 16px;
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
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .map-node.done {
            background: #bbf7d0;
            border-color: #86efac;
            color: #166534;
        }

        .map-node.active {
            background: #facc15;
            border-color: #eab308;
            color: #422006;
            box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.28);
        }

        .choice {
            display: block;
            width: 100%;
            margin-top: 12px;
            padding: 14px;
            background: #1976d2;
            color: #fff;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            text-align: left;
        }

        .choice:hover {
            background: #0d47a1;
        }

        .score {
            max-width: 600px;
            margin: 16px auto 0;
            color: #334155;
            font-size: 14px;
            line-height: 1.5;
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

<?php
$story_image = 'assets/images/story/'.strtolower($story->kode).'.jpg';
$has_story_image = is_file(FCPATH.$story_image);
?>

<div class="card">
    <?php if ($has_story_image): ?>
        <img
            class="story-image"
            src="<?= base_url($story_image); ?>"
            alt="<?= html_escape($story->judul); ?>"
        >
    <?php endif; ?>

    <div class="map-panel" aria-label="Peta perjalanan cerita">
        <div class="map-title">
            <span>Peta Pos Perjalanan</span>
            <span><?= html_escape((string) $map_progress['current']); ?>/<?= html_escape((string) $map_progress['total']); ?></span>
        </div>
        <div class="map-track">
            <?php foreach ($map_progress['items'] as $map_item): ?>
                <div class="map-node <?= html_escape($map_item['status']); ?>">
                    <?= html_escape($map_item['label']); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <h2><?= html_escape($story->judul); ?></h2>

    <p class="story-text"><?= nl2br(html_escape($story->narasi)); ?></p>

    <?php foreach ($choices as $choice): ?>
        <?= form_open('game/choose/'.$choice->id); ?>
        <button class="choice" type="submit">
            <?= html_escape($choice->teks_pilihan); ?>
        </button>
        <?= form_close(); ?>
    <?php endforeach; ?>
</div>

<div class="score">
    <strong>Indikator Etika Komunikasi:</strong><br>
    Santun: <?= html_escape((string) $skor['santun']); ?>/<?= html_escape((string) $skor_maksimal['santun']); ?><br>
    Jujur informasi: <?= html_escape((string) $skor['jujur_informasi']); ?>/<?= html_escape((string) $skor_maksimal['jujur_informasi']); ?><br>
    Kendali diri: <?= html_escape((string) $skor['kendali_diri']); ?>/<?= html_escape((string) $skor_maksimal['kendali_diri']); ?>
</div>
</body>
</html>

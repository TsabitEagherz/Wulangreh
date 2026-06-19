<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>WULANG LEADER</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #f8fafc;
            background: #123047;
        }

        .hero {
            min-height: 92vh;
            display: flex;
            align-items: flex-end;
            background:
                linear-gradient(180deg, rgba(18, 48, 71, 0.18) 0%, rgba(18, 48, 71, 0.74) 58%, rgba(18, 48, 71, 0.96) 100%),
                url("<?= base_url('assets/images/home-cover.jpg'); ?>") center / cover no-repeat;
        }

        .hero-inner {
            width: 100%;
            max-width: 760px;
            padding: 32px 22px 34px;
        }

        .eyebrow {
            margin: 0 0 10px;
            color: #fde68a;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: 44px;
            line-height: 1.05;
            letter-spacing: 0;
        }

        .lead {
            max-width: 620px;
            margin: 14px 0 0;
            color: #e2e8f0;
            font-size: 17px;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 13px 18px;
            border-radius: 8px;
            background: #facc15;
            color: #1f2937;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
        }

        .button-secondary {
            background: rgba(248, 250, 252, 0.14);
            color: #f8fafc;
            border: 1px solid rgba(248, 250, 252, 0.34);
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1px;
            background: #244f3d;
            scroll-margin-top: 16px;
        }

        .summary-item {
            min-height: 92px;
            padding: 18px;
            background: #173f35;
            transition: background 180ms ease, transform 180ms ease;
        }

        .summary.is-highlighted .summary-item {
            background: #1e5a47;
            transform: translateY(-2px);
        }

        .summary-item strong {
            display: block;
            margin-bottom: 6px;
            color: #fde68a;
            font-size: 15px;
        }

        .summary-item span {
            color: #dbeafe;
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 720px) {
            .hero {
                min-height: 84vh;
                background-position: center top;
            }

            .hero-inner {
                padding: 24px 16px 28px;
            }

            h1 {
                font-size: 36px;
            }

            .lead {
                font-size: 16px;
            }

            .button {
                width: 100%;
            }

            .summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<main>
    <section class="hero">
        <div class="hero-inner">
            <p class="eyebrow">Choice Based Story</p>
            <h1>WULANG LEADER</h1>
            <p class="lead">
                Jejak etika komunikasi digital melalui nilai Serat Wulangreh.
                Setiap pilihan menguji cara berkata, memeriksa informasi, dan
                menahan diri saat situasi tidak mudah.
            </p>
            <div class="actions">
                <a class="button" href="<?= site_url('game'); ?>">Mulai Game</a>
                <a class="button button-secondary" href="#indikator" id="lihat-indikator">Lihat Indikator</a>
            </div>
        </div>
    </section>

    <section class="summary" id="indikator" aria-label="Indikator etika komunikasi">
        <div class="summary-item">
            <strong>Santun</strong>
            <span>Memilih kata yang menghargai lawan bicara.</span>
        </div>
        <div class="summary-item">
            <strong>Jujur informasi</strong>
            <span>Berani menyampaikan fakta dan menolak manipulasi.</span>
        </div>
        <div class="summary-item">
            <strong>Kendali diri</strong>
            <span>Menahan emosi sebelum merespons tekanan.</span>
        </div>
    </section>
</main>

<script>
    (function () {
        var button = document.getElementById('lihat-indikator');
        var target = document.getElementById('indikator');

        if (!button || !target) {
            return;
        }

        button.addEventListener('click', function (event) {
            event.preventDefault();

            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

            target.classList.add('is-highlighted');

            window.setTimeout(function () {
                target.classList.remove('is-highlighted');
            }, 900);
        });
    }());
</script>

</body>
</html>

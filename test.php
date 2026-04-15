<?php
// Убираем кэш
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Pragma: no-cache");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Адаптивность 100%</title>
    <style>
        /* Сброс */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        /* Адаптивная сетка без Bootstrap */
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 0 -10px;
        }

        .col {
            flex: 1 1 100%; /* По умолчанию — 100% ширины */
        }

        @media (min-width: 768px) {
            .col {
                flex: 1 1 calc(50% - 20px); /* Две в ряд */
            }
        }

        @media (min-width: 992px) {
            .col {
                flex: 1 1 calc(33.333% - 20px); /* Три в ряд */
            }
        }

        /* Карточка */
        .card {
            background: #d6336c;
            color: white;
            padding: 40px 20px;
            text-align: center;
            border-radius: 8px;
            font-size: 1.2rem;
            font-weight: bold;
        }

        /* Индикатор ширины */
        #debug {
            position: fixed;
            top: 10px;
            left: 10px;
            background: black;
            color: white;
            padding: 10px;
            font-size: 12px;
            z-index: 9999;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <div id="debug">Ширина: <span id="width">?</span>px</div>

    <h1>Тест адаптивности (без Bootstrap)</h1>

    <div class="row">
        <div class="col">
            <div class="card">1. Всегда на всю ширину (до 768px)</div>
        </div>
        <div class="col">
            <div class="card">2. Две в ряд (от 768px)</div>
        </div>
        <div class="col">
            <div class="card">3. Три в ряд (от 992px)</div>
        </div>
    </div>

    <script>
        document.getElementById('width').textContent = window.innerWidth;
        window.addEventListener('resize', () => {
            document.getElementById('width').textContent = window.innerWidth;
        });
    </script>

</body>
</html>
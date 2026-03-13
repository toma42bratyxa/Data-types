<?php
require_once 'data.php';
require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Финальное задание по PHP</title>
    <style>
        body { font-family: monospace; background: #222; color: #0f0; padding: 20px; line-height: 1.5; }
        .block { margin-bottom: 40px; border: 1px solid #0f0; padding: 15px; }
        h2 { color: #fff; text-transform: uppercase; }
        pre { white-space: pre-wrap; }
    </style>
</head>
<body>

    <div class="block">
        <h2>Сокращение ФИО</h2>
        <pre><?php echo getShortName('Иванов Иван Иванович'); ?></pre>
    </div>

    <div class="block">
        <h2>Гендерный состав</h2>
        <pre><?php echo getGenderDescription($example_persons_array); ?></pre>
    </div>

    <div class="block">
        <h2>Идеальный подбор пары</h2>
        <pre><?php echo getPerfectPartner('иванов', 'ИВАН', 'иваНович', $example_persons_array); ?></pre>
    </div>

</body>
</html>
<?php
// about.php - Страница информации о программе
// Authon: lionovska aka Leva
// https://github.com/mrlionovsky/ && http://lionovsky.us
// Это PHP 5.4 с заточкой под PHP-desktop v57.0 for Windows.
// КОД НЕ ПРЕДНАЗНАЧЕН ДЛЯ ИСПОЛЬЗОВАНИЯ НА СЕРВЕРЕ

// Лицензия: Creative Commons BY‑NC‑SA 4.0
// 1. Использовать этот код/программу можно только в некоммерческих целях.
// 2. При любом распространии (в том числе с изменениями) сохранять указание оригинального автора и эту лицензию.
// 3. Распространение разрешается свободно и бесплатно
// 4. Код предоставлен "как есть" без гарантий.
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>О программе - Календарь дел</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 8px; 
            background: #fff5e6; 
            font-size: 13px;
        }
        .container { 
            max-width: 450px; 
            margin: 0 auto; 
            background: #fffaf0; 
            padding: 12px; 
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 2px solid #ff6b35;
        }
        .header { 
            text-align: center; 
            margin-bottom: 15px; 
            padding-bottom: 10px;
            border-bottom: 1px solid #ff6b35;
        }
        .header h1 {
            font-size: 16px;
            margin: 0;
            color: #ff6b35;
        }
        .content {
            background: white;
            padding: 15px;
            border-radius: 4px;
            border: 1px solid #ffd7c2;
        }
        .content h2 {
            color: #ff6b35;
            font-size: 14px;
            margin-top: 0;
        }
        .content p {
            line-height: 1.4;
            margin-bottom: 10px;
        }
        .features {
            margin: 15px 0;
        }
        .features li {
            margin-bottom: 5px;
            padding-left: 15px;
        }
        .back-link {
            text-align: center; 
            margin-top: 15px; 
            padding-top: 10px; 
            border-top: 1px solid #ffd7c2;
        }
        .back-link a {
            color: #ff6b35; 
            text-decoration: none; 
            font-size: 12px;
            font-weight: bold;
        }
        .back-link a:hover {
            color: #e55a2b;
        }
        .version {
            text-align: center;
            color: #999;
            font-size: 11px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><img src="star.gif" width="16" height="16"> О программе "Календариус"</h1>
        </div>

        <div class="content">
            <h2>About</h2>
            <p>Самый простой и удобный календарь для ваших дел от студии Lionovsky grp. aka Лёвы. Это стандартный и знакомый всем календарь, просто удобно написанный. </p>
				<div style="margin-top: 20px; padding: 10px; background: #fff5e6; border-radius: 3px;">
                <p><strong>Info:</strong></p>
                <p>Мой сайт: http://lionovsky.us.</p>
				<p>Программа полностью бесплатна.</p>
            </div>
        </div>

        <div class="back-link">
            <a href="javascript:history.back()">← Назад к календарю</a>
        </div>

        <div class="version">
            Версия 1.0 • <?php echo date('Y'); ?>
        </div>
    </div>
</body>
</html>
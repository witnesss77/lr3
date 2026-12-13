
<?php
$title = "Моя учебная страница";
$student = "Ярослав Севрюков";
$topics = array("HTML", "CSS", "PHP");

date_default_timezone_set("Europe/Moscow");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><?php echo $title; ?></h1>
        <p>Лабораторная работа по PHP</p>

        <nav>
            <ul>
                <?php
                $link = "#about";
                $text = "О странице";
                $class = "menu-item";
                ?>
                <?php
                echo "<li class='$class'><a href='$link'>$text</a></li>";
                ?>

                <?php
                $link = "#topics";
                $text = "Темы";
                $class = "menu-item";
                ?>
                <?php
                echo "<li class='$class'><a href='$link'>$text</a></li>";
                ?>

                <?php
                $link = "#photos";
                $text = "Фотографии";
                $class = "menu-item";
                ?>
                <?php
                echo "<li class='$class'><a href='$link'>$text</a></li>";
                ?>
            </ul>
        </nav>
    </header>

    <main>
        <h2 id="about">О странице</h2>
        <p>Эту страницу сделал <?php echo $student; ?> для изучения PHP.</p>
        <p>Часть HTML-кода формируется с помощью PHP.</p>

        <h2 id="topics">Темы, которые мы изучаем</h2>

        <ul>
            <?php
            foreach ($topics as $topic) {
                echo "<li>$topic</li>";
            }
            ?>
        </ul>

        <p>Всего тем: <?php echo count($topics); ?></p>

        <h2 id="photos">Фотографии</h2>

        <?php
        $seconds = date("s");

        if ($seconds % 2 == 0) {
            $photo = "pic1.png";
        } else {
            $photo = "pic2.png";
        }

        echo "<img src='$photo' alt='Фотография' width='300'>";
        ?>

    </main>

    <footer>
        <p>Учебный сайт. Основы веб-технологий.</p>

        <p>
            Сформировано
            <?php echo date("d.m.Y в H-i:s"); ?>
        </p>
    </footer>
</body>
</html>

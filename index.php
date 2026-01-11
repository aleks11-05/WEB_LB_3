<?php
$current_page = 'index';
$title = "Иноземцева Арина Дмитриевна, 241-361, Лабораторная работа 3";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Отель «Среда»</h1>
    <nav>
        <a href="<?php
            $name='Главная'; 
            $link='index.php';  
            $current_page=true; 
            
            echo $link;

            if($current_page){  
                echo '" class="active';
            } 
        ?>"><?php
            echo $name;
        ?> </a>

        <a href="<?php
            $name='Номера'; 
            $link='rooms.php';  
            $current_page=false; 
            
            echo $link;

            if($current_page){  
                echo '" class="active';
            } 
        ?>"><?php
            echo $name;
        ?> </a>

        <a href="<?php
            $name='Отзывы'; 
            $link='reviews.php';  
            $current_page=false;
            
            echo $link;

            if($current_page){  
                echo '" class="active';
            } 
        ?>"><?php
            echo $name;
        ?> </a>
    </nav>
</header>


<div class="container">

    <h2>Добро пожаловать в отель «Среда»</h2>

    <p>
        Отель «Среда» — современный и стильный отель в центре города. Мы предлагаем комфортные номера с удобной мебелью, качественное постельное бельё и ежедневную уборку. В отеле работает бесплатный Wi-Fi, кондиционеры в каждом номере, телевизоры с плоским экраном и мини-бары. Для деловых гостей предусмотрены рабочие зоны и конференц-залы.
    </p>

    <p>
        Наш ресторан предлагает разнообразное меню на любой вкус: завтраки «шведский стол», блюда европейской и национальной кухни. Для любителей спокойного отдыха предусмотрена уютная зона отдыха и лаунж. Отель удобно расположен рядом с достопримечательностями, магазинами и транспортными узлами, что позволяет легко добраться до любой точки города.
    </p>

    <h2>Наши преимущества</h2>
    <?php
        $advantages = [
            "Уютные современные номера с кондиционером и Wi-Fi",
            "Сытный и разнообразный завтрак включен в стоимость",
            "Круглосуточная стойка регистрации и помощь персонала",
            "Бесплатная парковка для гостей отеля",
            "Отличное расположение рядом с достопримечательностями и транспортом",
            "Конференц-залы для деловых встреч",
            "Сервис прачечной и химчистки",
            "Услуги трансфера и аренды автомобилей",
            "Зоны отдыха, лаунж и кафе",
            "Безопасность: круглосуточное видеонаблюдение и охрана"
        ];

        echo "<ul>";
        foreach($advantages as $item){
            echo "<li>$item</li>";
        }
        echo "</ul>";
    ?>

    <h2>Галерея</h2>
    <p>Ниже представлены фотографии наших номеров и общих зон отеля.</p>
    <?php
        $gallery_photos = [
            "images/IMAGE 2025-11-27 13:02:04.jpg",
            "images/IMAGE 2025-11-27 13:02:18.jpg",
            "images/IMAGE 2025-11-27 13:02:29.jpg",
            "images/IMAGE 2025-11-27 13:02:24.jpg",
            "images/IMAGE 2025-11-27 13:02:18.jpg"
        ];

        echo '<div class="gallery">';
        foreach($gallery_photos as $photo){
            echo '<img src="'.$photo.'" alt="Фотография отеля" class="gallery-photo">';
        }
        echo '</div>';
    ?>

    <h2>Меняющаяся фотография дня</h2>
    <?php
        $index = date('s') % count($gallery_photos);
        echo '<img src="'.$gallery_photos[$index].'" alt="Фотография отеля дня" class="featured-photo">';
    ?>

</div>

<footer>
    <?php
        date_default_timezone_set('Europe/Moscow');
        echo "Сформировано ".date("d.m.Y в H:i:s");
    ?>
</footer>

</body>
</html>

<?php
$current_page = 'rooms';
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
            $current_page=false; 
            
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
            $current_page=true;
            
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

    <h2>Таблица номеров</h2>
    <p>Мы предлагаем широкий выбор номеров, подходящих для любого типа гостей — от одиночных путешественников до семей с детьми.</p>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <tr>
            <th>Тип номера</th>
            <th>Количество мест</th>
            <th>Цена за ночь</th>
        </tr>
        <tr>
            <td>Стандарт</td>
            <td>1-2</td>
            <td>3000 ₽</td>
        </tr>
        <tr>
            <td>Комфорт</td>
            <td>1-3</td>
            <td>4500 ₽</td>
        </tr>
        <tr>
            <td>Люкс</td>
            <td>2-4</td>
            <td>7000 ₽</td>
        </tr>
        <tr>
            <td>Апартаменты</td>
            <td>2-5</td>
            <td>9000 ₽</td>
        </tr>
    </table>

    <h2>Дополнительные услуги</h2>
    <?php
        $services = [
            "Ежедневная уборка номеров",
            "Бесплатный Wi-Fi",
            "Кондиционер и телевизор в каждом номере",
            "Мини-бар и сейф",
            "Спа и фитнес-зона",
            "Прачечная и химчистка",
            "Трансфер из/в аэропорт",
            "Завтрак включен в стоимость",
            "Парковка для гостей отеля",
            "Конференц-залы для деловых встреч"
        ];

        echo "<ul>";
        foreach($services as $service){
            echo "<li>$service</li>";
        }
        echo "</ul>";
    ?>

    <p>
        Все номера оснащены современной мебелью, удобными кроватями и постельным бельём высокого качества. Каждый номер оборудован кондиционером и телевизором с плоским экраном. Для гостей доступен мини-бар и сейф. Отель предлагает услуги трансфера, прачечной и химчистки. Также предусмотрены зоны отдыха, фитнес-зал и конференц-залы для деловых встреч.
    </p>

</div>

<footer>
    <?php
        date_default_timezone_set('Europe/Moscow');
        echo "Сформировано ".date("d.m.Y в H:i:s");
    ?>
</footer>

</body>
</html>

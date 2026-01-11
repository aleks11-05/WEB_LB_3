<?php
$current_page = 'reviews';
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

    <h2>Отзывы наших гостей</h2>

    <?php
    
    $photos = [];
    for($i=1; $i<=10; $i++){
        $photos[] = "images/review".$i.".jpg";
    }

    
    $reviews = [
        ["name"=>"Иван Петров","text"=>"Отель отличный, обслуживание на высшем уровне.","stars"=>5],
        ["name"=>"Мария Сидорова","text"=>"Номер чистый, завтрак вкусный, рекомендую!","stars"=>4],
        ["name"=>"Алексей Кузнецов","text"=>"Все понравилось, особенно расположение отеля.","stars"=>5],
        ["name"=>"Елена Смирнова","text"=>"Приятный персонал, но номер мог быть просторнее.","stars"=>3],
        ["name"=>"Олег Васильев","text"=>"Отдых удался, всем советую этот отель.","stars"=>4],
        ["name"=>"Анна Федорова","text"=>"Уютные номера и тихий район. Очень довольны.","stars"=>5],
        ["name"=>"Дмитрий Орлов","text"=>"Завтрак был отличным, сервис на высоте.","stars"=>4],
        ["name"=>"Светлана Морозова","text"=>"Все чисто и аккуратно, рекомендую друзьям.","stars"=>5],
        ["name"=>"Павел Киселев","text"=>"Немного шумно с улицы, но номера комфортные.","stars"=>3],
        ["name"=>"Ксения Лебедева","text"=>"Вкусный завтрак, приветливый персонал.","stars"=>4]
    ];

    
    $totalStars = 0;
    foreach($reviews as $r) $totalStars += $r['stars'];
    $average = $totalStars / count($reviews);
    ?>

    <h2>Средняя оценка гостей: 
        <?php
        for($i=1; $i<=5; $i++){
            if($i <= round($average)){
                echo '<span class="gold-star">★</span>';
            } else {
                echo '<span class="gold-star">☆</span>';
            }
        }
        echo " (" . round($average,1) . ")";
        ?>
    </h2>

    <?php
    echo '<div class="reviews">';
    $photoIndex = 0; 
    foreach($reviews as $review){
        $photo = $photos[$photoIndex % count($photos)];
        echo '<div class="review">';
        echo '<img src="'.$photo.'" alt="Фото гостя" class="review-photo">';
        echo '<div class="review-text">';
        echo '<strong>'.$review["name"].'</strong><br>';
        
        for($i=1;$i<=5;$i++){
            if($i <= $review['stars']) echo '<span class="gold-star">★</span>';
            else echo '<span class="gold-star">☆</span>';
        }
        echo '<p>'.$review["text"].'</p>';
        echo '</div>';
        echo '</div>'; 
        $photoIndex++;
    }
    echo '</div>';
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

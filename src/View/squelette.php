<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="skin/screen.css">
    <title><?=$this->title ?></title>
</head>
<body>
    
    <nav class="menu">
        <ul> <?php
            foreach($this->getMenu() as $texte => $url) {
                echo "<li> <a href='".$url."'>".$texte."</a></li>" ;	
            }
            ?>
        </ul>
    </nav>
    <main>
        <h1><?=$this->title ?></h1>
        <p style = "color : green"> <?=$this->feedback ?> </p>
        <?=$this->content ?>
    </main>
</body>
</html>

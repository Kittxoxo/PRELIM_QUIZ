<?php
$username = "Kitt";
$greeting = "Hello, " . $username;
$offer = array("Discounted creamy spinach pizza", 2, 250, 200);
$usual_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $usual_price - $offer_price;
?>

<!DOCTYPE html>
<?=require("header.php")?>
<html>
    <head>
        <title></title>
        <link rel = "stylesheet" href = "css/styles.css">
    </head>
    <body>
        <h1>The Pizza Store</h1>
        <h2><?= $greeting ?></h2>
        <h2><?= $saving ?></h2>
        <p>Everyday is a good day to eat pizza! With our promo, you can buy one pizza with a <br> discounted price of 20% less! IF, you buy two then you'll get that discounted promo for <br> our creamy spinach pizza!</p>
        <p>Discounted Price: <?= $offer_price ?></p>
        <p>Casual price: <?= $usual_price ?></p>
    </body>
    <?=require("footer.php")?>
</html>
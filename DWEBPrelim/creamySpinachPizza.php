<?php
$name = " Kitt.";
$greeting = "Hello! ,";

if ($name == true) {
    $greeting = $greeting . $name;
} else {
    $greeting = "Please provide a name.";
}

$product = "Creamy Spinach Pizza";
$cost = 250;


for ($counter = 1 ; $counter <= 10 ; $counter++){
    $subtotal = $cost * $counter;
    $discount = ($cost / 100 ) * ($counter * 4);

    $totals = array($counter => $subtotal - $discount);
    break;
}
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
        <h2><?= $product ?></h2>

            <table>
                <tr>
                    <td>Box</td>
                    <td>Price</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                </tr>
            </table>

            <?php
            foreach ($totals as $counter => $subtotal) {
                $counter_t = $counter;
                $subtotal_t = $subtotal;
            }
            ?>

    </body>
    <?=require("footer.php")?>
</html>




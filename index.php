<?php
$books = [
    ["name" => "Lap trinh PHP", "price" => 120000],
    ["name" => "Lap trinh Java", "price" => 150000],
    ["name" => "Lap trinh C#", "price" => 180000]
];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bookstore</title>
</head>
<body>
    <h1>BOOKSTORE</h1>
    <h2>Danh sach sach</h2>

    <?php foreach ($books as $book) { ?>
        <div>
            <h3><?php echo $book["name"]; ?></h3>
            <p>Gia: <?php echo number_format($book["price"]); ?> VND</p>
        </div>
    <?php } ?>

</body>
</html>

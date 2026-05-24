<?php

require 'vendor/autoload.php';
use GuzzleHttp\Client;
$id = $_GET['id'];
$client = new Client();
$response = $client->request('GET', "https://dummyjson.com/products/$id");
$product = json_decode($response->getBody(), true);

?>
<!DOCTYPE html>
<html>

<head>
    <title>Product Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Product Details</h1>

<div class="details">

    <img src="<?php echo $product['thumbnail']; ?>">
    <h2>
        <?php echo $product['title']; ?>
    </h2>
    <p>
        <?php echo $product['description']; ?>
    </p>
    <p>
        <strong>Price:</strong>
        $<?php echo $product['price']; ?>
    </p>
    <p>
        <strong>Discount:</strong>
        <?php echo $product['discountPercentage']; ?>%
    </p>
    <p>
        <strong>Rating:</strong>
        <?php echo $product['rating']; ?>
    </p>
    <p>
        <strong>Stock:</strong>
        <?php echo $product['stock']; ?>
    </p>
    <p>
        <strong>Brand:</strong>
        <?php echo $product['brand']; ?>
    </p>
    <p>
        <strong>Category:</strong>
        <?php echo $product['category']; ?>
    </p>
    <a class="btn" href="index.php">
        Back To Products
    </a>

</div>

</body>
</html>
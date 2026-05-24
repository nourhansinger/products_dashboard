<?php

require 'vendor/autoload.php';

use GuzzleHttp\Client;

$client = new Client();

$response = $client->request('GET', 'https://dummyjson.com/products');

$data = json_decode($response->getBody(), true);

$products = $data['products'];

?>

<!DOCTYPE html>
<html>

<head>
    <title>Products Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Products Dashboard</h1>

<div class="container">

<?php foreach($products as $product){ ?>

    <div class="card">
        <a href="product.php?id=<?php echo $product['id']; ?>">
            <img src="<?php echo $product['thumbnail']; ?>">
        </a>
        <h3>
            <a href="product.php?id=<?php echo $product['id']; ?>">
                <?php echo $product['title']; ?>
            </a>
        </h3>
        <p>
            <?php echo $product['description']; ?>
        </p>

        <p>
            <strong>Price:</strong>
            $<?php echo $product['price']; ?>
        </p>
        <p>
            <strong>Rating:</strong>
            <?php echo $product['rating']; ?>
        </p>
        <a class="btn" href="product.php?id=<?php echo $product['id']; ?>">
            View Details
        </a>
    </div>

<?php } ?>

</div>

</body>
</html>
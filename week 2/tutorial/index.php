<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
        
        // Your remaining PHP code will go here.
// ---q1---
    $fruits = ["Laptops", "Phones", "Accessories", "Audio"];
    foreach ($fruits as $fruit) {
        echo $fruit." ";
    }

   
// ---q2---
       $product = [
         "name" => "Wireless Mouse",
         "price" => 850,
         "stock" => 12
        ];

        echo $product["name"]." " ;
        echo $product["price"]." ";
        echo $product["stock"]." ";
    

// ---q3---
        $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>250, "stock"=>25],
    ["id"=>103, "name"=>"Pendrive", "category"=>"Accessories", "price"=>150, "stock"=>25],
    ["id"=>104, "name"=>"Mobile", "category"=>"Smart device", "price"=>1500, "stock"=>25],
    ["id"=>105, "name"=>"Laptops", "category"=>"Smart device", "price"=>2500, "stock"=>25],
   
];
        foreach($products as $product){
         echo "<ul>";
         foreach($product as $productKey=>$productValue){
            echo "<li><span>$productKey</span>". " : ". "<span>$productValue</span></li>";
         }
        echo "</ul>";
       }
     ?>


<? // ---q4--- ?>
      <? $available = array_filter ?>
      <? $products, ?>
       <? fn($product) => $product["price"] > 500?>
        <li><?=$available?></li>
       );





     

</body>
</html>


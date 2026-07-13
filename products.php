<?php
session_start();
require 'includes/common.php';

$query = "SELECT * FROM products ORDER BY id ASC";
$result = mysqli_query($con, $query);
$products = [];
$imageMap = [
    'Cameroon Cement' => 'images/Portland Cement.png',
    'Reinforced Steel Bars' => 'images/Reinforced Steel Bars.png',
    'Ceramic Floor Tiles' => 'images/ceramic floor tiles.png',
    'Exterior Paint' => 'images/Exterior-paint.jpeg',
    'Corrugated Roofing Sheets' => 'images/Corrugated Roofing Sheets.png',
    'PVC Pipes' => 'images/PVC pipes.png',
    'Waterproof Membrane' => 'images/Waterproof Membrane.png',
    'LED Ceiling Lights' => 'images/LED-Ceiling-Lights.png',
    'Concrete Mixer' => 'images/Concrete Mixer.png',
    'Drill Machine' => 'images/Drill Machine.png',
    'Aluminium Ladder' => 'images/Aluminium Ladder.png',
    'Safety Helmet' => 'images/safety helmet.jpg',
    'Tile Cutter' => 'images/Tile cutter.jpg',
    'Paint Roller Kit' => 'images/Paint Roller Kit.png',
    'Water Pump' => 'images/Water Pump.png',
    'Adjustable Spanner Set' => 'images/Adjustable Spanner Set.jpg',
];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BuildPro Supplies | Building Materials Store</title>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="shortcut icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" >
    <link href='https://fonts.googleapis.com/css?family=Delius Swash Caps' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Andika' rel='stylesheet'>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
<!--header -->
 <?php
include 'includes/header_menu.php';
include 'includes/check-if-added.php';
?>
<!--header ends -->
<div class="container" style="margin-top:65px">
         <!--jumbutron start-->
        <div class="jumbotron text-center product-jumbotron">
            <h1>Welcome to BuildPro Supplies!</h1>
            <p>We offer dependable building materials, tools, and hardware for contractors, builders, and homeowners in one place.</p>
        </div>
        <!--jumbutron ends-->
        <!--breadcrumb start-->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Products</li>
            </ol>
        </nav>
        <!--breadcrumb end-->
    <hr/>
    <!--menu list-->
    <div class="row text-center" id="watch">
        <?php foreach ($products as $product) { 
            $imagePath = !empty($product['image']) ? $product['image'] : ($imageMap[$product['name']] ?? 'images/Portland Cement.png');
            $imageSrc = str_replace(' ', '%20', $imagePath);
        ?>
            <div class="col-md-3 col-6 py-2">
                <div class="card">
                    <img src="<?php echo htmlspecialchars($imageSrc); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid pb-1" style="height:180px; object-fit:cover;">
                    <div class="figure-caption">
                        <h6><?php echo htmlspecialchars($product['name']); ?></h6>
                        <h6>Price :CFA <?php echo number_format((int)$product['price'], 0); ?></h6>
                        <?php if (!isset($_SESSION['email'])) {?>
                        <p><a href="index.php#login" role="button" class="btn btn-warning text-white">Add To Cart</a></p>
                        <?php } else { if (check_if_added_to_cart($product['id'])) { echo '<p><a href="#" class="btn btn-warning text-white" disabled>Added to cart</a></p>'; } else { ?>
                        <p><a href="cart-add.php?id=<?php echo (int)$product['id']; ?>" name="add" value="add" class="btn btn-warning text-white">Add to cart</a></p>
                        <?php } } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
      </div>
      <!--menu list ends-->
      <!-- footer-->
        <?php include 'includes/footer.php'?>
      <!--footer ends-->
</body>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
  $('[data-toggle="popover"]').popover();
});
</script>
<?php if (isset($_GET['error'])) {$z = $_GET['error'];
    echo "<script type='text/javascript'>
$(document).ready(function(){
$('#signup').modal('show');
});
</script>";
    echo "<script type='text/javascript'>alert('" . $z . "')</script>";}?>
<?php if (isset($_GET['errorl'])) {$z = $_GET['errorl'];
    echo "<script type='text/javascript'>
$(document).ready(function(){
$('#login').modal('show');
});
</script>";
    echo "<script type='text/javascript'>alert('" . $z . "')</script>";}?>
</html>
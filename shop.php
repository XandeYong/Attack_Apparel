<!DOCTYPE html>
<?php  //delete cookie
    if (isset($_COOKIE["orderID"])) { 
        setcookie("orderID", "", time() - 3600);
    }
?>
<html lang="en">

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <title>Attack Apparel</title>

        <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <link href="css/shop.css" rel="stylesheet">
        <link href="css/cart.css" rel="stylesheet">
        <link href="css/styling.css" rel="stylesheet">

    </head>

    <body>
        <?php
        session_start();
        if (!isset($_SESSION['acc'])) {
            header("location: accountVerification.php");
        }


        if (isset($_POST['signout'])) {

            session_destroy();
            header('location: shop.php');
        }

        $con = mysqli_connect('localhost', 'root', '');

        mysqli_select_db($con, 'attack_apparel');

        $total = 0;

        //$sql = "SELECT * FROM goods WHERE name LIKE '%".$search."%'"; //search

        $select = "select * from goods where status = 'S'";
        
        $select2 = "SELECT od.order_id, od.goods_id, od.quantity, g.name, g.price, g.description, g.img"
                . " FROM order_detail od, order_list ol, goods g"
                . " WHERE ol.account_id = '{$_SESSION['id']}'"
                . " AND ol.order_status = 'A'"
                . " AND od.order_id = ol.order_id"
                . " AND od.goods_id = g.goods_id;";
                
        if (isset($_GET['sort'])) {
            $sort = $_GET['sort'];  //1 = Latest top 3, 2 = All(ASC), 3 = high to low (price), 4 = low to high (price), 5 = Name ASC, 6 = Name DESC.
            if ($sort == 1) {
                $select = "SELECT * from goods"
                        . " WHERE status = 'S'"
                        . " ORDER BY goods_id DESC"
                        . " LIMIT 3;";
            } else if ($sort == 2) {
                $select = "SELECT * from goods"
                        . " WHERE status = 'S'"
                        . " ORDER BY goods_id ASC;";
            } else if ($sort == 3) {
                $select = "SELECT * from goods"
                        . " WHERE status = 'S'"
                        . " ORDER BY price DESC;";
            } else if ($sort == 4) {
                $select = "SELECT * from goods"
                        . " WHERE status = 'S'"
                        . " ORDER BY price ASC;";
            } else if ($sort == 5) {
                $select = "SELECT * from goods"
                        . " WHERE status = 'S'"
                        . " ORDER BY name ASC;";
            } else if ($sort == 6) {
                $select = "SELECT * from goods"
                        . " WHERE status = 'S'"
                        . " ORDER BY name DESC;";
            }
        } else if (isset($_GET['searchGoods'])) {
            $goodsName = $_GET['goodsName'];
            $select = "SELECT * FROM goods"
                    . " WHERE status = 'S'"
                    . " AND name LIKE '%".$goodsName."%';";
        }
        
        
        $result = mysqli_query($con, $select);
        $result2 = mysqli_query($con, $select2);
        
        $resultNum = mysqli_num_rows($result);
        $resultNum2 = mysqli_num_rows($result2);

        if (isset($_POST['checkout'])) {
            if ($resultNum2 >= 1) {
                header('location: checkOut.php');
            } else {
                header('location: shop.php');
            }
        }
        ?>

        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container">
                <a class="logo-color navbar-brand" href="home.php">Attack Apparel</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive"
                        aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                        <li class="nav-item">
                            <a href="home.php" class="nav-link">Home</a>
                        </li>
                        <li class="nav-item active">
                            <a href="shop.php" class="nav-link">Shop</a>
                            <span class="sr-only">(current)</span>
                        </li>
                        <li class="nav-item">
                            <a href="event.php" class="nav-link">Event</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pointer" data-toggle="modal" data-target="#Modal-cart">Cart</a>
                        </li>
                        <?php if ($_SESSION['acc'] === TRUE && $_SESSION['authority'] !== 'G') { ?>
                            <li class="nav-item plc-1">
                                <a class="nav-link pointer" data-toggle="modal" data-target="#Modal-acc"><?php echo strtoupper($_SESSION['username']); ?></a>
                            </li>
                            <li class="nav-item">
                                <form id="form-submit" action="shop.php" method="POST">
                                    <input type="hidden" name="signout" value="signout">
                                    <a class="nav-link pointer" onclick="submit()">Sign out</a>
                                </form>
                            </li>
                        <?php } ?>
                        <?php if ($_SESSION['acc'] === FALSE || $_SESSION['authority'] === 'G') { ?>
                            <li class="nav-item plc-1">
                                <a href="login.php" class="nav-link">Login</a>
                            </li>
                            <li class="nav-item">
                                <a href="register.php" class="nav-link">Register</a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 paddingless">
                    <div id="carouselIndicators-1" class="carousel slide mb-4 bb-1" data-ride="carouse1">
                        <ol class="carousel-indicators">
                            <li data-target="#carouselIndicators-1" data-slide-to="0"></li>
                            <li data-target="#carouselIndicators-1" data-slide-to="1"></li>
                            <li data-target="#carouselIndicators-1" data-slide-to="2"></li>
                        </ol>
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active">
                                <img class="d-block img-fluid slide-image w-100" src="img/banner-knife.jpg" alt="First slide">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block img-fluid slide-image w-100" src="img/banner-geggyfest.png" alt="Second slide">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block img-fluid slide-image w-100" src="img/banner-busflag.jpg" alt="Third slide">
                            </div>
                        </div>
                        <a class="carousel-control-prev" href="#carouselIndicators-1" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselIndicators-1" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mb-3" id="shop">
            <div class="row">
                <h1 class="text-center w-100">Shop</h1>
            </div>

            <nav class="navbar navbar-light bg-color justify-content-between">
                <h1 class="navbar-brand marginless pr-2">Sort: </h1>
                <a href="shop.php?sort=1#shop" type="submit" class="btn focusless btn-outline-dark mt-1 pt-1 fs-c-2">Latest</a>
                <a href="shop.php?sort=2#shop" type="submit" class="btn focusless btn-outline-dark mt-1 pt-1 ml-2 fs-c-2">All</a>
                <a href="shop.php?sort=<?php if (isset($sort)) { if ($sort == 3) { echo '4'; } else if ($sort == 4) { echo '3'; } else { echo '3'; } } else { echo '3'; } ?>#shop" type="submit" class="btn focusless btn-outline-dark mt-1 pt-1 ml-2 fs-c-2">Price
                    <?php if (isset($sort)) { if ($sort == 3) { echo '<i class="fas fa-sort-amount-up"></i>'; } else { echo '<i class="fas fa-sort-amount-down"></i>'; }} else { echo '<i class="fas fa-sort-amount-down"></i>'; } ?></a>
                <a href="shop.php?sort=<?php if (isset($sort)) { if ($sort == 5) { echo '6'; } else if ($sort == 6) { echo '5'; } else { echo '5'; } } else { echo '5'; } ?>#shop" type="submit" class="btn focusless btn-outline-dark mr-auto mt-1 pt-1 ml-2 fs-c-2">Name
                    <?php if (isset($sort)) { if ($sort == 5) { echo '<i class="fas fa-sort-alpha-up"></i>'; } else { echo '<i class="fas fa-sort-alpha-down"></i>'; }} else { echo '<i class="fas fa-sort-alpha-down"></i>'; } ?></a>
                <form class="form-inline" action="shop.php#shop" method="GET">
                    <input class="form-control mr-sm-2" type="search" name="goodsName" placeholder="Search Product" aria-label="Search">
                    <button type='submit' name='searchGoods' value='searchGoods' class="btn search-color my-2 my-sm-0">Search</button>
                </form>
            </nav>
        </div>


        <div class="container">
            <div class="col-lg-12">
                <div class="row">
                    <!-- Product -->
                    <?php
                    if ($resultNum > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                            ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card h-100 borderless">
                                    <img id="goods-<?php echo $data['goods_id']; ?>" class="card-img-top display-cloth rounded pointer" src="<?php echo $data['img']; ?>" alt="<?php echo $data['name']; ?> img"
                                         data-toggle="modal" data-target="#Modal-<?php echo $data['goods_id']; ?>" />
                                    <div class="card-body">
                                        <h4 class="card-title text-center">
                                            <a class="pointer" data-toggle="modal" data-target="#Modal-<?php echo $data['goods_id']; ?>"><p class="text-1"><?php echo $data['name']; ?></p></a>
                                        </h4>
                                        <h5 class="text-center">RM <?php echo $data['price']; ?></h5>
                                    </div>
                                </div>
                            </div>
                        <?php }
                    }
                    ?>
                </div>
            </div>
        </div>


        <!-- Product Detail -->
        <?php
        if ($resultNum > 0) {
            $result = mysqli_query($con, $select);
            while ($data = mysqli_fetch_assoc($result)) {
                ?>
                <div class="modal fade" id="Modal-<?php echo $data['goods_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="ModalLabel-<?php echo $data['goods_id']; ?>" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="ModalLabel-<?php echo $data['goods_id']; ?>">Product Detail</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container">
                                    <div class="row">
                                        <div class="card mt-4">
                                            <img class="card-img-top img-fluid" src="<?php echo $data['img']; ?>" alt="<?php echo $data['name']; ?>"/>
                                            <div class="card-body">
                                                <h3 class="card-title"><?php echo $data['name']; ?></h3>
                                                <h4>RM <?php echo $data['price']; ?></h4>
                                                <h5>Stock: <?php echo $data['stock']; ?></h5>
                                                <p class="card-text"><?php echo $data['description']; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <?php if ($data['stock'] > 0) { ?>
                                        <a href="javascript:cartAdd(<?php echo $data['goods_id'] ?>,1)" class="btn btn-secondary w-100">Add to Cart</a>
                                    <?php } else { ?>
                                        <h2 class="text-center w-100 c-crimson">Out of Stock!</h2>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }
        }
        ?>



        <!-- CART START -->
        <form id="cartSubmit" action="shop.php" method="POST">
            <div class="modal fade" id="Modal-cart" tabindex="-1" role="dialog" aria-labelledby="ModalLabel-cart" aria-hidden="true">
                <div class="modal-dialog mw-c-1" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="ModalLabel-cart">Cart</h5>
                            <div class="container">
                                <div class="row">
                                    <input id="inputOrderID" class="form-control borderless-right w-50 ml-auto searchBar-OrderID" value="" type="search" name="inputOrderID" placeholder="Search Order By ID..." aria-label="Search">
                                    <button type="button" onclick="searchOrderID()" class="btn search-color mr-auto searchBar-OrderID">Search</button>
                                </div>
                            </div>
                            <h4 id="cartInfo" class=""><i class="fas fa-info-circle c-grey"></i></h4>
                            <button type="button" class="close ml-0" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <!-- Cart Item -->

                        <div class="modal-body paddingless-top">
                            <?php
                            if (!empty($result2)) {
                                while ($data = mysqli_fetch_assoc($result2)) {
                                    $subtotal = $data['price'] * $data['quantity'];
                                    $total += $subtotal;
                                    ?>

                                    <div class="container pb-2 mt-2 bb-3">
                                        <div class="row">
                                            <div id="delete-lg" class="col-lg-1 col-md-1 col-sm-1 col-xs-1 my-auto paddingless">
                                                <a href="javascript:cartFeature(<?php echo $data['goods_id'] ?>,3)">
                                                    <button type="button" class="delete-button">
                                                        <span class="delete-icon"><i class="fas fa-times"></i></span>
                                                    </button>
                                                </a> 
                                            </div>
                                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                                <img src="<?php echo $data['img']; ?>" alt="<?php echo $data['goods_id'] ?>" class="img-fluid"/>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                <div class="ml-0 row">
                                                    <h5><?php echo $data['name']; ?></h5>
                                                </div>
                                                <div class="ml-0 row">
                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5 paddingless">
                                                        <div class="row">
                                                            <p class="marginless ml-3"><strong>Price:</strong> RM <?php echo $data['price']; ?></p>  
                                                            <input class="price" value="<?php echo $data['price']; ?>" type="hidden" />
                                                        </div>
                                                        <div class="row">
                                                            <p class="display-subtotal marginless ml-3"><strong>SubTotal:</strong> RM <?php echo $subtotal; ?></p>
                                                            <input class="subtotal" value="<?php echo $subtotal; ?>" type="hidden" />
                                                        </div>
                                                    </div>
                                                    <!-- Delete & Quantity -->
                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                                                        <div class="row">
                                                            <div id="delete-sm" class="m-left my-2 w-fit">
                                                                <a href="javascript:cartFeature(<?php echo $data['goods_id'] ?>,3)">
                                                                    <button class="btn border-2 delete-button-sm" type="button">Delete</button>
                                                                </a>
                                                            </div>
                                                            <div class="m-right my-2 w-fit">
                                                                <a href="javascript:cartFeature(<?php echo $data['goods_id'] ?>,2)"><button class="minus-btn rounded border-2 bg-color-white fa fa-minus" type="button"></button></a>
                                                                <input disabled class="quantity-number borderless text-center bg-color-white" type="number" oninput="checkValue()" name="quantity" value="<?php echo $data['quantity']; ?>" min="1" max="99"/>
                                                                <a href="javascript:cartFeature(<?php echo $data['goods_id'] ?>,1)"><button class="add-btn rounded border-2 bg-color-white fa fa-plus" type="button"></button></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
    <?php }
}
?>
                            <div class="modal-footer borderless">
                                <h5 class="m-left"><strong>Total:</strong> RM <span class="display-total"><?php echo $total; ?></span></h5>
                                <input id="total" type="hidden" value="<?php echo $total; ?>" />
                                <button id="checkout" onclick="checkOut(<?php echo $resultNum2; ?>)" name="checkout" value="checkout" class="btn btn-secondary m-right mt-2">Check Out</button>
                                <input id="rowNum" type="hidden" value="<?php echo $resultNum2; ?>" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        
        <!-- Acc -->
        <div class="modal fade" id="Modal-acc" tabindex="-1" role="dialog" aria-labelledby="ModalLabel-acc" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ModalLabel-acc">Account</h5>
                        <a href="orderHistory.php" class="btn btn-outline-info ml-auto mr-1 focusless">Order</a>
                            <?php
                                if ($_SESSION['authority'] == 'A') {
                                    echo '<a href="admin.php" class="btn btn-outline-primary focusless">Admin</a>';
                                }
                            ?>
                        <button type="button" class="close ml-0 focusless" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <div class="row">
                                <h5>User ID :</h5> <h5>&nbsp; <?php echo $_SESSION["id"]; ?></h5> <br/>
                            </div>
                            <div class="row">
                                <h5>Username :</h5> <h5>&nbsp; <?php echo $_SESSION["username"]; ?></h5>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary w-100" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        

        <footer class="py-5 bg-dark">
            <div class="container">
                <p class="m-0 text-center text-white">Copyright &copy; <a href="home.php">Attack Apparel</a> 2020</p>
            </div>
        </footer>


        
        <!-- JS -->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.js"></script>
        <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="https://kit.fontawesome.com/9f0ce6ed1c.js" crossorigin="anonymous"></script>
        <script src="js/cart.js" async></script>
        <script src="js/submit.js"></script>
        <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>

    </body>

</html>
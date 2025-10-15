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
        <script src='https://api.mapbox.com/mapbox-gl-js/v1.11.1/mapbox-gl.js'></script>
        <link href='https://api.mapbox.com/mapbox-gl-js/v1.11.1/mapbox-gl.css' rel='stylesheet' />
        
        <link href="css/shop.css" rel="stylesheet">
        <link href="css/home.css" rel="stylesheet">
        <link href="css/styling.css" rel="stylesheet">

    </head>

    <body>
        <?php
        session_start();

        if (!isset($_SESSION['acc'])){
            header("location: accountVerification.php");
        }

        if (isset($_POST['signout'])) {
            
            session_destroy();
            header('location: home.php');
        }
        
        $con = mysqli_connect('localhost', 'root', '');

        mysqli_select_db($con, 'attack_apparel');
        
        $selectCart = "SELECT od.order_id, od.goods_id, od.quantity, g.name, g.price, g.description, g.img"
                . " FROM order_detail od, order_list ol, goods g"
                . " WHERE ol.account_id = '{$_SESSION['id']}'"
                . " AND ol.order_status = 'A'"
                . " AND od.order_id = ol.order_id"
                . " AND od.goods_id = g.goods_id;";

 
        $resultCart = mysqli_query($con, $selectCart);

        $resultNumCart = mysqli_num_rows($resultCart);

        if (isset($_POST['checkout'])) {
            if ($resultNumCart >= 1) {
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
                        <li class="nav-item active">
                            <a href="home.php" class="nav-link">Home
                                <span class="sr-only">(current)</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="shop.php" class="nav-link">Shop</a>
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
                                <form id="form-submit" action="home.php" method="POST">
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

        <!-- Banner -->
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 my-2">
                    <img src="img/logo-cut.jpg" alt="logo" class="img-fluid order-2 position-absolute w-50 pr-5 pt-5">
                    <div><img src="img/banner-crow.jpg" alt="banner" class="img-fluid banner order-1 w-100"></div>
                </div>
            </div>`
        </div>

        <div class="container mt-5">
            <div class="row h-100 w-100">
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title fs"><u><strong>Latest Product</strong></u></h5>
                            <a href="shop.php#shop"><img src="img/banner-moon-cut.jpg" alt="Product" class="rounded h-100 w-100"></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                    <div class="card card-2">
                        <div class="card-body">
                            <h5 class="card-title fs"><u><strong>On Going Event</strong></u></h5>
                            <a href="Event.php"><img src="img/event-rectangle.png" alt="Event" class="rounded h-100 w-100"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="hr-1" />

        <div class="container mb-5">
            <div class="row">
                <div class="col-sm-12">
                    <h1 class="text-center mb-4"><u><strong>We Are Here</strong></u></h1>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-9 col-sm-12 no-p">
                    <div class="bd-1">
                        <div id="map" class=""></div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-12 bd-1">
                    <div>
                        <div class="row">
                            <h3 class="text-center w-100">Details</h3>
                        </div>
                        <div class="row line"></div>
                        <div class="row">
                            <h4 class="text-center w-100"><strong>Location: </strong>Johor</h4>
                        </div>
                        <div class="row line"></div>
                        <div class="row">
                            <h4 class="text-center w-100 mb-4"><strong>Opening Hours:</strong></h4>
                        </div>
                        <div class="row">
                            <h6 class="text-center w-50"><strong>Sunday:</strong></h6>
                            <h6>11AM - 10PM</h6>
                        </div>
                        <div class="row">
                            <h6 class="text-center w-50"><strong>Monday:</strong></h6>
                            <h6>11AM - 10PM</h6>
                        </div>
                        <div class="row">
                            <h6 class="text-center w-50"><strong>Tuesday:</strong></h6>
                            <h6>11AM - 10PM</h6>
                        </div>
                        <div class="row">
                            <h6 class="text-center w-50"><strong>Wednesday:</strong></h6>
                            <h6>11AM - 10PM</h6>
                        </div>
                        <div class="row">
                            <h6 class="text-center w-50"><strong>Thursday:</strong></h6>
                            <h6>11AM - 10PM</h6>
                        </div>
                        <div class="row">
                            <h6 class="text-center w-50"><strong>Friday:</strong></h6>
                            <h6>11AM - 10PM</h6>
                        </div>
                        <div class="row">
                            <h6 class="text-center w-50"><strong>Saturday:</strong></h6>
                            <h6>11AM - 10PM</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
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
                            if (!empty($resultCart)) {
                                $total = 0;
                                while ($data = mysqli_fetch_assoc($resultCart)) {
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
                                <button id="checkout" onclick="checkOut(<?php echo $resultNumCart; ?>)" name="checkout" value="checkout" class="btn btn-secondary m-right mt-2">Check Out</button>
                                <input id="rowNum" type="hidden" value="<?php echo $resultNumCart; ?>" />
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
        <script src="js/map.js"></script>
        <script src="js/submit.js"></script>

    </body>

</html>
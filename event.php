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
        <link href="css/event.css" rel="stylesheet">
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
            header('location: event.php');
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
                        <li class="nav-item">
                            <a href="home.php" class="nav-link">Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="shop.php" class="nav-link">Shop</a>
                        </li>
                        <li class="nav-item active">
                            <a href="event.php" class="nav-link">Event</a>
                            <span class="sr-only">(current)</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pointer" data-toggle="modal" data-target="#Modal-cart">Cart</a>
                        </li>
                        <?php if ($_SESSION['acc'] === TRUE && $_SESSION['authority'] !== 'G') { ?>
                            <li class="nav-item plc-1">
                                <a class="nav-link pointer" data-toggle="modal" data-target="#Modal-acc"><?php echo strtoupper($_SESSION['username']); ?></a>
                            </li>
                            <li class="nav-item">
                                <form id="form-submit" action="event.php" method="POST">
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

        <div class="container-fluid paddingless margin-top-1 bb-2">
            <img src="img/banner-event.jpg" alt="Event Banner" class="w-100" />
        </div>

        <div class="container mt-5">
            <div class="row">
                <div class="col-lg-8 col-sm-12 col-xs-12">
                    <img src="img/event-concept.jpg" alt="" class="w-100">
                </div>
                <div class="col-lg-4 col-sm-12 col-xs-12 bg-color-1">
                    <h3 class="text-center"><strong class="c-1">2014<br/>Annual Gegey Festival</strong></h3>
                    <p class="text-center bg-color-1 c-white">

                        The Gegey festival is back again, bigger than before with a special guest appearance from
                        Korea, Gwamegi. The event will take place in Blackbox Map Publika at Solaris Dutamas.
                        This will be one of our biggest collaborations yet.<br/><br/>

                        The local malaysian heavy metal bands Thirteen, Massacre Conspiracy and 
                        Gwamegi are taking stage in our 2014
                        Gegey Festival with the appearance of many other bands.<br/><br/>

                        Leading the pack with a large collaboration of bands, artists and instrumentals
                        it's a music scene not to be missed especially by fans of heavy metal.
                    </p>
                </div>
            </div>
            <div class="row mt-5 mb-5">
                <div class="col-lg-6 col-sm-12 col-xs-12 bg-color-1 order2">
                    <div class="row">
                        <h3 class="text-center w-100"><strong class="c-1">2020 Gegey Festival</strong></h3>   
                        <p class="text-center bg-color-1 w-100 c-white">
                            Coming in 2020, one of Malaysia's biggest heavy metal bands, Maddthelin
                            will be taking stage in Gombak for our #GF2020 alongside the growing talents of
                            "Hello Is The Band". The event gather the best of Malaysia's heavy metal bands together
                            at the gombak stage here in Kuala Lumpur for our latest festival.<br/><br/>

                            Multiple official bands will be taking part to hold our largest annual heavy metal festival
                            for all the hardcore fans out there, this is not a event you want to miss out!</p>
                    </div>
                    <div class="row">
                        <h3 class="text-center w-100"><strong class="c-1">#GF2020 Highlight</strong></h3> 
                        <p class="text-center bg-color-1 w-100 c-white">
                            A major thanks to all the bands and hardcore fans who joined us to make our #GF2020 successful,
                            despite the slight slip up with our smoke machines and band arrangements,
                            everyone took the situation calmly and continued to rock out even harder afterwards.<br/><br/>

                            Our team at gegey festival greatly thank the understanding of our fans and bands for sticking out till the end.
                            We hope to continue having multiple festivals and to keep rocking out with everyone!</p>
                    </div>             
                </div>
                <div class="col-lg-6 col-sm-12 col-xs-12 order1">
                    <img src="img/event-img.jpg" alt="" class="w-100">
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
                                            <div id="delete-lg" class="col-lg-1 col-md-1 col-sm-1 col-xs-1 my-auto paddingless c-black">
                                                <a href="javascript:cartFeature(<?php echo $data['goods_id'] ?>,3)">
                                                    <button type="button" class="delete-button c-black">
                                                        <span class="delete-icon c-black"><i class="fas fa-times c-black"></i></span>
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
                        <h5 class="modal-title c-black" id="ModalLabel-acc">Account</h5>
                        <a href="orderHistory.php" class="btn btn-outline-info ml-auto mr-1 focusless">Order</a>
                            <?php
                                if ($_SESSION['authority'] == 'A') {
                                    echo '<a href="admin.php" class="btn btn-outline-primary focusless">Admin</a>';
                                }
                            ?>
                        <button type="button" class="close ml-0 focusless" data-dismiss="modal" aria-label="Close">
                            <span class="c-black" aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <div class="row">
                                <h5 class="c-black">User ID :</h5> <h5 class="c-black">&nbsp; <?php echo $_SESSION["id"]; ?></h5> <br/>
                            </div>
                            <div class="row">
                                <h5 class="c-black">Username :</h5> <h5 class="c-black">&nbsp; <?php echo $_SESSION["username"]; ?></h5>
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

    </body>

</html>
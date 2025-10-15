<!DOCTYPE html>
<?php
//delete cookie
if (isset($_COOKIE["orderID"])) {
    setcookie("orderID", "", time() - 3600);
}
?>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <title>Attack Apparel</title>

        <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
        
        <link href="css/shop.css" rel="stylesheet">
        <link href="css/admin.css" rel="stylesheet">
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
            header('location: home.php');
        }

        $con = mysqli_connect('localhost', 'root', '');

        mysqli_select_db($con, 'attack_apparel');

        $select = "SELECT order_id, total_price, order_status"
                . " FROM order_list"
                . " WHERE account_id = '{$_SESSION['id']}';";

        $result = mysqli_query($con, $select);

        $resultNum = mysqli_num_rows($result);
        
        /* CART */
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
        <div class="wrapper">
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

            <div class="container">
                <div class="row justify-content-center">
                    <h1 class="mt-5 mb-4 fs-c-12vw">Order History <img class="orderIcon" src="img/searchOrder.png" alt="searchOrder.png" /></h1>
                </div>
                <div class="row mb-5 justify-content-center">
                    <div class="col-lg-7 col-md-11 col-sm-11 col-xs-11 border-3">
                        <div class="row mb-1 border-dotted-1">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <h3 class="text-center font-size-c-1">Order ID</h3>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <h3 class="text-center font-size-c-1">Total</h3>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <h3 class="text-center font-size-c-1">Status</h3>
                            </div>
                        </div>

                        <?php
                        if ($resultNum > 0) {
                            $result = mysqli_query($con, $select);
                            while ($data = mysqli_fetch_assoc($result)) {
                                if ($data['order_status'] == 'A') {
                                    $status = "Active";
                                } else if ($data['order_status'] == 'P') {
                                    $status = "Pending";
                                } else if ($data['order_status'] == 'S') {
                                    $status = "Success";
                                } else if ($data['order_status'] == 'C') {
                                    $status = "Canceled";
                                }
                                ?>

                                <div class="perOrder row bb-3">
                                    <div class="first col-lg-4 col-md-4 col-sm-4 col-xs-4 c-grey">
                                        <a class="text-decoration-none text-dark w-100 h-100" href="order.php?orderID=<?php echo $data['order_id']; ?>">
                                            <p class="text-center font-size-p-c-1 overflow-auto marginless w-100 h-100"><?php echo $data['order_id']; ?></p>
                                        </a>
                                    </div>
                                    <div class="third col-lg-4 col-md-4 col-sm-4 col-xs-4 c-grey">
                                        <a class="text-decoration-none text-dark w-100 h-100" href="order.php?orderID=<?php echo $data['order_id']; ?>">
                                            <p class="text-center font-size-p-c-1 overflow-auto marginless w-100 h-100">RM <?php echo $data['total_price']; ?></p>
                                        </a>
                                    </div>
                                    <div class="fourth col-lg-4 col-md-4 col-sm-4 col-xs-4 c-grey">
                                        <a class="text-decoration-none text-dark w-100 h-100" href="order.php?orderID=<?php echo $data['order_id']; ?>">
                                            <p class="status text-center font-size-p-c-1 overflow-auto marginless w-100 h-100"><?php echo $status; ?></p>
                                        </a>
                                    </div>
                                </div>

                                <?php
                            }
                        }
                        ?>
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



            <div class="push"></div>
        </div> <!-- End Of Wrapper -->

        <footer class="py-5 bg-dark">
            <div class="container">
                <p class="m-0 text-center text-white">Copyright &copy; <a href="home.php">Attack Apparel</a> 2020</p>
            </div>
        </footer>

        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.js"></script>
        <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="https://kit.fontawesome.com/9f0ce6ed1c.js" crossorigin="anonymous"></script>
        <script src="js/cart.js" async></script>
        <script src="js/submit.js"></script>
        <script src="js/filterInput.js"></script>
        <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>

    </body>
</html>
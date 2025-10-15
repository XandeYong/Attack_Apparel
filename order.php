<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <title>Attack Apparel</title>

        <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

        <link href="css/checkOut.css" rel="stylesheet">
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

        if (isset($_COOKIE['orderID'])) {
            $orderID = $_COOKIE['orderID'];
        } else if (isset($_GET['orderID'])) {
            $orderID = $_GET['orderID'];
        } else {
            header('location: home.php');
        }

        $con = mysqli_connect('localhost', 'root', '');
        mysqli_select_db($con, 'attack_apparel');


        $total = 0;
        $noItem = 0;
        $select = "SELECT a.account_id, a.name AS username, od.order_id, od.goods_id, od.quantity, ol.address, ol.order_status, g.name, g.price, g.description, g.img"
                . " FROM account a, order_detail od, order_list ol, goods g"
                . " WHERE ol.order_id = '$orderID'"
                . " AND ol.account_id = a.account_id"
                . " AND od.order_id = ol.order_id"
                . " AND od.goods_id = g.goods_id;";

        $result = mysqli_query($con, $select);

        $resultNum = mysqli_num_rows($result);

        if ($resultNum < 1) {
            $select = "SELECT a.account_id, a.name AS username, ol.order_id, ol.order_status"
                    . " FROM account a, order_list ol"
                    . " WHERE ol.order_id = '$orderID'"
                    . " AND ol.account_id = a.account_id;";
            $result = mysqli_query($con, $select);

            $resultNum = mysqli_num_rows($result);
            $noItem = 1;
        }
        
        if ($noItem == 1 && $_SESSION['authority'] !== 'A') {
            header('location: home.php');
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
                            <a class="nav-link pointer disabled" data-toggle="modal" data-target="#Modal-cart">Cart</a>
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
            <div class="row">
                <div class="col-lg-5 mt-5 mb-5">
                    <div class="row mb-3">
                        <h1 class="fs-c-1 mx-auto">Cart</h1>
                    </div>
                    <div class="row border-3">
                        <?php
                        if (!empty($result)) {
                            $x = 0;
                            $order_status = "";
                            $address = "";
                            while ($data = mysqli_fetch_assoc($result)) {
                                $username = $data['username'];
                                $orderID = $data['order_id'];
                                $x += 1;
                                $order_status = $data['order_status'];
                                if ($noItem != 1) {
                                    $subtotal = $data['price'] * $data['quantity'];
                                    $total += $subtotal;
                                    $address = $data['address'];
                                    ?>
                                    <div class="container pb-2 mt-2 <?php
                                    if ($x != $resultNum) {
                                        echo "bb-3";
                                    }
                                    ?>">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-3 col-sm-3 col-xs-3">
                                                <img src="<?php echo $data['img']; ?>" alt="cloth" class="img-fluid"/>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                <div class="ml-0 row">
                                                    <h5><strong><?php echo $data['name']; ?></strong></h5>
                                                </div>
                                                <div class="ml-0 row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 paddingless">
                                                        <div class="row">
                                                            <p class="marginless ml-3"><strong>Quantity:</strong> <?php echo $data['quantity']; ?></p>  
                                                            <input class="quantity" value="<?php echo $data['quantity']; ?>" type="hidden" />
                                                        </div>
                                                        <div class="row">
                                                            <p class="marginless ml-3"><strong>Price:</strong> RM <?php echo $data['price']; ?></p>  
                                                            <input class="price" value="<?php echo $data['price']; ?>" type="hidden" />
                                                        </div>
                                                        <div class="row">
                                                            <p class="display-subtotal marginless ml-3"><strong>SubTotal:</strong> RM <?php echo $subtotal; ?></p>
                                                            <input class="subtotal" value="<?php echo $subtotal; ?>" type="hidden" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                }
                            }
                        }
                        ?>
                        <?php
                        if ($order_status == 'A') {
                            $order_status = "In Cart";
                        } else if ($order_status == 'P') {
                            $order_status = "Pending";
                        } else if ($order_status == 'S') {
                            $order_status = "Success";
                        } else if ($order_status == 'C') {
                            $order_status = "Canceled";
                        } else {
                            $order_status = "Invalid";
                        }
                        ?>
                        <div class="total-c-1 row ml-1 border-dotted-top-1 w-100">
                            <h2 class="ml-3"><strong>Total:</strong>&nbsp;&nbsp; RM <?php echo $total ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-lg-1"></div>
                <div class="col-lg-6 mt-5 mb-5">
                    <div class="row mb-3 justify-content-center">
                        <h1 class="fs-c-1 mx-auto">User Info</h1>
                    </div>
                    <div class="row border-4">
                        <div class="col-lg-2 col-md-2 col-sm-10"></div>
                        <div class="col-lg-10 col-md-10 col-sm-10">
                            <div class="row mt-3">
                                <h4><strong>User ID &nbsp;&nbsp;<span class="ml-c-1">:</span></strong> <?php echo $_SESSION['id']; ?></h4> <br/>
                            </div>
                            <div class="row">
                                <h4><strong>Name &nbsp;&nbsp;&nbsp;&nbsp;<span class="ml-1">:</span></strong> <?php if ($noItem != 1) { echo $username; } ?></h4>
                            </div>
                            <div class="row">
                                <h4><strong>Order ID :</strong> <?php echo $orderID; ?></h4>
                            </div>
                            <div class="row mb-2">
                                <h4><strong>Status&nbsp;&nbsp;&nbsp;&nbsp; <span class="ml-c-1">:</span></strong> <?php echo $order_status; ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center mt-5">
                        <h1 class="fs-c-1">Address</h1>
                    </div>
                    <div class="row">
                        <textarea disabled rows="8" cols="78" name="address"><?php echo $address ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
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

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.js"></script>
    <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/9f0ce6ed1c.js" crossorigin="anonymous"></script>
    <script src="js/submit.js"></script>
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
</body>
</html>

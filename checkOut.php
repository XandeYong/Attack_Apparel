<!DOCTYPE html>
<?php
    if (isset($_POST['toOrder'])) {
        $orderID = $_POST['orderID'];           //1DAY
        setcookie("orderID", $orderID, time() + (1*24*60*60), "order.php");
    }
?>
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

        $con = mysqli_connect('localhost', 'root', '');

        mysqli_select_db($con, 'attack_apparel');

        $select = "SELECT od.order_id, od.goods_id, od.quantity, ol.address, ol.order_status, g.stock, g.name, g.price, g.description, g.img"
                . " FROM order_detail od, order_list ol, goods g"
                . " WHERE ol.account_id = '{$_SESSION['id']}'"
                . " AND ol.order_status = 'A'"
                . " AND od.order_id = ol.order_id"
                . " And od.goods_id = g.goods_id;";

        $result = mysqli_query($con, $select);

        $resultNum = mysqli_num_rows($result);

        if (isset($_POST['toOrder'])) {
            $address = $_POST['address'];
            $total_post = $_POST['total'];

            $update = "UPDATE order_list SET total_price = '$total_post', order_status = 'P', address = '$address' WHERE account_id = '{$_SESSION['id']}' AND order_status = 'A'";
            mysqli_query($con, $update);

            $insert = "INSERT INTO order_list (total_price, order_status, address, account_id) VALUES (0, 'A', NULL, '{$_SESSION['id']}')";
            mysqli_query($con, $insert);

            header('location: order.php');
        }
        $total = 0;
        ?>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container">
                <a class="logo-color navbar-brand" href="home.php">Attack Apparel</a>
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
                            $order_status;
                            while ($data = mysqli_fetch_assoc($result)) {
                                $subtotal = $data['price'] * $data['quantity'];
                                $total += $subtotal;
                                $orderID = $data['order_id'];
                                $x += 1;
                                $order_status = $data['order_status'];
                                ?>
                                <div class="container pb-2 mt-2 <?php if ($x != $resultNum) { echo "bb-3"; } ?>">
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
                            <?php }} ?>
                        <?php if ($order_status == 'A') {
                            $order_status = "In Cart";
                        } else if ($order_status == 'P') {
                            $order_status = "Pending";
                        } else if ($order_status == 'S') {
                            $order_status = "Success";
                        } else if ($order_status == 'C') {
                            $order_status = "Canceled";
                        } else { $order_status = "Invalid"; }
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
                                <h4><strong>Name &nbsp;&nbsp;&nbsp;&nbsp;<span class="ml-1">:</span></strong> <?php echo $_SESSION['username']; ?></h4>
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
                    <form action="checkOut.php" method="POST">
                        <div class="row">
                            <textarea rows="8" cols="78" name="address" placeholder="Enter Address here..." required></textarea>
                            <input type="hidden" name="total" value="<?php echo $total; ?>" />
                            <input type="hidden" name="orderID" value="<?php echo $orderID; ?>" />
                        </div>
                        <div class="row">
                            <button type="submit" name="toOrder" value="toOrder" class="btn-c-1 btn btn-success ml-auto mt-4">Proceed Order</button>
                        </div>
                    </form>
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
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/9f0ce6ed1c.js" crossorigin="anonymous"></script>
    <script src="js/submit.js"></script>
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
</body>
</html>

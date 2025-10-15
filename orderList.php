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

        if ($_SESSION['authority'] != 'A') {
            header('location: home.php');
        }

        $con = mysqli_connect('localhost', 'root', '');

        mysqli_select_db($con, 'attack_apparel');

        $select = "SELECT order_id, a.name, total_price, order_status"
                . " FROM order_list ol, account a"
                . " WHERE ol.account_id = a.account_id"
                . " ORDER BY order_id ASC;";

        $result = mysqli_query($con, $select);

        $resultNum = mysqli_num_rows($result);
        ?>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container">
                <a class="logo-color navbar-brand" href="home.php">Attack Apparel</a>
                <a href="admin.php" class="ml-auto navbar-brand border-5 orderList-p pointer">Admin</a>
            </div>
        </nav>

        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-7 col-sm-8 col-xs-3 mx-auto w-100">
                    <h1 class="admin mt-2">Order List<i class="fas fa-cogs c-crimson"></i></h1>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-3 mx-auto w-50">
                    <button id="refresh" class="add-product ml-c-3rem" onclick="refresh()">Reset <i class="fas fa-sync-alt spin"></i></button>
                </div>
            </div>
            <div class="row mb-5 justify-content-center">
                <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 border-3">
                    <div class="row mb-1 border-dotted-1">
                        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-2">
                            <h3 class="text-center font-size-c-1">Order ID</h3>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-3 col-xs-4">
                            <h3 class="font-size-c-1">Username</h3>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                            <h3 class="text-center font-size-c-1">Total</h3>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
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
                                <div class="first col-lg-2 col-md-2 col-sm-3 col-xs-2 c-grey">
                                    <a class="text-decoration-none text-dark w-100 h-100" href="order.php?orderID=<?php echo $data['order_id']; ?>">
                                        <p class="text-center font-size-p-c-1 overflow-auto marginless w-100 h-100"><?php echo $data['order_id']; ?></p>
                                    </a>
                                </div>
                                <div class="second col-lg-4 col-md-4 col-sm-3 col-xs-4 c-grey">
                                    <a class="text-decoration-none text-dark w-100 h-100" href="order.php?orderID=<?php echo $data['order_id']; ?>">
                                        <p class="d-block font-size-p-c-1 overflow-auto marginless w-100 h-100"><?php echo $data['name']; ?></p>
                                    </a>
                                </div>
                                <div class="third col-lg-3 col-md-3 col-sm-3 col-xs-3 c-grey">
                                    <a class="text-decoration-none text-dark w-100 h-100" href="order.php?orderID=<?php echo $data['order_id']; ?>">
                                        <p class="text-center font-size-p-c-1 overflow-auto marginless w-100 h-100">RM <?php echo $data['total_price']; ?></p>
                                    </a>
                                </div>
                                <div class="fourth col-lg-2 col-md-2 col-sm-2 col-xs-2 c-grey">
                                    <a class="text-decoration-none text-dark w-100 h-100" href="order.php?orderID=<?php echo $data['order_id']; ?>">
                                        <p class="status text-center font-size-p-c-1 overflow-auto marginless w-100 h-100"><?php echo $status; ?></p>
                                    </a>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 text-center">
                                    <div class="btn-group dropright">
                                        <button type="button" class="changeStatus bg-less borderless focusless mr-auto ml-auto" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v setting-icon"></i>
                                        </button>
                                        <div class="setStatus dropdown-menu ml-2">
                                            <button class="setActive bg-less borderless focusless w-100" value="<?php echo $data['order_id']; ?>">Active</button>
                                            <hr class="mx-c-5px" />
                                            <button class="setPending bg-less borderless focusless w-100" value="<?php echo $data['order_id']; ?>">Pending</button>
                                            <hr class="mx-c-5px" />
                                            <button class="setSuccess bg-less borderless focusless w-100" value="<?php echo $data['order_id']; ?>">Success</button>
                                            <hr class="mx-c-5px" />
                                            <button class="setCancel bg-less borderless focusless w-100" value="<?php echo $data['order_id']; ?>">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                        }
                    }
                    ?>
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
        <script src="js/orderList.js"></script>
        <script src="js/submit.js"></script>
        <script src="js/filterInput.js"></script>
        <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>

    </body>
</html>
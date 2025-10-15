<!DOCTYPE html>
<?php  //delete cookie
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

        if (isset($_POST['add'])) {
            $addName = $_POST['add-name'];
            $addStock = $_POST['add-stock'];
            $addPrice = $_POST['add-price'];
            $addDesc = $_POST['add-desc'];
            $addImg = $_POST['add-img'];

            $insert = "INSERT INTO goods(`name`, `stock`, `price`, `description`, `img`) VALUES ('$addName','$addStock','$addPrice','$addDesc','$addImg');";
            mysqli_query($con, $insert);
            $msg = "Added to the Database!";
            echo "<script type='text/javascript'>alert('$msg');</script>";
            header("location: admin.php");
        }


        $select = "SELECT * FROM goods where status = 'S'";
        


        $result = mysqli_query($con, $select);

        $resultNum = mysqli_num_rows($result);
        ?>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container">
                <a href="home.php" class="logo-color navbar-brand">Attack Apparel</a>
                <a href="orderList.php" class="ml-auto navbar-brand border-5 orderList-p pointer">Orders</a>
            </div>
        </nav>

        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-6 col-sm-6 col-xs-3 w-c-50 mx-auto">
                    <h1 class="admin mt-2">Admin<i class="fas fa-cogs c-crimson"></i></h1>
                </div>
                <div class="col-lg-3 col-md-5 col-sm-6 col-xs-3 w-c-50 mx-auto">
                    <button id="refresh" class="add-product ml-c-3rem" onclick="refresh()">Reset <i class="fas fa-sync-alt spin"></i></button>
                    <button class="add-product ml-3" data-toggle="modal" data-target="#Modal-add">Add <i class="fas fa-plus"></i></button>
                </div>
            </div>
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 border-3 margin-bottom-40 mx-auto">
                <div class="row mb-1 border-dotted-1">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                        <h3 class="text-center font-size-c-1">ID</h3>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                        <h3 class="font-size-c-1">Name</h3>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <h3 class="text-center font-size-c-1">Stock</h3>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <h3 class="text-center font-size-c-1">Price</h3>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                        <h3 class="text-center font-size-c-1">Description</h3>
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                    </div>
                </div>
<?php
if ($resultNum > 0) {
    $result = mysqli_query($con, $select);
    while ($data = mysqli_fetch_assoc($result)) {
        ?>

                        <div class="row bb-3 h-25">
                            <div class="first col-lg-1 col-md-1 col-sm-1 col-xs-1 c-grey h-25">
                                <p class="text-center font-size-p-c-1"><?php echo $data['goods_id']; ?></p>
                                <input class="id" type="hidden" value="<?php echo $data['goods_id']; ?>" /> 
                            </div>
                            <div class="second col-lg-3 col-md-3 col-sm-3 col-xs-3 c-grey h-25">
                                <p class="d-block font-size-p-c-1"><?php echo $data['name']; ?></p>
                                <input class="d-none w-100 text-center-c" name="name" type="text" maxlength="25" value="<?php echo $data['name']; ?>" placeholder="Name" required="" />
                            </div>
                            <div class="third col-lg-2 col-md-2 col-sm-2 col-xs-2 c-grey h-25">
                                <p class="text-center font-size-p-c-1"><?php echo $data['stock']; ?></p>
                                <input id="uintTextBox-limit-1000-c-2" class="d-none w-100 text-center" name="stock" value="<?php echo $data['stock']; ?>" placeholder="Stock" required="" />
                            </div>
                            <div class="fourth col-lg-2 col-md-2 col-sm-2 col-xs-2 c-grey h-25">
                                <p class="text-center font-size-p-c-1"><?php echo $data['price']; ?></p>
                                <input id="currencyTextBox-c-2" class="d-none w-100 text-center" name="price" type="number" value="<?php echo $data['price']; ?>" placeholder="Price" required="" />
                            </div>
                            <div class="fifth col-lg-3 col-md-3 col-sm-3 col-xs-3 c-grey h-25">
                                <p class="text-center font-size-p-c-1"><?php echo $data['description']; ?></p>
                                <input class="d-none w-100 text-center" name="desc" type="text" maxlength="25" value="<?php echo $data['description']; ?>" placeholder="Description" required="" />
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 text-center h-25">
                                <div class="row">
                                    <button class="delete bg-less borderless focusless ml-auto mr-auto"><i class="fas fa-trash setting-icon"></i></button>
                                    <button class="toInput bg-less borderless focusless mr-auto ml-auto"><i class="fas fa-sliders-h setting-icon"></i></button>
                                </div>
                            </div>
                        </div>
    <?php
    }
}
?>
            </div>
        </div>

        <!-- Add START -->
        <form action="admin.php" method="POST">
            <div class="modal fade" id="Modal-add" tabindex="-1" role="dialog" aria-labelledby="ModalLabel-add" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title" id="ModalLabel-add">Add Product</h1>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <!-- Body -->

                        <div class="container mt-3">
                            <div class="row justify-content-center w-auto">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 w-auto">
                                    <h4 class="text-right">Name:</h4>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 w-auto">
                                    <input class="mt-c-1" type="text" name="add-name" placeholder="Name" maxlength="25" required="" />
                                </div>
                            </div>
                            <div class="row justify-content-center w-auto">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 w-auto">
                                    <h4 class="text-right">Stock:</h4>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 w-auto">
                                    <input id="uintTextBox-limit-1000-c-1" class="mt-c-1" name="add-stock" placeholder="Stock" required="" />
                                </div>
                            </div>
                            <div class="row justify-content-center w-auto">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 w-auto">
                                    <h4 class="text-right">Price:</h4>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 w-auto">
                                    <input id="currencyTextBox-c-1" class="mt-c-1" name="add-price" placeholder="Price" required="" />
                                </div>
                            </div>
                            <div class="row justify-content-center w-auto">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 w-auto">
                                    <h4 class="text-right">Description:</h4>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 w-auto">
                                    <input class="mt-c-1" type="text" name="add-desc" placeholder="Description" maxlength="25" required="" />
                                </div>
                            </div>
                            <div class="row justify-content-center w-auto">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 w-auto">
                                    <h4 class="text-right">Img-url:</h4>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 w-auto">
                                    <input class="mt-c-1" type="text" name="add-img" placeholder="Img-url" required="" />
                                </div>
                            </div>
                        </div>


                        <div class="modal-body">
                            <div class="modal-footer">
                                <input type="submit" name="add" value="Add" class="btn btn-secondary w-100">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <footer class="py-5 bg-dark">
            <div class="container">
                <p class="m-0 text-center text-white">Copyright &copy; <a href="home.php">Attack Apparel</a> 2020</p>
            </div>
        </footer>

        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="https://kit.fontawesome.com/9f0ce6ed1c.js" crossorigin="anonymous"></script>
        <script src="js/admin.js"></script>
        <script src="js/submit.js"></script>
        <script src="js/filterInput.js"></script>
        <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>

    </body>
</html>

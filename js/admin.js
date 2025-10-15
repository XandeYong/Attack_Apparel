$("button").click(function () {

    $id = $(this).parent("div").parent("div").siblings(".first").children("input").val();
    $name = $(this).parent("div").parent("div").siblings(".second");
    $stock = $(this).parent("div").parent("div").siblings(".third");
    $price = $(this).parent("div").parent("div").siblings(".fourth");
    $desc = $(this).parent("div").parent("div").siblings(".fifth");

    if ($(this).hasClass("toInput")) {
        if ($name.children("p").hasClass("d-block") === true) {

            //name
            $name.children("p").removeClass("d-block");
            $name.children("p").addClass("d-none");
            $name.children("input").addClass("d-block");
            $name.children("input").removeClass("d-none");

            //stock
            $stock.children("p").removeClass("d-block");
            $stock.children("p").addClass("d-none");
            $stock.children("input").addClass("d-block");
            $stock.children("input").removeClass("d-none");

            //price
            $price.children("p").removeClass("d-block");
            $price.children("p").addClass("d-none");
            $price.children("input").addClass("d-block");
            $price.children("input").removeClass("d-none");

            //desc
            $desc.children("p").removeClass("d-block");
            $desc.children("p").addClass("d-none");
            $desc.children("input").addClass("d-block");
            $desc.children("input").removeClass("d-none");

        } else {
            var $update = true;

            //check
            if ($name.children("input").val() === "") {
                $update = false;
            }
            if ($stock.children("input").val() === "") {
                $update = false;
            }
            if ($price.children("input").val() === "") {
                $update = false;
            }
            if ($desc.children("input").val() === "") {
                $update = false;
            }
            if ($update === false) {
                alert("Fail to Update!\n(ID:" + $id + ") data must be fill in!");
            } else {
                
                //name
                $newName = $name.children("input").val();
                $name.children("p").html($newName);

                $name.children("p").removeClass("d-none");
                $name.children("p").addClass("d-block");
                $name.children("input").removeClass("d-block");
                $name.children("input").addClass("d-none");

                //stock
                $newStock = $stock.children("input").val();
                $stock.children("p").html($newStock);

                $stock.children("p").removeClass("d-none");
                $stock.children("p").addClass("d-block");
                $stock.children("input").removeClass("d-block");
                $stock.children("input").addClass("d-none");

                //price
                $newPrice = $price.children("input").val();
                $price.children("p").html($newPrice);

                $price.children("p").removeClass("d-none");
                $price.children("p").addClass("d-block");
                $price.children("input").removeClass("d-block");
                $price.children("input").addClass("d-none");

                //desc
                $newDesc = $desc.children("input").val();
                $desc.children("p").html($newDesc);

                $desc.children("p").removeClass("d-none");
                $desc.children("p").addClass("d-block");
                $desc.children("input").removeClass("d-block");
                $desc.children("input").addClass("d-none");
                
                
                
                //save into database
                goodsUpdate($id, $newName, $newStock, $newPrice, $newDesc, 1);
            }
        }
    }

    if ($(this).hasClass("delete")) {
        $(this).parent().parent().parent().remove();
        goodsDelete($id, 2);
    }
});

function goodsUpdate(goodsID, goodsName, goodsStock, goodsPrice, goodsDesc, process) {
    var url = "goodsControl.php";
    var data = {"goodsID": goodsID, "goodsName": goodsName, "goodsStock": goodsStock, "goodsPrice": goodsPrice, "goodsDesc": goodsDesc, "process": process};

    $.post(url, data);
}

function goodsDelete(goodsID, process) {
    var url = "goodsControl.php";
    var data = {"goodsID": goodsID, "process": process};

    $.post(url, data);
}


function refresh() {
    location.reload(true);
}
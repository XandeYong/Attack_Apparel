//create function for minus button and add button to increase or decress item quantity.

tippy('#cartInfo', {
    placement: "left",
    delay: 700,
    duration: 200,
    content: "Click (- / +) and hold Enter to speed up the process",
});


$("button").click(function incDec() {
    if ($(this).hasClass("close")) {
        return 0;
    }

    //add & minus button
    if ($(this).hasClass("add-btn") || $(this).hasClass("minus-btn") || $(this).hasClass("delete-button-sm") || $(this).hasClass("delete-button")) {
        var $quantity = $(this).parent().siblings(".quantity-number");
        var $num = $quantity.val();
        var $price = $(this).parent().parent().parent().parent().siblings().children().children(".price");
        var $subtotal = $(this).parent().parent().parent().parent().siblings().children().children(".subtotal");
        var $displaySubtotal = $(this).parent().parent().parent().parent().siblings().children().children(".display-subtotal");
        var $total = $(this).parent().parent().parent().parent().parent().parent().parent().parent().siblings().children("#total");

        //delete
        var $deleteButtonSmall = $(this).parent().parent().parent().parent().parent().parent().parent().parent();
        var $deleteButtonLarge = $(this).parent().parent().parent().parent();

        if ($num > 99) {
            $num = 99;
            $quantity.val($num);
        } else if ($num < 1) {
            $num = 1;
            $quantity.val($num);
        }

        if ($(this).hasClass("add-btn") && $num < 99) {
            $num++;
            $quantity.val($num);

        } else if ($(this).hasClass("minus-btn") && $num > 1) {
            $num--;
            $quantity.val($num);
        }

        if ($(this).hasClass("delete-button-sm") || $(this).hasClass("delete-button")) {
            var $locItemInCart = document.getElementById("rowNum");
            var $itemInCart = $locItemInCart.value; 
            if ($(this).hasClass("delete-button-sm")) {
                $deleteButtonSmall.remove();
            }
            if ($(this).hasClass("delete-button")) {
                $deleteButtonLarge.remove();
            }
            $itemInCart -= parseInt(1);
            $("#rowNum").val($itemInCart);
            console.log($itemInCart);
            $("#checkout").replaceWith('<button id="checkout" onclick="checkOut(' + $itemInCart + ')" name="checkout" value="checkout" class="btn btn-secondary m-right mt-2">Check Out</button>');
        }

        //total & subtotal
        calSubtotal($quantity, $price, $subtotal, $displaySubtotal);
        calTotal();
    }
});

function checkValue() {
    var checkV = document.getElementsByClassName("quantity-number");
    var count = 0;
    for (var x = 0; x < checkV.length; x++) {
        if (checkV[x].value > 99 || checkV[x].value < 1) {
            window.alert("Maximum 99, Minimum 1");
            if (checkV[x].value > 99) {
                checkV[x].value = 99;
            } else {
                checkV[x].value = 1;
            }
        }
    }
    calTotal();
}


function calSubtotal($quantity, $price, $subtotal, $displaySubtotal) {
    var $sumSubtotal = $quantity.val() * $price.val();
    $subtotal.val($sumSubtotal);

    var subtotalToString = "<p class='display-subtotal marginless ml-3'><strong>SubTotal:</strong> RM " + $subtotal.val() + "</p>";
    $displaySubtotal.replaceWith(subtotalToString);
}

function calTotal() {
    var getSubtotal = document.getElementsByClassName("subtotal");
    var total = 0;
    for (var x = 0; x < getSubtotal.length; x++) {
        var subtotal = getSubtotal[x].value;
        total += parseInt(subtotal);
    }
    document.getElementsByClassName("display-total")[0].innerText = total;
}

function cartAdd(goodsID, process) {
    var url = "cart.php";
    var data = {"goodsID": goodsID, "process": process};
    var success = function (response) {
    };

    $.post(url, data, success);

    location.reload(true);
}

function cartFeature(goodsID, process) {
    var url = "cart.php";
    var data = {"goodsID": goodsID, "process": process};
    var success = function (response) {
    };
    $.post(url, data, success);
}


function checkOut(num) {
    if (num < 1) {
        alert("Fail to Check Out,\nReason: Cart is Empty!");
    } else {
        document.getElementById("cartSubmit").submit();
    }

}

function searchOrderID() {
    var $orderID = $("#inputOrderID").val();
    
    if($orderID == "") {
        alert("Enter an Order ID to start Searching.");
    } else {
        location.href = "order.php?orderID="+ $orderID;
    }
}
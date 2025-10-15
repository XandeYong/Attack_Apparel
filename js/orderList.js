$("button").click(function () {
    var $this = $(this);
    
    if($this.parent().hasClass("setStatus")) {
        var $locStatus = $this.parent("div").parent("div").parent("div").siblings(".fourth").children("a").children("p.status");
        var $orderID = $this.val();
        
        if($this.hasClass("setActive")) {
            $locStatus.html("Active");
            updateStatus($orderID, 'A');
            console.log("1");
            
        } else if($this.hasClass("setPending")) {
            $locStatus.html("Pending");
            updateStatus($orderID, 'P');
            console.log("2");
            
        } else if($this.hasClass("setSuccess")) {
            $locStatus.html("Success");
            updateStatus($orderID, 'S');
            console.log("3");
            
        } else if($this.hasClass("setCancel")) {
            $locStatus.html("Canceled");
            updateStatus($orderID, 'C');
            console.log("4");
            
        } else {
            alert("Invalid Status!");
        }
    }
});

function updateStatus(orderID, status) {
    var url = "updateOrder.php";
    var data = {"orderID": orderID, "status": status};
    
    $.post(url, data);
}






















function refresh() {
    location.reload(true);
}
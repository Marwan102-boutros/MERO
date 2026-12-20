<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print pdf</title>
</head>
<body>
    <h1 style="text-align:center;padding:50px;background-color:black;color:red">Order Information</h1>
    <h1>User Information</h1>
<hr>
    <h6>User Name: <span style="color:red">{{$order->name}}</span></h6>
    <h6>User Email: <span style="color:red">{{$order->email}}</span></h6>
    <h6>User Address: <span style="color:red">{{$order->address}}</span></h6>
    <h6>User Phone: <span style="color:red">{{$order->phone}}</span></h6>

    <h2>Order Details</h2>
    <h4>Product Title: <span style="color:red">{{$order->product_title}}</span></h4>
    <h4>Quantity: <span style="color:red">{{$order->quantity}}</span></h4>
    <h4>Product Price: <span style="color:red">{{$order->price}}</span></h4>
    <br>
    <br>

    <h3>General Manager</h3>


    
<h4>Total: {{ number_format($order->quantity * $order->price, 2) }}</h4>
</body>
</html>
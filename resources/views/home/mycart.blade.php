<!DOCTYPE html>
<html lang="en">

<head>

    <!-- css -->
    @include('home.css')
    <style>
/* General Cart Section Styles */
.cart-section {
    max-width: 1000px;
    margin: auto;
    padding: 20px;
    background-color: #fafafa;
    border-radius: 10px;
    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.08);
}

.cart-title {
    font-family: 'Segoe UI', sans-serif;
    font-size: 28px;
    color: #333;
    text-align: center;
    margin-bottom: 20px;
}

/* Table Styles */
.cart-table-container {
    overflow-x: auto;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.cart-table th, .cart-table td {
    padding: 12px;
    text-align: center;
    font-size: 16px;
    border-bottom: 1px solid #e0e0e0;
}

.cart-table th {
    background-color: #f1f1f1;
    color: #555;
    font-weight: 600;
}

.cart-table td {
    color: #666;
}

.product-image {
    width: 60px;
    height: auto;
    border-radius: 6px;
}

/* Quantity Input and Remove Button */
.quantity-input {
    width: 60px;
    padding: 4px;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 5px;
    text-align: center;
}

.remove-btn {
    padding: 6px 10px;
    background-color: #e74c3c;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.remove-btn:hover {
    background-color: #c0392b;
}

/* Total Cart Value */
.cart-total {
    margin-top: 20px;
    text-align: left;
}

.cart-total h3 {
    font-size: 22px;
    color: #333;
    font-weight: bold;
    font-family: 'Segoe UI', sans-serif;
}
.cart-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.cart-value {
    order: 1; /* Keeps Total Value of Cart on the left */
}

.checkout-btn-container {
    order: 2; /* Moves the checkout button to the right */
}




    </style>

</head>

<body data-bs-spy="scroll" data-bs-target="#header" tabindex="0">

	<!--header-wrap-->
    @include('home.header')

    <div class="cart-section">
        <h2 class="cart-title">Shopping Cart</h2>
        <div class="cart-table-container">

            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <?php $value = 0; ?>
                <tbody>
                    @foreach($cart as $item)
                        <tr>
                            <td>{{ $item->product->title }}</td>
                            <td>฿{{ number_format($item->product->price, 2) }}</td>
                            <td>
                                <img src="{{ asset('products/' . $item->product->image) }}" alt="{{ $item->product->title }}" class="product-image">
                            </td>
                            <td>
                                <input type="number" name="quantity" value="{{ $item->quantity ?? 1 }}" min="1" class="quantity-input" required>
                            </td>
                            <td>฿{{ number_format($item->product->price * ($item->quantity ?? 1), 2) }}</td>
                            <td>
                                <form action="{{ route('delete_cart', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="remove-btn">Remove</button>
                                </form>
                            </td>
                        </tr>
                        <?php $value += $item->product->price * ($item->quantity ?? 1); ?>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="cart-total">
            <div class="cart-value">
                <h3>Total Value of Cart: ฿{{ number_format($value, 2) }}</h3>
            </div>
            <div class="checkout-btn-container">
                <button class="checkout-btn">Proceed to Checkout</button>
            </div>
        </div>
        
    </div>
    
    

	<!--footer-bottom-content-->
    @include('home.footerbottomcontent')

	<script src="{{asset('js/jquery-1.11.0.min.js')}}"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
		crossorigin="anonymous"></script>
	<script src="{{asset('js/plugins.js')}}"></script>
	<script src="{{asset('js/script.js ')}}"></script>

</body>

</html>
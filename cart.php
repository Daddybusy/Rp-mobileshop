<?php include 'includes/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Your Shopping Cart</h1>
    <div id="cart-items" class="space-y-4 bg-white p-6 rounded-xl shadow-md dark:bg-gray-800">
        </div>

    <div class="mt-8 bg-white p-6 rounded-xl shadow-md dark:bg-gray-800 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <h2 class="text-xl font-bold mb-4">Order Summary</h2>
            <div class="flex justify-between mb-2"><span>Product Total:</span><span id="prod-total">Rs. 0</span></div>
            <div class="flex justify-between mb-2"><span>Delivery Charge:</span><span>Rs. 120</span></div>
            <hr class="my-2">
            <div class="flex justify-between text-lg font-bold"><span>Final Total:</span><span id="final-total">Rs. 120</span></div>
        </div>

        <form action="place_order.php" method="POST" class="space-y-4">
            <h2 class="text-xl font-bold mb-4">Checkout Details</h2>
            <input type="text" name="name" placeholder="Full Name" required class="w-full p-2 border rounded">
            <input type="text" name="phone" placeholder="Phone Number" required class="w-full p-2 border rounded">
            <input type="email" name="email" placeholder="Email Address" class="w-full p-2 border rounded">
            <textarea name="address" placeholder="Shipping Address" required class="w-full p-2 border rounded"></textarea>
            
            <select name="payment" class="w-full p-2 border rounded" required>
                <option value="COD">Cash On Delivery</option>
                <option value="eSewa">eSewa</option>
                <option value="Khalti">Khalti</option>
            </select>
            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition">Place Order (Confirm)</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

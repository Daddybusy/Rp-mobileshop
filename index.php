<?php 
include 'includes/db.php';
include 'includes/header.php';

// Fetch products from database
$query = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($query);
?>

<section class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white py-20 px-6 text-center">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-6xl font-extrabold mb-4 animate-bounce">RP Mobile Shop</h1>
        <p class="text-lg md:text-xl mb-8 lang-en">Welcome to RP Mobile Shop. We provide Brand New Mobiles, Second Hand Mobiles, Mobile Accessories and Professional Mobile Repairing Services at the Best Price.</p>
        <p class="text-lg md:text-xl mb-8 hidden lang-ne">RP Mobile Shop मा तपाईंलाई नयाँ मोबाइल, सेकेन्ड ह्याण्ड मोबाइल, मोबाइल एक्सेसोरी तथा मोबाइल मर्मत सेवा उत्कृष्ट मूल्यमा उपलब्ध छ।</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="tel:+9779800000000" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-bold shadow-lg transition"><i class="fas fa-phone"></i> Call Now</a>
            <a href="https://wa.me/9779800000000" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-lg font-bold shadow-lg transition"><i class="fab fa-whatsapp"></i> WhatsApp</a>
            <a href="#new-mobiles" class="bg-white text-blue-700 hover:bg-gray-100 px-6 py-3 rounded-lg font-bold shadow-lg transition">Shop Now</a>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 py-12">
    <h2 id="new-mobiles" class="text-3xl font-bold mb-8 border-b pb-4">Our Products</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-md flex flex-col justify-between">
                    <div>
                        <img src="assets/images/<?php echo $row['image'] ? $row['image'] : 'default.jpg'; ?>" class="w-full h-48 object-contain mb-4 rounded-lg">
                        <span class="text-xs uppercase font-bold tracking-wider text-blue-500"><?php echo $row['category']; ?></span>
                        <h3 class="text-lg font-bold mt-1"><?php echo $row['name']; ?></h3>
                        <p class="text-gray-500 text-sm mb-2">Brand: <?php echo $row['brand']; ?></p>
                        <p class="text-xl font-extrabold text-blue-600">Rs. <?php echo number_style = number_format($row['price']); ?></p>
                    </div>
                    <button onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)" class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-semibold transition">
                        Add to Cart
                    </button>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="col-span-full text-center text-gray-500">No products found. Admin panel se product add karein.</p>
        <?php endif; ?>
    </div>
</div>

<div class="fixed bottom-6 right-6 flex flex-col space-y-3 z-50">
    <a href="https://wa.me/9779800000000" class="bg-green-500 text-white p-4 rounded-full shadow-2xl hover:scale-110 transition"><i class="fab fa-whatsapp text-2xl"></i></a>
    <button onclick="window.scrollTo({top:0, behavior:'smooth'})" class="bg-gray-800 text-white p-4 rounded-full shadow-2xl hover:scale-110 transition"><i class="fas fa-chevron-up"></i></button>
</div>

<?php include 'includes/footer.php'; ?>

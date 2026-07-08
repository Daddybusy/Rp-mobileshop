<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RP Mobile Shop | Buy New & Second Hand Mobiles</title>
    <meta name="description" content="Welcome to RP Mobile Shop. We provide Brand New Mobiles, Second Hand Mobiles, and Accessories at Best Prices in Nepal.">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dark { background-color: #121212; color: #ffffff; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 transition-colors duration-300" id="body">

<div class="bg-blue-600 text-white text-center py-2 px-4 text-sm font-medium">
    <span class="block lang-en">If you cannot find your desired mobile, please contact us. We will arrange it!</span>
    <span class="hidden lang-ne">यदि तपाईंलाई चाहिएको मोबाइल यहाँ उपलब्ध छैन भने कृपया हामीलाई सम्पर्क गर्नुहोस्।</span>
</div>

<nav class="bg-white shadow-md sticky top-0 z-50 dark:bg-gray-900 dark:text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
        <a href="index.php" class="text-2xl font-bold text-blue-600">RP Mobile Shop</a>
        <div class="hidden md:flex space-x-6 font-medium">
            <a href="index.php" class="hover:text-blue-600">Home</a>
            <a href="#new-mobiles" class="hover:text-blue-600">New Mobiles</a>
            <a href="#second-hand" class="hover:text-blue-600">Second Hand</a>
            <a href="#accessories" class="hover:text-blue-600">Accessories</a>
        </div>
        <div class="flex items-center space-x-4">
            <button onclick="toggleDarkMode()" class="p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700">
                <i class="fas fa-moon" id="theme-icon"></i>
            </button>
            <button onclick="toggleLanguage()" class="text-sm font-bold border px-2 py-1 rounded">EN/ने</button>
            <a href="cart.php" class="relative p-2">
                <i class="fas fa-shopping-cart text-xl"></i>
                <span id="cart-count" class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
            </a>
        </div>
    </div>
</nav>

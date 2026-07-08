// Dark Mode Toggle
function toggleDarkMode() {
    const body = document.getElementById('body');
    const icon = document.getElementById('theme-icon');
    body.classList.toggle('dark');
    if(body.classList.contains('dark')) {
        icon.className = "fas fa-sun";
        localStorage.setItem('theme', 'dark');
    } else {
        icon.className = "fas fa-moon";
        localStorage.setItem('theme', 'light');
    }
}

// Language Toggle
function toggleLanguage() {
    const en = document.querySelectorAll('.lang-en');
    const ne = document.querySelectorAll('.lang-ne');
    en.forEach(el => el.classList.toggle('hidden'));
    ne.forEach(el => el.classList.toggle('hidden'));
}

// Cart System Logic
let cart = JSON.parse(localStorage.getItem('rp_cart')) || [];

function addToCart(id, name, price) {
    let item = cart.find(i => i.id === id);
    if(item) {
        item.qty += 1;
    } else {
        cart.push({id, name, price, qty: 1});
    }
    updateCart();
}

function updateCart() {
    localStorage.setItem('rp_cart', JSON.stringify(cart));
    document.getElementById('cart-count').innerText = cart.reduce((acc, i) => acc + i.qty, 0);
    renderCartPage();
}

function renderCartPage() {
    const container = document.getElementById('cart-items');
    if(!container) return;
    
    if(cart.length === 0) {
        container.innerHTML = "<p class='text-gray-500'>Your cart is empty.</p>";
        return;
    }
    
    let html = '';
    let total = 0;
    cart.forEach((item, index) => {
        total += item.price * item.qty;
        html += `
        <div class="flex justify-between items-center border-b pb-2">
            <div>
                <h4 class="font-bold">${item.name}</h4>
                <p class="text-sm text-gray-500">Rs. ${item.price} x ${item.qty}</p>
            </div>
            <button onclick="removeItem(${index})" class="text-red-500"><i class="fas fa-trash"></i></button>
        </div>`;
    });
    container.innerHTML = html;
    document.getElementById('prod-total').innerText = "Rs. " + total;
    document.getElementById('final-total').innerText = "Rs. " + (total + 120);
}

function removeItem(index) {
    cart.splice(index, 1);
    updateCart();
}

// Initial state application
document.addEventListener("DOMContentLoaded", () => {
    if(localStorage.getItem('theme') === 'dark') {
        document.getElementById('body').classList.add('dark');
    }
    updateCart();
});

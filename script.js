/* === Mobile Navbar Logic (Your existing code) === */
const bar = document.getElementById('bar');
const close = document.getElementById('close');
const nav = document.getElementById('navbar');

if (bar) {
    bar.addEventListener('click', () => {
        nav.classList.add('active');
    })
}

if (close) {
    close.addEventListener('click', () => {
        nav.classList.remove('active');
    })
}

/* === Shopping Cart Logic === */

// Function to find the product details from the DOM
function getProductDetails(button) {
    let pro = button.closest('.pro'); // Find the parent product container
    if (!pro) {
        // Fallback for sproduct.html
        const details = document.querySelector('#prodetails .single-pro-details');
        const image = document.getElementById('MainImg').src;
        const title = details.querySelector('h4').textContent;
        const price = details.querySelector('h2').textContent;
        const quantity = parseInt(details.querySelector('input[type="number"]').value);
        return { title, price, image, quantity };
    }

    // For index.html and shop.html
    const title = pro.querySelector('.des h5').textContent;
    const price = pro.querySelector('.des h4').textContent;
    const image = pro.querySelector('img').src;
    return { title, price, image, quantity: 1 }; // Default quantity 1 for product cards
}

// Function to add item to cart
function addToCart(e) {
    e.preventDefault(); // Prevent default link behavior
    const button = e.target;
    const { title, price, image, quantity } = getProductDetails(button);
    
    // Price cleaning (remove '₹' and ',')
    const cleanedPrice = parseFloat(price.replace('₹', '').replace(',', ''));
    
    const cartItem = {
        title,
        price: cleanedPrice,
        image,
        quantity
    };

    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Check if item already in cart
    const existingItemIndex = cart.findIndex(item => item.title === cartItem.title);

    if (existingItemIndex > -1) {
        // Update quantity
        cart[existingItemIndex].quantity += cartItem.quantity;
    } else {
        // Add new item
        cart.push(cartItem);
    }

    // Save back to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    
    alert(`${title} added to cart!`);
    
    // Optional: Update cart icon count
    updateCartIcon();
}

// Function to update cart icon (simple count)
function updateCartIcon() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const itemCount = cart.reduce((total, item) => total + item.quantity, 0);
    
    // Assuming you add an ID 'cart-count' to your bag icon or a new span
    // Example: <a href="cart.html"><i class="far fa-shopping-bag"></i><span id="cart-count">0</span></a>
    const cartIcon = document.getElementById('lg-bag') || document.querySelector('#mobile a[href="cart.html"]');
    if(cartIcon) {
         // Simple way: just alert or you can add a count bubble
         console.log(`Cart count: ${itemCount}`);
    }
}

// Function to load and display cart items on cart.html
function displayCart() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartTableBody = document.querySelector('#cart tbody');
    const subtotalEl = document.querySelector('#subtotal table tr:nth-child(1) td:nth-child(2)');
    const totalEl = document.querySelector('#subtotal table tr:nth-child(3) td:nth-child(2)');
    
    if (!cartTableBody) return; // Only run on cart.html

    cartTableBody.innerHTML = ''; // Clear existing static content
    let cartSubtotal = 0;

    if (cart.length === 0) {
        cartTableBody.innerHTML = '<tr><td colspan="6">Your cart is empty.</td></tr>';
    }

    cart.forEach((item, index) => {
        const itemSubtotal = item.price * item.quantity;
        cartSubtotal += itemSubtotal;

        cartTableBody.innerHTML += `
            <tr>
                <td><a href="#" class="cart-remove" data-index="${index}"><i class="far fa-times-circle"></i></a></td>
                <td><img src="${item.image}" alt=""></td>
                <td>${item.title}</td>
                <td>₹${item.price.toFixed(2)}</td>
                <td><input type="number" class="cart-quantity" value="${item.quantity}" min="1" data-index="${index}"></td>
                <td>₹${itemSubtotal.toFixed(2)}</td>
            </tr>
        `;
    });

    // Update totals
    const shipping = 0; // Assuming free shipping as per your HTML
    const total = cartSubtotal + shipping;
    
    subtotalEl.textContent = `₹${cartSubtotal.toFixed(2)}`;
    totalEl.textContent = `<strong>₹${total.toFixed(2)}</strong>`; // Your HTML has strong tag
    
    // Add event listeners for remove and quantity change
    addCartEventListeners();
}

// Function to add event listeners for cart interactions
function addCartEventListeners() {
    // For removing items
    document.querySelectorAll('.cart-remove').forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const index = parseInt(e.currentTarget.dataset.index);
            removeItemFromCart(index);
        });
    });

    // For changing quantity
    document.querySelectorAll('.cart-quantity').forEach(input => {
        input.addEventListener('change', (e) => {
            const index = parseInt(e.currentTarget.dataset.index);
            const newQuantity = parseInt(e.currentTarget.value);
            updateCartQuantity(index, newQuantity);
        });
    });
}

// Function to remove item from cart
function removeItemFromCart(index) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1); // Remove item at index
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart(); // Re-render the cart
    updateCartIcon();
}

// Function to update item quantity
function updateCartQuantity(index, quantity) {
    if (quantity < 1) {
        removeItemFromCart(index);
        return;
    }
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart[index].quantity = quantity;
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart(); // Re-render the cart
    updateCartIcon();
}


// If on cart.html, display the cart
if (window.location.pathname.endsWith('cart.html')) {
    document.addEventListener('DOMContentLoaded', displayCart);
}

// Initial cart icon update on load
document.addEventListener('DOMContentLoaded', updateCartIcon);
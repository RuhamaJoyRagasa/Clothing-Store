<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Clothing Shop</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
  font-family: 'Poppins', sans-serif;
  background: #f8f9fa;
  color: #2d3436;
  min-height: 100vh;
}

header {
  background: #fff;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 40px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.header-left {
  font-weight: 400;
  font-size: 0.8rem;
  color: #636e72;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.container {
  max-width: 1100px;
  margin: 40px auto;
  background: #fff;
  padding: 30px;
  border-radius: 8px;
}

h1 {
  font-family: 'Playfair Display', serif;
  font-size: 2.4rem;
  text-align: center;
  margin-bottom: 10px;
}

p.subtitle {
  text-align: center;
  font-size: 0.9rem;
  color: #636e72;
  margin-bottom: 20px;
}

h2 {
  margin-top: 30px;
  font-size: 1rem;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: #636e72;
  border-bottom: 1px solid #eee;
  padding-bottom: 8px;
  margin-bottom: 15px;
}

/* ---------- SLIDER ---------- */
.slider-wrapper {
  position: relative;
  overflow: hidden;
  width: 100%;
}

.slider {
  display: flex;
  gap: 15px;
  overflow-x: auto;
  scroll-behavior: smooth;
  scroll-snap-type: x mandatory;
  -webkit-overflow-scrolling: touch;
  padding-bottom: 10px;
}

.product-card {
  min-width: 200px;
  background: #fff;
  border: 1px solid #eee;
  padding: 10px;
  cursor: pointer;
  text-align: center;
  transition: 0.3s;
  scroll-snap-align: start;
}

.product-card:hover {
  transform: translateY(-5px);
  border-color: #2d3436;
  box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.product-card img {
  width: 100%;
  aspect-ratio: 1/1;
  object-fit: cover;
  margin-bottom: 8px;
  background: #f1f1f1;
}

.product-card p {
  font-weight: 600;
  font-size: 0.85rem;
  margin: 3px 0;
}

.price-tag {
  font-weight: 400;
  color: #636e72;
  font-size: 0.8rem;
}

/* Slider Buttons */
.slider-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: #2d3436;
  color: #fff;
  border: none;
  width: 40px;
  height: 40px;
  font-size: 22px;
  cursor: pointer;
  z-index: 5;
}

.slider-btn:hover { background: #000; }
.prev { left: 0; }
.next { right: 0; }

/* ---------- SIZE ---------- */
.size-grid {
  display: flex;
  gap: 10px;
  justify-content: center;
  margin-bottom: 20px;
}

.size-box {
  width: 45px;
  height: 45px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid #eee;
  cursor: pointer;
  font-weight: 600;
  font-size: 0.8rem;
}

.selected {
  background: #2d3436;
  color: #fff;
  border: 2px solid #2d3436;
}

/* ---------- FOOTER ---------- */
#quantity {
  padding: 8px;
  width: 70px;
  border: 1px solid #ddd;
  margin-top: 10px;
}

#total {
  font-size: 2rem;
  font-family: 'Playfair Display', serif;
  margin: 15px 0;
}

button {
  background: #2d3436;
  color: #fff;
  border: none;
  padding: 12px 40px;
  letter-spacing: 1px;
  cursor: pointer;
  margin-top: 10px;
}

button:hover { background: #000; }
</style>
</head>

<body>

<header>
  <div class="header-left">Web Programming | Clothing Store</div>
</header>

<div class="container">

<h1>Clothing Store</h1>
<p class="subtitle">Premium quality essentials for your daily rotation.</p>

<form action="order.php" method="POST">

<h2>Select Your Style</h2>

<div class="slider-wrapper">
  <button type="button" class="slider-btn prev">&#10094;</button>
  <button type="button" class="slider-btn next">&#10095;</button>

  <div class="slider">
    <!-- ALL 10 PRODUCTS -->
    <div class="product-card" data-price="850" data-name="Oversized Cotton Tee">
      <img src="tee.jpg" alt="Tee">
      <p>Oversized Cotton Tee</p>
      <p class="price-tag">₱850.00</p>
    </div>

    <div class="product-card" data-price="1200" data-name="Essential Hoodie">
      <img src="hoodie.jpg" alt="Hoodie">
      <p>Essential Hoodie</p>
      <p class="price-tag">₱1,200.00</p>
    </div>

    <div class="product-card" data-price="1500" data-name="Denim Trucker Jacket">
      <img src="jacket.jpg" alt="Jacket">
      <p>Denim Trucker Jacket</p>
      <p class="price-tag">₱1,500.00</p>
    </div>

    <div class="product-card" data-price="950" data-name="Classic Polo Shirt">
      <img src="polo.jpg" alt="Polo Shirt">
      <p>Classic Polo Shirt</p>
      <p class="price-tag">₱950.00</p>
    </div>

    <div class="product-card" data-price="1800" data-name="Bomber Jacket">
      <img src="bomber.jpg" alt="Bomber Jacket">
      <p>Bomber Jacket</p>
      <p class="price-tag">₱1,800.00</p>
    </div>

    <div class="product-card" data-price="1100" data-name="Knitted Sweater">
      <img src="sweater.jpg" alt="Sweater">
      <p>Knitted Sweater</p>
      <p class="price-tag">₱1,100.00</p>
    </div>

    <div class="product-card" data-price="700" data-name="Basic Tank Top">
      <img src="tank.jpg" alt="Tank Top">
      <p>Basic Tank Top</p>
      <p class="price-tag">₱700.00</p>
    </div>

    <div class="product-card" data-price="1300" data-name="Soft Cardigan">
      <img src="cardigan.jpg" alt="Cardigan">
      <p>Soft Cardigan</p>
      <p class="price-tag">₱1,300.00</p>
    </div>

    <div class="product-card" data-price="1600" data-name="Minimal Long Coat">
      <img src="longcoat.jpg" alt="Long Coat">
      <p>Minimal Long Coat</p>
      <p class="price-tag">₱1,600.00</p>
    </div>

    <div class="product-card" data-price="1000" data-name="Cropped Hoodie">
      <img src="cropped.jpg" alt="Cropped Hoodie">
      <p>Cropped Hoodie</p>
      <p class="price-tag">₱1,000.00</p>
    </div>
  </div>
</div>

<h2>Choose Size</h2>
<div class="size-grid">
  <div class="size-box" data-addon="0">S</div>
  <div class="size-box" data-addon="0">M</div>
  <div class="size-box" data-addon="50">L</div>
  <div class="size-box" data-addon="100">XL</div>
</div>

<label>Quantity:</label><br>
<input type="number" id="quantity" value="1" min="1">

<div id="total">Total: ₱0.00</div>
<input type="hidden" name="orderData" id="orderData">

<button type="submit">Complete Purchase</button>

</form>
</div>

<script>
const cards = document.querySelectorAll('.product-card');
const sizes = document.querySelectorAll('.size-box');
const totalEl = document.getElementById('total');
const qtyEl = document.getElementById('quantity');
const orderData = document.getElementById('orderData');

let selectedProducts = [];
let sizeAddon = 0;

// Product select
cards.forEach(card => {
  card.addEventListener('click', () => {
    card.classList.toggle('selected');
    const name = card.dataset.name;
    const price = parseFloat(card.dataset.price);

    const index = selectedProducts.findIndex(p => p.name === name);
    if(index >= 0) selectedProducts.splice(index,1);
    else selectedProducts.push({ name, price, sizeAddon, qty: qtyEl.value });
    updateTotal();
  });
});

// Size select
sizes.forEach(size => {
  size.addEventListener('click', () => {
    sizes.forEach(s => s.classList.remove('selected'));
    size.classList.add('selected');
    sizeAddon = parseFloat(size.dataset.addon);
    selectedProducts.forEach(p => p.sizeAddon = sizeAddon);
    updateTotal();
  });
});

// Quantity
qtyEl.addEventListener('input', updateTotal);

function updateTotal() {
  let total = 0;
  selectedProducts.forEach(p => total += (p.price + p.sizeAddon) * qtyEl.value);
  totalEl.textContent = `Total: ₱${total.toLocaleString(undefined,{minimumFractionDigits:2})}`;
  orderData.value = JSON.stringify(selectedProducts);
}

/* ---------- SLIDER BUTTONS ---------- */
const slider = document.querySelector('.slider');
const prev = document.querySelector('.prev');
const next = document.querySelector('.next');
const scrollAmount = 220; // card width + gap

next.addEventListener('click', () => slider.scrollBy({ left: scrollAmount, behavior: 'smooth' }));
prev.addEventListener('click', () => slider.scrollBy({ left: -scrollAmount, behavior: 'smooth' }));
</script>

</body>
</html>



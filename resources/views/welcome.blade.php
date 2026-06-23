<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KDMP - Kedai Sembako</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f8f8f8;
    color:#333;
}

/* Navbar */
nav{
    background:linear-gradient(90deg,#b8860b,#ffd700);
    color:white;
    padding:15px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:100;
    box-shadow:0 3px 10px rgba(0,0,0,0.2);
}

.logo{
    font-size:28px;
    font-weight:bold;
    color:white;
    letter-spacing:1px;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-weight:600;
}

.menu a:hover{
    color:#222;
}

/* Hero */
.hero{
    height:85vh;
    background:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
    url('https://images.unsplash.com/photo-1542838132-92c53300491e');
    background-size:cover;
    background-position:center;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;
}

.hero-content h1{
    font-size:55px;
    margin-bottom:15px;
}

.hero-content p{
    font-size:20px;
    margin-bottom:25px;
}

.btn{
    padding:12px 30px;
    background:#ffd700;
    color:#222;
    text-decoration:none;
    border-radius:30px;
    font-weight:bold;
    transition:.3s;
}

.btn:hover{
    background:#fff;
}

/* Produk */
.section-title{
    text-align:center;
    margin:60px 0 30px;
    color:#b8860b;
    font-size:35px;
}

.products{
    width:90%;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    padding-bottom:50px;
}

.card{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
    transition:.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card-body{
    padding:20px;
}

.card-body h3{
    margin-bottom:10px;
}

.price{
    color:#b8860b;
    font-size:22px;
    font-weight:bold;
    margin-bottom:15px;
}

.buy-btn{
    width:100%;
    padding:10px;
    border:none;
    background:#b8860b;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

.buy-btn:hover{
    background:#ffd700;
    color:black;
}

/* Tentang */
.about{
    background:white;
    padding:70px 10%;
    text-align:center;
}

.about p{
    margin-top:15px;
    line-height:1.8;
}

/* Footer */
footer{
    background:#111;
    color:white;
    text-align:center;
    padding:20px;
}

/* Cart */
.cart{
    position:fixed;
    bottom:20px;
    left:20px;
    background:#ffd700;
    color:#222;
    padding:15px 20px;
    border-radius:50px;
    font-weight:bold;
    box-shadow:0 3px 10px rgba(0,0,0,.3);
}

/* Developer Badge */
.developer{
    position:fixed;
    bottom:20px;
    right:20px;
    background:#b8860b;
    color:white;
    padding:10px 18px;
    border-radius:25px;
    font-weight:bold;
    box-shadow:0 3px 10px rgba(0,0,0,.3);
}
</style>
</head>
<body>

<nav>
    <div class="logo">KDMP • Zahran</div>

    <div class="menu">
        <a href="#">Beranda</a>
        <a href="#produk">Produk</a>
        <a href="#tentang">Tentang</a>
        <a href="#kontak">Kontak</a>
    </div>
</nav>

<section class="hero">
    <div class="hero-content">
        <h1>Kedai Sembako KDMP</h1>
        <p>Lengkap • Murah • Berkualitas</p>
        <a href="#produk" class="btn">Lihat Produk</a>
    </div>
</section>

<h2 class="section-title" id="produk">Produk Unggulan</h2>

<section class="products">

<div class="card">
    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c">
    <div class="card-body">
        <h3>Beras Premium 5 Kg</h3>
        <div class="price">Rp75.000</div>
        <button class="buy-btn" onclick="addCart()">Tambah Keranjang</button>
    </div>
</div>

<div class="card">
    <img src="https://images.unsplash.com/photo-1620714223084-8fcacc6dfd8d">
    <div class="card-body">
        <h3>Minyak Goreng 2 Liter</h3>
        <div class="price">Rp38.000</div>
        <button class="buy-btn" onclick="addCart()">Tambah Keranjang</button>
    </div>
</div>

<div class="card">
    <img src="https://images.unsplash.com/photo-1606787366850-de6330128bfc">
    <div class="card-body">
        <h3>Gula Pasir 1 Kg</h3>
        <div class="price">Rp18.000</div>
        <button class="buy-btn" onclick="addCart()">Tambah Keranjang</button>
    </div>
</div>

<div class="card">
    <img src="https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b">
    <div class="card-body">
        <h3>Telur Ayam 1 Kg</h3>
        <div class="price">Rp28.000</div>
        <button class="buy-btn" onclick="addCart()">Tambah Keranjang</button>
    </div>
</div>

</section>

<section class="about" id="tentang">
    <h2 class="section-title">Tentang KDMP</h2>
    <p>
        Kedai Sembako KDMP hadir untuk memenuhi kebutuhan masyarakat
        dengan produk sembako berkualitas, harga terjangkau, dan pelayanan terbaik.
        Kami menyediakan berbagai kebutuhan pokok mulai dari beras, minyak goreng,
        gula, telur, hingga kebutuhan rumah tangga lainnya.
    </p>
</section>

<footer id="kontak">
    <h3>Kedai Sembako KDMP</h3>
    <p>📍 Palembang, Sumatera Selatan</p>
    <p>📞 08xxxxxxxxxx</p>
    <p>© 2026 KDMP. All Rights Reserved.</p>

    <hr style="margin:15px 0;border-color:#444;">

    <p style="color:#ffd700;font-weight:bold;">
        Developed by Zahran KDMP
    </p>
</footer>

<div class="cart">
    🛒 Keranjang:
    <span id="cartCount">0</span>
</div>

<div class="developer">
    Zahran KDMP
</div>

<script>
let cart = 0;

function addCart(){
    cart++;
    document.getElementById("cartCount").innerText = cart;
}
</script>

</body>
</html>
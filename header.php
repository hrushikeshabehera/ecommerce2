<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
		<title>Ecommerce 2</title> 
		<style>
            #slider {
            	overflow: hidden;
            }
            @keyframes slider {
            	0% { left: 0; }
            	30% { left: 0; }
            	33% { left: -100%; }
            	63% { left: -100%; }
            	66% { left: -200%; }
            	95% { left: -200%; }
            	100% { left: 0; }
            }
            #slider figure {
            	width:300%;
            	position: relative;
            	animation: 9s slider infinite;
            }
            #slider figure img {
            	width: 33.333333333%;
            	height : 100%;
            	float: left;
            }
            div#removeClass {
                text-align: right;
            }
            div#removeClass i {
                font-size: 20px;
                margin-bottom: 16px;
            }
        </style>
		<script>
			WebFontConfig = {
			    google: { families: ['Poppins:400,500,600,700,800'] }
			};
			(function (d) {
			    var wf = d.createElement('script'), s = d.scripts[0];
			    wf.src = 'assets/js/webfont.js';
			    wf.async = true;
			    s.parentNode.insertBefore(wf, s);
			})(document);
		</script>
		<link rel="stylesheet" type="text/css" href="assets/vendor/fontawesome-free/css/all.min.css">
		<link rel="stylesheet" type="text/css" href="assets/vendor/magnific-popup/magnific-popup.min.css">
		<link rel="stylesheet" type="text/css" href="assets/css/demo1.min.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.min.css">
	</head>
	<body class="home" id="menu_open">
		<div class="page-wrapper">
			<h1 class="d-none">Ecommerce Website</h1>
			<header class="header">
				<div class="header-top">
					<div class="container">
						<div class="header-right">
							<span class="divider d-lg-show"></span>
							<a href="login.php" class=""><i
								class="w-icon-account"></i>Sign In</a>
						</div>
					</div>
				</div>
				<!-- End of Header Top -->
				<div class="header-middle">
					<div class="container">
						<div class="header-left mr-md-4">
							<a href="#" onclick="openMenu()" class="mobile-menu-toggle  w-icon-hamburger" aria-label="menu-toggle">
							</a>
							<a href="home.php" class="logo ml-lg-0">
							<img src="assets/images/coollogo_com-231805295.png" alt="logo-footer" width="144"
								height="45" />
							</a>
						</div>
						<div class="header-right ml-4">
							<div class="header-call d-xs-show d-lg-flex align-items-center">
								<a href="#!" class="w-icon-call"></a>
								<div class="call-info d-lg-show">
									<h4 class="chat font-weight-normal font-size-md text-normal ls-normal text-light mb-0">
										<a href="#!" class="text-capitalize">Live Chat</a> or :
									</h4>
									<a href="#!" class="phone-number font-weight-bolder ls-50">9896547866</a>
								</div>
							</div>
							<div class="dropdown cart-dropdown cart-offcanvas mr-0 mr-lg-2">
								<div class="cart-overlay"></div>
								<a href="cart.php" class="cart-toggle label-down link">
								<i class="w-icon-cart">
								<span class="cart-count">2</span>
								</i>
								<span class="cart-label">Cart</span>
								</a>
								<div class="dropdown-box">
									<div class="cart-header">
										<span>Shopping Cart</span>
										<a href="#" class="btn-close">Close<i class="w-icon-long-arrow-right"></i></a>
									</div>
									<div class="products">
										<div class="product product-cart">
											<div class="product-detail">
												<a href="#" class="product-name">Beige knitted
												elas<br>tic
												runner shoes</a>
												<div class="price-box">
													<span class="product-quantity">1</span>
													<span class="product-price">$25.68</span>
												</div>
											</div>
											<figure class="product-media">
												<a href="#">
												<img src="assets/images/cart/product-1.jpg" alt="product" height="84"
													width="94" />
												</a>
											</figure>
											<button class="btn btn-link btn-close" aria-label="button">
											<i class="fas fa-times"></i>
											</button>
										</div>
										<div class="product product-cart">
											<div class="product-detail">
												<a href="#" class="product-name">Blue utility
												pina<br>fore
												denim dress</a>
												<div class="price-box">
													<span class="product-quantity">1</span>
													<span class="product-price">$32.99</span>
												</div>
											</div>
											<figure class="product-media">
												<a href="#">
												<img src="assets/images/cart/product-2.jpg" alt="product" width="84"
													height="94" />
												</a>
											</figure>
											<button class="btn btn-link btn-close" aria-label="button">
											<i class="fas fa-times"></i>
											</button>
										</div>
									</div>
									<div class="cart-total">
										<label>Subtotal:</label>
										<span class="price">$58.67</span>
									</div>
									<div class="cart-action">
										<a href="cart.php" class="btn btn-dark btn-outline btn-rounded">View Cart</a>
										<a href="checkout.php" class="btn btn-primary  btn-rounded">Checkout</a>
									</div>
								</div>
								<!-- End of Dropdown Box -->
							</div>
						</div>
					</div>
				</div>
				<!-- End of Header Middle -->
				<div class="header-bottom sticky-content fix-top sticky-header has-dropdown">
					<div class="container">
						<div class="inner-wrap">
							<div class="header-left">
								<nav class="main-nav">
									<ul class="menu active-underline">
										<li class="active">
											<a href="home.php">Home</a>
										</li>
										<li>
											<a href="about.php">About Us</a>
										</li>
										<li>
											<a href="product.php">Our Products</a>
										</li>
										<li>
											<a href="contact.php">Contact Us</a>
										</li>
										<li>
											<a href="account.php">My Account</a>
										</li>
									</ul>
								</nav>
							</div>
						</div>
					</div>
				</div>
			</header>
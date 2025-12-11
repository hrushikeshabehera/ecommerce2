<?php include 'header.php'; ?>
    <main class="main">
        <div class="page-header">
            <div class="container">
                <h1 class="page-title">Products</h1>
            </div>
        </div>
        <nav class="breadcrumb-nav mb-10 pb-1">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="home.php">Home</a></li>
                    <li>Products</li>
                </ul>
            </div>
        </nav>
        <div class="page-content mb-10 pb-2">
            <div class="container">
                <section>
                    <h2 class="title title-center mb-5">Default</h2>
                    <div class="row product-wrapper mb-7 show-code-action">
                        <div class="col-md-3 col-6">
                            <div class="product text-center">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-new">New</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-cart w-icon-cart"
                                            title="Add to cart"></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <h3 class="product-name">
                                        <a href="singleProduct.php">Electronics Black Wrist Watch</a>
                                    </h3>
                                    <div class="product-price">$40.00</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="product text-center">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/2.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-cart w-icon-cart"
                                            title="Add to cart"></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <h3 class="product-name">
                                        <a href="#">Summer Sport Shoes</a>
                                    </h3>
                                    <div class="product-price">$86.00</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="product text-center">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/3.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-new">New</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-cart w-icon-cart"
                                            title="Add to cart"></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <h3 class="product-name">
                                        <a href="#">Charming Design Watch</a>
                                    </h3>
                                    <div class="product-price">$30.00</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="product text-center">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/4-1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-cart w-icon-cart"
                                            title="Add to cart"></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <h3 class="product-name">
                                        <a href="#">Populated Gaming Mouse</a>
                                    </h3>
                                    <div class="product-price">$236.00</div>
                                    <div class="product-variations">
                                        <a class="image active" href="#"
                                            data-src="assets/images/products/elements/4-1.jpg"
                                            style="background-image: url(assets/images/products/elements/va-4-1.jpg);"></a>
                                        <a class="image" href="#" data-src="assets/images/products/elements/4-2.jpg"
                                            style="background-image: url(assets/images/products/elements/va-4-2.jpg);"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </section>

                <section class="mb-6 product-carousel">
                    <h2 class="title title-center mb-5">Carousel</h2>
                    <div class="swiper-container swiper-theme show-code-action" data-swiper-options="{
                            'slidesPerView': 2,
                            'spaceBetween': 20,                                
                            'breakpoints': {
                                '768': {
                                    'slidesPerView': 3
                                },
                                '992': {
                                    'slidesPerView': 4
                                }
                            }
                        }">
                        <div class="swiper-wrapper row cols-lg-4 cols-md-3 cols-sm-2 cols-2">
                            <div class="swiper-slide product product-simple">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-discount">-25%</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                    </div>
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-quickview" title="Quick View">Quick
                                            View</a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <a href="#" class="btn-wishlist w-icon-heart" title="Add to wishlist"></a>
                                    <div class="product-cat">
                                        <a href="#">Electronics</a>
                                    </div>
                                    <h4 class="product-name"><a href="#">Electronics Black Wrist
                                            Watch</a></h4>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">
                                            <ins class="new-price">$25.68</ins><del class="old-price">$30.45</del>
                                        </div>
                                        <div class="product-action">
                                            <a href="#" title="Add to Cart"
                                                class="btn-cart btn-product btn btn-link btn-underline">Add
                                                to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide product product-simple">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/2.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-discount">-25%</label>
                                        <label class="product-label label-new">New</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                    </div>
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-quickview" title="Quick View">Quick
                                            View</a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <a href="#" class="btn-wishlist w-icon-heart" title="Add to wishlist"></a>
                                    <div class="product-cat">
                                        <a href="#">Sports</a>
                                    </div>
                                    <h4 class="product-name"><a href="#">Summer Sports Shoes</a>
                                    </h4>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">
                                            <ins class="new-price">$86.00</ins><del class="old-price">$120.00</del>
                                        </div>
                                        <div class="product-action">
                                            <a href="#" title="Add to Cart"
                                                class="btn-cart btn-product btn btn-link btn-underline">Add
                                                to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide product product-simple">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/3.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                    </div>
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-quickview" title="Quick View">Quick
                                            View</a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <a href="#" class="btn-wishlist w-icon-heart" title="Add to wishlist"></a>
                                    <div class="product-cat">
                                        <a href="#">Electronics</a>
                                    </div>
                                    <h4 class="product-name"><a href="#">Charming Design
                                            Watch</a>
                                    </h4>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">
                                            $30.00
                                        </div>
                                        <div class="product-action">
                                            <a href="#" title="Add to Cart"
                                                class="btn-cart btn-product btn btn-link btn-underline">Add
                                                to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide product product-simple">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/4-1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                    </div>
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-quickview" title="Quick View">Quick
                                            View</a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <a href="#" class="btn-wishlist w-icon-heart" title="Add to wishlist"></a>
                                    <div class="product-cat">
                                        <a href="#">Electronics</a>
                                    </div>
                                    <h4 class="product-name"><a href="#">Populated Gaming
                                            Mouse</a>
                                    </h4>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">
                                            $236.00
                                        </div>
                                        <div class="product-action">
                                            <a href="#" title="Add to Cart"
                                                class="btn-cart btn-product btn btn-link btn-underline">Add
                                                to Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section>
                    <h2 class="title title-center mb-5 ls-15">Simple Style</h2>
                    <div class="row show-code-action">
                        <div class="col-md-3 col-6 mb-4">
                            <div class="product text-center">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-discount">-25%</label>
                                    </div>
                                    <div class="product-action-horizontal">
                                        <a href="#" class="btn-product-icon btn-cart w-icon-cart"
                                            title="Add to cart"></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <h3 class="product-name">
                                        <a href="singleProduct.php">Electronics Black Wrist Watch</a>
                                    </h3>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">
                                            <ins class="new-price">$25.68</ins><del class="old-price">$30.45</del>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="product text-center">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/2.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-action-horizontal">
                                        <a href="#" class="btn-product-icon btn-cart w-icon-cart"
                                            title="Add to cart"></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <h3 class="product-name">
                                        <a href="#">Summer Sport Shoes</a>
                                    </h3>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">$86.00</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="product text-center">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/3.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-new">New</label>
                                    </div>
                                    <div class="product-action-horizontal">
                                        <a href="#" class="btn-product-icon btn-cart w-icon-cart"
                                            title="Add to cart"></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <h3 class="product-name">
                                        <a href="#">Charming Design Watch</a>
                                    </h3>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">$30.00</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="product text-center">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/4-1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-discount">-35%</label>
                                    </div>
                                    <div class="product-action-horizontal">
                                        <a href="#" class="btn-product-icon btn-cart w-icon-cart"
                                            title="Add to cart"></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <h3 class="product-name">
                                        <a href="#">Populated Gaming Mouse</a>
                                    </h3>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">
                                            <ins class="new-price">$236.00</ins><del class="old-price">$250.89</del>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mb-2 mb-lg-7">
                    <h2 class="title title-center mb-5">Image Gap Style</h2>
                    <div class="row product-wrapper show-code-action">
                        <div class="col-md-3 col-6">
                            <div class="product product-image-gap product-simple">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-discount">-25%</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare">

                                        </a>
                                    </div>
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-quickview" title="Quick View">Quick
                                            View</a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <a href="#" class="btn-wishlist w-icon-heart" title="Add to wishlist"></a>
                                    <div class="product-cat">
                                        <a href="#">Electronics</a>
                                    </div>
                                    <h4 class="product-name">
                                        <a href="singleProduct.php">Electronics Black Wrist Watch</a>
                                    </h4>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">
                                            <ins class="new-price">$25.68</ins><del class="old-price">$30.45</del>
                                        </div>
                                        <div class="product-action">
                                            <a href="#" class="btn-cart btn-product btn btn-link btn-underline">Add
                                                To Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="product product-image-gap product-simple">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/2.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare">

                                        </a>
                                    </div>
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-quickview" title="Quick View">Quick
                                            View</a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <a href="#" class="btn-wishlist w-icon-heart" title="Add to wishlist"></a>
                                    <div class="product-cat">
                                        <a href="#">Sports</a>
                                    </div>
                                    <h4 class="product-name">
                                        <a href="#">Summer Sports Shoes</a>
                                    </h4>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">$86.00</div>
                                        <div class="product-action">
                                            <a href="#" class="btn-cart btn-product btn btn-link btn-underline">Add
                                                To Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="product product-image-gap product-simple">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/3.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-new">New</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare">

                                        </a>
                                    </div>
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-quickview" title="Quick View">Quick
                                            View</a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <a href="#" class="btn-wishlist w-icon-heart" title="Add to wishlist"></a>
                                    <div class="product-cat">
                                        <a href="#">Electronics</a>
                                    </div>
                                    <h4 class="product-name">
                                        <a href="#">Charming Design Watch</a>
                                    </h4>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">$30.00</div>
                                        <div class="product-action">
                                            <a href="#" class="btn-cart btn-product btn btn-link btn-underline">Add
                                                To Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="product product-image-gap product-simple">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/4-1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-new">New</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare">

                                        </a>
                                    </div>
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-quickview" title="Quick View">Quick
                                            View</a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <a href="#" class="btn-wishlist w-icon-heart" title="Add to wishlist"></a>
                                    <div class="product-cat">
                                        <a href="#">Electronics</a>
                                    </div>
                                    <h4 class="product-name">
                                        <a href="#">Populated Gaming Mouse</a>
                                    </h4>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-pa-wrapper">
                                        <div class="product-price">$236.00</div>
                                        <div class="product-action">
                                            <a href="#" class="btn-cart btn-product btn btn-link btn-underline">Add
                                                To Cart</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mb-2 mb-lg-6">
                    <h2 class="title title-center mb-5">Slide Up</h2>
                    <div class="row product-wrapper show-code-action">
                        <div class="col-md-3 col-6">
                            <div class="product product-slideup-content">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-discount">-25%</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <div class="product-cat">
                                        <a href="#">Electronics</a>
                                    </div>
                                    <h3 class="product-name">
                                        <a href="singleProduct.php">Electronics Black Wrist Watch</a>
                                    </h3>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-price">
                                        <ins class="new-price">$25.68</ins><del class="old-price">$30.45</del>
                                    </div>
                                </div>
                                <div class="product-hidden-details">
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-cart" title="Add to Cart">
                                            <i class="w-icon-cart"></i><span>Add To Cart</span></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Add to wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="product product-slideup-content">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/2.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <div class="product-cat">
                                        <a href="#">Sports</a>
                                    </div>
                                    <h3 class="product-name">
                                        <a href="#">Summer Sport Shoes</a>
                                    </h3>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-price">$86.00</div>
                                </div>
                                <div class="product-hidden-details">
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-cart" title="Add to Cart">
                                            <i class="w-icon-cart"></i><span>Add To Cart</span></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Add to wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="product product-slideup-content">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/3.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-new">New</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <div class="product-cat">
                                        <a href="#">Electronics</a>
                                    </div>
                                    <h3 class="product-name">
                                        <a href="#">Charming Design Watch</a>
                                    </h3>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-price">$30.00</div>
                                </div>
                                <div class="product-hidden-details">
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-cart" title="Add to Cart">
                                            <i class="w-icon-cart"></i><span>Add To Cart</span></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Add to wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="product product-slideup-content">
                                <figure class="product-media">
                                    <a href="#">
                                        <img src="assets/images/products/elements/4-1.jpg" alt="Product" width="295"
                                            height="335" />
                                    </a>
                                    <div class="product-label-group">
                                        <label class="product-label label-discount">-25%</label>
                                    </div>
                                    <div class="product-action-vertical">
                                        <a href="#" class="btn-product-icon btn-quickview w-icon-search"
                                            title="Quick View"></a>
                                    </div>
                                </figure>
                                <div class="product-details">
                                    <div class="product-cat">
                                        <a href="#">Electronics</a>
                                    </div>
                                    <h3 class="product-name">
                                        <a href="#">Populated Gaming Mouse</a>
                                    </h3>
                                    <div class="ratings-container">
                                        <div class="ratings-full">
                                            <span class="ratings" style="width: 100%;"></span>
                                            <span class="tooltiptext tooltip-top"></span>
                                        </div>
                                        <a href="#" class="rating-reviews">(3 reviews)</a>
                                    </div>
                                    <div class="product-price">
                                        <ins class="new-price">$236.00</ins><del class="old-price">$300.00</del>
                                    </div>
                                </div>
                                <div class="product-hidden-details">
                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-cart" title="Add to Cart">
                                            <i class="w-icon-cart"></i><span>Add To Cart</span></a>
                                        <a href="#" class="btn-product-icon btn-wishlist w-icon-heart"
                                            title="Add to wishlist"></a>
                                        <a href="#" class="btn-product-icon btn-compare w-icon-compare"
                                            title="Compare"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
<?php include 'footer.php'; ?>
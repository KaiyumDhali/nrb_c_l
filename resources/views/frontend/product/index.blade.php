@extends('frontend.layout.app')
@section('title' ,'index')

@section('content')
<main>

        <!-- Wrapper start -->
        <div id="wrapper" class="wrap">
            <div style="margin-top:150px;">

            </div>
            <div class="breadcrumbs panel z-1 py-2 bg-primary-50 text-dark">
                <div class="container max-w-xl">
                    <ul class="breadcrumb nav-x justify-center gap-1 fs-7 sm:fs-6 fw-medium m-0">
                        <li><a href="index.html">Home</a></li>
                        <li><i class="unicon-chevron-right"></i></li>
                        <li><span class="opacity-60">Shop</span></li>
                    </ul>
                </div>
            </div>

            <div class="section py-4 lg:py-6 xl:py-8">
                <div class="container max-w-xl">
                    <div class="panel vstack gap-4 lg:gap-6 xl:gap-8">
                        <header class="shop-header panel vstack justify-center gap-2 lg:gap-4 text-center" data-anime="onview: -100; targets: >*; translateY: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                            <div class="panel">
                                <h1 class="h3 lg:h1 m-0">Explore Oure Valuable Products</h1>
                            </div>
                            <div class="vstack sm:hstack justify-between items-center gap-2 sm:gap-4">
                                <div class="panel text-center sm:text-start">
                                    <span class="fs-6 m-0 opacity-60">Showed 16 products out of 100 total.</span>
                                </div>
                                <div>
                                    <div class="hstack gap-1 fs-6">
                                        <span>Filter by:</span>
                                        <select name="select" id="filter_by" class="form-select form-control-xs fs-6 w-150px">
                                            <option value="">Latest</option>
                                            <option value="" selected>Relevance</option>
                                            <option value="">Most popular</option>
                                            <option value="">Trending</option>
                                            <option value="">Rating</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </header>
                        <div class="shop-lisiting row child-cols-6 lg:child-cols-3 col-match gy-4 lg:gy-8 gx-2 lg:gx-4">
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-01.jpg" alt="Elegant Watch">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Elegant Watch"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                            <span class="position-absolute top-0 start-0 m-1 md:m-2 ft-secondary h-24px px-1 bg-yellow-400 text-dark">51%</span>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Elegant Watch</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 5 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7"><span class="price-old text-line-through opacity-40"> $99.00 </span> <span class="price">$49.00</span></div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-02.jpg" alt="Hemp Seed">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Hemp Seed"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Hemp Seed</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 4 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7">
                                                <span class="price">$49.00</span>
                                            </div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-03.jpg" alt="White Classic Watch">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="White Classic Watch"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                            <span class="position-absolute top-0 start-0 m-1 md:m-2 ft-secondary h-24px px-1 bg-yellow-400 text-dark">67%</span>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">White Classic Watch</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 5 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7"><span class="price-old text-line-through opacity-40"> $89.00 </span> <span class="price">$29.00</span></div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-04.jpg" alt="Stylish Starbucks">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Stylish Starbucks"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Stylish Starbucks</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 5 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7">
                                                <span class="price">$20.00</span>
                                            </div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-05.jpg" alt="Black AirTag">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Black AirTag"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Black AirTag</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 3 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7">
                                                <span class="price">$74.00</span>
                                            </div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-06.jpg" alt="Modern Headsets">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Modern Headsets"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Modern Headsets</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 5 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7">
                                                <span class="price">$24.00</span>
                                            </div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-07.jpg" alt="Laptop Cover">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Laptop Cover"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                            <span class="position-absolute top-0 start-0 m-1 md:m-2 ft-secondary h-24px px-1 bg-yellow-400 text-dark">70%</span>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Laptop Cover</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 5 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7"><span class="price-old text-line-through opacity-40"> $80.00 </span> <span class="price">$24.00</span></div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-08.jpg" alt="Disney Toys">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Disney Toys"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                            <span class="position-absolute top-0 start-0 m-1 md:m-2 ft-secondary h-24px px-1 bg-yellow-400 text-dark">75%</span>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Disney Toys</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 4 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7"><span class="price-old text-line-through opacity-40"> $20.00 </span> <span class="price">$5.00</span></div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-09.jpg" alt="Screen Axe">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Screen Axe"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                            <span class="position-absolute top-0 start-0 m-1 md:m-2 ft-secondary h-24px px-1 bg-yellow-400 text-dark">50%</span>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Screen Axe</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 4 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7"><span class="price-old text-line-through opacity-40"> $38.00 </span> <span class="price">$19.00</span></div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-10.jpg" alt="Airpods Pro">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Airpods Pro"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                            <span class="position-absolute top-0 start-0 m-1 md:m-2 ft-secondary h-24px px-1 bg-yellow-400 text-dark">30%</span>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Airpods Pro</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 5 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7"><span class="price-old text-line-through opacity-40"> $70.00 </span> <span class="price">$49.00</span></div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-11.jpg" alt="USB Cable">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="USB Cable"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                            <span class="position-absolute top-0 start-0 m-1 md:m-2 ft-secondary h-24px px-1 bg-yellow-400 text-dark">80%</span>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">USB Cable</a></h5>
                                            <div class="hstack justify-center gap-narrow fs-7"><span class="price-old text-line-through opacity-40"> $5.00 </span> <span class="price">$1.00</span></div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-12.jpg" alt="Stylish Decoration">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Stylish Decoration"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Stylish Decoration</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 4 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7">
                                                <span class="price">$120.00</span>
                                            </div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-13.jpg" alt="Elegant Tree">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Elegant Tree"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                            <span class="position-absolute top-0 start-0 m-1 md:m-2 ft-secondary h-24px px-1 bg-yellow-400 text-dark">50%</span>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Elegant Tree</a></h5>
                                            <div class="hstack justify-center gap-narrow fs-7"><span class="price-old text-line-through opacity-40"> $50.00 </span> <span class="price">$25.00</span></div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-14.jpg" alt="Classic Printer">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Classic Printer"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Classic Printer</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 5 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7">
                                                <span class="price">$49.00</span>
                                            </div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-15.jpg" alt="Sportive Shoes">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Sportive Shoes"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                            <span class="position-absolute top-0 start-0 m-1 md:m-2 ft-secondary h-24px px-1 bg-yellow-400 text-dark">20%</span>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Sportive Shoes</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 5 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7"><span class="price-old text-line-through opacity-40"> $100.00 </span> <span class="price">$80.00</span></div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <div data-anime="onview: -100; targets: >*; translateX: [48, 0]; opacity: [0, 1]; easing: easeOutCubic; duration: 500; delay: anime.stagger(100, {start: 500});">
                                <article class="product type-product panel">
                                    <div class="vstack gap-2">
                                        <div class="panel">
                                            <div class="ratio ratio-3x4 rounded overflow-hidden uc-transition-toggle overflow-hidden">
                                                <img class="media-cover image rounded-default uc-transition-scale-up uc-transition-opaque" src="../assets/images/common/products/img-16.jpg" alt="Old School Camera">
                                                <a href="shop-product-detail.html" class="position-cover" data-caption="Old School Camera"></a>
                                            </div>
                                            <a href="#add_to_favorite" class="btn btn-md btn-alt-gray-200 hover:bg-primary w-32px h-32px p-0 rounded-circle shadow-xs position-absolute top-0 end-0 m-1 md:m-2">
                                                <i class="icon icon-narrow unicon-favorite-filled"></i>
                                            </a>
                                        </div>
                                        <div class="content vstack items-center gap-1 fs-6 text-center xl:mt-1">
                                            <h5 class="h6 md:h5 m-0"><a class="text-none" href="shop-product-detail.html">Old School Camera</a></h5>
                                            <ul class="nav-x gap-0 text-gray-100 dark:text-gray-700" title="Average 4 out of 5">
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled text-secondary"></i></li>
                                                <li><i class="icon fs-6 unicon-star-filled"></i></li>
                                            </ul>
                                            <div class="hstack justify-center gap-narrow fs-7">
                                                <span class="price">$99.00</span>
                                            </div>
                                            <a class="btn btn-text text-none text-primary border-bottom fs-7 lg:fs-6 mt-1 pb-narrow" href="#uc-cart-panel" data-uc-toggle="">Add to cart</a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                        <div class="nav-pagination pt-3 border-top border-gray-100">
                            <ul class="nav-x uc-pagination hstack gap-1 justify-center ft-tertiary" data-uc-margin="">
                                <li>
                                    <a href="#"><span class="icon icon-1 unicon-chevron-left"></span></a>
                                </li>
                                <li><a href="#">1</a></li>
                                <li><a href="#">2</a></li>
                                <li><a href="#" class="uc-active">3</a></li>
                                <li class="uc-disabled"><span>…</span></li>
                                <li><a href="#">8</a></li>
                                <li><a href="#">9</a></li>
                                <li>
                                    <a href="#"><span class="icon icon-1 unicon-chevron-right"></span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wrapper end -->

</main>

@endsection
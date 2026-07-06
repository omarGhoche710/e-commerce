@extends('Frontend.master')

@section('title', 'Home')

@section('css')
    <style>
        .banner_background {
            filter: blur(1px) opacity(60%);
        }

        .banner_2_image img {
            width: 50% !important;
            /* height: 100% !important; */
            object-fit: contain !important;
        }

        .deals_item_name a {
            cursor: pointer;
            color: black;
            transition: 0.5s;
        }

        .deals_item_name a:hover {
            color: #0e8ce4;
        }
    </style>
@endsection

@section('content')
    <!-- Banner -->

    <div class="banner">
        <div class="banner_background" style="background-image:url({{ asset('products/' . $first->image) }})"></div>
        <div class="container fill_height">
            <div class="row fill_height">
                <div class="col-lg-5 offset-lg-4 fill_height">
                    <div class="banner_content">
                        <h1 class="banner_text">{{ $first->category->name }}</h1>
                        <div class="banner_price"><span>{{ $first->new_price() }}</span>{{ $first->old_price() }}</div>
                        <div class="banner_product_name">{{ $first->name }}</div>
                        <div class="button banner_button"><a href="{{ route('product.view', $first->id) }}">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Deals of the week -->

    <div class="deals_featured">
        <div class="container">
            <div class="row">
                <div class="col d-flex flex-lg-row flex-column align-items-center justify-content-start">

                    <!-- Deals -->

                    <div class="deals">
                        <div class="deals_title">Deals of the Week</div>
                        <div class="deals_slider_container">

                            <!-- Deals Slider -->
                            <div class="owl-carousel owl-theme deals_slider">

                                @foreach ($week_deals as $wd)
                                    <!-- Deals Item -->
                                    <div class="owl-item deals_item">
                                        <div class="deals_image">
                                            @if ($wd->image)
                                                <img src="{{ asset(path: 'products/' . $wd->image) }}" alt="">
                                            @else
                                                <div class="text-center p-4 bg-light">
                                                    <i class="fa-solid fa-box fa-3x text-secondary"></i>
                                                    <p class="mt-2 text-muted">No Image</p>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="deals_content">
                                            <div class="deals_info_line d-flex flex-row justify-content-start">
                                                <div class="deals_item_category"><a
                                                        href="{{ route('products.by.category', $wd->category_id) }}">{{ $wd->category->name }}</a>
                                                </div>
                                                <div class="deals_item_price_a ml-auto" style="text-decoration: line-through;">
                                                    {{ $wd->old_price() }}
                                                </div>
                                            </div>
                                            <div class="deals_info_line d-flex flex-row justify-content-start">
                                                <div class="deals_item_name"><a
                                                        href="{{ route('product.view', $wd->id) }}">{{ $wd->name }}</a></div>
                                                <div class="deals_item_price ml-auto">{{ $wd->new_price() }}</div>
                                            </div>
                                            <div class="available">
                                                <div class="available_line d-flex flex-row justify-content-start">
                                                    <div class="available_title">Available: <span>6</span></div>
                                                    <div class="sold_title ml-auto">Already sold: <span>28</span></div>
                                                </div>
                                                <div class="available_bar"><span style="width:17%"></span></div>
                                            </div>
                                            <div class="deals_timer d-flex flex-row align-items-center justify-content-start">
                                                <div class="deals_timer_title_container">
                                                    <div class="deals_timer_title">Hurry Up</div>
                                                    <div class="deals_timer_subtitle">Offer ends in:</div>
                                                </div>
                                                <div class="deals_timer_content ml-auto">
                                                    <div class="deals_timer_box clearfix" data-target-time="">
                                                        <div class="deals_timer_unit">
                                                            <div id="deals_timer1_hr" class="deals_timer_hr"></div>
                                                            <span>hours</span>
                                                        </div>
                                                        <div class="deals_timer_unit">
                                                            <div id="deals_timer1_min" class="deals_timer_min"></div>
                                                            <span>mins</span>
                                                        </div>
                                                        <div class="deals_timer_unit">
                                                            <div id="deals_timer1_sec" class="deals_timer_sec"></div>
                                                            <span>secs</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </div>

                        </div>

                        <div class="deals_slider_nav_container">
                            <div class="deals_slider_prev deals_slider_nav"><i class="fas fa-chevron-left ml-auto"></i>
                            </div>
                            <div class="deals_slider_next deals_slider_nav"><i class="fas fa-chevron-right ml-auto"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Featured -->
                    <div class="featured">
                        <div class="tabbed_container">
                            <div class="tabs">
                                <ul class="clearfix">
                                    <li class="active">Featured</li>
                                    <li>Hot Sale</li>
                                </ul>
                                <div class="tabs_line"><span></span></div>
                            </div>

                            <!-- Product Panel -->
                            <div class="product_panel panel active">

                                <div class="featured_slider slider">
                                    @foreach ($featured_products as $p)
                                        <!-- Slider Item -->
                                        <div class="featured_slider_item">
                                            <div class="border_active"></div>
                                            <div
                                                class="product_item discount d-flex flex-column align-items-center justify-content-center text-center">
                                                <div
                                                    class="product_image d-flex flex-column align-items-center justify-content-center">
                                                    @if ($p->image)
                                                        <img src="{{ asset('/products/' . $p->image) }}" alt="">
                                                    @else
                                                        <div class="text-center p-4 bg-light">
                                                            <i class="fa-solid fa-box fa-3x text-secondary"></i>
                                                            <p class="mt-2 text-muted">No Image</p>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="product_content">
                                                    <div class="product_price discount">
                                                        {{ $p->new_price() }}<span
                                                            style="text-decoration: line-through;">{{ $p->old_price() }}</span>
                                                    </div>
                                                    <div class="product_name">
                                                        <div><a href="{{ route('product.view', $p->id) }}">{{ $p->name }}</a>
                                                        </div>
                                                    </div>
                                                    <div class="product_extras">
                                                        <div class="product_color">
                                                            <input type="radio" checked name="product_color"
                                                                style="background:#b19c83">
                                                            <input type="radio" name="product_color" style="background:#000000">
                                                            <input type="radio" name="product_color" style="background:#999999">
                                                        </div>
                                                        <button class="product_cart_button cart_button"
                                                            data-product-id="{{ $p->id }}">Add to
                                                            Cart</button>
                                                    </div>
                                                </div>
                                                @if(Auth::check())
                                                    @php
                                                        $isFavorite = in_array($p->id, $favorites) ? 'active' : '';
                                                    @endphp
                                                    <div class="product_fav {{ $isFavorite }}" data-product-id="{{ $p->id }}"

                                                    ><i
                                                            class="fas fa-heart"></i></div>
                                                @endif
                                                <ul class="product_marks">
                                                    <li class="product_mark product_discount">-25%</li>
                                                    <li class="product_mark product_new">new</li>
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                                <div class="featured_slider_dots_cover"></div>
                                <!-- Product Panel -->
                            </div>

                            <div class="product_panel panel">
                                <div class="featured_slider slider">

                                    @foreach ($hot_sale_products as $p)
                                        <!-- Slider Item -->
                                        <div class="featured_slider_item">
                                            <div class="border_active"></div>
                                            <div
                                                class="product_item discount d-flex flex-column align-items-center justify-content-center text-center">
                                                <div
                                                    class="product_image d-flex flex-column align-items-center justify-content-center">
                                                    @if ($p->image)
                                                        <img src="{{ asset('/products/' . $p->image) }}" alt="">
                                                    @else
                                                        <div class="text-center p-4 bg-light">
                                                            <i class="fa-solid fa-box fa-3x text-secondary"></i>
                                                            <p class="mt-2 text-muted">No Image</p>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="product_content">
                                                    <div class="product_price discount">
                                                        {{ $p->new_price() }}<span
                                                            style="text-decoration: line-through;">{{ $p->old_price() }}</span>
                                                    </div>
                                                    <div class="product_name">
                                                        <div><a href="{{ route('product.view', $p->id) }}">{{ $p->name }}</a>
                                                        </div>
                                                    </div>
                                                    <div class="product_extras">
                                                        <div class="product_color">
                                                            <input type="radio" checked name="product_color"
                                                                style="background:#b19c83">
                                                            <input type="radio" name="product_color" style="background:#000000">
                                                            <input type="radio" name="product_color" style="background:#999999">
                                                        </div>
                                                        <button class="product_cart_button cart_button"
                                                            data-product-id="{{ $p->id }}">Add to
                                                            Cart</button>
                                                    </div>
                                                </div>
                                                @if (Auth::check())
                                                    @php
                                                        $isFavorite = in_array($p->id, $favorites) ? 'active' : '';
                                                    @endphp
                                                    <div class="product_fav {{ $isFavorite }}" data-product-id="{{ $p->id }}"><i
                                                            class="fas fa-heart"></i></div>
                                                @endif
                                                <ul class="product_marks">
                                                    <li class="product_mark product_discount">-25%</li>
                                                    <li class="product_mark product_new">new</li>
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                                <div class="featured_slider_dots_cover"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Categories -->

    <div class="popular_categories">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="popular_categories_content">
                        <div class="popular_categories_title">Popular Categories</div>
                        <div class="popular_categories_slider_nav">
                            <div class="popular_categories_prev popular_categories_nav"><i
                                    class="fas fa-angle-left ml-auto"></i></div>
                            <div class="popular_categories_next popular_categories_nav"><i
                                    class="fas fa-angle-right ml-auto"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Popular Categories Slider -->

                <div class="col-lg-9">
                    <div class="popular_categories_slider_container">
                        <div class="owl-carousel owl-theme popular_categories_slider">

                            @foreach ($categories as $c)
                                <!-- Popular Categories Item -->
                                <div class="owl-item">
                                    <div class="popular_category d-flex flex-column align-items-center justify-content-center">
                                        <div class="popular_category_image">{!! $c->checkImage2() !!}
                                        </div>
                                        <div class="popular_category_text">{{ $c->name }}</div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner -->

    <div class="banner_2">
        <div class="banner_2_background" style="background-image:url(images/banner_2_background.jpg)"></div>
        <div class="banner_2_container">
            <div class="banner_2_dots"></div>
            <!-- Banner 2 Slider -->

            <div class="owl-carousel owl-theme banner_2_slider">

                @foreach ($featured_products as $p)
                    <!-- Banner 2 Slider Item -->
                    <div class="owl-item">
                        <div class="banner_2_item">
                            <div class="container fill_height">
                                <div class="row fill_height">
                                    <div class="col-lg-4 col-md-6 fill_height">
                                        <div class="banner_2_content">
                                            <div class="banner_2_category">{{ $p->category->name }}</div>
                                            <div class="banner_2_title">{{ $p->name }}</div>
                                            <div class="banner_2_text">{{ $p->description }}</div>
                                            <div class="rating_r rating_r_4 banner_2_rating">
                                                <i></i><i></i><i></i><i></i><i></i>
                                            </div>
                                            <div class="button banner_2_button"><a
                                                    href="{{ route('product.view', ['id' => $p->id]) }}">Explore</a></div>
                                        </div>

                                    </div>
                                    <div class="col-lg-8 col-md-6 fill_height">
                                        <div class="banner_2_image_container">
                                            <div class="banner_2_image">
                                                {!! $p->checkImage() !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>

    <!-- Hot New Arrivals -->

    <div class="new_arrivals">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="tabbed_container">
                        <div class="tabs clearfix tabs-right">
                            <div class="new_arrivals_title">Hot New Arrivals</div>
                            <ul class="clearfix">
                                <li class="active">Featured</li>
                            </ul>
                            <div class="tabs_line"><span></span></div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12" style="z-index:1;">

                                <!-- Product Panel -->
                                <div class="product_panel panel active">
                                    <div class="arrivals_slider slider">

                                        @foreach ($featured_products as $product)
                                            <div class="arrivals_slider_item">
                                                <div class="border_active"></div>
                                                <div
                                                    class="product_item is_new d-flex flex-column align-items-center justify-content-center text-center">
                                                    <div
                                                        class="product_image d-flex flex-column align-items-center justify-content-center">
                                                        @if ($p->image)
                                                            <img src="{{ asset('/products/' . $product->image) }}" alt="">
                                                        @else
                                                            <div class="text-center p-4 bg-light">
                                                                <i class="fa-solid fa-box fa-3x text-secondary"></i>
                                                                <p class="mt-2 text-muted">No Image</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="product_content">
                                                        <div class="product_price" style="color: red;">
                                                            {{ $product->new_price() }}
                                                            <span
                                                                style="text-decoration: line-through;">{{ $product->old_price() }}</span>
                                                        </div>
                                                        <div class="product_name">
                                                            <div><a
                                                                    href="{{ route('product.view', $product->id) }}">{{ $product->name }}</a>
                                                            </div>
                                                        </div>
                                                        <div class="product_extras">
                                                            <div class="product_color">
                                                                <input type="radio" checked name="product_color"
                                                                    style="background:#b19c83">
                                                                <input type="radio" name="product_color"
                                                                    style="background:#000000">
                                                                <input type="radio" name="product_color"
                                                                    style="background:#999999">
                                                            </div>
                                                            <button class="product_cart_button cart_button"
                                                                data-product-id="{{ $product->id }}">Add to Cart</button>
                                                        </div>
                                                    </div>
                                                    @if (Auth::check())
                                                        @php
                                                            $isFavorite = in_array($product->id, $favorites) ? 'active' : '';
                                                        @endphp
                                                        <div class="product_fav {{ $isFavorite }}" data-product-id="{{ $product->id }}"><i
                                                                class="fas fa-heart"></i></div>
                                                    @endif
                                                    <ul class="product_marks">
                                                        <li class="product_mark product_discount">-25%</li>
                                                        <li class="product_mark product_new">new</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @endforeach
                                        <!-- Slider Item -->

                                    </div>
                                    <div class="arrivals_slider_dots_cover"></div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (count($views) > 0)
        <!-- Recently Viewed -->
        <div class="viewed">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="viewed_title_container">
                            <h3 class="viewed_title">Recently Viewed</h3>
                            <div class="viewed_nav_container">
                                <div class="viewed_nav viewed_prev"><i class="fas fa-chevron-left"></i></div>
                                <div class="viewed_nav viewed_next"><i class="fas fa-chevron-right"></i></div>
                            </div>
                        </div>

                        <div class="viewed_slider_container">

                            <!-- Recently Viewed Slider -->

                            <div class="owl-carousel owl-theme viewed_slider">
                                @foreach ($views as $v)
                                    <!-- Recently Viewed Item -->
                                    <div>
                                        <div
                                            class="viewed_item discount d-flex flex-column align-items-center justify-content-center text-center">
                                            <div class="viewed_image">{!! $v->product->checkImage() !!}</div>
                                            <div class="viewed_content text-center">
                                                <div class="viewed_price">
                                                    {{ $v->product->new_price() }}<span>{{ $v->product->old_price() }}</span>
                                                </div>
                                                <div class="viewed_name"><a
                                                        href="{{ route('product.view', $v->product->id) }}">{{ $v->product->name }}</a>
                                                </div>
                                            </div>
                                            <ul class="item_marks">
                                                <li class="item_mark item_discount">-25%</li>
                                                <li class="item_mark item_new">new</li>
                                            </ul>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <!-- {{ $views->links('pagination::bootstrap-4') }} -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

@section('js')
    <script>
        $('.viewed_slider').owlCarousel({
            loop: false,
            margin: 20,
            nav: true,
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                576: {
                    items: 2
                },
                768: {
                    items: 3
                },
                992: {
                    items: 6
                }
            }
        });

    </script>
@endsection

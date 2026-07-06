@extends('Frontend.master')

@section('title', 'Products')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/jquery-ui-1.12.1.custom/jquery-ui.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('styles/shop_styles.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('styles/shop_responsive.css') }}">
    <!-- <style>
                .product_item {
                    width: 25%;
                    float: left;
                }
            </style> -->
@endsection

@section('content')
    <!-- Home -->

    <div class="home">
        <div class="home_background parallax-window" data-parallax="scroll"
            data-image-src="{{ asset('images/shop_background.jpg') }}">
        </div>
        <div class="home_overlay"></div>
        <div class="home_content d-flex flex-column align-items-center justify-content-center">
            <h2 class="home_title">Products</h2>
        </div>
    </div>

    <!-- Shop -->

    <div class="shop">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">

                    <!-- Shop Sidebar -->
                    <div class="shop_sidebar">
                        <div class="sidebar_section">
                            <div class="sidebar_title">Categories</div>
                            <ul class="sidebar_categories">
                                @foreach ($categories as $category)
                                    <li><a
                                            href="{{ route('products.by.category', ['id' => $category->id]) }}">{{ $category->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                </div>

                <div class="col-lg-9">

                    <!-- Shop Content -->

                    <div class="shop_content">
                        <div class="shop_bar clearfix">
                            <div class="shop_product_count"><span>{{ $products->count() }}</span>
                                product{{ $products->count() == 1 ? '' : 's' }} found</div>
                            <div class="shop_sorting">
                                <span>Sort by:</span>
                                <ul>
                                    <li>
                                        <span class="sorting_text">highest rated<i class="fas fa-chevron-down"></span></i>
                                        <ul>
                                            <li class="shop_sorting_button"
                                                data-isotope-option='{ "sortBy": "original-order" }'>highest rated</li>
                                            <li class="shop_sorting_button" data-isotope-option='{ "sortBy": "name" }'>name
                                            </li>
                                            <li class="shop_sorting_button" data-isotope-option='{ "sortBy": "price" }'>
                                                price</li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="product_grid">
                            <div class="product_grid_border"></div>

                            @foreach ($products as $p)
                                <!-- Product Item -->
                                <div class="product_item">
                                    <div class="product_border"></div>
                                    <div class="product_image d-flex flex-column align-items-center justify-content-center">
                                        @if ($p->image && file_exists(public_path('/products/' . $p->image)))
                                            <img src="{{ asset('/products/' . $p->image) }}" alt="">
                                        @else
                                            <div class="text-center p-4 bg-light">
                                                <i class="fa-solid fa-box fa-3x text-secondary"></i>
                                                <p class="mt-2 text-muted">No Image</p>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="product_content">
                                        <div class="product_price">{{ $p->new_price() }}
                                            @if ($p->old_price)
                                                <span
                                                    style="color: red; text-decoration: line-through;">{{ $p->old_price() }}</span>
                                            @endif
                                        </div>
                                        <div class="product_name">
                                            <div><a href="{{ route('product.view', ['id' => $p->id]) }}"
                                                    tabindex="0">{{ $p->name }}</a></div>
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
                            @endforeach

                        </div>

                        <!-- Shop Page Navigation -->

                        {{ $products->links('pagination::bootstrap-4') }}

                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script src="{{ asset('plugins/Isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('plugins/jquery-ui-1.12.1.custom/jquery-ui.js') }}"></script>
    <script src="{{ asset('plugins/parallax-js-master/parallax.min.js') }}"></script>
    <script src="{{ asset('js/shop_custom.js') }}"></script>
@endsection

@extends('Frontend.master')

@section('title', $product->name)

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('styles/product_styles.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('styles/product_responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .image_selected img {
            width: 100%;
            height: 80%;
            object-fit: contain;
        }
    </style>
@endsection

@section('content')
    <div class="single_product">
        <div class="container">
            <div class="row">

                <!-- Selected Image -->
                <div class="col-lg-5 order-lg-2 order-1">
                    @if ($product->image)
                        <div class="image_selected "><img src="{{ asset('/products/' . $product->image) }}" alt=""></div>
                    @else
                        <div class="image_selected"><img src="{{ asset('images/no_image_available.png') }}" alt=""></div>
                    @endif
                </div>

                <!-- Description -->
                <div class="col-lg-5 order-3">
                    <div class="product_description">
                        <div class="product_category">{{ $product->category->name }}</div>
                        <div class="product_name">{{ $product->name }}</div>
                        <div class="product_rating text-warning">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                        <div class="product_text">
                            <p>{{ $product->description }}</p>
                        </div>
                        <div class="order_info d-flex flex-row">
                            <form action="#">
                                <div class="product_price">{{ $product->new_price() }}
                                    @if ($product->old_price)
                                        <span style="text-decoration: line-through; color: red;">{{ $product->old_price() }}</span>
                                    @endif
                                </div>
                                <div class="button_container">
                                    <button type="button" class="button cart_button" data-product-id="{{ $product->id }}">Add to Cart</button>
                                    <div class="product_fav"><i class="fas fa-heart"></i></div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


@endsection

@section('js')
    <script src="{{ asset('js/product_custom.js') }}"></script>
@endsection

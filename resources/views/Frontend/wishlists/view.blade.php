@extends('Frontend.master')

@section('title', 'Wishlist')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('styles/cart_styles.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('styles/cart_responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/cart.css') }}">
@endsection

@section('content')
    <div class="cart_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cart_container">
                        <div class="cart_title">Wishlist</div>
                        @foreach ($fav as $f)
                            <div class="cart_items">
                                <ul class="cart_list">
                                    <li class="cart_item clearfix">
                                        <div class="cart_item_image">{!! $f->product->checkImage() !!}</div>
                                        <div class="cart_item_info d-flex flex-md-row flex-column justify-content-between">
                                            <div class="cart_item_name cart_info_col">
                                                <div class="cart_item_title">Name</div>
                                                <div class="cart_item_text">{{ $f->product->name }}</div>
                                            </div>
                                            <div class="cart_item_price cart_info_col">
                                                <div class="cart_item_title">Price</div>
                                                <div class="cart_item_text">{{ $f->product->new_price() }}</div>
                                            </div>
                                            <div class="cart_item_price cart_info_col">
                                                <div class="cart_item_title">Add To Cart</div>
                                                <div class="cart_item_text"><button class="btn btn-dark cart_button"
                                                        data-product-id="{{ $f->product_id }}">Add To Cart</button>
                                                </div>
                                            </div>
                                            <div class="cart_item_total cart_info_col">
                                                <div class="cart_item_title ">Action</div>
                                                <div class="cart_item_text"><button class="btn btn-danger delete_button_wishlist"
                                                        data-product-id="{{ $f->product_id }}">Delete</button>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        @endforeach
                        {{ $fav->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/cart_custom.js') }}"></script>
@endsection

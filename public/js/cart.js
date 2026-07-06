$(document).ready(function () {
    $(".cart_button").click(function (e) {
        e.preventDefault();
        var btn = $(this);
        // Product ID من data attribute
        var productId = $(this).data("product-id");
        $.ajax({
            url: "/cart/add",
            method: "POST",
            data: {
                product_id: productId,
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                if (response.redirect) {
                    window.location.href = response.redirect;
                    return;
                }
                Toast.fire({
                    icon: "success",
                    title: "Product added to cart",
                });
            },
        });
    });

    $(".delete_button").click(function () {
        var productId = $(this).data("product-id");
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
        }).then((result) => {
            if (result.isConfirmed) {
                deleteCartItem(productId);
            }
        });
    });

    $(".cart_button_clear").click(function () {
        Swal.fire({
            title: "Are you sure?",
            text: "This will empty your cart.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, empty it",
        }).then((result) => {
            if (result.isConfirmed) {
                emptyCart();
            }
        });
    });

    function deleteCartItem(productId) {
        $.ajax({
            url: "/cart/delete/" + productId,
            type: "DELETE",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                if (response.success) {
                    Toast.fire({
                        icon: "success",
                        title: "Product removed from cart",
                    });

                    setTimeout(() => {
                        window.location.reload();
                    }, 3000);
                }
            },
        });
    }

    function emptyCart() {
        $.ajax({
            url: "/cart/empty-cart/",
            type: "DELETE",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                Toast.fire({
                    icon: response.icon,
                    title: response.message,
                });
                if (response.status) {
                    setTimeout(() => {
                        window.location.reload();
                    }, 2500);
                }
            },
        });
    }
});

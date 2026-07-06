$(document).ready(function () {
    $(".product_fav").click(function () {
        var productId = $(this).data("product-id");

        $(this).toggleClass("active");

        if ($(this).hasClass("active")) {
            addFavorite(productId);
        } else {
            removeFavorite(productId);
        }
    });

    $(".delete_button_wishlist").click(function () {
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
                removeFavorite(productId, true);
            }
        });
    });

    function addFavorite(productId) {
        $.ajax({
            url: "/favorite/add",
            method: "POST",
            data: {
                product_id: productId,
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
        });
    }

    function removeFavorite(productId, successCallback) {
        $.ajax({
            url: "/favorite/delete/" + productId,
            type: "DELETE",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                if (successCallback) {
                    if (response.success) {
                        Toast.fire({
                            icon: "success",
                            title: "Product removed from wishlist",
                        });

                        setTimeout(() => {
                            window.location.reload();
                        }, 3000);
                    }
                }
            },
        });
    }
});

import Toast from "./Tools.js";

$(document).on("click", ".deleteOrder", function (e) {
    e.preventDefault();

    let id = $(this).data("id");
    let token = $('meta[name="csrf-token"]').attr("content");

    Swal.fire({
        title: "Are you sure?",
        text: "This order will be deleted permanently!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#d33",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "/orders/" + id,
                type: "DELETE",
                data: {
                    _token: token,
                },
                success: function (res) {
                    Toast.fire({
                        icon: "success",
                        title: "Deleted!",
                        text: res.message,
                    });

                    setTimeout(() => {
                        location.reload();
                    }, 2500);
                },
            });
        }
    });
});

$(document).on("click", "#deleteAllOrders", function (e) {
    e.preventDefault();

    let type = $(this).data("type");
    let token = $('meta[name="csrf-token"]').attr("content");

    Swal.fire({
        title: "Are you sure?",
        text: "All orders will be deleted permanently! This action cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete all!",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#d33",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "/orders-delete-all",
                type: "DELETE",
                data: {
                    _token: token,
                    type: type,
                },
                success: function (res) {
                    if (res.status) {
                        Toast.fire({
                            icon: "success",
                            title: res.message,
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        Toast.fire({
                            icon: 'warning',
                            title: res.message,
                        });
                    }
                },
            });
        }
    });
});

$(document).ready(function () {
    $('input[type = "search"]').keyup(function (e) {
        var val = $(this).val();
        if (val === "") {
            $(".result").hide().html("");
            return;
        }

        $.ajax({
            method: "post",
            url: "/search-products",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
                val: val,
            },
            success: function (res) {
                if (res.status) {
                    $(".result").html(res.msg).show();
                } else {
                    $(".result").hide();
                }
            },
            error: function (xhr) {
                console.log(xhr.error);
            },
        });
    });

    $('input[type = "search"]').blur(function () {
        setTimeout(() => {
            $(".result").hide();
        }, 200);
    });
});

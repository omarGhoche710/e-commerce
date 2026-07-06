import Toast from "./Tools.js";

$(document).ready(function () {
    $(".btnSave").on("click", function (e) {
        e.preventDefault();
        $(".error-text").html("");
        var adminId = $(this).data("admin-id");
        var name = $('input[name="name"]').val();
        var password = $('input[name="password"]').val();
        var email = $('input[name="email"]').val();

        $.ajax({
            url: "/admin-profile/update/" + adminId,
            method: "POST",
            data: {
                name: name,
                password: password,
                email: email,
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                if (response.status) {
                    Toast.fire({
                        icon: "success",
                        title: "Profile updated successfully",
                    });
                }
            },
            error: function (xhr) {
                var errors = xhr.responseJSON.errors;

                if (errors.name) {
                    $("#error_name").html(errors.name[0]);
                }

                if (errors.email) {
                    $("#error_email").html(errors.email[0]);
                }

                if (errors.password) {
                    $("#error_pwd").html(errors.password[0]);
                }
            },
        });
    });
});

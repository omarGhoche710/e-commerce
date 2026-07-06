import Toast, { validationEmail, AlertError } from "./Tools.js";

$(document).ready(function () {
    $(".updateGeneralSettings").click(function (e) {
        e.preventDefault();

        let name = $("#name").val();
        let email = $("#email").val();
        let phone = $("#phone").val();
        let address = $("#address").val();
        let id = $(this).data("id");

        if (email !== "" && !validationEmail(email)) {
            AlertError.fire({
                title: "Invalid Email",
                text: "Please enter a valid email address",
            });
        } else {
            var data_form = new FormData();
            data_form.append("email", email);
            data_form.append("_method", "put");

            if (name !== "") {
                data_form.append("name", name);
            }

            if (phone !== "") {
                data_form.append("phone", phone);
            }

            if (address !== "") {
                data_form.append("address", address);
            }

            if ($("#logo")[0].files.length > 0) {
                let file = $("#logo")[0].files[0];
                data_form.append("logo", file);
            }

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content",
                    ),
                },
            });
            $.ajax({
                url: "/general-settings/" + id,
                type: "post",
                data: data_form,
                contentType: false,
                processData: false,
                success: function (output) {
                    if (output.status) {
                        Toast.fire({
                            icon: "success",
                            title: output.message,
                        });
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                },
            });
        }
    });
});

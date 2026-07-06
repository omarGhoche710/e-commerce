const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
});

const validationEmail = function (email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    return regex.test(email);
};

const AlertError = Swal.mixin({
    icon: "error",
    confirmButtonText: "OK",
    allowOutsideClick: false,
});

export default Toast;
export { validationEmail };
export { AlertError };

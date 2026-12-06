
$(document).ready(function () {
    $("#registrationForm").on("submit", function (event) {
        const password = $("#password").val();
        const confirmPassword = $("#confirmPassword").val();

        if (password !== confirmPassword) {
            event.preventDefault();
            alert("Password and Confirm Password do not match!");
            $("#confirmPassword").focus();
            return;
        }

        const phone = $("#phone").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            event.preventDefault();
            alert("Please enter a valid 10-digit phone number.");
            $("#phone").focus();
        }
    });
});

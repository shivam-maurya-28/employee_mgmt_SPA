$(document).ready(function () {
    $('#loginForm').submit(function (e) {
        alert('Login form submitted');
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: 'api/login.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response == 'success') {
                    loadPage('dashboard');
                } else {
                    $('#loginMsg').text(response.message);
                }
            }
        });
    });
});
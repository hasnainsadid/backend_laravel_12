$("#submitForm").submit(function (e) {
    e.preventDefault();
    var submit = $(this).find("button[type=submit]");

    var formData = new FormData(this);
    $.ajax({
        type: "POST",
        url: $(this).attr("action"),
        data: formData,
        processData: false,
        contentType: false,

        beforeSend: function () {
            submit
                .addClass("disabled")
                .attr("disabled", true)
                .text("Uploading...");
        },

        success: function (response) {
            if (response.status == "success") {
                iziToast.success({
                    message: response.message,
                    position: "topRight",
                });
            }
            setTimeout(function () {
                // redirect to index page
                window.location.href = response.redirect;
            }, 1000);
        },
        error: function (xhr, status, error) {
            if (xhr.status === 422) {
                var errors = xhr.responseJSON.errors;
                var errorMessages = "";
                $.each(errors, function (key, value) {
                    iziToast.error({
                        message: value,
                        position: "topRight",
                    });
                });
                submit
                    .removeClass("disabled")
                    .attr("disabled", false)
                    .text("Save");
                return false;
            } else {
                iziToast.error({
                    message: error,
                    position: "topRight",
                });
                submit
                    .removeClass("disabled")
                    .attr("disabled", false)
                    .text("Save");
                return false;
            }
        },
    });
});

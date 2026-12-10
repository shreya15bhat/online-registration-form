$(document).ready(function () {
    // jQuery client-side validation before sending the form to PHP.
    $("#registrationForm").on("submit", function (event) {
        const phone = $("#phone").val().trim();

        if (!/^[0-9]{10}$/.test(phone)) {
            event.preventDefault();
            alert("Please enter a valid 10-digit mobile number.");
            $("#phone").focus();
            return;
        }

        if (!$("#declaration").is(":checked")) {
            event.preventDefault();
            alert("Please accept the declaration before submitting.");
        }
    });

    // Keep the date-of-birth field from accepting a future date.
    const today = new Date().toISOString().split("T")[0];
    $("#dob").attr("max", today);
});

$(document).ready(function () {

    // Set maximum date as today
    let today = new Date().toISOString().split("T")[0];
    $("#dob").attr("max", today);

    // Address character counter
    $("#address").on("input", function () {
        let count = $(this).val().length;
        $("#charCount").text(count + " / 100 characters");
    });

    // Phone number validation
    $("#phone").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    });

    // Form submission
    $("#registrationForm").on("submit", function (event) {

        event.preventDefault();

        let name = $("#name").val().trim();
        let dob = $("#dob").val();
        let gender = $("input[name='gender']:checked").val();
        let email = $("#email").val().trim();
        let phone = $("#phone").val();
        let branch = $("#branch").val();
        let course = $("#course").val();
        let address = $("#address").val().trim();

        if (name.length < 3) {
            alert("Enter a valid name.");
            return;
        }

        if (!dob || dob > today) {
            alert("Select a valid date of birth.");
            return;
        }

        if (!gender) {
            alert("Please select gender.");
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Enter a valid email.");
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Enter a valid 10-digit phone number.");
            return;
        }

        if (!branch || !course) {
            alert("Please select your branch and course.");
            return;
        }

        if (address.length === 0 || address.length > 100) {
            alert("Address must contain 1 to 100 characters.");
            return;
        }

        // Store registration details temporarily
        let details = {
            name: name,
            dob: dob,
            gender: gender,
            email: email,
            phone: phone,
            branch: branch,
            course: course,
            address: address
        };

        sessionStorage.setItem(
            "registrationDetails",
            JSON.stringify(details)
        );

        // Navigate to result page
        window.location.href = "result.html";

    });

    // Reset character counter
    $("#registrationForm").on("reset", function () {
        setTimeout(function () {
            $("#charCount").text("0 / 100 characters");
        }, 0);
    });

});
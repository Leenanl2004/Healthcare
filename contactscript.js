document.addEventListener("DOMContentLoaded", function () {
    // Redirect to feedback page when clicking feedback link
    let feedbackLink = document.getElementById("feedback-link");
    if (feedbackLink) {
        feedbackLink.addEventListener("click", function (event) {
            event.preventDefault();
            window.location.href = "feedback1.html";
        });
    }

    // Contact form validation and submission
    let contactForm = document.getElementById("contact-form");
    if (contactForm) {
        contactForm.addEventListener("submit", function (event) {
            let name = document.getElementById("name").value.trim();
            let email = document.getElementById("email").value.trim();
            let phone = document.getElementById("phone").value.trim();
            let message = document.getElementById("message").value.trim();

            // Check if fields are empty
            if (!name || !email || !phone || !message) {
                alert("All fields are required!");
                event.preventDefault(); // Stop form submission
                return;
            }

            // Validate phone number (only digits, length 10-15)
            let phoneRegex = /^[0-9]{10,15}$/;
            if (!phoneRegex.test(phone)) {
                alert("Enter a valid phone number (10-15 digits).");
                event.preventDefault(); // Stop form submission
                return;
            }

            // Show success message only after successful PHP response
            event.preventDefault(); // Stop default form submission

            // Simulating AJAX submission (optional improvement)
            fetch("contact.php", {
                method: "POST",
                body: new FormData(contactForm),
            })
            .then(response => response.text())
            .then(data => {
                alert("Message Sent Successfully!");
                contactForm.reset(); // Reset form
            })
            .catch(error => alert("Error sending message. Please try again."));
        });
    }
});

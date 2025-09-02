document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("feedback-form").addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent page reload

        let formData = new FormData(this);

        fetch("feedback.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json()) 
        .then(data => {
            if (data.status === "success") {
                alert("Feedback submitted successfully!");
                document.getElementById("feedback-form").reset(); // Clear form
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => {
            console.error("Fetch Error:", error);
            alert("Something went wrong. Please check the console.");
        });
    });
});

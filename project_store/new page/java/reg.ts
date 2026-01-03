document.getElementById("registerForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const fullname = document.getElementById("fullname").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();
    const confirmPassword = document.getElementById("confirmPassword").value.trim();
    const message = document.getElementById("success-message");

    // Check password match
    if (password !== confirmPassword) {
        message.style.color = "red";
        message.textContent = "Passwords do not match!";
        return;
    }

    // Success message
    message.style.color = "green";
    message.textContent = "Your registration was successful!";

    // Clear form
    document.getElementById("registerForm").reset();

    // Hide message after 3 seconds
    setTimeout(() => {
        message.textContent = "";
    }, 3000);
});

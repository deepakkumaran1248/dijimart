let generatedOTP = "";
let timerInterval;
let timeLeft = 120;

function generateOTP() {
    clearInterval(timerInterval);

    generatedOTP = Math.floor(100000 + Math.random() * 900000).toString();
    document.getElementById("otp").innerText = generatedOTP;

    timeLeft = 120;
    updateTimer();

    timerInterval = setInterval(startTimer, 1000);

    showMessage("OTP sent successfully", "green");
}

function startTimer() {
    if (timeLeft <= 0) {
        clearInterval(timerInterval);
        generatedOTP = "";
        document.getElementById("otp").innerText = "OTP expired";
        document.getElementById("timer").innerText = "00:00";
        showMessage("OTP expired. Please resend.", "red");
        return;
    }

    timeLeft--;
    updateTimer();
}

function updateTimer() {
    let m = Math.floor(timeLeft / 60);
    let s = timeLeft % 60;
    document.getElementById("timer").innerText =
        `${m}:${s < 10 ? "0" : ""}${s}`;
}

function verifyOTP() {
    const userOtp = document.getElementById("userOtp").value.trim();

    if (!generatedOTP) {
        showMessage("Please resend OTP", "red");
    } else if (userOtp === generatedOTP) {
        clearInterval(timerInterval);
        showMessage("OTP verified successfully ✔", "green");
    } else {
        showMessage("Invalid OTP", "red");
    }
}

function showMessage(text, color) {
    const msg = document.getElementById("message");
    msg.innerText = text;
    msg.style.color = color;
}

<!DOCTYPE html>
<html>
<head>
    <title>Firebase OTP</title>
</head>
<body>

<h2>Phone Login</h2>

<input type="text" id="phoneNumber" placeholder="+92XXXXXXXXXX">
<button onclick="sendOTP()">Send OTP</button>

<br><br>

<input type="text" id="otpCode" placeholder="Enter OTP">
<button onclick="verifyOTP()">Verify OTP</button>

<br><br>

<div id="recaptcha-container"></div>

<script type="module">

import { initializeApp } from "https://www.gstatic.com/firebasejs/12.10.0/firebase-app.js";
import { getAuth, RecaptchaVerifier, signInWithPhoneNumber } from "https://www.gstatic.com/firebasejs/12.10.0/firebase-auth.js";

const firebaseConfig = {
  apiKey: "AIzaSyCwMf3MoZ6z5QKwJHbAjY5s-dV1q6jm-04",
  authDomain: "ecommerce-app-74fcd.firebaseapp.com",
  projectId: "ecommerce-app-74fcd",
  storageBucket: "ecommerce-app-74fcd.firebasestorage.app",
  messagingSenderId: "685075834121",
  appId: "1:685075834121:web:75f9bb790f8d8ed6fa9fd8"
};

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);

window.recaptchaVerifier = new RecaptchaVerifier(auth, 'recaptcha-container', {
  size: 'normal'
});

window.sendOTP = function() {
    const phoneNumber = document.getElementById('phoneNumber').value;

    signInWithPhoneNumber(auth, phoneNumber, window.recaptchaVerifier)
        .then(function (confirmationResult) {
            window.confirmationResult = confirmationResult;
            alert("OTP Sent!");
        })
        .catch(function (error) {
            alert(error.message);
        });
}

window.verifyOTP = function() {
    const code = document.getElementById('otpCode').value;

    window.confirmationResult.confirm(code)
        .then(function (result) {
            alert("Login Successful!");
        })
        .catch(function (error) {
            alert("Invalid OTP");
        });
}

</script>

</body>
</html>
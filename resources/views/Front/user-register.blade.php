<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BBPS Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Sweetalert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --brand-red: #c9182b;
            --brand-red-dark: #9f1021;
            --brand-red-soft: #fff1f2;
            --text-main: #252b36;
            --text-muted: #77808f;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            min-height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            background: #fff7f7;
        }

        body {
            overflow-x: hidden;
        }

        .container-fluid.vh-100 {
            min-height: 100vh;
            height: auto !important;
            padding: 18px;
            background:
                radial-gradient(circle at 85% 12%, rgba(201, 24, 43, .08), transparent 28%),
                linear-gradient(135deg, #fffafa 0%, #fff1f2 100%);
        }

        .container-fluid > .row {
            min-height: calc(100vh - 36px);
            height: auto !important;
            max-width: 1500px;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 18px 55px rgba(90, 18, 29, .12);
        }

        .left-side {
            min-height: 650px;
            background: var(--brand-red-dark);
        }

        .left-side > div:first-child {
            filter: brightness(.62) saturate(.85) !important;
        }

        .left-side > div:nth-child(2) {
            background: linear-gradient(135deg, rgba(116, 8, 25, .88), rgba(207, 25, 48, .76)) !important;
        }

        .left-side h1 {
            letter-spacing: -.8px;
            text-shadow: 0 3px 16px rgba(0, 0, 0, .22);
        }

        .left-side p {
            max-width: 480px;
            margin-left: auto;
            margin-right: auto;
            color: rgba(255,255,255,.92);
        }

        .form-container {
            max-width: 430px;
            width: 100%;
            padding: 42px 36px;
            border: 1px solid #f3dfe2;
            border-radius: 22px;
            background: rgba(255,255,255,.98);
            box-shadow: 0 14px 40px rgba(111, 20, 34, .09);
            color: var(--text-main);
        }

        .form-container h3 {
            color: var(--brand-red-dark) !important;
            font-size: 1.55rem;
            font-weight: 700;
            letter-spacing: -.35px;
        }

        .form-container p {
            color: var(--text-muted);
        }

        .form-floating {
            position: relative;
        }

        .form-floating > .form-control {
            min-height: 56px;
            border: 1px solid #e8dadd;
            border-radius: 12px;
            background: #fff;
            color: var(--text-main);
            box-shadow: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .form-floating > .form-control:focus {
            border-color: var(--brand-red);
            box-shadow: 0 0 0 4px rgba(201, 24, 43, .10);
        }

        .form-floating > label {
            color: #818895;
        }

        .bbps-btn,
        .btn.bbps-btn {
            min-height: 48px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #df263d 0%, #ad1026 100%);
            color: #fff !important;
            font-weight: 700;
            letter-spacing: .2px;
            box-shadow: 0 7px 18px rgba(190, 20, 43, .20);
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }

        .bbps-btn:hover,
        .btn.bbps-btn:hover {
            color: #fff !important;
            filter: brightness(.97);
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(190, 20, 43, .26);
        }

        .bbps-btn:disabled {
            opacity: .7;
            transform: none;
        }

        .form-container a {
            color: var(--brand-red) !important;
            font-weight: 600;
            text-decoration: none;
            transition: color .2s ease;
        }

        .form-container a:hover {
            color: var(--brand-red-dark) !important;
            text-decoration: underline;
        }

        .role-selector .btn {
            min-height: 44px;
            border: 1px solid #e5cdd1;
            border-radius: 10px;
            background: #fff;
            color: var(--brand-red-dark) !important;
            box-shadow: none;
        }

        .role-selector .btn.bbps-btn {
            border-color: transparent;
            background: linear-gradient(135deg, #df263d, #ad1026);
            color: #fff !important;
        }

        .otp-input,
        .otp-input1 {
            width: 50px;
            height: 54px;
            margin: 0 5px;
            border: 1px solid #e8dadd;
            border-radius: 12px;
            background: #fffafa;
            color: var(--brand-red-dark);
            text-align: center;
            font-size: 1.35rem;
            font-weight: 700;
            outline: none;
            box-shadow: 0 3px 10px rgba(80, 20, 30, .06);
        }

        .otp-input:focus,
        .otp-input1:focus {
            border-color: var(--brand-red);
            box-shadow: 0 0 0 4px rgba(201, 24, 43, .10);
        }

        #togglePassword {
            color: #8a5961;
            z-index: 5;
        }

        .container-fluid .row.bg-white {
            min-height: 50px !important;
            padding: 12px 10px;
            color: #858b96;
            font-size: .82rem;
        }

        @media (max-width: 767.98px) {
            .container-fluid.vh-100 {
                min-height: 100vh;
                padding: 12px;
            }

            .container-fluid > .row {
                min-height: calc(100vh - 24px);
                border-radius: 18px;
            }

            .form-container {
                max-width: 460px;
                padding: 34px 24px;
                border-radius: 18px;
            }

            .form-container h3 {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 380px) {
            .form-container {
                padding: 28px 18px;
            }

            .otp-input,
            .otp-input1 {
                width: 44px;
                height: 48px;
                margin: 0 3px;
            }
        }

        #loginPassword::-ms-reveal,
        #loginPassword::-ms-clear {
            display: none;
        }

        #loginPassword::-webkit-textfield-decoration-container {
            display: none !important;
        }
</style>
</head>

<body>
    <div class="container-fluid vh-100">
        <div class="row h-100">

            <div class="col-md-6 d-none d-md-block position-relative left-side"
                style="border-radius: 20px 0 0 20px; overflow:hidden;">
                <div
                    style="position:absolute; top:0; left:0; width:100%; height:100%; background: url('{{ asset('assets/image/pay-image.jpg') }}') no-repeat center center; background-size: cover; filter: brightness(0.8); z-index:1;">
                </div>
                <div
                    style="position:absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(135deg, rgba(102,126,234,0.7), rgba(118,75,162,0.7)); z-index:2;">
                </div>
                <div
                    style="position:absolute; top:50%; left:50%; transform: translate(-50%, -50%); color:#fff; text-align:center; padding: 0 30px; z-index:3;">
                    <h1 style="font-size:2.8rem; font-weight:700;">Welcome to BBPS Portal</h1>
                    <p style="font-size:1.2rem; margin-top:15px; line-height:1.5;">Pay your bills, recharge utilities,
                        and manage payments securely and easily.</p>
                </div>
            </div>

            <div class="col-md-6 d-flex flex-column align-items-center justify-content-center p-4 position-relative">
                <div class="form-container w-100" style="max-width:400px;">

                    {{-- Login Form --}}
                    <form id="loginForm" action="{{ route('admin.login') }}" method="POST">
                        @csrf
                        <h3 class="text-center mb-2" style="color:#667eea;">Login to your account</h3>
                        <p class="text-center text-muted mb-4">Login to access your panel</p>

                        <div class="mb-3 form-floating">
                            <input type="email" name="email" class="form-control" id="loginEmail"
                                placeholder="Email">
                            <label for="loginEmail">Email</label>
                        </div>

                        <div class="mb-4 form-floating">
                            <input type="password" name="password" class="form-control" id="loginPassword"
                                placeholder="Password">
                            <label for="loginPassword">Password</label>
                            <span id="togglePassword"
                                style="position:absolute; top:50%; right:15px; transform:translateY(-50%); cursor:pointer;">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>

                        <button type="submit" class="btn bbps-btn w-100 mt-1" id="loginButton">Login</button>
                        <!-- <a href="#" id="switchToForget" style="color:#667eea; text-decoration:none;">Forgot
                            Password?</a>
                        <span class="text-center mt-3 text-muted">
                            <a href="#" id="switchToSignup"
                                style="color:#667eea; text-decoration:none; font-weight:500;">SignUp</a>
                        </span> -->
                        <div class="d-flex justify-content-between mt-1">
                            <a href="#" id="switchToForget" style="color:#667eea; text-decoration:none;">
                                Forgot Password?
                            </a>

                            <a href="#" id="switchToSignup"
                                style="color:#667eea; text-decoration:none; font-weight:500;">
                                SignUp
                            </a>
                        </div>
                    </form>

                    {{-- SignUp Form --}}
                    <form id="signupForm" class="d-none">
                        @csrf
                        <h3 class="text-center mb-2" style="color:#667eea;">Create a new account</h3>
                        <p class="text-center text-muted mb-3">Register to pay your bills quickly</p>

                        <div class="mb-3 role-selector">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary w-50 bbps-btn"
                                    data-role="user">User</button>
                                <button type="button" class="btn btn-outline-primary w-50"
                                    data-role="reseller">Reseller</button>
                            </div>
                            <input type="hidden" name="role" id="role" value="user">
                        </div>

                        <div class="mb-3 form-floating">
                            <input type="text" name="name" class="form-control" id="signupName" placeholder="Name"
                                required>
                            <span class="text-danger" id="nameError" style="font-size: 0.875em;"></span>
                            <label for="signupName">Name</label>
                        </div>

                        <div class="mb-3 form-floating">
                            <input name="email" type="email" class="form-control" id="signupEmail"
                                placeholder="Email" required>
                            <span class="text-danger" id="emailError" style="font-size: 0.875em;"></span>
                            <label for="signupEmail">Email</label>
                        </div>

                        <div class="mb-3 form-floating">
                            <input type="text" name="mobile" class="form-control" id="signupMobile"
                                placeholder="Mobile" required>
                            <span class="text-danger" id="mobileError" style="font-size: 0.875em;"></span>
                            <label for="signupMobile">Mobile</label>
                        </div>

                        <div class="mb-3 form-floating">
                            <input type="password" name="password" class="form-control" id="signuppassword"
                                placeholder="Password" required>
                            <span class="text-danger" id="passwordError" style="font-size: 0.875em;"></span>
                            <label for="signuppassword">Password</label>
                        </div>

                        <div class="mb-3 form-floating">
                            <input type="password" name="password_confirmation" class="form-control"
                                id="signuppassword_confirmation" placeholder="Confirm Password" required>
                            <span class="text-danger" id="password_confirmationError"
                                style="font-size: 0.875em;"></span>
                            <label for="signuppassword_confirmation">Confirm Password</label>
                        </div>

                        <button type="submit" class="btn bbps-btn w-100" id="signupButton">Sign Up</button>

                        <p class="text-center mt-2 text-muted">
                            Already have an account?
                            <a href="#" class="switchToLogin"
                                style="color:#667eea; text-decoration:none; font-weight:500;">Login</a>
                        </p>
                    </form>

                    {{-- OTP Form --}}
                    <form id="otpForm" class="d-none text-center mt-3">
                        @csrf
                        <h3 class="text-center mb-2" style="color:#667eea;">Verify Email</h3>
                        <p style="color:#667eea; font-size:0.9rem;">Enter the 4-digit OTP sent to your email</p>
                        <input type="hidden" id="otpEmail" name="email">

                        <div class="d-flex justify-content-center mb-4">
                            <input type="text" maxlength="1" class="otp-input form-control" inputmode="numeric"
                                required>
                            <input type="text" maxlength="1" class="otp-input form-control" inputmode="numeric"
                                required>
                            <input type="text" maxlength="1" class="otp-input form-control" inputmode="numeric"
                                required>
                            <input type="text" maxlength="1" class="otp-input form-control" inputmode="numeric"
                                required>
                        </div>

                        <button type="submit" class="btn bbps-btn w-100" id="otpVerifyBtn">Verify OTP</button>

                        <p class="text-center mt-3 text-muted">
                            <a href="#" class="switchToLogin"
                                style="color:#667eea; text-decoration:none; font-weight:500;">Back to Login</a>
                        </p>
                    </form>

                    <!-- Forget Password OTP form  -->
                    <form id="forgetPassOtpForm" class="d-none text-center mt-3">
                        @csrf
                        <h3 class="text-center mb-2" style="color:#667eea;">Verify OTP</h3>
                        <p style="color:#667eea; font-size:0.9rem;">Enter the 4-digit OTP sent to your email</p>
                        <input type="hidden" id="forgetPasswordId" name="forgetPasswordId">

                        <div class="d-flex justify-content-center mb-4">
                            <input type="text" maxlength="1" class="otp-input1 form-control" inputmode="numeric"
                                required>
                            <input type="text" maxlength="1" class="otp-input1 form-control" inputmode="numeric"
                                required>
                            <input type="text" maxlength="1" class="otp-input1 form-control" inputmode="numeric"
                                required>
                            <input type="text" maxlength="1" class="otp-input1 form-control" inputmode="numeric"
                                required>
                        </div>

                        <button type="submit" class="btn bbps-btn w-100" id="passOtpVerifyBtn">Verify OTP</button>

                        <div class="d-flex justify-content-between mt-1">
                            <a href="#" class="switchToLogin"
                                style="color:#667eea; text-decoration:none; font-weight:500;"> <span
                                    class="text-muted">Back to</span>
                                Login</a>
                            <a href="#" id="resendOtpButton"
                                class="text-decoration-none p-1 fw-semi-bold">Resend
                                OTP</a>
                        </div>

                    </form>

                    <!-- Forget Password form  -->
                    <form id="forgetPasswordForm" class="d-none" method="POST">
                        @csrf
                        <h3 class="text-center mb-2" style="color:#667eea;">Forget Password</h3>
                        <p class="text-center text-muted mb-4">Forget your password</p>

                        <div class="mb-3 form-floating">
                            <input type="email" name="email" class="form-control" id="forgetEmail"
                                placeholder="Email">
                            <label for="forgetEmail">Email</label>
                        </div>

                        <button type="submit" class="btn bbps-btn w-100 mt-1" id="forgetButton">Submit</button>
                        <p class="text-center mt-1 text-muted">
                            Back to
                            <a href="#" class="switchToLogin"
                                style="color:#667eea; text-decoration:none; font-weight:500;">Login</a>
                        </p>

                    </form>


                    <!-- Reset Password Form  -->
                    <form id="resetPasswordForm" class="d-none" method="POST">
                        @csrf
                        <h3 class="text-center mb-2" style="color:#667eea;">Forget Password</h3>
                        <p class="text-center text-muted mb-4">Forget your password</p>

                        <div class="mb-3 form-floating">
                            <input type="password" name="currentPassword" class="form-control" id="currentPassword"
                                placeholder="Password">
                            <label for="currentPassword">New Password</label>
                        </div>

                        <div class="mb-3 form-floating">
                            <input type="password" name="confirmPassword" class="form-control" id="confirmPassword"
                                placeholder="Confirm Password">
                            <label for="confirmPassword">Confirm Password</label>
                        </div>

                        <button type="submit" class="btn bbps-btn w-100 mt-1"
                            id="resetPasswordButton">Submit</button>
                    </form>

                </div>
            </div>

            <div class="row bg-white d-flex justify-content-center align-items-center w-100 g-0"
                style="min-height: 50px;">
                <div class="col-auto">
                    <p class="mb-0">© <?php echo date('Y'); ?> Rafifintech. All Rights Reserved.</p>
                </div>
            </div>
        </div>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {


            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');
            const otpForm = document.getElementById('otpForm');
            const forgetPassOtpForm = document.getElementById('forgetPassOtpForm');
            const forgetPasswordForm = document.getElementById('forgetPasswordForm');
            const resetPasswordForm = document.getElementById('resetPasswordForm');


            const switchToSignup = document.getElementById('switchToSignup');
            const switchToLogin = document.querySelectorAll('.switchToLogin');
            const switchToForgetPassword = document.getElementById('switchToForget');
            const resendOtpButton = document.getElementById('resendOtpButton');

            const otpInputs = document.querySelectorAll('.otp-input');
            const otpInputsPassword = document.querySelectorAll('.otp-input1');

            let userEmail = '';
            let pendingLoginEmail = '';
            let pendingLoginPassword = '';
            let isverfiy = false;

            function showLogin() {
                loginForm.classList.remove('d-none');
                signupForm.classList.add('d-none');
                resetPasswordForm.classList.add('d-none');
                otpForm.classList.add('d-none');
                forgetPassOtpForm.classList.add('d-none');
                forgetPasswordForm.classList.add('d-none');
                clearErrors();
            }

            function showSignup() {
                signupForm.classList.remove('d-none');
                loginForm.classList.add('d-none');
                forgetPassOtpForm.classList.add('d-none');
                forgetPasswordForm.classList.add('d-none');
                resetPasswordForm.classList.add('d-none');
                otpForm.classList.add('d-none');
                clearErrors();
            }

            function showforgetPassword() {
                forgetPasswordForm.classList.remove('d-none');
                loginForm.classList.add('d-none');
                signupForm.classList.add('d-none');
                otpForm.classList.add('d-none');
                forgetPassOtpForm.classList.add('d-none');
                resetPasswordForm.classList.add('d-none');
                clearErrors();
            }


            function showOTP() {
                otpForm.classList.remove('d-none');
                signupForm.classList.add('d-none');
                loginForm.classList.add('d-none');
                forgetPassOtpForm.classList.add('d-none');
                forgetPasswordForm.classList.add('d-none');
                resetPasswordForm.classList.add('d-none');
                otpInputs[0].focus();
            }


            function showPasswordOTP() {
                forgetPassOtpForm.classList.remove('d-none');
                signupForm.classList.add('d-none');
                loginForm.classList.add('d-none');
                forgetPasswordForm.classList.add('d-none');
                otpForm.classList.add('d-none');
                resetPasswordForm.classList.add('d-none');
                otpInputsPassword[0].focus();
            }

            function showResetPasswordForm() {
                resetPasswordForm.classList.remove('d-none');
                loginForm.classList.add('d-none');
                signupForm.classList.add('d-none');
                otpForm.classList.add('d-none');
                forgetPassOtpForm.classList.add('d-none');
                forgetPasswordForm.classList.add('d-none');
                clearErrors();
            }


            function clearErrors() {
                ['name', 'email', 'mobile', 'password', 'password_confirmation'].forEach(f => {
                    const el = document.getElementById(f + 'Error');
                    if (el) el.textContent = '';
                });
            }

            document.querySelectorAll('.role-selector button').forEach(button => {
                button.addEventListener('click', function() {
                    document.querySelectorAll('.role-selector button').forEach(btn => btn.classList
                        .remove('bbps-btn'));
                    this.classList.add('bbps-btn');
                    document.getElementById('role').value = this.dataset.role;
                });
            });

            signupForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearErrors();

                const signupButton = document.getElementById('signupButton');
                signupButton.disabled = true;
                signupButton.textContent = 'Processing...';

                const formData = new FormData(signupForm);

                const payload = {
                    name: formData.get('name'),
                    email: formData.get('email'),
                    mobile: formData.get('mobile'),
                    role: formData.get('role'),
                    password: formData.get('password'),
                    password_confirmation: formData.get('password_confirmation'),
                };

                try {
                    const res = await fetch("{{ route('admin.signup') }}", {
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(payload)
                    });

                    const data = await res.json();

                    if (res.ok && data.status) {
                        userEmail = payload.email;
                        document.getElementById('otpEmail').value = userEmail;
                        isverfiy = true;
                        pendingLoginPassword = payload.password;

                        Swal.fire('Success', 'OTP sent to your email. Please verify.', 'success');
                        showOTP();
                    } else {
                        if (data.errors) {
                            Object.keys(data.errors).forEach(field => {
                                const el = document.getElementById(field + 'Error');
                                if (el) el.textContent = data.errors[field][0];
                            });
                        }
                        Swal.fire('Error', data.message || 'Signup failed', 'error');
                    }

                } catch (err) {
                    Swal.fire('Error', 'Server error. Try again later.', 'error');
                    console.error(err);
                }

                signupButton.disabled = false;
                signupButton.textContent = 'Sign Up';
            });

            otpInputs.forEach((input, i) => {
                input.addEventListener('input', (e) => {
                    e.target.value = e.target.value.replace(/[^0-9]/g, '');
                    if (e.target.value.length === 1 && i < otpInputs.length - 1) {
                        otpInputs[i + 1].focus();
                    }
                });
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && input.value === '' && i > 0) {
                        otpInputs[i - 1].focus();
                    }
                });
            });

            otpInputsPassword.forEach((input, i) => {
                input.addEventListener('input', (e) => {
                    e.target.value = e.target.value.replace(/[^0-9]/g, '');
                    if (e.target.value.length === 1 && i < otpInputsPassword.length - 1) {
                        otpInputsPassword[i + 1].focus();
                    }
                });
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && input.value === '' && i > 0) {
                        otpInputsPassword[i - 1].focus();
                    }
                });
            });

            loginForm.addEventListener('submit', async function(e) {
                e.preventDefault();

                const loginButton = document.getElementById('loginButton');
                loginButton.disabled = true;
                loginButton.textContent = 'Logging in...';

                pendingLoginEmail = document.getElementById('loginEmail').value;
                pendingLoginPassword = document.getElementById('loginPassword').value;

                try {
                    const res = await fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    const data = await res.json();

                    if (res.ok && data.status && data.isOtpSend) {
                        userEmail = data.email;
                        document.getElementById('otpEmail').value = data.email;

                        Swal.fire('OTP Sent', data.message || 'OTP sent to your email', 'success');
                        showOTP();
                        isverfiy = true;

                        loginButton.disabled = false;
                        loginButton.textContent = 'Login';
                        return;
                    }

                    if (res.ok && data.status) {
                        Swal.fire('Success', data.message || 'Login successful', 'success')
                            .then(() => window.location.href = data.redirect);
                        return;
                    }

                    if (res.status === 422 && data.errors) {
                        const firstKey = Object.keys(data.errors)[0];
                        Swal.fire('Error', data.errors[firstKey][0], 'error');
                    } else {
                        Swal.fire('Error', data.message || 'Login failed', 'error');
                    }

                } catch (err) {
                    Swal.fire('Error', 'Server error. Please try again later.', 'error');
                    console.error(err);
                }

                loginButton.disabled = false;
                loginButton.textContent = 'Login';
            });

            otpForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const otpBtn = document.getElementById('otpVerifyBtn');
                otpBtn.disabled = true;
                otpBtn.textContent = 'Verifying...';

                const otpValues = Array.from(otpInputs).map(i => i.value).join('');

                if (otpValues.length !== 4) {
                    Swal.fire('Error', 'Please enter a valid 4-digit OTP', 'error');
                    otpBtn.disabled = false;
                    otpBtn.textContent = 'Verify OTP';
                    return;
                }

                try {
                    const res = await fetch("{{ route('verify_otp') }}", {
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            email: userEmail,
                            otp: otpValues
                        })
                    });

                    const data = await res.json();



                    if (!(data.status)) {
                        Swal.fire('Error', data.message || 'OTP verification failed', 'error');
                        otpBtn.disabled = false;
                        otpBtn.textContent = 'Verify OTP';
                        return;
                    }
                    // console.log('is verify value is = ',isverfiy)
                    if (isverfiy) {

                        const fd = new FormData();
                        fd.append('email', pendingLoginEmail || userEmail);
                        fd.append('password', pendingLoginPassword);

                        const loginRes = await fetch("{{ route('admin.login') }}", {
                            method: "POST",
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]')
                                    .getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: fd
                        });

                        const loginData = await loginRes.json();

                        if (loginRes.ok && loginData.status) {
                            Swal.fire('Success', 'Verified & Logged in successfully!', 'success')
                                .then(() => window.location.href = loginData.redirect);
                            return;
                        }

                        Swal.fire('Error', loginData.message || 'Login failed after verification',
                            'error');
                    }
                } catch (err) {
                    Swal.fire('Error', 'Server error. Try again later.', 'error');
                    console.error(err);
                }

                otpBtn.disabled = false;
                otpBtn.textContent = 'Verify OTP';
            });

            forgetPassOtpForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const otpBtn = document.getElementById('passOtpVerifyBtn');
                otpBtn.disabled = true;
                otpBtn.textContent = 'Verifying...';

                const otpValues = Array.from(otpInputsPassword).map(i => i.value).join('');
                const id = document.getElementById('forgetPasswordId').value;

                if (otpValues.length !== 4) {
                    Swal.fire('Error', 'Please enter a valid 4-digit OTP', 'error');
                    otpBtn.disabled = false;
                    otpBtn.textContent = 'Verify OTP';
                    return;
                }

                try {
                    const res = await fetch("{{ route('verify_otp_forget_password') }}", {
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: id,
                            otp: otpValues
                        })
                    });

                    const data = await res.json();

                    if (!(data.status)) {
                        Swal.fire('Error', data.message || 'OTP verification failed', 'error');
                        otpBtn.disabled = false;
                        otpBtn.textContent = 'Verify OTP';
                        return;
                    }


                    if (data.status) {
                        Swal.fire('Success', data.message || 'Success', 'success');
                        otpBtn.disabled = false;
                        otpBtn.textContent = 'Verify OTP';
                        showResetPasswordForm();
                        return;
                    }

                } catch (err) {
                    Swal.fire('Error', 'Server error. Try again later.', 'error');
                    console.error(err);
                }

                otpBtn.disabled = false;
                otpBtn.textContent = 'Verify OTP';
            });

            forgetPasswordForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const otpBtn = document.getElementById('forgetButton');
                otpBtn.disabled = true;
                otpBtn.textContent = 'Submitting...';
                const forgetEmail = document.getElementById('forgetEmail').value;

                try {
                    const res = await fetch("{{ route('send_otp_forget_password') }}", {
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            email: forgetEmail,
                        })
                    });

                    const data = await res.json();


                    if (!(data.status)) {
                        Swal.fire('Error', data.message || 'OTP verification failed', 'error');
                        otpBtn.disabled = false;
                        otpBtn.textContent = 'Submit';
                        return;
                    }

                    if (data.status) {
                        Swal.fire('Success', data.message ||
                            'OTP sent to your mail verify for forget password', 'success');
                        otpBtn.disabled = false;
                        otpBtn.textContent = 'Submit';
                        document.getElementById('forgetPasswordId').value = data.id;
                        showPasswordOTP();
                        return;
                    }

                } catch (err) {
                    Swal.fire('Error', 'Server error. Try again later.', 'error');
                    console.error(err);
                }

                otpBtn.disabled = false;
                otpBtn.textContent = 'Submit';
            });


            resendOtpButton.addEventListener('click', async (e) => {
                e.preventDefault();
                resendOtpButton.disabled = true;
                resendOtpButton.innerHTML = `
                    <span class="spinner-border spinner-border-sm"></span> Sending...
                `;
                const forgetEmail = document.getElementById('forgetEmail').value;

                try {
                    const res = await fetch("{{ route('send_otp_forget_password') }}", {
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            email: forgetEmail,
                        })
                    });

                    const data = await res.json();

                    if (!(data.status)) {
                        Swal.fire('Error', data.message || 'OTP verification failed', 'error');
                        resendOtpButton.disabled = false;
                        resendOtpButton.innerHTML = "Resend OTP";
                        return;
                    }

                    if (data.status) {
                        Swal.fire('Success', data.message ||
                            'OTP sent to your mail verify for forget password', 'success');
                        document.getElementById('forgetPasswordId').value = data.id;
                        showPasswordOTP();
                        resendOtpButton.disabled = false;
                        resendOtpButton.innerHTML = "Resend OTP";
                        return;
                    }
                    resendOtpButton.disabled = false;
                    resendOtpButton.innerHTML = "Resend OTP";
                } catch (err) {
                    Swal.fire('Error', 'Server error. Try again later.', 'error');
                    console.error(err);
                }
            });


            resetPasswordForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const otpBtn = document.getElementById('resetPasswordButton');
                otpBtn.disabled = true;
                otpBtn.textContent = 'Saving...';
                const id = document.getElementById('forgetPasswordId').value;
                const password = document.getElementById('currentPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;

                try {
                    const res = await fetch("{{ route('forget_password') }}", {
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: id,
                            password: password,
                            confirmPassword: confirmPassword,
                        })
                    });

                    const data = await res.json();


                    if (!(data.status)) {
                        Swal.fire('Error', data.message || 'Failed to change Password', 'error');
                        otpBtn.disabled = false;
                        otpBtn.textContent = 'Submit';
                        return;
                    }

                    if (data.status) {
                        Swal.fire('Success', data.message || 'Password Changed Successfully',
                            'success');
                        // otpBtn.disabled = false;
                        otpBtn.textContent = 'Submit';
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                        return;
                    }

                } catch (err) {
                    Swal.fire('Error', 'Server error. Try again later.', 'error');
                    console.error(err);
                }

                otpBtn.disabled = false;
                otpBtn.textContent = 'Submit';
            });

            switchToSignup.addEventListener('click', (e) => {
                e.preventDefault();
                showSignup();
            });

            switchToLogin.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    showLogin();
                });
            });

            switchToForgetPassword.addEventListener('click', (e) => {
                e.preventDefault();
                showforgetPassword();
            });

            // show password on click eye icon in the login form
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('loginPassword');
            const icon = togglePassword.querySelector('i');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // icon change
                if (type === 'password') {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            });

        });
    </script>

</body>

</html>

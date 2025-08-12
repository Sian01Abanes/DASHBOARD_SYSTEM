<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js/dist/umd/supabase.min.js"></script>
    <script defer src="google_login.js"></script>
</head>
<body>
    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-dashboard">
        <div class="row w-100 justify-content-center">
            <div class="col-md-5 col-lg-4">
                <!-- Login Page -->
                <div class="card shadow-lg mb-4 login-card">
                    <div class="card-body p-5">
                        <h2 class="fw-bold mb-2 text-dashboard text-center">Login</h2>
                         <form id="loginForm">
                            <div class="mb-3">
                                <label for="loginEmail" class="form-label">Email address</label>
                                <input type="email" class="form-control" id="loginEmail" name="email" placeholder="Enter email" required>
                            </div>
                            <div class="mb-3">
                                <label for="loginPassword" class="form-label">Password</label>
                                <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Enter password" required>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember">
                                    <label class="form-check-label" for="remember">Remember</label>
                                </div>
                                <a href="#" class="small text-dashboard">Forgot password</a>
                            </div>
                            <button type="submit" class="btn btn-dashboard w-100 mb-3">Sign in</button>
                            <button type="button" class="btn btn-outline-light w-100 mb-2 google-btn">
                                <img src="https://img.icons8.com/color/16/000000/google-logo.png" class="me-2">Continue with Google
                            </button>
                        </form>
                        <div class="text-center mt-3">
                            <span class="text-muted">Don't have an account?</span>
                            <a href="#register" class="text-dashboard" data-bs-toggle="tab">Sign up</a>
                        </div>
                    </div>
                </div>
                <!-- Register Page -->
                <div class="card shadow-lg register-card d-none">
                    <div class="card-body p-5 d-flex flex-column">
                        <h2 class="fw-bold mb-4 text-dashboard text-center">Create an account</h2>
                        <form id="registerForm" class="flex-grow-1 d-flex flex-column justify-content-start" autocomplete="off">
                            <div class="row mb-3">
                                <div class="col">
                                <input type="text" class="form-control" name="new_f_name" placeholder="First name" required autocomplete="off">
                                </div>
                                <div class="col">
                                    <input type="text" class="form-control" name="new_l_name" placeholder="Last name" required autocomplete="off">
                                </div>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" name="new_email" placeholder="Email" required autocomplete="off">
                            </div>
                            <div class="mb-3 position-relative">
                                <input type="password" class="form-control" name="new_password" placeholder="Enter your password" required autocomplete="new-password">
                                <span class="position-absolute top-50 end-0 translate-middle-y pe-3"><i class="bi bi-eye-slash"></i></span>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="terms">
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" class="text-dashboard">Terms & Conditions</a>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-dashboard w-100 mb-3">Create account</button>
                            <div class="d-flex justify-content-between mb-2">
                                <button type="button" class="btn btn-outline-light w-100 google-btn">
                                    <img src="https://img.icons8.com/color/16/000000/google-logo.png" class="me-2">Sign up with Google
                                </button>
                            </div>
                        </form>
                        <div class="text-center mt-auto pt-3">
                            <span class="text-muted">Already have an account? </span>
                            <a href="#login" class="text-dashboard" data-bs-toggle="tab">Log in</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle between login and register
        document.querySelectorAll('a[data-bs-toggle="tab"]').forEach(function(tab) {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector('.login-card').classList.toggle('d-none');
                document.querySelector('.register-card').classList.toggle('d-none');
            });
        });
    </script>
</body>
</html>

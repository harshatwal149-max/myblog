<?php include('header.php'); ?>
<link rel="stylesheet" href="assets/css/register.css">


<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
        <div class="col-md-5 col-sm-11 col-lg-4">

            <div class="card shadow register-card">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <div class="brand">🍎 FRUITKHA</div>
                        <p class="text-muted mb-0">Create your account</p>
                    </div>

                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="fullname" class="form-control" placeholder="Enter full name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Create password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-fruitkha">Register</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <small>
                            Already have an account?
                            <a href="login.php">Login</a>
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include('footer.php'); ?>

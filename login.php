<?php include('header.php'); ?>
	<link rel="stylesheet" href="assets/css/login.css">


<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
        <div class="col-md-4 col-sm-10">

            <div class="card shadow login-card">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <div class="brand">🍎 FRUITKHA</div>
                        <p class="text-muted mb-0">Login to your account</p>
                    </div>

                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-fruitkha">Login</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <small>
                            Don’t have an account?
                            <a href="register.php">Register</a>
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include('footer.php'); ?>

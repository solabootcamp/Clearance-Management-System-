<?php

require_once 'includes/functions.php';

if (current_user()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $username = trim(
        $_POST['username'] ?? ''
    );

    $password = $_POST['password'] ?? '';

    $s = $db->prepare(
        'SELECT
            id,
            username,
            password_hash,
            role,
            full_name
         FROM users
         WHERE username=?
         AND active=1'
    );

    $s->bind_param(
        's',
        $username
    );

    $s->execute();

    $u = $s
        ->get_result()
        ->fetch_assoc();

    if (
        $u &&
        password_verify(
            $password,
            $u['password_hash']
        )
    ) {

        login_user($u);

        audit('LOGIN');

        redirect('dashboard.php');

    }

    $error = 'Invalid username or password.';
}

$title = 'Login';
$base = '';

require 'includes/header.php';

?>

<!-- =========================================================
     LOGIN PAGE
     ========================================================= -->

<div class="login-page">

    <div class="login-wrapper">


        <!-- =================================================
             LOGIN CARD
             ================================================= -->

        <div class="login-card">

            <div class="login-logo-wrapper">

                <img
                    src="assets/images/wcu-logo.jpg"
                    alt="Wachemo University Logo"
                    class="login-logo"
                >

            </div>


            <div class="login-heading">

                <span class="login-label">
                    WACHEMO UNIVERSITY
                </span>

                <h1>
                    Welcome Back
                </h1>

                <p>
                    Sign in to access the Online Clearance System.
                </p>

            </div>


            <?php if ($error): ?>

                <div class="login-error">

                    <span class="error-icon">
                        !
                    </span>

                    <span>
                        <?= e($error) ?>
                    </span>

                </div>

            <?php endif; ?>


            <p class="subtext" style="text-align:center;margin:12px 0">New student? <a href="student_register.php">Apply for portal registration</a></p>

            <form
                method="post"
                class="login-form"
            >

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(csrf_token()) ?>"
                >


                <!-- Username -->

                <div class="login-form-group">

                    <label for="username">
                        Username
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            👤
                        </span>

                        <input
                            id="username"
                            name="username"
                            type="text"
                            placeholder="Enter your username"
                            autocomplete="username"
                            required
                            autofocus
                            value="<?= e($_POST['username'] ?? '') ?>"
                        >

                    </div>

                </div>


                <!-- Password -->

                <div class="login-form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            🔒
                        </span>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="passwordToggle"
                            aria-label="Show password"
                            title="Show password"
                        >
                            <span id="passwordIcon">
                                ◉
                            </span>
                        </button>

                    </div>

                </div>


                <!-- Login Button -->

                <button
                    type="submit"
                    class="login-submit"
                >

                    <span>
                        Login
                    </span>

                    <span class="login-arrow">
                        →
                    </span>

                </button>

            </form>


            <!-- Security Notice -->

            <div class="login-security">

                <span class="security-icon">
                    🔐
                </span>

                <div>

                    <strong>
                        Secure Login
                    </strong>

                    <p>
                        Your account information is protected.
                    </p>

                </div>

            </div>

        </div>


        <!-- =================================================
             LOGIN SIDE INFORMATION
             ================================================= -->

        <div class="login-side">

            <div class="login-side-content">

                <span class="login-side-label">
                    WCU ONLINE SERVICES
                </span>

                <h2>
                    Manage Your Clearance
                    <span>Digitally.</span>
                </h2>

                <p>
                    Access your student clearance information,
                    monitor progress, and interact with the
                    university clearance workflow from one
                    centralized platform.
                </p>


                <div class="login-features">

                    <div class="login-feature">

                        <span>
                            ✓
                        </span>

                        <div>

                            <strong>
                                Online Clearance
                            </strong>

                            <small>
                                Manage clearance requests digitally.
                            </small>

                        </div>

                    </div>


                    <div class="login-feature">

                        <span>
                            ✓
                        </span>

                        <div>

                            <strong>
                                Track Progress
                            </strong>

                            <small>
                                Monitor clearance status and remarks.
                            </small>

                        </div>

                    </div>


                    <div class="login-feature">

                        <span>
                            ✓
                        </span>

                        <div>

                            <strong>
                                Secure Access
                            </strong>

                            <small>
                                Role-based access for authorized users.
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     PASSWORD SHOW / HIDE
     ========================================================= -->

<script>

    const passwordInput =
        document.getElementById('password');

    const passwordToggle =
        document.getElementById('passwordToggle');

    const passwordIcon =
        document.getElementById('passwordIcon');


    if (
        passwordInput &&
        passwordToggle
    ) {

        passwordToggle.addEventListener(
            'click',
            function () {

                if (
                    passwordInput.type === 'password'
                ) {

                    passwordInput.type = 'text';

                    passwordIcon.textContent = '◉';

                    passwordToggle.setAttribute(
                        'aria-label',
                        'Hide password'
                    );

                    passwordToggle.setAttribute(
                        'title',
                        'Hide password'
                    );

                } else {

                    passwordInput.type = 'password';

                    passwordIcon.textContent = '◉';

                    passwordToggle.setAttribute(
                        'aria-label',
                        'Show password'
                    );

                    passwordToggle.setAttribute(
                        'title',
                        'Show password'
                    );

                }

            }
        );

    }


if ( window.history.replaceState ) {
  window.history.replaceState( null, null, window.location.href );
}

</script>


<?php

require 'includes/footer.php';

?>
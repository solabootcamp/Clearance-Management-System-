<?php

?>

</main>

<!-- =========================================================
     FOOTER
     ========================================================= -->

<footer class="site-footer">

    <div class="footer-main">

        <div class="footer-container">


            <!-- =================================================
                 UNIVERSITY BRAND
                 ================================================= -->

            <div class="footer-brand">

                <a
                    href="<?= $base ?? '../' ?>index.php"
                    class="footer-logo-link"
                >

                    <img
                        src="<?= $base ?? '../' ?>assets/images/wcu-logo.jpg"
                        alt="Wachemo University Logo"
                        class="footer-logo"
                    >

                    <div class="footer-brand-text">

                        <h3>
                            WACHEMO UNIVERSITY
                        </h3>

                        <span>
                            Online Clearance System
                        </span>
                        <div class="university-motto">
                Let Your Light Shine in the Society!
            </div>

                    </div>

                </a>


                <p class="footer-description">

                    A centralized web-based student clearance
                    management platform designed to make the
                    clearance process more organized, accessible,
                    and efficient.

                </p>


                <div class="footer-status">

                    <span class="footer-status-dot"></span>

                    System Online

                </div>

            </div>


            <!-- =================================================
                 QUICK LINKS
                 ================================================= -->

            <div class="footer-column">

                <h4>
                    Quick Links
                </h4>

                <ul>

                    <li>

                        <a
                            href="<?= $base ?? '../' ?>index.php"
                        >
                            Home
                        </a>

                    </li>


                    <li>

                        <a
                            href="<?= $base ?? '../' ?>dashboard.php"
                        >
                            Dashboard
                        </a>

                    </li>


                    <li>

                        <a
                            href="<?= $base ?? '../' ?>change_password.php"
                        >
                            Change Password
                        </a>

                    </li>


                    <li>

                        <a
                            href="<?= $base ?? '../' ?>logout.php"
                        >
                            Logout
                        </a>

                    </li>

                </ul>

            </div>


            <!-- =================================================
                 SYSTEM FEATURES
                 ================================================= -->

            <div class="footer-column">

                <h4>
                    System
                </h4>

                <ul>

                    <li>
                        <a href="<?= $base ?? '../' ?>student/clearance.php">
                            Student Clearance
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?? '../' ?>student/profile.php">
                            Student Profile
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?? '../' ?>officer/review.php">
                            Clearance Reviews
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?? '../' ?>registrar/reports.php">
                            Reports
                        </a>
                    </li>

                </ul>

            </div>


            <!-- =================================================
                 SYSTEM INFORMATION
                 ================================================= -->

            <div class="footer-column footer-info">

                <h4>
                    System Information
                </h4>

                <div class="footer-info-item">

                    <span class="footer-info-icon">
                        🔒
                    </span>

                    <div>

                        <strong>
                            Secure Access
                        </strong>

                        <small>
                            Protected user accounts
                        </small>

                    </div>

                </div>


                <div class="footer-info-item">

                    <span class="footer-info-icon">
                        ✓
                    </span>

                    <div>

                        <strong>
                            Digital Clearance
                        </strong>

                        <small>
                            Centralized online workflow
                        </small>

                    </div>

                </div>


                <div class="footer-info-item">

                    <span class="footer-info-icon">
                        ◉
                    </span>

                    <div>

                        <strong>
                            Online Tracking
                        </strong>

                        <small>
                            Monitor clearance progress
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
         FOOTER BOTTOM
         ========================================================= -->

    <div class="footer-bottom">

        <div class="footer-bottom-container">

            <div class="copyright">

                © <?= date('Y') ?>

                <strong>
                    Wachemo University
                </strong>

                . All rights reserved.

            </div>


            <div class="footer-bottom-links">

                <span>
                    WCU Online Clearance
                </span>

                <span class="footer-separator">
                    •
                </span>

                <span>
                    Student Services
                </span>

            </div>

        </div>

    </div>

</footer>


<!-- =========================================================
     BACK TO TOP
     ========================================================= -->

<button
    type="button"
    id="backToTop"
    class="back-to-top"
    aria-label="Back to top"
>
    ↑
</button>


<script>

    const backToTop =
        document.getElementById('backToTop');


    window.addEventListener(
        'scroll',
        function () {

            if (window.scrollY > 350) {

                backToTop.classList.add('show');

            } else {

                backToTop.classList.remove('show');

            }

        }
    );


    backToTop.addEventListener(
        'click',
        function () {

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        }
    );

</script>


<script src="<?= $base ?? '../' ?>assets/js/app.js"></script>

</body>

</html>
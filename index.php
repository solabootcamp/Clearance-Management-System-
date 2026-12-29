<?php

require_once 'includes/functions.php';

if (current_user()) {
    redirect('dashboard.php');
}

$title = 'WCU Online Clearance';
$base = '';

require 'includes/header.php';

?>

<!-- =========================================================
     HERO SECTION
     ========================================================= -->

<section class="landing-hero reveal-hero">

    <div class="hero-content">

        <div class="hero-badge">
            WACHEMO UNIVERSITY
        </div>

        <h1>
            Online Student
            <span>Clearance System</span>
        </h1>

        <p class="hero-description">
            A centralized digital platform that makes student clearance
            easier, faster, more transparent, and accessible through
            a secure web-based system.
        </p>

        <div class="hero-actions">

            <a
                href="login.php"
                class="landing-btn primary"
            >
                Login to System
            </a>

            <a
                href="#features"
                class="landing-btn secondary"
            >
                Explore System
            </a>

        </div>

        <div class="hero-note">

            <span class="status-dot"></span>

            Secure • Centralized • Web-Based

        </div>

    </div>


    <div class="hero-visual">

        <div class="hero-logo-card">

            <div class="hero-logo-glow"></div>

            <img
                src="assets/images/wcu-logo.jpg"
                alt="Wachemo University Logo"
                class="hero-logo"
            >

            <h3>
                Wachemo University
            </h3>

            <p>
                Student Clearance Management
            </p>

        </div>

    </div>

</section>


<!-- =========================================================
     INTRODUCTION
     ========================================================= -->

<section class="landing-section intro-section reveal">

    <div class="section-heading">

        <span class="section-label">
            ABOUT THE SYSTEM
        </span>

        <h2>
            A Better Way to Manage Student Clearance
        </h2>

        <p>
            The Wachemo University Online Clearance System provides
            a centralized platform for managing student clearance
            requests and coordinating clearance activities between
            students, university offices, officers, and registrar staff.
        </p>

    </div>

</section>


<!-- =========================================================
     FEATURES
     ========================================================= -->

<section
    class="landing-section features-section reveal"
    id="features"
>

    <div class="section-heading">

        <span class="section-label">
            SYSTEM FEATURES
        </span>

        <h2>
            Everything You Need for Clearance Management
        </h2>

        <p>
            The system brings important clearance activities together
            in one organized platform.
        </p>

    </div>


    <div class="feature-grid">

        <div class="feature-card">

            <div class="feature-icon">
                ✓
            </div>

            <h3>
                Online Clearance
            </h3>

            <p>
                Students can submit and monitor their clearance
                requests through the online system without relying
                on unnecessary paper-based processes.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                ◉
            </div>

            <h3>
                Clearance Tracking
            </h3>

            <p>
                Students can view the status of their clearance and
                identify which offices have completed or are still
                processing their requests.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                ▣
            </div>

            <h3>
                Office Management
            </h3>

            <p>
                Authorized officers can review clearance items,
                provide remarks, and update the status of student
                clearance requests.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                ◈
            </div>

            <h3>
                Student Management
            </h3>

            <p>
                Authorized registrar staff can manage student
                information and access clearance-related records.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                ⇄
            </div>

            <h3>
                Material Lending
            </h3>

            <p>
                Offices can manage materials and lending records
                associated with students during the clearance process.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                🔒
            </div>

            <h3>
                Secure Access
            </h3>

            <p>
                User authentication, role-based access, password
                protection, and security controls help protect
                system information.
            </p>

        </div>

    </div>

</section>


<!-- =========================================================
     HOW IT WORKS
     ========================================================= -->

<section class="landing-section process-section reveal">

    <div class="section-heading">

        <span class="section-label">
            HOW IT WORKS
        </span>

        <h2>
            Simple Clearance Process
        </h2>

        <p>
            The system organizes the clearance process into clear
            and manageable steps.
        </p>

    </div>


    <div class="process-grid">

        <div class="process-card">

            <div class="process-number">
                01
            </div>

            <h3>
                Login
            </h3>

            <p>
                Sign in using your authorized university account.
            </p>

        </div>


        <div class="process-card">

            <div class="process-number">
                02
            </div>

            <h3>
                Start Clearance
            </h3>

            <p>
                Submit your online clearance request through the
                student dashboard.
            </p>

        </div>


        <div class="process-card">

            <div class="process-number">
                03
            </div>

            <h3>
                Office Review
            </h3>

            <p>
                Relevant university offices review the student's
                clearance requirements.
            </p>

        </div>


        <div class="process-card">

            <div class="process-number">
                04
            </div>

            <h3>
                Track Progress
            </h3>

            <p>
                Monitor clearance status and office remarks from
                the dashboard.
            </p>

        </div>


        <div class="process-card">

            <div class="process-number">
                05
            </div>

            <h3>
                Completion
            </h3>

            <p>
                Once the required clearance activities are completed,
                the clearance request reaches its final status.
            </p>

        </div>

    </div>

</section>


<!-- =========================================================
     USER ROLES
     ========================================================= -->

<section class="landing-section roles-section reveal">

    <div class="section-heading">

        <span class="section-label">
            USER ROLES
        </span>

        <h2>
            Designed for Different University Users
        </h2>

        <p>
            Each user receives access to functions appropriate to
            their role in the clearance process.
        </p>

    </div>


    <div class="roles-grid">

        <div class="role-card">

            <div class="role-icon">
                👨‍🎓
            </div>

            <h3>
                Students
            </h3>

            <p>
                Submit clearance requests, monitor progress,
                view remarks, and manage their profile information.
            </p>

        </div>


        <div class="role-card">

            <div class="role-icon">
                👨‍💼
            </div>

            <h3>
                Officers
            </h3>

            <p>
                Review clearance requests, update clearance status,
                manage materials, and manage lending records.
            </p>

        </div>


        <div class="role-card">

            <div class="role-icon">
                👨‍💻
            </div>

            <h3>
                Registrar Staff
            </h3>

            <p>
                Manage student records, monitor clearance activities,
                and access reports.
            </p>

        </div>

    </div>

</section>


<!-- =========================================================
     BENEFITS
     ========================================================= -->

<section class="landing-section benefits-section reveal">

    <div class="benefits-content">

        <div class="benefits-text">

            <span class="section-label">
                WHY USE THE SYSTEM?
            </span>

            <h2>
                Making University Clearance More Efficient
            </h2>

            <p>
                The online clearance platform provides a centralized
                environment for managing clearance information and
                communication between students and responsible offices.
            </p>

            <div class="benefit-list">

                <div class="benefit-item">

                    <span class="benefit-check">
                        ✓
                    </span>

                    <div>

                        <strong>
                            Centralized Information
                        </strong>

                        <p>
                            Clearance information is organized in
                            one digital platform.
                        </p>

                    </div>

                </div>


                <div class="benefit-item">

                    <span class="benefit-check">
                        ✓
                    </span>

                    <div>

                        <strong>
                            Better Visibility
                        </strong>

                        <p>
                            Students can follow the progress of
                            their clearance requests.
                        </p>

                    </div>

                </div>


                <div class="benefit-item">

                    <span class="benefit-check">
                        ✓
                    </span>

                    <div>

                        <strong>
                            Organized Workflow
                        </strong>

                        <p>
                            Officers can process clearance items
                            according to their responsibilities.
                        </p>

                    </div>

                </div>


                <div class="benefit-item">

                    <span class="benefit-check">
                        ✓
                    </span>

                    <div>

                        <strong>
                            Digital Records
                        </strong>

                        <p>
                            Clearance activities can be managed
                            through structured digital records.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <div class="benefits-panel">

            <div class="benefits-panel-inner">

                <div class="panel-icon">
                    🔐
                </div>

                <h3>
                    Secure & Organized
                </h3>

                <p>
                    Access to the system is controlled according
                    to user roles and authenticated accounts.
                </p>

                <div class="security-item">

                    <span>
                        ✓
                    </span>

                    Authenticated access

                </div>

                <div class="security-item">

                    <span>
                        ✓
                    </span>

                    Role-based permissions

                </div>

                <div class="security-item">

                    <span>
                        ✓
                    </span>

                    Protected passwords

                </div>

                <div class="security-item">

                    <span>
                        ✓
                    </span>

                    Organized records

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     FAQ
     ========================================================= -->

<section class="landing-section faq-section reveal">

    <div class="section-heading">

        <span class="section-label">
            FAQ
        </span>

        <h2>
            Frequently Asked Questions
        </h2>

    </div>


    <div class="faq-list">

        <details class="faq-item">

            <summary>
                What is the WCU Online Clearance System?
            </summary>

            <p>
                It is a web-based platform designed to manage
                student clearance activities between students,
                university offices, officers, and registrar staff.
            </p>

        </details>


        <details class="faq-item">

            <summary>
                Who can use the system?
            </summary>

            <p>
                The system provides different functions for students,
                clearance officers, and authorized registrar staff.
            </p>

        </details>


        <details class="faq-item">

            <summary>
                Can students track their clearance?
            </summary>

            <p>
                Yes. Students can access their dashboard to view
                their clearance progress, statuses, and available
                office remarks.
            </p>

        </details>


        <details class="faq-item">

            <summary>
                Is my account protected?
            </summary>

            <p>
                The system uses authenticated user accounts and
                role-based access to control access to system
                functions.
            </p>

        </details>

    </div>

</section>


<!-- =========================================================
     CONTACT & SUPPORT
     ========================================================= -->

<section
    class="landing-section contact-section reveal"
    id="contact"
>

    <div class="section-heading">

        <span class="section-label">
            CONTACT & SUPPORT
        </span>

        <h2>
            We Are Here to Help
        </h2>

        <p>
            Get in touch with Wachemo University or report a problem
            related to the Online Clearance System. You can also follow
            the university through its official online channels.
        </p>

    </div>


    <div class="contact-grid">

        <div class="contact-card reveal">

            <div class="contact-card-icon">☎</div>

            <div>
                <span class="contact-card-label">Phone</span>
                <h3>+251 465551910</h3>
                <p>Wachemo University main contact line.</p>
            </div>

            <a
                href="tel:+251465551910"
                class="contact-link"
            >
                Call University
                <span>→</span>
            </a>

        </div>


        <div class="contact-card reveal">

            <div class="contact-card-icon">✉</div>

            <div>
                <span class="contact-card-label">General Information</span>
                <h3>info@wcu.edu.et</h3>
                <p>Contact the university for general information and assistance.</p>
            </div>

            <a
                href="mailto:info@wcu.edu.et"
                class="contact-link"
            >
                Send Email
                <span>→</span>
            </a>

        </div>


        <div class="contact-card reveal">

            <div class="contact-card-icon">▣</div>

            <div>
                <span class="contact-card-label">ICT Directorate</span>
                <h3>ict2@wcu.edu.et</h3>
                <p>For technical and system-related assistance.</p>
            </div>

            <a
                href="mailto:ict2@wcu.edu.et"
                class="contact-link"
            >
                Contact ICT
                <span>→</span>
            </a>

        </div>


        <div class="contact-card reveal">

            <div class="contact-card-icon">✓</div>

            <div>
                <span class="contact-card-label">Registrar Office</span>
                <h3>registrar@wcu.edu.et</h3>
                <p>For student records and registrar-related matters.</p>
            </div>

            <a
                href="mailto:registrarpos@wcu.edu.et"
                class="contact-link"
            >
                Contact Registrar
                <span>→</span>
            </a>

        </div>

    </div>


    <div class="contact-support-panel reveal">

        <div class="contact-support-content">

            <span class="section-label">
                ONLINE SUPPORT
            </span>

            <h3>
                Having a Problem With Your Clearance?
            </h3>

            <p>
                Submit a support request for login problems, clearance
                issues, account problems, or other system concerns.
            </p>

            <a
                href="contact.php"
                class="landing-btn primary"
            >
                Contact Support
            </a>

        </div>


        <div class="contact-support-badge">
            <span class="support-pulse"></span>
            System Support Available
        </div>

    </div>


    <div class="social-section reveal">

        <div class="social-heading">
            <span class="section-label">FOLLOW WACHEMO UNIVERSITY</span>
            <h3>Stay Connected With WCU</h3>
            <p>Visit the university's official online channels for news, announcements, and updates.</p>
        </div>

        <div class="social-links">

            <a
                href="https://www.facebook.com/WachemoUniversity2008/"
                target="_blank"
                rel="noopener noreferrer"
                class="social-link facebook"
                aria-label="Wachemo University on Facebook"
                title="Facebook"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M14 8h3V4h-3c-3.31 0-5 1.69-5 5v3H6v4h3v8h4v-8h3l1-4h-4V9c0-.67.33-1 1-1z"/>
                </svg>
                <span>Facebook</span>
            </a>

            <a
                href="https://et.linkedin.com/company/wachemo-university"
                target="_blank"
                rel="noopener noreferrer"
                class="social-link linkedin"
                aria-label="Wachemo University on LinkedIn"
                title="LinkedIn"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 3.5A2.5 2.5 0 1 1 5 8.5a2.5 2.5 0 0 1 0-5zM3 9h4v12H3V9zm6 0h3.8v1.64h.05C13.38 9.67 14.73 8.5 17 8.5c4.05 0 4.8 2.67 4.8 6.15V21H18v-5.63c0-1.34-.02-3.07-1.87-3.07-1.88 0-2.17 1.47-2.17 2.98V21H10V9z"/>
                </svg>
                <span>LinkedIn</span>
            </a>

            <a
                href="https://www.wcu.edu.et/"
                target="_blank"
                rel="noopener noreferrer"
                class="social-link website"
                aria-label="Wachemo University official website"
                title="Official Website"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M3 12h18M12 3c2.4 2.5 3.6 5.5 3.6 9S14.4 18.5 12 21c-2.4-2.5-3.6-5.5-3.6-9S9.6 5.5 12 3z" fill="none" stroke="currentColor" stroke-width="2"/>
                </svg>
                <span>Official Website</span>
            </a>

        </div>

    </div>

</section>


<!-- =========================================================
     FINAL CALL TO ACTION
     ========================================================= -->

<section class="landing-cta reveal">

    <div class="cta-content">

        <div class="cta-logo">

            <img
                src="assets/images/wcu-logo.jpg"
                alt="Wachemo University"
            >

        </div>

        <h2>
            Ready to Manage Your Clearance?
        </h2>

        <p>
            Access the Wachemo University Online Clearance System
            and continue your clearance process digitally.
        </p>

        <a
            href="login.php"
            class="landing-btn cta-btn"
        >
            Login to Clearance System
        </a>

    </div>

</section>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const revealItems = document.querySelectorAll('.reveal');

        if (!('IntersectionObserver' in window)) {
            revealItems.forEach(function (item) {
                item.classList.add('revealed');
            });
            return;
        }

        const observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        revealItems.forEach(function (item) {
            observer.observe(item);
        });
    });
</script>

<?php

require 'includes/footer.php';

?>


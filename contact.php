<?php

require_once 'includes/functions.php';

$title = 'Contact Us';
$base = '';
$error = '';
$success = '';

$u = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $priority = trim($_POST['priority'] ?? 'MEDIUM');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($u) {

        $name = $u['full_name'] ?? '';
        $email = $u['email'] ?? $email;
        $user_id = (int) ($u['id'] ?? 0);
        $role = $u['role'] ?? 'USER';

    } else {

        $user_id = null;
        $role = 'VISITOR';

    }


    if (
        !$name ||
        !$email ||
        !$category ||
        !$subject ||
        !$message
    ) {

        $error = 'Please complete all required fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } elseif (
        !in_array(
            $priority,
            [
                'LOW',
                'MEDIUM',
                'HIGH',
                'URGENT'
            ],
            true
        )
    ) {

        $error = 'Invalid priority selected.';

    } else {

        $q = $db->prepare(
            'INSERT INTO support_messages
            (
                user_id,
                name,
                email,
                phone,
                role,
                category,
                priority,
                subject,
                message
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );


        if (!$q) {

            $error = 'Unable to prepare the support request. Please try again.';

        } else {

            $q->bind_param(
                'issssssss',
                $user_id,
                $name,
                $email,
                $phone,
                $role,
                $category,
                $priority,
                $subject,
                $message
            );


            if ($q->execute()) {

                if ($u) {

                    audit(
                        'CREATE_SUPPORT_MESSAGE',
                        'support',
                        (string) $q->insert_id,
                        'User submitted a system support request'
                    );

                }

                $success = 'Your message has been submitted successfully. Our administrator will review it.';

                $_POST = [];

            } else {

                $error = 'Unable to submit your message. Please try again.';

            }

            $q->close();

        }

    }

}

require 'includes/header.php';

?>


<div class="page-head">

    <div>

        <h1>
            Contact Us
        </h1>

        <div class="subtext">
            Contact the Wachemo University Clearance Management System support team.
        </div>

    </div>

</div>


<?php if ($error): ?>

    <div class="alert danger">

        <?= e($error) ?>

    </div>

<?php endif; ?>


<?php if ($success): ?>

    <div class="alert success">

        <?= e($success) ?>

    </div>

<?php endif; ?>


<div class="grid">


    <!-- =====================================================
         CONTACT INFORMATION
         ===================================================== -->

    <div class="card">

        <h2>
            Contact Information
        </h2>


        <p>
            If you are experiencing a problem with the clearance
            management system, please contact the system administrator.
        </p>


        <div class="form-group">

            <strong>
                University
            </strong>

            <div>
                Wachemo University
            </div>

        </div>


        <div class="form-group">

            <strong>
                System
            </strong>

            <div>
                Clearance Management System
            </div>

        </div>


        <div class="form-group">

            <strong>
                Support
            </strong>

            <div>
                System Administrator
            </div>

        </div>


        <div class="form-group">

            <strong>
                Email
            </strong>

            <div>
                support@wcu.edu.et
            </div>

        </div>


        <div class="form-group">

            <strong>
                Phone
            </strong>

            <div>
                +251765433346
            </div>

        </div>

    </div>


    <!-- =====================================================
         SUPPORT FORM
         ===================================================== -->

    <div class="card">

        <h2>

            <?= $u
                ? 'Report a System Problem'
                : 'Send Us a Message'
            ?>

        </h2>


        <form method="post">


            <!-- CSRF TOKEN -->

            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrf_token()) ?>"
            >


            <?php if (!$u): ?>


                <!-- VISITOR NAME -->

                <div class="form-group">

                    <label>
                        Name *
                    </label>

                    <input
                        type="text"
                        name="name"
                        required
                        value="<?= e($_POST['name'] ?? '') ?>"
                    >

                </div>


                <!-- VISITOR EMAIL -->

                <div class="form-group">

                    <label>
                        Email *
                    </label>

                    <input
                        type="email"
                        name="email"
                        required
                        value="<?= e($_POST['email'] ?? '') ?>"
                    >

                </div>


                <!-- VISITOR PHONE -->

                <div class="form-group">

                    <label>
                        Phone
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="<?= e($_POST['phone'] ?? '') ?>"
                    >

                </div>


            <?php else: ?>


                <!-- LOGGED-IN USER NAME -->

                <div class="form-group">

                    <label>
                        Name
                    </label>

                    <input
                        type="text"
                        value="<?= e($u['full_name'] ?? '') ?>"
                        readonly
                    >

                </div>


                <!-- LOGGED-IN USER EMAIL -->

                <div class="form-group">

                    <label>
                        Email *
                    </label>

                    <input
                        type="email"
                        name="email"
                        required
                        value="<?= e(
                            $u['email']
                            ?? ($_POST['email'] ?? '')
                        ) ?>"
                        <?= !empty($u['email']) ? 'readonly' : '' ?>
                    >

                </div>


            <?php endif; ?>


            <!-- CATEGORY -->

            <div class="form-group">

                <label>
                    Category *
                </label>


                <select
                    name="category"
                    required
                >

                    <option value="">
                        Select problem category
                    </option>


                    <option
                        value="Login Problem"
                        <?= (
                            ($_POST['category'] ?? '')
                            === 'Login Problem'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Login Problem
                    </option>


                    <option
                        value="Clearance Problem"
                        <?= (
                            ($_POST['category'] ?? '')
                            === 'Clearance Problem'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Clearance Problem
                    </option>


                    <option
                        value="Account Problem"
                        <?= (
                            ($_POST['category'] ?? '')
                            === 'Account Problem'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Account Problem
                    </option>


                    <option
                        value="Officer/Office Problem"
                        <?= (
                            ($_POST['category'] ?? '')
                            === 'Officer/Office Problem'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Officer / Office Problem
                    </option>


                    <option
                        value="System Error"
                        <?= (
                            ($_POST['category'] ?? '')
                            === 'System Error'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        System Error
                    </option>


                    <option
                        value="Missing Information"
                        <?= (
                            ($_POST['category'] ?? '')
                            === 'Missing Information'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Missing Information
                    </option>


                    <option
                        value="Other"
                        <?= (
                            ($_POST['category'] ?? '')
                            === 'Other'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Other
                    </option>

                </select>

            </div>


            <!-- PRIORITY -->

            <div class="form-group">

                <label>
                    Priority
                </label>


                <select
                    name="priority"
                >

                    <option
                        value="LOW"
                        <?= (
                            ($_POST['priority'] ?? 'MEDIUM')
                            === 'LOW'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Low
                    </option>


                    <option
                        value="MEDIUM"
                        <?= (
                            ($_POST['priority'] ?? 'MEDIUM')
                            === 'MEDIUM'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Medium
                    </option>


                    <option
                        value="HIGH"
                        <?= (
                            ($_POST['priority'] ?? '')
                            === 'HIGH'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        High
                    </option>


                    <option
                        value="URGENT"
                        <?= (
                            ($_POST['priority'] ?? '')
                            === 'URGENT'
                        )
                            ? 'selected'
                            : ''
                        ?>
                    >
                        Urgent
                    </option>

                </select>

            </div>


            <!-- SUBJECT -->

            <div class="form-group">

                <label>
                    Subject *
                </label>


                <input
                    type="text"
                    name="subject"
                    required
                    value="<?= e($_POST['subject'] ?? '') ?>"
                >

            </div>


            <!-- MESSAGE -->

            <div class="form-group">

                <label>
                    Message *
                </label>


                <textarea
                    name="message"
                    rows="7"
                    required
                ><?= e($_POST['message'] ?? '') ?></textarea>

            </div>


            <!-- SUBMIT -->

            <button
                type="submit"
                class="btn"
            >
                Send Message
            </button>


        </form>

    </div>

</div>


<?php

require 'includes/footer.php';

?>


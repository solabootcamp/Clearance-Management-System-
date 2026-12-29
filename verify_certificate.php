<?php

require_once 'includes/functions.php';

$token = trim(
    $_GET['token'] ?? ''
);

$certificate = null;

if ($token !== '') {

    $stmt = $db->prepare(
        "SELECT
            cr.id,
            cr.student_id,
            cr.status,
            cr.final_approved_at,
            cr.final_decision,
            cr.final_remark,
            cr.certificate_token,
            cr.certificate_number,
            cr.certificate_status,
            cr.certificate_issued_at,
            cr.certificate_revoke_reason,
            s.first_name,
            s.middle_name,
            s.last_name,
            s.department,
            s.academic_year,
            u.full_name AS approved_by
        FROM clearance_requests cr
        JOIN students s
            ON s.student_id = cr.student_id
        LEFT JOIN users u
            ON u.id = cr.final_approved_by
        WHERE cr.certificate_token = ?
        LIMIT 1"
    );

    $stmt->bind_param(
        's',
        $token
    );

    $stmt->execute();

    $certificate = $stmt->get_result()->fetch_assoc();
}

$valid = (
    $certificate
    && $certificate['status'] === 'COMPLETED'
    && in_array(($certificate['final_decision'] ?? 'PENDING'), ['APPROVED', 'FREE'], true)
    && !empty($certificate['final_approved_at'])
    && ($certificate['certificate_status'] ?? '') === 'CURRENT'
);

$revoked = (
    $certificate
    && ($certificate['certificate_status'] ?? '') === 'REVOKED'
);

?>

<!doctype html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        Certificate Verification
    </title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>

<body>

    <main
        style="
            max-width:760px;
            margin:50px auto;
            padding:20px;
        "
    >

        <div class="card">

            <div class="center">

                <img
                    src="assets/images/wcu-logo.jpg"
                    alt="WCU"
                    style="width:90px"
                >

                <h1>
                    Wachemo University
                </h1>

                <h2>
                    Clearance Certificate Verification
                </h2>

            </div>

            <?php if ($valid): ?>

                <div class="alert success">

                    <strong>
                        VALID CURRENT CERTIFICATE
                    </strong>

                    <br>

                    This certificate is registered and currently valid.

                </div>

            <?php elseif ($revoked): ?>

                <div class="alert danger">

                    <strong>
                        CERTIFICATE REVOKED
                    </strong>

                    <br>

                    This certificate exists but is not currently valid.

                    <?= e($certificate['certificate_revoke_reason'] ?? '') ?>

                </div>

            <?php elseif ($certificate): ?>

                <div class="alert warning">

                    <strong>
                        CERTIFICATE PREVIEW — NOT YET VALID
                    </strong>

                    <br>

                    The clearance has not yet received a valid final Registrar decision,
                    or the official certificate has not been issued.

                    This preview is not an official clearance certificate.

                </div>

            <?php else: ?>

                <div class="alert danger">

                    <strong>
                        INVALID OR UNVERIFIABLE CERTIFICATE
                    </strong>

                    <br>

                    The certificate token was not found.

                </div>

            <?php endif; ?>

            <?php if ($certificate): ?>

                <table>

                    <tr>

                        <th>
                            Certificate Number
                        </th>

                        <td>
                            <?= e($certificate['certificate_number'] ?? '-') ?>
                        </td>

                    </tr>

                    <tr>

                        <th>
                            Verification Status
                        </th>

                        <td>
                            <?= $valid
                                ? 'VALID / CURRENT'
                                : (
                                    $revoked
                                        ? 'REVOKED'
                                        : 'PREVIEW / NOT YET VALID'
                                )
                            ?>
                        </td>

                    </tr>

                    <tr>
                        <th>Registrar Decision</th>
                        <td>
                            <?= e($certificate['final_decision'] ?? 'PENDING') ?>
                            <?= !empty($certificate['final_remark']) ? ' — ' . e($certificate['final_remark']) : '' ?>
                        </td>
                    </tr>

                    <tr>

                        <th>
                            Clearance Request
                        </th>

                        <td>
                            #<?= (int) $certificate['id'] ?>
                        </td>

                    </tr>

                    <tr>

                        <th>
                            Student
                        </th>

                        <td>
                            <?= e(
                                $certificate['first_name']
                                . ' '
                                . $certificate['middle_name']
                                . ' '
                                . $certificate['last_name']
                            ) ?>
                        </td>

                    </tr>

                    <tr>

                        <th>
                            Student ID
                        </th>

                        <td>
                            <?= e($certificate['student_id']) ?>
                        </td>

                    </tr>

                    <tr>

                        <th>
                            Department
                        </th>

                        <td>
                            <?= e($certificate['department']) ?>
                        </td>

                    </tr>

                    <tr>

                        <th>
                            Academic Year
                        </th>

                        <td>
                            <?= e($certificate['academic_year']) ?>
                        </td>

                    </tr>

                </table>

            <?php endif; ?>

            <p class="center">

                <a
                    class="btn secondary"
                    href="index.php"
                >
                    Back to System
                </a>

            </p>

        </div>

    </main>

</body>

</html>

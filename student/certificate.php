<?php

require_once '../includes/functions.php';

require_roles(['STUDENT']);

$base = '../';

$st = student_for_user(
    (int) current_user()['id']
);

$id = (int) (
    $_GET['id'] ?? 0
);

$q = $db->prepare(
    'SELECT
        cr.*,
        u.full_name AS final_name
    FROM clearance_requests cr
    LEFT JOIN users u
        ON u.id = cr.final_approved_by
    WHERE cr.id = ?
        AND cr.student_id = ?'
);

$q->bind_param(
    'is',
    $id,
    $st['student_id']
);

$q->execute();

$cr = $q->get_result()->fetch_assoc();

if (!$cr) {

    http_response_code(404);

    exit('Clearance record not found.');
}

// Every submitted clearance request has a viewable certificate page.
// Before completion it is clearly marked as a PREVIEW and is not an official certificate.

$token = trim(
    (string) ($cr['certificate_token'] ?? '')
);

if ($token === '') {

    $token = bin2hex(
        random_bytes(24)
    );

    $certificateNumber = 'WCU-CLR-'
        . date('Y')
        . '-'
        . str_pad(
            (string) $id,
            6,
            '0',
            STR_PAD_LEFT
        );

    $update = $db->prepare(
        "UPDATE clearance_requests
         SET certificate_token = ?,
             certificate_number = ?
         WHERE id = ?
             AND (
                 certificate_token IS NULL
                 OR certificate_token = ''
             )"
    );

    $update->bind_param(
        'ssi',
        $token,
        $certificateNumber,
        $id
    );

    $update->execute();

    $cr['certificate_token'] = $token;

    $cr['certificate_number'] = $certificateNumber;
}

$official = (
    ($cr['certificate_status'] ?? 'NOT_ISSUED') === 'CURRENT'
    && $cr['status'] === 'COMPLETED'
    && in_array(($cr['final_decision'] ?? 'PENDING'), ['APPROVED', 'FREE'], true)
    && !empty($cr['final_approved_by'])
    && !empty($cr['final_approved_at'])
);

if (($cr['certificate_status'] ?? '') === 'REVOKED') {

    $official = false;
}

$itemsQ = $db->prepare(
    'SELECT
        ci.status,
        ci.remark,
        o.name
    FROM clearance_items ci
    JOIN offices o
        ON o.id = ci.office_id
    WHERE ci.clearance_id = ?
    ORDER BY o.sort_order'
);

$itemsQ->bind_param(
    'i',
    $id
);

$itemsQ->execute();

$items = $itemsQ->get_result()->fetch_all(
    MYSQLI_ASSOC
);

$total = count($items);

$approved = 0;

foreach ($items as $item) {

    if (($item['status'] ?? '') === 'APPROVED') {

        $approved++;
    }
}

$progress = $total
    ? (int) round(($approved / $total) * 100)
    : 0;

$scheme = (
    !empty($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== 'off'
)
    ? 'https'
    : 'http';

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

$script = str_replace(
    '\\',
    '/',
    $_SERVER['SCRIPT_NAME'] ?? '/student/certificate.php'
);

$appPath = preg_replace(
    '~/student/certificate\.php$~',
    '',
    $script
);

$verifyUrl = $scheme
    . '://'
    . $host
    . rtrim($appPath, '/')
    . '/verify_certificate.php?token='
    . rawurlencode($token);

$qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&format=png&data='
    . rawurlencode($verifyUrl);

$statusLabel = $official
    ? 'VALID / CURRENT'
    : (
        ($cr['certificate_status'] ?? '') === 'REVOKED'
            ? 'REVOKED'
            : 'PREVIEW / NOT YET VALID'
    );

?>

<!doctype html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width,initial-scale=1"
    >

    <title>
        Clearance Certificate #<?= $id ?>
    </title>

    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >

    <style>

        body {
            background: #fff;
        }

        .certificate {
    width: 100%;
    max-width: 750px;
    min-height: auto;
    margin: 15px auto;
    padding: 20px;
    border: 3px double #08734f;
    box-sizing: border-box;
}

        .seal {
            text-align: center;
        }

        .seal img {
            width: 72px;
        }

        .center {
            text-align: center;
        }

        .certificate table {
            margin-top: 20px;
        }

        .actions {
            text-align: center;
            margin: 20px;
        }

        .verification {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-top: 20px;
            padding: 12px;
            border: 1px solid #08734f;
            background: #f6fffb;
        }

        .verification img {
    width: 75px;
    height: 75px;
    object-fit: contain;
}

        .token {
            font-family: monospace;
            word-break: break-all;
            font-size: .9rem;
        }

        .preview {
            background: #fff3cd;
            border: 2px solid #d39e00;
            color: #6b4e00;
            padding: 14px;
            text-align: center;
            font-weight: 700;
            margin: 20px 0;
        }

        .revoked {
            background: #f8d7da;
            border: 2px solid #b02a37;
            color: #842029;
            padding: 14px;
            text-align: center;
            font-weight: 700;
            margin: 20px 0;
        }

        @media (max-width: 650px) {

            .certificate {
                padding: 20px;
                margin: 10px;
            }

            .verification {
                display: block;
                text-align: center;
            }

        }

        @page {
    size: A4 portrait;
    margin: 8mm;
}

@media print {
    body {
        font-size: 9pt;
        margin: 0;
        padding: 0;
    }

    .certificate {
        width: 100%;
        max-width: 100%;
        min-height: auto;
        margin: 0;
        padding: 10mm;
        border: 3px double #08734f;
        box-sizing: border-box;
        box-shadow: none;
    }

    .certificate h1 {
        font-size: 18pt;
    }

    .certificate h2 {
        font-size: 13pt;
    }

    .certificate p {
        font-size: 9pt;
        margin: 5px 0;
    }

    .certificate table td,
    .certificate table th {
        padding: 4px;
        font-size: 8pt;
    }

    .certificate img {
        max-width: 80px;
        height: auto;
    }

    .actions,
    .no-print {
        display: none !important;
    }
}

    </style>

</head>

<body>

    <div class="actions">

        <?php
        if (
            $cr['status'] === 'COMPLETED'
            && in_array(($cr['final_decision'] ?? 'PENDING'), ['APPROVED', 'FREE'], true)
            && !empty($cr['final_approved_by'])
            && !$official
            && ($cr['certificate_status'] ?? '') !== 'REVOKED'
        ):
        ?>

            <button
                class="btn"
                id="generateCertificate"
            >
                Generate Official Certificate
            </button>

        <?php endif; ?>

        <button
            class="btn secondary"
            onclick="window.print()"
        >
            Print / Save PDF
        </button>

        <a
            class="btn secondary"
            href="certificate_status.php"
        >
            Back
        </a>

    </div>

    <div
        id="certificateMessage"
        class="alert warning"
        style="display:none"
    ></div>

    <div class="certificate">

        

        <div class="seal">

            <img
                src="../assets/images/wcu-logo.jpg"
                alt="WCU"
            >

            <h2>
                WACHEMO UNIVERSITY
            </h2>

            <h3>
                Let Your Light Shine in the Society
            </h3>

            <h1>
                STUDENT CLEARANCE CERTIFICATE
            </h1>

            <p>
                <?= $official
                    ? 'Official Clearance Certificate'
                    : 'Live Clearance Certificate Preview'
                ?>
            </p>

        </div>

        <hr>

        <p>
            This certificate page belongs to

            <b>
                <?= e(
                    $st['first_name']
                    . ' '
                    . $st['middle_name']
                    . ' '
                    . $st['last_name']
                ) ?>
            </b>,

            Student ID

            <b>
                <?= e($st['student_id']) ?>
            </b>,

            Department of

            <b>
                <?= e($st['department']) ?>
            </b>,

            <?= e($st['year_of_study']) ?>,

            for Academic Year

            <b>
                <?= e($st['academic_year']) ?>
            </b>,

            Semester

            <b>
                <?= e($cr['semester']) ?>
            </b>.
        </p>

        <div class="grid">

            <div>

                <b>
                    Certificate Number
                </b>

                <p>
                    <?= e($cr['certificate_number'] ?? '-') ?>
                </p>

            </div>

            <div>

                <b>
                    Certificate Status
                </b>

                <p>
                    <?= e($statusLabel) ?>
                </p>

            </div>

            <div>

                <b>
                    Clearance Progress
                </b>

                <p>
                    <?= $approved ?>/<?= $total ?>
                    offices (<?= $progress ?>%)
                </p>

            </div>

            <div>

                <b>
                    <?= $official ? 'Issued' : 'Requested' ?>
                </b>

                <p>
                    <?= e(
                        $official
                            ? ($cr['certificate_issued_at'] ?? '-')
                            : ($cr['requested_at'] ?? '-')
                    ) ?>
                </p>

            </div>

        </div>

        <table>

            <tr>

                <th>
                    Office
                </th>

                <th>
                    Status
                </th>

                <th>
                    Remark
                </th>

            </tr>

            <?php foreach ($items as $i): ?>

                <tr>

                    <td>
                        <?= e($i['name']) ?>
                    </td>

                    <td>
                        <?= status_badge($i['status']) ?>
                    </td>

                    <td>
                        <?= e($i['remark'] ?? '') ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

        <div class="verification">

            <div>

                <h3>
                    Digital QR Verification
                </h3>

                <p>
                    <?= $official
                        ? 'Scan to verify the authenticity and current validity of this official certificate.'
                        : 'Scan to check the live clearance status. Verification will clearly show that this is not yet an official valid certificate.'
                    ?>
                </p>

                <p>
                    <b>
                        Certificate Token:
                    </b>
                </p>

                <div class="token">
                    <?= e($token) ?>
                </div>

            </div>

            <img
                src="<?= e($qrUrl) ?>"
                alt="QR code for certificate verification"
            >

        </div>

        <p style="margin-top:30px">

            <b>
                Registrar's Final Decision:
            </b>

            <?= e($cr['final_decision'] ?? 'PENDING') ?>

            <?php if (!empty($cr['final_remark'])): ?>
                — <?= e($cr['final_remark']) ?>
            <?php endif; ?>

            <br><br>

            <b>
                Official Note:
            </b>

            Only a certificate marked

            <b>
                VALID / CURRENT
            </b>

            after all required clearances are completed is an official valid clearance certificate.

        </p>

        <div
            style="
                display:flex;
                justify-content:space-between;
                margin-top:38px;
            "
        >

            <span>
                Student Signature: __________________
            </span>

            <span>
                Registrar: __________________
            </span>

        </div>

    </div>

    <script>

        const generateButton = document.getElementById(
            'generateCertificate'
        );

        if (generateButton) {

            generateButton.addEventListener(
                'click',
                async () => {

                    const msg = document.getElementById(
                        'certificateMessage'
                    );

                    msg.style.display = 'block';

                    msg.textContent =
                        'Generating the official certificate...';

                    try {

                        const fd = new FormData();

                        fd.append(
                            'csrf',
                            '<?= e(csrf_token()) ?>'
                        );

                        fd.append(
                            'id',
                            '<?= (int) $id ?>'
                        );

                        const r = await fetch(
                            'issue_certificate.php',
                            {
                                method: 'POST',
                                body: fd,
                                credentials: 'same-origin'
                            }
                        );

                        const data = await r.json();

                        if (!data.success) {

                            throw new Error(
                                data.message
                                || 'Certificate generation failed.'
                            );

                        }

                        location.reload();

                    } catch (e) {

                        msg.textContent =
                            e.message
                            || 'Certificate generation failed. Please try again.';

                    }

                }
            );

        }

    </script>

</body>

</html>
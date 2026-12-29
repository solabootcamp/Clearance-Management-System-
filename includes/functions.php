<?php

declare(strict_types=1);

require_once __DIR__.'/../config/config.php';


function e(?string $v): string
{
    return htmlspecialchars(
        $v ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}


function app_login_url(): string
{
    $script = str_replace(
        '\\',
        '/',
        $_SERVER['SCRIPT_NAME'] ?? ''
    );

    return (
        preg_match(
            '~/((student|officer|registrar|admin)/)~',
            $script
        )
        ? '../'
        : ''
    ) . 'login.php';
}


function app_url(string $path=''): string
{
    $script = str_replace(
        '\\',
        '/',
        $_SERVER['SCRIPT_NAME'] ?? ''
    );

    $prefix = preg_match(
        '~/((student|officer|registrar|admin)/)~',
        $script
    )
    ? '../'
    : '';

    return $prefix . ltrim(
        $path,
        '/'
    );
}


function redirect(string $url): never
{
    header(
        'Location: '.$url
    );

    exit;
}


function flash(
    string $type,
    string $message
): void {

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}


function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {

        $_SESSION['csrf'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf'];
}


function verify_csrf(): void
{
    if (
        !hash_equals(
            $_SESSION['csrf'] ?? '',
            $_POST['csrf'] ?? ''
        )
    ) {

        http_response_code(419);

        exit(
            'Invalid request token.'
        );
    }
}


function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
        'full_name' => $user['full_name']
    ];

    $_SESSION['last_activity'] = time();
}


function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $p = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $p['path'],
                'domain' => $p['domain'],
                'secure' => $p['secure'],
                'httponly' => $p['httponly']
            ]
        );
    }

    session_destroy();
}


function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}


function require_login(): void
{
    if (!current_user()) {
        redirect(
            app_login_url()
        );
    }

    if (
        time() -
        ($_SESSION['last_activity'] ?? 0)
        > SESSION_TIMEOUT
    ) {

        logout_user();

        redirect(
            app_login_url().'?timeout=1'
        );
    }

    $_SESSION['last_activity'] = time();
}


function require_roles(array $roles): void
{
    require_login();

    if (
        !in_array(
            $_SESSION['user']['role'],
            $roles,
            true
        )
    ) {

        http_response_code(403);

        exit(
            'Access denied.'
        );
    }
}


function audit(
    string $action,
    ?string $entity=null,
    ?string $entityId=null,
    ?string $details=null
): void {

    global $db;

    $uid = current_user()['id'] ?? null;

    $ip = $_SERVER['REMOTE_ADDR'] ?? null;

    $s = $db->prepare(
        'INSERT INTO audit_logs
        (user_id,action,entity,entity_id,details,ip_address)
        VALUES(?,?,?,?,?,?)'
    );

    if (!$s) {
        error_log('Audit log prepare failed: ' . $db->error);
        return;
    }

    $s->bind_param(
        'isssss',
        $uid,
        $action,
        $entity,
        $entityId,
        $details,
        $ip
    );

    if (!$s->execute()) {
        error_log('Audit log insert failed: ' . $s->error);
    }
}


function notify(
    int $userId,
    string $title,
    string $message
): void {

    global $db;

    $s = $db->prepare(
        'INSERT INTO notifications
        (user_id,title,message)
        VALUES(?,?,?)'
    );

    $s->bind_param(
        'iss',
        $userId,
        $title,
        $message
    );

    $s->execute();
}


function notify_role(
    string $role,
    string $title,
    string $message
): void {

    global $db;

    $s = $db->prepare(
        'SELECT id
         FROM users
         WHERE role=? AND active=1'
    );

    $s->bind_param(
        's',
        $role
    );

    $s->execute();

    $rs = $s->get_result();

    while ($r = $rs->fetch_assoc()) {

        notify(
            (int)$r['id'],
            $title,
            $message
        );
    }
}


function status_badge(
    string $status
): string {

    $map = [
        'APPROVED' => 'success',
        'FREE' => 'success',
        'COMPLETED' => 'success',
        'PENDING' => 'warning',
        'IN_PROGRESS' => 'info',
        'REJECTED' => 'danger',
        'BORROWED' => 'warning',
        'RETURNED' => 'success',
        'ACTIVE' => 'success',
        'INACTIVE' => 'secondary'
    ];

    $c = $map[$status] ?? 'secondary';

    return
        '<span class="badge '.$c.'">'
        .e($status).
        '</span>';
}


function unread_notifications(): int
{
    global $db;

    $u = current_user();

    if (!$u) {
        return 0;
    }

    $s = $db->prepare(
        'SELECT COUNT(*) c
         FROM notifications
         WHERE user_id=? AND is_read=0'
    );

    $s->bind_param(
        'i',
        $u['id']
    );

    $s->execute();

    return (int)$s
        ->get_result()
        ->fetch_assoc()['c'];
}


function student_for_user(
    int $userId
): ?array {

    global $db;

    $s = $db->prepare(
        'SELECT s.*,u.email,u.active
         FROM students s
         JOIN users u ON u.id=s.user_id
         WHERE s.user_id=?'
    );

    $s->bind_param(
        'i',
        $userId
    );

    $s->execute();

    return $s
        ->get_result()
        ->fetch_assoc()
        ?: null;
}


function officer_for_user(
    int $userId
): ?array {

    global $db;

    $sql = '
        SELECT
            o.*,
            office.name AS office_name
        FROM officers o
        LEFT JOIN offices office
            ON office.id = o.office_id
        WHERE o.user_id = ?
        LIMIT 1
    ';

    $s = $db->prepare($sql);

    if (!$s) {

        error_log(
            'officer_for_user SQL error: ' . $db->error
        );

        return null;
    }

    if (!$s->bind_param('i', $userId)) {

        error_log(
            'officer_for_user bind error: ' . $s->error
        );

        return null;
    }

    if (!$s->execute()) {

        error_log(
            'officer_for_user execute error: ' . $s->error
        );

        return null;
    }

    return $s
        ->get_result()
        ->fetch_assoc()
        ?: null;
}


function csv_download(
    string $filename,
    array $headers,
    array $rows
): never {

    header(
        'Content-Type: text/csv; charset=utf-8'
    );

    header(
        'Content-Disposition: attachment; filename="'.$filename.'"'
    );

    $out = fopen(
        'php://output',
        'w'
    );

    fputcsv(
        $out,
        $headers
    );

    foreach ($rows as $row) {

        fputcsv(
            $out,
            $row
        );
    }

    fclose($out);

    exit;
}


function student_borrowed_materials(
    string $studentId,
    ?int $officeId = null,
    bool $forUpdate = false
): array {

    global $db;

    $sql = "SELECT
                l.id,
                l.student_id,
                l.quantity,
                l.borrowed_at,
                m.id AS material_id,
                m.name AS material_name,
                m.office_id,
                o.name AS office_name
            FROM lends l
            JOIN materials m ON m.id = l.material_id
            JOIN offices o ON o.id = m.office_id
            WHERE l.student_id = ?
              AND l.status = 'BORROWED'";

    if ($officeId !== null) {
        $sql .= ' AND m.office_id = ?';
    }

    $sql .= ' ORDER BY l.borrowed_at DESC, l.id DESC';

    if ($forUpdate) {
        $sql .= ' FOR UPDATE';
    }

    $s = $db->prepare($sql);

    if (!$s) {
        throw new RuntimeException('Borrowed materials query failed: ' . $db->error);
    }

    if ($officeId !== null) {
        $s->bind_param('si', $studentId, $officeId);
    } else {
        $s->bind_param('s', $studentId);
    }

    if (!$s->execute()) {
        throw new RuntimeException('Borrowed materials lookup failed: ' . $s->error);
    }

    $rows = $s->get_result()->fetch_all(MYSQLI_ASSOC);
    $s->close();

    return $rows;
}


function borrowed_materials_by_student(
    ?int $officeId = null
): array {

    global $db;

    $sql = "SELECT
                l.id,
                l.student_id,
                l.quantity,
                l.borrowed_at,
                m.id AS material_id,
                m.name AS material_name,
                m.office_id,
                o.name AS office_name
            FROM lends l
            JOIN materials m ON m.id = l.material_id
            JOIN offices o ON o.id = m.office_id
            WHERE l.status = 'BORROWED'";

    if ($officeId !== null) {
        $sql .= ' AND m.office_id = ?';
    }

    $sql .= ' ORDER BY l.borrowed_at DESC, l.id DESC';

    $s = $db->prepare($sql);

    if (!$s) {
        error_log('borrowed_materials_by_student prepare failed: ' . $db->error);
        return [];
    }

    if ($officeId !== null) {
        $s->bind_param('i', $officeId);
    }

    if (!$s->execute()) {
        error_log('borrowed_materials_by_student execute failed: ' . $s->error);
        return [];
    }

    $grouped = [];
    $result = $s->get_result();

    while ($row = $result->fetch_assoc()) {
        $grouped[$row['student_id']][] = $row;
    }

    $s->close();

    return $grouped;
}


function format_borrowed_materials(
    array $borrowed,
    bool $includeOffice = true
): string {

    $parts = [];

    foreach ($borrowed as $item) {
        $label = $item['material_name'] . ' (x' . (int)$item['quantity'];
        if ($includeOffice && !empty($item['office_name'])) {
            $label .= ', ' . $item['office_name'];
        }
        $label .= ')';
        $parts[] = $label;
    }

    return implode('; ', $parts);
}


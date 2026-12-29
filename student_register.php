<?php
require_once 'includes/functions.php';
if (current_user()) redirect('dashboard.php');

$title = 'Student Portal Application';
$base = '';
$error = '';
$values = [
    'student_id'=>'','first_name'=>'','middle_name'=>'','last_name'=>'','sex'=>'',
    'age'=>'','department'=>'','faculty'=>'','year_of_study'=>'','academic_year'=>'',
    'semester'=>'','phone'=>'','email'=>'','username'=>''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($values as $key => $_) $values[$key] = trim((string)($_POST[$key] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');
    $age = (int)$values['age'];

    if (
        $values['student_id']==='' || $values['first_name']==='' || $values['middle_name']==='' ||
        $values['last_name']==='' || !in_array($values['sex'], ['Male','Female','Other'], true) ||
        $age < 16 || $age > 100 || $values['department']==='' || $values['faculty']==='' ||
        $values['year_of_study']==='' || $values['academic_year']==='' ||
        !in_array($values['semester'], ['I','II'], true) ||
        !filter_var($values['email'], FILTER_VALIDATE_EMAIL) || $values['username']==='' ||
        strlen($password) < 8 || $password !== $confirmPassword
    ) {
        $error = 'Please review the form. Complete all required fields, enter a valid email, use a password of at least 8 characters, and make both passwords match.';
    } else {
        $check = $db->prepare("SELECT id FROM student_applications WHERE (student_id=? OR username=? OR email=?) AND status IN ('PENDING','APPROVED') LIMIT 1");
        $check->bind_param('sss', $values['student_id'], $values['username'], $values['email']);
        $check->execute();
        $applicationExists = (bool)$check->get_result()->fetch_assoc();

        $existing = $db->prepare("SELECT u.id FROM users u LEFT JOIN students s ON s.user_id=u.id WHERE u.username=? OR u.email=? OR s.student_id=? LIMIT 1");
        $existing->bind_param('sss', $values['username'], $values['email'], $values['student_id']);
        $existing->execute();
        $accountExists = (bool)$existing->get_result()->fetch_assoc();

        if ($applicationExists || $accountExists) {
            $error = 'An account or application already uses this Student ID, username, or email. Contact the Registrar if you believe this is a mistake.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $db->prepare("INSERT INTO student_applications(student_id,first_name,middle_name,last_name,sex,age,department,faculty,year_of_study,academic_year,semester,phone,email,username,password_hash,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'PENDING')");
            $insert->bind_param(
                'sssssisisssssss',
                $values['student_id'], $values['first_name'], $values['middle_name'], $values['last_name'],
                $values['sex'], $age, $values['department'], $values['faculty'], $values['year_of_study'],
                $values['academic_year'], $values['semester'], $values['phone'], $values['email'],
                $values['username'], $hash
            );
            if ($insert->execute()) {
                notify_role('REGISTRAR', 'New student application', 'A student portal registration application is waiting for verification.');
                flash('success', 'Your application was submitted successfully. The Registrar will review it before portal access is activated.');
                redirect('login.php');
            }
            error_log('Student application insert failed: '.$insert->error);
            $error = 'Your application could not be submitted. Please verify your information or contact the Registrar.';
        }
    }
}

function old_value(array $values, string $key): string { return e($values[$key] ?? ''); }
require 'includes/header.php';
?>
<style>
.application-wrap{max-width:980px;margin:22px auto 42px}
.application-hero{background:linear-gradient(125deg,#5d071f,#8d1742);color:#fff;border-radius:18px;padding:28px 30px;margin-bottom:20px;position:relative;overflow:hidden}
.application-hero:after{content:"";position:absolute;width:220px;height:220px;border:34px solid rgba(255,255,255,.08);border-radius:50%;right:-55px;top:-100px}
.application-hero h1{margin:0 0 8px;font-size:27px}.application-hero p{margin:0;max-width:680px;line-height:1.6;color:#f8e9ee}
.application-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:0 0 18px}
.application-step{background:#fff;border:1px solid #ead9df;border-radius:12px;padding:13px 15px;display:flex;gap:10px;align-items:center}
.application-step b{display:inline-grid;place-items:center;width:30px;height:30px;border-radius:50%;background:#f8e8ee;color:#710b2b;flex:none}
.application-step span{font-size:13px;color:#475569}.application-section{padding:22px;margin-bottom:16px}.application-section h2{font-size:17px;margin:0 0 5px;color:#650a28}.section-help{color:#64748b;font-size:13px;margin:0 0 18px}
.application-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px 18px}.application-fields label{margin:0;font-size:13px;color:#334155}.application-fields input,.application-fields select{margin-top:7px;min-height:44px}.application-fields .wide{grid-column:1/-1}
.application-submit{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}.application-submit p{font-size:12px;color:#64748b;margin:0;max-width:590px;line-height:1.5}.application-submit .btn{padding:13px 22px;font-weight:700}.password-hint{font-size:12px;color:#64748b;margin-top:5px}
@media(max-width:650px){.application-hero{padding:22px}.application-hero h1{font-size:22px}.application-steps{grid-template-columns:1fr}.application-fields{grid-template-columns:1fr}.application-fields .wide{grid-column:auto}.application-section{padding:17px}}
</style>

<div class="application-wrap">
    <section class="application-hero">
        <h1>Student Portal Registration</h1>
        <p>Start your Wachemo University clearance journey by submitting your student information. The Registrar verifies each application before activating portal access.</p>
    </section>

    <div class="application-steps" aria-label="Application process">
        <div class="application-step"><b>1</b><span><strong>Submit application</strong><br>Enter your personal and academic details.</span></div>
        <div class="application-step"><b>2</b><span><strong>Registrar verification</strong><br>Your information is checked by the Registrar.</span></div>
        <div class="application-step"><b>3</b><span><strong>Portal activation</strong><br>Sign in after your application is approved.</span></div>
    </div>

    <?php if ($error): ?><div class="alert danger" role="alert"><?=e($error)?></div><?php endif; ?>

    <form method="post" autocomplete="on" id="studentApplicationForm">
        <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
        <section class="card application-section">
            <h2>Personal information</h2>
            <p class="section-help">Use the names and Student ID recorded by Wachemo University.</p>
            <div class="application-fields">
                <label>Student ID *<input name="student_id" value="<?=old_value($values,'student_id')?>" required maxlength="20" placeholder="e.g. WCU/1234/16"></label>
                <label>Sex *<select name="sex" required><option value="">Choose sex</option><?php foreach(['Male','Female'] as $v):?><option value="<?=$v?>" <?=$values['sex']===$v?'selected':''?>><?=$v?></option><?php endforeach;?></select></label>
                <label>First name *<input name="first_name" value="<?=old_value($values,'first_name')?>" required maxlength="50"></label>
                <label>Middle name *<input name="middle_name" value="<?=old_value($values,'middle_name')?>" required maxlength="50"></label>
                <label>Last name *<input name="last_name" value="<?=old_value($values,'last_name')?>" required maxlength="50"></label>
                <label>Age *<input type="number" name="age" value="<?=old_value($values,'age')?>" min="16" max="100" required></label>
                <label>Phone number<input type="tel" name="phone" value="<?=old_value($values,'phone')?>" maxlength="30" placeholder="Your active phone number"></label>
                <label>Email address *<input type="email" name="email" value="<?=old_value($values,'email')?>" required maxlength="120" placeholder="name@example.com"></label>
            </div>
        </section>

        <section class="card application-section">
            <h2>Academic information</h2>
            <p class="section-help">Enter your current faculty, department and academic period accurately.</p>
            <div class="application-fields">
                <label>Faculty *<input name="faculty" value="<?=old_value($values,'faculty')?>" required maxlength="120" placeholder="Enter your faculty"></label>
                <label>Department *<input name="department" value="<?=old_value($values,'department')?>" required maxlength="100" placeholder="Enter your department"></label>
                <label>Year of study *<select name="year_of_study" required><option value="">Select year</option><?php foreach(['1st Year','2nd Year','3rd Year','4th Year','5th Year','6th Year','Other'] as $v):?><option value="<?=$v?>" <?=$values['year_of_study']===$v?'selected':''?>><?=$v?></option><?php endforeach;?></select></label>
                <label>Academic year *<input name="academic_year" value="<?=old_value($values,'academic_year')?>" required maxlength="20" placeholder="e.g. 2019 E.C."></label>
                <label>Semester *<select name="semester" required><option value="">Select semester</option><option value="I" <?=$values['semester']==='I'?'selected':''?>>Semester I</option><option value="II" <?=$values['semester']==='II'?'selected':''?>>Semester II</option></select></label>
            </div>
        </section>

        <section class="card application-section">
            <h2>Create portal login</h2>
            <p class="section-help">These credentials will be used after the Registrar approves your application.</p>
            <div class="application-fields">
                <label>Preferred username *<input name="username" value="<?=old_value($values,'username')?>" required maxlength="50" autocomplete="username" placeholder="Choose a username"></label>
                <label>Password *<input type="password" name="password" id="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters"><span class="password-hint">Use at least 8 characters.</span></label>
                <label class="wide">Confirm password *<input type="password" name="confirm_password" id="confirm_password" required minlength="8" autocomplete="new-password" placeholder="Enter the same password again"><span class="password-hint" id="passwordMatch" aria-live="polite">Both password fields must match.</span></label>
            </div>
        </section>

        <div class="card application-submit">
            <p>By submitting, you confirm that the information provided is accurate. Submitting this form does not immediately create portal access; access is granted after Registrar approval.</p>
            <button class="btn" type="submit">Submit Registration Application →</button>
        </div>
    </form>
</div>
<script>
(function(){
 const form=document.getElementById('studentApplicationForm');
 const pass=document.getElementById('password');
 const confirm=document.getElementById('confirm_password');
 const hint=document.getElementById('passwordMatch');
 function check(){
   if(!confirm.value){hint.textContent='Both password fields must match.';hint.style.color='';confirm.setCustomValidity('');return;}
   const same=pass.value===confirm.value;
   hint.textContent=same?'Passwords match.':'Passwords do not match.';
   hint.style.color=same?'#15803d':'#b91c1c';
   confirm.setCustomValidity(same?'':'Passwords do not match.');
 }
 pass.addEventListener('input',check);confirm.addEventListener('input',check);
 form.addEventListener('submit',function(e){check();if(!form.checkValidity()){e.preventDefault();form.reportValidity();}});
})();
</script>
<?php require 'includes/footer.php'; ?>

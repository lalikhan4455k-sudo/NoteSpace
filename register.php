<?php
require_once __DIR__.'/includes/bootstrap.php';
if(current_user()) redirect('dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$pass=$_POST['password']??'';
 if(mb_strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8)$error='Enter a valid name and email. Password must be at least 8 characters.';
 else{try{$q=db()->prepare('INSERT INTO users(name,email,password) VALUES(?,?,?)');$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);session_regenerate_id(true);$_SESSION['user']=['id'=>(int)db()->lastInsertId(),'name'=>$name,'email'=>$email];redirect('dashboard.php');}catch(PDOException $e){$error=$e->getCode()==='23000'?'This email is already registered.':'Unable to create your account. Please try again.';}}
}
$pageTitle='Create account';require __DIR__.'/includes/header.php';?>
<div class="auth-card"><div class="auth-brand"><span class="brand-mark">N</span> NoteSpace</div><div class="eyebrow">A CLEARER SPACE TO THINK</div><h1>Create your account</h1><p>Start collecting your thoughts in one calm, organized place.</p><?php if($error):?><div class="flash error"><?=e($error)?></div><?php endif;?>
<form method="post"><?=csrf_field()?><div class="field"><label>Your name</label><input name="name" required maxlength="100" autocomplete="name" placeholder="Alex Morgan"></div><div class="field"><label>Email address</label><input type="email" name="email" required autocomplete="email" placeholder="you@example.com"></div><div class="field"><label>Password</label><input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters"></div><button class="btn-primary" type="submit">Create account →</button></form><div class="auth-switch">Already have an account? <a href="<?=e(url('login.php'))?>">Sign in</a></div></div>
<?php require __DIR__.'/includes/footer.php';?>

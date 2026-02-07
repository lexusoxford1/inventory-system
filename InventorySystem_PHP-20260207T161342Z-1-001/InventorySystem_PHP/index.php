<?php
  ob_start();
  require_once('includes/load.php');
  if($session->isUserLoggedIn(true)) { redirect('home.php', false);}
?>
<?php include_once('layouts/header.php'); ?>
<div class="login-page">
    <div class="text-center">
       <h1>Login Panel</h1>
       <h4>PagbaBers - Inventory</h4>
     </div>
     <?php echo display_msg($msg); ?>
      <form method="post" action="auth.php" class="clearfix">
        <div class="form-group">
              <label for="username" class="control-label">Username</label>
              <input type="name" class="form-control" name="username" placeholder="Username">
        </div>
        <div class="form-group">
            <label for="password" class="control-label">Password</label>
            <input type="password" id= "password" name="password" class="form-control" placeholder="Password" required>
            <input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password     
        </div>
        <div class="form-group">
                <button type="submit" class="btn btn-danger" style="border-radius:0%">Login</button>
        </div>
    </form>
</div>
<script>
    function togglePassword() {
    const passwordField = document.getElementById('password');
    const showPasswordCheckbox = document.getElementById('showPassword');
    console.log('Checkbox checked:', showPasswordCheckbox.checked);
    passwordField.type = showPasswordCheckbox.checked ? 'text' : 'password';
    const password = document.getElementById('password').value.trim();
if (!password) {
    alert("Password can't be blank.");
}
}
</script>
<?php include_once('layouts/footer.php'); ?>

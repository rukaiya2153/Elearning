<?php
session_start();

// If already logged in then go dashboard
if(isset($_SESSION['admin_id']) && $_SESSION['admin_id'] != ''){
  header("Location: dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | E-Learning</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  background: linear-gradient(135deg,#6a11cb,#e14aaf);
  height:100vh; display:flex; justify-content:center; align-items:center;
  font-family:'Poppins',sans-serif;
}
.login-box{
  background:#fff; padding:30px; width:360px;
  border-radius:14px; box-shadow:0 4px 20px rgba(0,0,0,0.15);
}
.required-star{color:#d93025;font-weight:bold;margin-right:4px}
.text-danger.small{display:none}
.is-invalid{border-color:#d93025!important}
</style>
</head>

<body>

<div class="login-box">
  <h4 class="text-center mb-4 text-primary">Admin Login</h4>

  <form action="login_process.php" method="POST" novalidate>
    <div class="mb-3">
      <label class="form-label"><span class="required-star">*</span>Username</label>
      <input type="text" name="username" class="form-control" required minlength="3">
      <span id="usernameError" class="text-danger small"></span>
    </div>

    <div class="mb-3">
      <label class="form-label"><span class="required-star">*</span>Password</label>
      <input type="password" name="password" class="form-control" required minlength="4">
      <span id="passwordError" class="text-danger small"></span>
    </div>

    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>
</div>

<script>
// Validation script
function validateField(i){
  let v=i.value.trim();
  let err=document.getElementById(i.name+"Error");
  let msg="";
  if(i.hasAttribute("required") && v==="") msg="This field is required.";
  if(!msg && i.hasAttribute("minlength")){
    if(v.length < i.getAttribute("minlength")){
      msg="Minimum "+i.getAttribute("minlength")+" characters required.";
    }
  }
  if(msg){
    err.innerText=msg; err.style.display="block"; i.classList.add("is-invalid");
  } else {
    err.style.display="none"; i.classList.remove("is-invalid");
  }
}

document.querySelectorAll("input").forEach(i=>{
  i.addEventListener("input", ()=> validateField(i));
});

document.querySelector("form").addEventListener("submit", e=>{
  let invalid=false;
  document.querySelectorAll("input").forEach(i=>{
    validateField(i);
    if(i.classList.contains("is-invalid")) invalid=true;
  });
  if(invalid) e.preventDefault();
});
</script>

</body>
</html>

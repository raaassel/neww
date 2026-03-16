<?php

session_start();
include "db.php";

if(!isset($_SESSION['user'])){
  header("Location: login.php");
}

$id = $_SESSION['id'];
$sql = "SELECT * FROM tbl_signup WHERE id = '$id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$defaultPic = "uploads/default.png";

if(!empty($user['profile_pic'])){
    $defaultPic = "uploads/" . $user['profile_pic'];
}

if(isset($_POST['upload_pic'])){

      $fileName = $_FILES['profile_pic']['name'];
      $tempLoc = $_FILES['profile_pic']['tmp_name'];
      $fileSize = $_FILES['profile_pic']['size'];


      $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

      $allowed = ["jpg", "jpeg", "png"];

      if (in_array($fileExt, $allowed)){

             if($fileSize < 200000 ){

                $newFileName = time() . "_" . $fileName;

                $uploadLoc = "uploads/" . $newFileName;

                move_uploaded_file($tempLoc, $uploadLoc);

                $sql = "UPDATE tbl_signup SET profile_pic = '$newFileName'
                        WHERE id = '$id'";

                if($conn->query($sql)){
                    $_SESSION['success'] = "Updated Successfully!";
                } else {
                    $_SESSION['error'] = "Unable to Update.";
                }
             }else{
                  $_SESSION['error'] = "File is too Large.";
             }

      }else{
          $_SESSION['error'] = "Olny jpg, jpeg, and png Allowed.";
      }

      header("Location: profile.php");
      exit();
      
}

if(isset($_POST['update_user'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $current_pass = $_POST['current_pass'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['namconfirm_pass'];

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "UPDATE tbl_signup SET name = '$name',
            email = '$email'
            ";

    if(!empty($current_pass) || !empty($new_pass) || !empty($confirm_pass)){

        if(password_verify($current_pass, $user['password'])){

              if($new_pass == $confirm_pass){
              
                  $sql .= ", password = '$hashedPassword'";
              }else{
                    $_SESSION['error'] = "Password do not Match.";
                    header("Location: profile.php");
                    exit();
              }
        }else{
            $_SESSION['error'] = "Current Password is incorrect.";
            header("Location: profile.php");
            exit();
        }
    }

    $sql .= "WHERE id = '$id'";

    if($conn->query($sql)){
          $_SESSION['success'] = "User Profile Successfully Updated!";
          header("Location: login.php");
          exit();
    } else {
          $_SESSION['error'] = "Profile not Updated.";
    }

    header("Location: profile.php");
    exit();


}





?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

 <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
  <div class="container-fluid px-5">
    <a class="navbar-brand fw-bold" href="#">LUTONG INA MO</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-4 me-3">
        <li class="nav-item"><a class="nav-link fw-semibold" href="dash.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold btn btn-danger btn-sm" href="login.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">
<div class="container my-5">

<div class="row justify-content-center">
<div class="col-lg-6 col-md-8 col-12">

<div class="card shadow">
<div class="card-body">

<!-- PROFILE DISPLAY -->
<div class="text-center mb-4">
  <img src="https://via.placeholder.com/150"
       class="rounded-circle profile-img mb-3 img-fluid">

  <h4 class="fw-bold">Admin User</h4>
  <p class="text-muted">admin@email.com</p>
</div>

<hr>

<!-- EDIT PROFILE FORM -->
<h5 class="fw-bold mb-3">Edit Profile</h5>

<form>

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" class="form-control" value="Admin User">
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" class="form-control" value="admin@email.com">
</div>

<div class="mb-3">
<label class="form-label">Phone</label>
<input type="text" class="form-control" value="09123456789">
</div>

<div class="mb-3">
<label class="form-label">Address</label>
<input type="text" class="form-control" value="Binan, Laguna">
</div>

<div class="mb-3">
<label class="form-label">Change Profile Picture</label>
<input type="file" class="form-control">
</div>

<button class="btn btn-warning w-100 fw-semibold">
Save Changes
</button>

</form>

</div>
</div>

</div>
</div>

</div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3 mt-auto">
© 2026 LUTONG INA MO
</footer>

<?php if(isset($_SESSION['success'])){ ?>
<div class="toast-container position-fixed top-0 end-0 p-3">
  <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body">
        <?php echo $_SESSION['success']; ?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>
<?php unset($_SESSION['success']); } ?>

<?php if(isset($_SESSION['error'])){ ?>
<div class="toast-container position-fixed top-0 end-0 p-3">
  <div id="errorToast" class="toast align-items-center text-white bg-danger border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body">
        <?php echo $_SESSION['error']; ?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>
<?php unset($_SESSION['error']); } ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var toastEl = document.getElementById('successToast');
    var toastError = document.getElementById('errorToast');
    if(toastEl){
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }else if(toastError){
      var toast = new bootstrap.Toast(toastError);
        toast.show();
    }
});

setTimeout(() => {
    document.querySelector('.toast')?.classList.remove('show');
}, 3000)
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
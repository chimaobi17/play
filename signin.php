<?php
global $dbConn, $randomNum, $now;
include "config.php";


if(isset($_POST['registerBtn'])){
    $username = trim(mysqli_real_escape_string($dbConn, $_POST['user']));
    $fName = $_POST['fName'];
    $pNum = $_POST['pNum'];
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];
    $pwd2 = $_POST['pwd2'];
    $dob = $_POST['dob'];
    
    if(empty($username)){ $errors[] = $usernameError = "required"; }
    if(empty($fName)){ $errors[] = $fNameError = "required"; }
    if(empty($pNum)){ $errors[] = $pNumError = "required"; }
    if(empty($email)){ $errors[] = $emailError = "required"; }
    if(empty($pwd)){ $errors[] = $pwdError = "required"; }
    if(empty($pwd2)){ $errors[] = $pwd2Error = "required"; }
    if(empty($dob)){ $errors[] = $dobError = "required"; }
    
    if ($pwd !== $pwd2){
        $errors["confirm password"] = "passwords do not match";
    }
    
    $userID = "RA-".$randomNum;
    $cryptpwd = md5($pwd2);
    
    if(count($errors)==0){
        $query = "INSERT INTO rentals(userID, username, guestfullname, phonenumber, email, pwd, dc, dob)
    VALUES('$userID', '$username', '$fName', '$pNum', '$email', '$cryptpwd', '$now', $dob )";
    
    $dbStore = mysqli_query($dbConn, $query);
    if($dbStore){
        $newId = mysqli_insert_id($dbConn);
        $_SESSION['ra_app_rental'] = $newId;
        $_SESSION['username'] = $username;
        $user = strtoupper($username);
        echo "welcome '{$user}', you will be signed in shortly";
        header("Refresh: 5, url=index.php");
    } 
    else{
        echo "record could not be stored".mysqli_error($dbConn);
    }
    } 
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sign-in</title>
    <link rel="stylesheet" href="assets/bs-5/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/bs-icons/bootstrap-icons-1.13.1/bootstrap-icons.min.css">
    <link rel="stylesheet" href="custom.css">
</head>
<body>
    <header></header>
    <main>
        <section class="py-5 my-5">
            <div class="container">
                <div class="row justify-content-center ">
                    <div class="col-md-7">
                        <div class="card bg-warning">
                            <div class="card-body ">
                                <div class="card-title text-center display-6 fw-bolder mb-4 text-white">Welcome User</div>
                                <form action="" method="post">
                                   <div class="row mb-3">
                                        <div class="col-md-6">
                                    <div class="form-group mb-3">
                                         <label for="" class="text-white">Username</label>
                                        <input type="text" class="form-control"  name="user" value="<?= $username ?? ''?>">
                                    </div>
                                        <span class="text-danger"><?= $usernameError ?? ''?></span>
                                    </div>
                                        <div class="col-md-6">
                                    <div class="form-group mb-3">
                                    <label for="" class="text-white">Full Name</label>
                                        <input type="text" class="form-control"  name="fName" value="<?= $fName ?? ''?>">
                                </div>
                                        <span class="text-danger"><?= $fNameError ?? ''?></span>
                                    </div>
                                   </div>
                                   <div class="row mb-3">
                                        <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="" class="text-white">Phone Number</label>
                                        <input type="number" class="form-control"  name="pNum" value="<?= $pNum ?? ''?>">
                                    </div>
                                        <span class="text-danger"><?= $pNumError ?? ''?></span>
                                    </div>
                                        <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="" class="text-white">Email</label>
                                        <input type="email" class="form-control"  name="email" value="<?= $email ?? ''?>">
                                    </div>
                                        <span class="text-danger"><?= $emailError ?? ''?></span>
                                    </div>
                                </div>
                                    <div class="row mb-3">
                                            <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="" class="text-white">Password</label>
                                        <input type="password" class="form-control"  name="pwd" value="<?= $pwd ?? ''?>">
                                        </div>
                                        <span class="text-danger"><?= $pwdError ?? ''?></span>
                                        </div>
                                            <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="" class="text-white">Confirm Password</label>
                                        <input type="password" class="form-control"  name="pwd2" value="<?= $pwd2 ?? ''?>">
                                        <span class="text-danger"><?= $errors['confirm password'] ?? '' ?></span>
                                        </div>
                                        <span class="text-danger"><?= $pwdError ?? ''?></span>
                                        </div>
                                    </div>
                                        <div class="form-group mb-3">
                                            <div class="col-md-12">
                                    <label for="" class="text-white">Date of Birth</label>
                                        <input type="date" class="form-control" name="dob" value="<?= $dob ?? ''?>">
                                        </div>
                                        </div>
                                        <span class="text-danger"><?= $dobError ?? ''?></span>
                                        <div class="text-end mb-4">
                    <button type="submit" class="btn btn-warning hover border border-2 rounded-2 text-white fw-bolder" name="registerBtn">Sign Up</button>
                  </div>
                  <div class="text-end">
                    <a href="login.php" class="text-white">Already have an account?</a>
                  </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer></footer>
</body>
</html>
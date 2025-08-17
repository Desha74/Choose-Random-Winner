<?php
include './include/conn.php';
include './include/form.php';
include './include/select.php';
include './include/close.php';
?>


<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="./css/style.css">
    <title>Desha Web School</title>
</head>
<body>

<div class="container">
    <div class="position-relative overflow-hidden p-3 p-md-2 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-3 mx-auto">
      <img src="images/Fighter.jpeg" alt="boss" id="boss">
        <h1 class="display-4 fw-normal">حلم او دريم</h1>
        <p class="lead fw-normal">فرصتك لتحقق حلمك اكسب 100.000 دولار</p>
        <p class="lead fw-normal">سجل معنا</p>
        <h3 id="demo"></h3>
        <a class="btn btn-outline-secondary" href="#">Coming soon</a>

    </div>
    <div class="product-device shadow-sm d-none d-md-block"></div>
    <div class="product-device product-device-2 shadow-sm d-none d-md-block"></div>
<div class="container">
  <h3>Follow Roles</h3>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">تابع البث على الفيسبوك</li>
        <li class="list-group-item">الكود هينزل فى اى وقت من البث</li>
        <li class="list-group-item">بعد ساعه من البث سوف نعلن عن الفائز</li>
        <li class="list-group-item">الفائز سيربح 100.000 دولار</li>
        <li class="list-group-item">خليك جاهز..!</li>
    </ul>
</div>
    </div>



<div class="container">
<div class="position-relative text-center">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
<form action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
    <h3>برجاء ادخال بياناتك</h3>
  <div class="mb-3">
    <label for="firstname" class="form-label">الاسم الأول</label>
    <input type="text" name="firstname" class="form-control" id="firstname" value="<?php if(isset($_POST['submit'])){echo $firstname ;} ?>">
    <div class="form-text error"><?php if(isset($_POST['submit'])){ echo $error['firstNameError'];} ?></div>
  </div>

  <div class="mb-3">
    <label for="lastname" class="form-label">الاسم الثانى</label>
    <input type="text" name="lastname" class="form-control" id="lastname" value="<?php if(isset($_POST['submit'])){echo $lastname ;} ?>">
    <div class="form-text error"><?php if(isset($_POST['submit'])) {echo $error['lastNameError'];} ?></div>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">البريد الالكترونى</label>
    <input type="text" name="email" class="form-control" id="email" value="<?php if(isset($_POST['submit'])){echo $email ;} ?>">
    <div class="form-text error"><?php if(isset($_POST['submit'])) {echo $error['emailError'];} ?></div>
  </div>

  </div>
  <button type="submit" name="submit" class="btn btn-primary">Submit</button>
</form>
</div>
</div>
</div>



<!-- Button trigger modal -->
 <div class="d-grid gap-2 col-4 mx-auto my-5">
<button id="winner" type="button" class="btn btn-primary">
  اختيار الفائز
</button>
 </div>
<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">

        <h5 class="modal-title" id="modalLabel2">الفائز فى المسابقة</h5>
        
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php foreach($users_data as $user) : ?>
          <h1 class="display-3 text-center modal-title" id="modalLabel"><?php echo htmlspecialchars($user['firstName']) . ' ' . htmlspecialchars($user['lastName']) ?></h1>
        <?php endforeach; ?>
        </div>

    </div>
  </div>
</div>









<script src="./js/bootstrap.min.js"></script>
<script src="./js/script.js"></script>
</body>
</html>
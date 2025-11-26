<?php include("backend/settings.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/all.min.css">
    <link rel="stylesheet" href="./src/input.css">
    <link rel="stylesheet" href="./src/output.css">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/howtouse.css">
    <title><?=$title?></title>
</head>
<body id="howtouse">
  <?php include('parts/navbar.php'); ?>
  <div style="font-size: 30px;text-align:center;font-weight:bold;padding-top:20px">دليل الأستخدام</div>

<div class="container mx-auto py-8 gap-y-7" style="height:100%;">
    <div class="grid grid-cols-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 sasa" style="gap: 30px;">

      <div class="bg-white rounded-lg overflow-hidden shadow-md how">
        <img src="images/1.jpeg" alt="Image 1" class="object-cover object-center w-full h-48 cardh">
        <div class="p-4">
          <h3 class="text-xl font-semibold mb-2">مربع البحث</h3>
          <p class="text-gray-700">تكتب فيه ما ترغب في البحث عنه</p>
        </div>
      </div>

      <div class="bg-white rounded-lg overflow-hidden shadow-md how">
        <img src="images/2.jpeg" alt="Image 1" class="object-cover object-center w-full h-48 cardh">
        <div class="p-4">
          <h3 class="text-xl font-semibold mb-2">التكملة التلقائية</h3>
          <p class="text-gray-700">يقترح لك أقرب نتائج لما كتبتة</p>
        </div>
      </div>

      <div class="bg-white rounded-lg overflow-hidden shadow-md how">
        <img src="images/3.jpeg" alt="Image 1" class="object-cover object-center w-full h-48 cardh">
        <div class="p-4">
          <h3 class="text-xl font-semibold mb-2">عدد النتائج</h3>
          <p class="text-gray-700">يكتب لك عدد النتائج المتوافقة مع الذي بحثت عنه</p>
        </div>
      </div>

      <div class="bg-white rounded-lg overflow-hidden shadow-md how">
        <img src="images/4.jpeg" alt="Image 1" class="object-cover object-center w-full h-48 cardh">
        <div class="p-4">
          <h3 class="text-xl font-semibold mb-2">النتائج</h3>
          <p class="text-gray-700">يظهر لك النتائج التي توافقت مع الذي بحثت عنه</p>
        </div>
      </div>

      <div class="bg-white rounded-lg overflow-hidden shadow-md how">
        <img src="images/5.jpeg" alt="Image 1" class="object-cover object-center w-full h-48 cardh">
        <div class="p-4">
          <h3 class="text-xl font-semibold mb-2">تغيير اللغة</h3>
          <p class="text-gray-700">مفتاح لقلب اللغة التي تلائم المستخدم</p>
        </div>
      </div>

      <div class="bg-white rounded-lg overflow-hidden shadow-md how">
        <img src="images/6.jpeg" alt="Image 1" class="object-cover object-center w-full h-48 cardh">
        <div class="p-4">
          <h3 class="text-xl font-semibold mb-2">التنقل بين النتائج</h3>
          <p class="text-gray-700">عدد من الأزرار يتيح لك التنقل بحرية بين النتائج المتوفرة</p>
        </div>
      </div>

    </div>
  </div>
  <?php include("parts/footer.php"); ?>
  <script src="js/scripts.js"></script>
</body>
</html>
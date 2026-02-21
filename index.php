<?php


$files = [
  'Header/header.php',
  'Main/main.php',
  'Footer/footer.php'
];

foreach ($files as $file) {
  if (!file_exists($file)) {
    http_response_code(404);
    include 'Error/404.php';
    exit;
  }
}

$links = [
  'style.css',
  'Header/headerstyle.css',
  'Main/includes/slider/sliderstyle.css',
  'Main/includes/category/categorystyle.css',
  'Main/includes/products/productstyle.css',
  'Main/includes/offers/offerstyle.css',
  'Main/includes/brands/brandstyle.css',
  'Main/includes/comments/commentsstyle.css',
  'Main/includes/news/newsstyle.css',
  'Footer/footerstyle.css',
];

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <!-- START meta charset -->
  <meta charset="UTF-8" />
  <!-- END meta charset -->

  <!-- START meta viewport -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- END meta viewport -->

  <!-- START title -->
  <title>هپی شاپ | دنیای لباس</title>
  <!-- END title -->

  <!-- START link bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <!-- END link bootstrap -->

  <!-- فونت آیکون ریمکس -->
  <!-- START link remixicon -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.8.0/fonts/remixicon.css" rel="stylesheet" />
  <!-- END link remixicon -->

  <!-- now custome css link  -->
  <!-- START link stylesheet -->
  <?php foreach ($links as $linkcss): ?>
    <link rel="stylesheet" href="<?php echo $linkcss; ?>?v=<?php echo time(); ?>" />
  <?php endforeach; ?>
  <!-- END link stylesheet -->
</head>

<body>

  <?php include 'Header/header.php'; ?>
  <?php include 'Main/main.php'; ?>
  <?php include 'Footer/footer.php'; ?>


  <!-- js  -->
  <!-- START script bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <!-- END script bootstrap -->
   
</body>

</html>

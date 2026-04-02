<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Profesional - Toko Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
     <?php
    include 'modul/navbar.php';
?>
              

    <!-- Menu -->
  <?php
    include 'modul/menu.php';
?>

    <!-- Hero Banner -->
        <?php
    include 'modul/banner.php';
?>

    <!-- Flash Sale Section -->
    
 <?php
    include 'modul/flashsale.php';
?>
       

       
    <!-- Categories Banner -->
   
 <?php
    include 'modul/banner-kategori.php';
?>
    <!-- Recommended Products -->
 


       <?php
    include 'modul/produk-rekomendasi.php';
?>      


          

    <!-- Footer -->
     <?php
    include 'modul/partials/footer.php';
?>

</body>
</html>

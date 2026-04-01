<?php

$sayfaBasligi = "Karakterler - The Last Of Us / Fan Site";
$footerEposta = "contact@thelastofusfan.com";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $sayfaBasligi; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
@import url('https://fonts.googleapis.com/css2?family=Oswald:wght@600&display=swap');
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

</head>
<body>
    <nav class="navbar">
<div class="logo"><a href="index.php">
<img src="image/logo1.jpg" alt="The Last Of Us Logo"></a>
</div>
<ul class="links">
<li><a href="index.php">Anasayfa</a></li>
<li><a href="index.php #hikaye">Hikaye</a></li> 
<li><a href="karakterler.php" target="_blank">Karakterler</a></li>
<li><a href="galeri.php" target="_blank">Galeri</a></li>
<li><a href="#iletisim">İletişim</a></li>
</nav>

<main>
<div class="card-group">
  <div class="card">
    <img class="card-img-top" src="image/joel.webp" alt="Joel">
    <div class="card-body">
      <h5 class="card-title">Joel Miller</h5>
      <p class="card-text">Kayıplarının acısıyla sertleşmiş, hayatta kalmayı her şeyin önüne koyan bir baba figürü.</p>
      
    </div>
  </div>
  <div class="card">
    <img class="card-img-top" src="image/ellie.webp" alt="Ellie">
    <div class="card-body">
      <h5 class="card-title">Ellie Williams</h5>
      <p class="card-text">Cesur, zeki ve duygusal olarak güçlü, geleceğe umut taşıyan genç kız.</p>
      
    </div>
  </div>
  <div class="card">
    <img class="card-img-top" src="image/tommy.webp" alt="Tommy">
    <div class="card-body">
      <h5 class="card-title">Tommy Miller</h5>
      <p class="card-text">Joel’in kardeşi, daha idealist ve vicdanlı, topluluk için sorumluluk alan biri.</p>
      
    </div>
  </div>
</div>  
<div class="card-group">
  <div class="card">
    <img class="card-img-top" src="image/maria.webp" alt="Maria">
    <div class="card-body">
      <h5 class="card-title">Maria Miller</h5>
      <p class="card-text">Tommy’nin eşi, lider ruhlu ve sevdiklerini korumaya kararlı bir kadın.</p>
      
    </div>
  </div>
  <div class="card">
    <img class="card-img-top" src="image/sarah.webp" alt="Sarah">
    <div class="card-body">
      <h5 class="card-title">Sarah Miller</h5>
      <p class="card-text">Joel’in kızı, sevgi dolu ve masum ama trajik şekilde kaybedilen bir çocuk.</p>
      
    </div>
  </div>
  <div class="card">
    <img class="card-img-top" src="image/tess.webp" alt="Tess">
    <div class="card-body">
      <h5 class="card-title">Tess Servopoulos</h5>
      <p class="card-text">Joel’in ortağı, kararlı, pragmatik ve görevleri tamamlamaya odaklı bir kadın. </p>
      
    </div>
  </div>
</div>
<div class="card-group">
  <div class="card">
    <img class="card-img-top" src="image/henry.webp" alt="henry">
    <div class="card-body">
      <h5 class="card-title">Henry</h5>
      <p class="card-text">Kardeşi Sam ile hayatta kalmaya çalışan, sorumluluk sahibi ve koruyucu bir genç adam.</p>
      
    </div>
  </div>
  <div class="card">
    <img class="card-img-top" src="image/sam.webp" alt="Sam">
    <div class="card-body">
      <h5 class="card-title">Sam</h5>
      <p class="card-text">Henry’nin kardeşi, saf ve umutlu bir çocuk ama trajik bir kaderi var.</p>
      
    </div>
  </div>
  <div class="card">
    <img class="card-img-top" src="image/marlene.webp" alt="Marlene">
    <div class="card-body">
      <h5 class="card-title">Marlene</h5>
      <p class="card-text">Fireflies lideri, idealleri uğruna sert kararlar alan ve karizmatik bir figür.</p>
      
    </div>
  </div>
</div>
<div class="card-group">
  <div class="card">
    <img class="card-img-top" src="image/bill.webp" alt="Bill">
    <div class="card-body">
      <h5 class="card-title">Bill</h5>
      <p class="card-text">Paranoyak, yalnız yaşayan ve hayatta kalma konusunda aşırı hazırlıklı bir adam.</p>
      
    </div>
  </div>
  <div class="card">
    <img class="card-img-top" src="image/david.webp" alt="David">
    <div class="card-body">
      <h5 class="card-title">David</h5>
      <p class="card-text">Karizmatik ama tehlikeli, acımasız bir lider ve antagonist.</p>
     
    </div>
  </div>
  <div class="card">
    <img class="card-img-top" src="image/riley.webp" alt="Riley">
    <div class="card-body">
      <h5 class="card-title">Riley Abel</h5>
      <p class="card-text">Ellie’nin yakın arkadaşı, maceraperest ve neşeli bir genç kız.</p>
      
    </div>
  </div>
</div>
















</main>





<footer id="iletisim" class="footer">


    
        <h3>İletişim</h3>
        <p>Email: <?php echo $footerEposta; ?></p>
        <p>Instagram: @thelastofus</p>
        <p>© 2025 The Last of Us Fan Site</p>
  </footer>

 
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
   
</body>
</html>
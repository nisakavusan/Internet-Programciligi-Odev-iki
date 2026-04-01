
<?php

$siteBasligi = "Anasayfa - The Last Of Us / Fan Site";
$karsilamaMesaji = "The Last of Us Dünyasına Hoş Geldiniz";
$ozetMetni = "Bu platformda, insanlığın sonunu getiren salgının hikayesini keşfedebilir, karakterlerin geçmişine tanıklık edebilirsiniz.";
$iletisimEposta = "contact@thelastofusfan.com";
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=2, initial-scale=1.0">
    <title><?php echo $siteBasligi; ?></title>
    <link rel="stylesheet" href="style.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Oswald:wght@600&display=swap');
</style>

</head>

<body>

<nav class="navbar">
<div class="logo"><a href="index.php">
<img src="image/logo1.jpg" alt="The Last Of Us Logo"></a>
</div>
<ul class="links">
<li><a href="index.php">Anasayfa</a></li>
<li><a href="#hikaye">Hikaye</a></li> 
<li><a href="karakterler.php" target="_blank">Karakterler</a></li>
<li><a href="galeri.php" target="_blank">Galeri</a></li>
<li><a href="#iletisim">İletişim</a></li>
</ul>
</nav>

  <div id="hero">
    <div class="hero-text">
  <h1><?php echo $karsilamaMesaji; ?></h1>
  <h5><?php echo $ozetMetni; ?></h5>
  </div>
</div>
<main>
<div id="hikaye">
<h2>Hikaye</h2>

       <p>
    Salgının yayılmasıyla birlikte şehirler terk edilmiş, doğa insanlığın
    bıraktığı izleri yavaş yavaş geri almaya başlamıştır. Kuralların ve
    düzenin ortadan kalktığı bu dünyada, hayatta kalmak her geçen gün
    daha da zorlaşmıştır.
</p>

<p>
    İnsanlar artık sadece enfekte olmuşlara karşı değil, aynı zamanda
    birbirlerine karşı da temkinli olmak zorundadır. Güven, nadir bulunan
    bir kavram haline gelmiş; ihanet ve kayıp, günlük hayatın bir parçası
    olmuştur.
</p>

<p>
    Joel ve Ellie’nin yolculuğu, fiziksel bir hayatta kalma mücadelesinden
    çok daha fazlasıdır. Bu yolculuk, geçmişle yüzleşmeyi, kayıplarla
    baş etmeyi ve umudun hala var olup olmadığını sorgulamayı beraberinde getirir.
</p>

<p>
    Verdikleri her karar, sadece kendi kaderlerini değil, insanlığın
    geleceğini de etkileme potansiyeline sahiptir. Bu karanlık dünyada,
    küçük bir umut ışığı bile her şeyin değişmesine yetebilir.
</p>

   
</div>




  













</main>








<footer id="iletisim" class="footer">


    
        <h3>İletişim</h3>
        <p>Email: <?php echo $iletisimEposta; ?></p>
        <p>Instagram: @thelastofus</p>
        <p>© 2025 The Last of Us Fan Site</p>
  </footer>

</body>
</html>
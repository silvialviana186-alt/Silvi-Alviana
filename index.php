<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // $nama = "silvi alviana";
    // $umur = 17; 
    // echo "Nama saya : $nama <br> Umur saya : $umur";

    $text = "Assalamu'alaikum warahmatullai wabarokatuh, Selamat datang di website resmi SMK YPC Tasikmalaya. Dengan penuh rasa syukr, kami hadir sebagai lembaga pendidika yang berkomitmen untuk mencetak generasi mudayang kompeten, berkarakter";
    
   echo str_replace('Tasikmalaya', 'TASIKMALAYA', $text);
   echo "<br>";
   echo substr($text, 44, 51);
    ?>
</body>
</html>
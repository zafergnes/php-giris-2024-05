<?php
// Kullanıcıdan input al
$metin = @$_GET['metin'];
// Sezar şifrelemesinin anahtarı (her harfi 3 harf kaydırmak)

$anahtar = @$_GET['key'];
// Sezar şifreleme fonksiyonu
function sezarSifrele($metin, $anahtar) {
    $sifrelenmisMetin = '';
    if($metin != null)
    {
    // Metindeki her karakteri kontrol et
    for ($i = 0; $i < strlen($metin); $i++) {
        $karakter = $metin[$i];
        
        // Eğer karakter bir harfse
        if (ctype_alpha($karakter)) {
            // Büyük harf mi küçük harf mi olduğunu kontrol et
            $offset = ctype_upper($karakter) ? 65 : 97; // Büyük harf için 65 (A), küçük harf için 97 (a)
            
            // Harfi kaydır
            $sifrelenmisMetin .= chr((ord($karakter) + $anahtar - $offset) % 29 + $offset);
        } else {
            // Harf olmayan karakterleri olduğu gibi ekle
            $sifrelenmisMetin .= $karakter;
        }
    }
}
    return $sifrelenmisMetin;
}


$sifrelimetin= sezarSifrele($metin,$anahtar);

echo "Şifrelenecek Metin:"."<b>".$metin."</b>";
echo "<br>";
echo "Şifreli Metin: "."<b>". $sifrelimetin ."</b>"."   \n";


?>
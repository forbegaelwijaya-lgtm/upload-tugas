<?php

function angka2(){
    echo 16; //hanya menampilkan
}
function angka3(){
    return 16; // sama kayak variabel mengisi nilai fungsinya, jika dipanggil fungsinya akan memberikan nilai return
}

$angka1 = 16;
if (angka3()  >= 15){
    echo "dewasa";
}else{
    echo"bocah";
}

?>
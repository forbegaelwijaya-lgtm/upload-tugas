<?php

$zodiak = NULL;
function cek_data($data){
    
    if(isset($_GET[$data]) == true){
        
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}

$cek_bulan = cek_data("bulan");
$cek_tanggal = cek_data("tanggal");
if($cek_bulan == 1){

    //&& = operator and akan memberikan output
    //ketika nilai keduanya itu benar
    if($cek_tanggal >= 20 && $cek_tanggal <= 31){
        $zodiac = "aquarius";
    }elseif($cek_tanggal >= 1 && $cek_tanggal <= 19){
        $zodiac = "capricorn";
        }
    }elseif($cek_bulan == 2){
    if($cek_tanggal >= 1 && $cek_tanggal <= 18)
            $zodiac = "aquarius";
    }elseif($cek_tanggal >= 19 && $cek_tanggal <= 28){
            $zodiac = "pisces";
    }

?>
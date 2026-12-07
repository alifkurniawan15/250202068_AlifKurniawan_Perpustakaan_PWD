<?php
session_start();

$_SESSION = [];

//Hapus cookie session(PHPSESSID) di browser.
//session_destroy() hanya menghapus data session di server
//sedangkan cookie dibrowser harus dihapus sendiri
if(ini_get("session.use_cookies")) {            //cek apakah session
    $p = session_get_cookie_params();           //ambil pengaturan cookie
    setcookie(  
        session_name(),                         //nama cookie
        '',                                     //isi cookie 
        time() - 42000,                         //waktu kadaluarsa               
        $p['path'],                             //path harus sama dengan
        $p['domain'],                           //domain harus sama dengan
        $p['secure'],                           //true jika cookies
        $p['httponly']                          
    );
}

session_destroy();
header('Location: login.php');
exit;
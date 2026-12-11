<?php
require_once ('./Jasa.php');
require_once ('./VirtualAccount.php');
require_once ('./Qris.php');

use Pbo\marketplace\Jasa;
use Pbo\marketplace\VirtualAccount;
use Pbo\marketplace\Qris;

 //object
 $produk = new Jasa ();

 $produk -> setKode("P001")
         -> setNama("Laptop")
         -> setHarga(10000000)
         -> setStok(5);


//hasil
echo "produk: " . $produk -> getNama();
echo "<br>";

echo "harga: " . $produk -> getHarga() ;
echo "<br>";

echo "stok: " . $produk -> getStok() ;
echo "<br>";

echo "pajak: " . $produk -> pajak() . "%" ;
echo "<br>";

echo "total harga setelah pajak: Rp." . $produk -> total ();
echo "<br>";

echo "Metode pembayaran: " . $produk -> payment(new Qris());

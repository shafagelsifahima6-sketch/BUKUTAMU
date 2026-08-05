<?php

class Siswa {
    public $nama;
    public $jurusan;

public function __construct($nama,$jurusan){
     $this->nama = $nama;
     $this->jurusan = $jurusan;
       
}
 public function perkenalan(){
    echo "halo,nama saya $this->nama dari jurusan $this->jurusan.<br>";
 }
}

$siswa1=new siswa("shafa","pplg");
$siswa1->perkenalan();

?>
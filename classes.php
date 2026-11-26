<?php

class Menu {
    protected $id;
    protected $nama;
    protected $harga;

    public function __construct($id, $nama, $harga) {
        $this->id = $id;
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getHarga() {
        return $this->harga;
    }

    public function setHarga($harga) {
        $this->harga = $harga;
    }

    public function displayInfo() {
        return "ID: {$this->id} | Nama: {$this->nama} | Harga: Rp {$this->harga}";
    }
}

class Makanan extends Menu {
    public function displayInfo() {
        return "[MAKANAN] " . parent::displayInfo();
    }
}

class Minuman extends Menu {
    public function displayInfo() {
        return "[MINUMAN] " . parent::displayInfo();
    }
}

?>
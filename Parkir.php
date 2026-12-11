<?php
class Parkir {
    // Property (private = encapsulation)
    private $plat;
    private $jenis;
    private $durasi;

    public function __construct($plat, $jenis, $durasi) {
        $this->plat = $plat;
        $this->jenis = $jenis;
        $this->durasi = $durasi;
    }

    // Getter
    public function getPlat() {
        return $this->plat;
    }

    public function getJenis() {
        return $this->jenis;
    }

    public function getDurasi() {
        return $this->durasi;
    }

    // Method 1: tarif jam pertama (switch-case)
    public function getTarifPertama() {
        switch ($this->jenis) {
            case "Mobil":
                return 5000;
            case "SUV":
                return 7000;
            case "Truk":
                return 10000;
            default:
                return 0;
        }
    }

    // Method 2: tarif jam berikutnya (switch-case)
    public function getTarifLanjut() {
        switch ($this->jenis) {
            case "Mobil":
                return 3000;
            case "SUV":
                return 4000;
            case "Truk":
                return 5000;
            default:
                return 0;
        }
    }

    // Method 3: hitung biaya (diskon kalau parkir lama)
    public function hitungBiaya() {
        $biaya = $this->getTarifPertama() + (($this->durasi - 1) * $this->getTarifLanjut());

        if ($this->durasi > 5) {
            $biaya = $biaya - ($biaya * 0.1);
        }

        return $biaya;
    }

    // Method 4: keterangan diskon
    public function getKeterangan() {
        if ($this->durasi > 5) {
            return "Diskon 10%";
        } else {
            return "Tanpa diskon";
        }
    }
}
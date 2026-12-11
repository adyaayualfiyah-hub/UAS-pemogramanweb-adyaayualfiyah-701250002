<?php
class Kendaraan
{
    private string $plat;
    private string $jenis;
    private int $durasi;

    public function __construct(string $plat, string $jenis, int $durasi)
    {
        $this->plat   = strtoupper($plat);
        $this->jenis  = $jenis;
        $this->durasi = $durasi;
    }

    public function getPlat(): string  { return $this->plat; }
    public function getJenis(): string { return $this->jenis; }
    public function getDurasi(): int   { return $this->durasi; }
}
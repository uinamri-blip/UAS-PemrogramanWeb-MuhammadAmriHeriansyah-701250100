<?php

class KaryawanCafe {
    // Property private (Encapsulation)
    private $nama;
    private $posisi;
    private $jamLembur;

    public function __construct($nama, $posisi, $jamLembur) {
        $this->nama = htmlspecialchars($nama);
        $this->posisi = $posisi;
        $this->jamLembur = (int)$jamLembur;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getPosisi() {
        return $this->posisi;
    }

    public function getJamLembur() {
        return $this->jamLembur;
    }

    // 1. Switch-case: Gaji pokok berdasarkan posisi di cafe
    public function gajiPokok() {
        switch ($this->posisi) {
            case 'Barista':
                return 3200000;
            case 'Kasir':
                return 2800000;
            case 'Kitchen':
                return 3500000;
            case 'Part-Time':
                return 1800000;
            default:
                return 0;
        }
    }

    // 2. If-else: Uang lembur (Rp 20.000/jam + bonus Rp 100.000 jika >= 5 jam)
    public function uangLembur() {
        if ($this->jamLembur <= 0) {
            return 0;
        }

        $total = $this->jamLembur * 20000;
        if ($this->jamLembur >= 5) {
            $total += 100000;
        }
        return $total;
    }

    // 3. If-else: Potongan 5% jika total gaji >= Rp 3.500.000
    public function potongan() {
        $kotor = $this->gajiPokok() + $this->uangLembur();
        if ($kotor >= 3500000) {
            return $kotor * 0.05;
        } else {
            return 0;
        }
    }

    public function gajiBersih() {
        return ($this->gajiPokok() + $this->uangLembur()) - $this->potongan();
    }
}
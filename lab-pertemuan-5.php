<?php
// LAB 5 — Inheritance & overriding
// Spesifikasi:
//  - Pegawai(string $nama, float $gajiPokok): hitungGaji(): float, FINAL info(): string
//  - Guru(nama, gajiPokok, int $jamMengajar)      -> gajiPokok + jamMengajar x 50.000
//  - Staf(nama, gajiPokok, float $tunjangan)       -> gajiPokok + tunjangan
//  - Honorer(nama, float $gajiPerJam, int $jamKerja) -> gajiPerJam x jamKerja
//  - Sekolah: tambahPegawai(Pegawai $p), totalGaji(): float  (komposisi)

class Pegawai
{
    public function __construct(
        protected string $nama,
        protected float $gajipokok
   ) {}
    
    public function hitungGaji(): float
    {
        return $this->gajipokok;
    }
    
    final public function info(): string
    {
        return "Nama: {$this->nama}, Gaji: " . $this->hitungGaji();
    }
     
}

// TODO: Guru, Staf, Honorer, Sekolah
class Guru extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajipokok,
        private int $jamMengajar
    ) {
        parent::__construct($nama, $gajipokok);
    }
    
    public function hitungGaji(): float
    {
        return $this->gajipokok + ($this->jamMengajar * 50000);
    }
}

class Staf extends pegawai
{
    public function __construct(
        string $nama,
        float $gajipokok,
        private float $tunjangan
   ) {
        parent::__construct($nama,$gajipokok);
    }
    
    public function hitungGaji(): float
    {
        return $this->gajipokok + $this->tunjangan;
    }
}

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        private float $gajiPerJam,
        private int $jamKerja
    ) {
        parent::__construct($nama, 0.0);
    }

    public function hitungGaji(): float
    {
        return $this->gajiPerJam * $this->jamKerja;
    }
}
class sekolah
{
    private array $daftarpegawai =[];
    
    public function tambahPegawai(pegawai $p): void
    {
        $this->daftarpegawai[] =$p;
    }
    
    public function totalGaji(): float
    {
        $total = 0.0;
        foreach ($this->daftarpegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }
        return $total;
    }
}

// --- CONTOH PENGUJIAN ---
$guru = new Guru("Budi", 4000000, 24);
$staf = new Staf("Siti", 3500000, 500000);
$honorer = new Honorer("Andi", 25000, 80);

echo $guru->info() . "\n";
echo $staf->info() . "\n";
echo $honorer->info() . "\n";

$sekolah = new Sekolah();
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

echo "Total Gaji Sekolah: " . $sekolah->totalGaji() . "\n";

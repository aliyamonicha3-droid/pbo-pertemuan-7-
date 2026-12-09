
<?php

// LAB 7 - TRAIT

// 1. Membuat Trait Timestampable
trait Timestampable
{
    protected ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}

// 2. Membuat Class Buku
class Buku
{
    use Timestampable;

    private string $judul;

    public function __construct(string $judul)
    {
        $this->judul = $judul;
        $this->touch();
    }

    public function getJudul(): string
    {
        return $this->judul;
    }
}

// 3. Membuat Class Anggota
class Anggota
{
    use Timestampable;

    private string $nama;

    public function __construct(string $nama)
    {
        $this->nama = $nama;
        $this->touch();
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

// 4. Membuat objek Buku dan Anggota
$buku = new Buku("Pemrograman PHP");
$anggota = new Anggota("Aliya");

// 5. Menampilkan data Buku
echo "<h3>Data Buku</h3>";
echo "Judul: " . $buku->getJudul() . "<br>";
echo "Dibuat: " . $buku->getCreatedAt() . "<br>";

// 6. Menampilkan data Anggota
echo "<h3>Data Anggota</h3>";
echo "Nama: " . $anggota->getNama() . "<br>";
echo "Dibuat: " . $anggota->getCreatedAt() . "<br>";

// 7. Menguji touch()
$buku->touch();
$anggota->touch();

echo "<br>Trait Timestampable berhasil digunakan!";

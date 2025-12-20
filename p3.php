<?php
// TUGAS 1 — Array + Foreach
echo "<h3>Tugas 1 — Array + Foreach</h3>";
$daftarBarang = ["Tas", "Pulpen", "Pensil", "Penghapus", "Buku"];
foreach ($daftarBarang as $barang) {
    echo $barang . "<br>";
}

echo "<br>";

// TUGAS 2 — Sorting
echo "<h3>Tugas 2 — Sorting</h3>";
$namaMahasiswa = ["Upin", "Ipin", "Mail", "Fizi", "Jarjit"];

echo "Sebelum sort: " . implode(", ", $namaMahasiswa) . "<br>";
sort($namaMahasiswa);
echo "Sesudah sort: " . implode(", ", $namaMahasiswa) . "<br>";

echo "<br>";

// TUGAS 3 — Array Asosiatif
echo "<h3>Tugas 3 — Array Asosiatif</h3>";
$biodata = [
    "Nama" => "Jule",
    "Umur" => 20,
    "Jurusan" => "Informatika"
];

foreach ($biodata as $key => $value) {
    echo "$key: $value<br>";
}

echo "<br>";

// TUGAS 4 — Tabel Multidimensi
echo "<h3>Tugas 4 — Tabel Multidimensi</h3>";
$produk = [
    ["Laptop", 8000000, 15],
    ["Mouse", 150000, 50],
    ["Keyboard", 500000, 30]
];

echo "<table border='1'>";
echo "<tr><th>Nama</th><th>Harga</th><th>Stok</th></tr>";
foreach ($produk as $item) {
    echo "<td>$item[0]</td>";
    echo "<td>Rp $item[1]</td>";
    echo "<td>$item[2]</td>";
    echo "</tr>";
}
echo "</table>";
?>
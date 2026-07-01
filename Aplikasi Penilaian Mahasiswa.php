<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Penilaian Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        table {
            width: 80%;
            border-collapse: collapse;
            margin: auto;
            background: white;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<?php

// Array data mahasiswa
$mahasiswa = [
    [
        "nama" => "Andi",
        "uts" => 80,
        "uas" => 85,
        "tugas" => 90
    ],
    [
        "nama" => "Budi",
        "uts" => 70,
        "uas" => 75,
        "tugas" => 80
    ],
    [
        "nama" => "Citra",
        "uts" => 90,
        "uas" => 95,
        "tugas" => 88
    ],
    [
        "nama" => "Dina",
        "uts" => 60,
        "uas" => 65,
        "tugas" => 70
    ]
];

// Function menghitung nilai akhir
function hitungNilaiAkhir($uts, $uas, $tugas)
{
    return ($uts * 0.3) + ($uas * 0.4) + ($tugas * 0.3);
}

// Function menentukan grade
function grade($nilai)
{
    if ($nilai >= 85)
        return "A";
    elseif ($nilai >= 75)
        return "B";
    elseif ($nilai >= 65)
        return "C";
    elseif ($nilai >= 50)
        return "D";
    else
        return "E";
}

// Function menentukan status
function statusLulus($nilai)
{
    return ($nilai >= 70) ? "Lulus" : "Tidak Lulus";
}

?>

<h2>APLIKASI PENILAIAN MAHASISWA</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>UTS</th>
        <th>UAS</th>
        <th>Tugas</th>
        <th>Nilai Akhir</th>
        <th>Grade</th>
        <th>Status</th>
    </tr>

<?php

$no = 1;

foreach($mahasiswa as $m){

    $akhir = hitungNilaiAkhir($m["uts"], $m["uas"], $m["tugas"]);
    $grade = grade($akhir);
    $status = statusLulus($akhir);

    echo "<tr>";
    echo "<td>".$no++."</td>";
    echo "<td>".$m["nama"]."</td>";
    echo "<td>".$m["uts"]."</td>";
    echo "<td>".$m["uas"]."</td>";
    echo "<td>".$m["tugas"]."</td>";
    echo "<td>".number_format($akhir,2)."</td>";
    echo "<td>".$grade."</td>";
    echo "<td>".$status."</td>";
    echo "</tr>";
}

?>

</table>

</body>
</html>
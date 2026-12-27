<?php
// =====================================================
// TUGAS PRAKTIK PHP DASAR - PERTEMUAN 10
// Profil Mahasiswa Dinamis
// Ganti data contoh di bawah dengan data mahasiswa Anda.
// =====================================================

// 1. IDENTITAS MAHASISWA
$mahasiswa = [
    "nama" => "Raihan Athallah Santika",
    "nim" => "24040700100",
    "prodi" => "Teknik Informatika",
    "semester" => 5
];

// 2. STATUS MAHASISWA (boolean) DAN TERNARY
// true = aktif, false = tidak aktif
$statusAktif = true;
$statusTeks = $statusAktif ? "Mahasiswa Aktif" : "Mahasiswa Tidak Aktif";
$statusClass = $statusAktif ? "active" : "inactive";

// 3. ARRAY DAFTAR MATA KULIAH (minimal 4)
$mataKuliah = [
    "Pemrograman PHP",
    "Basis Data",
    "Struktur Data",
    "Sistem Operasi",
    "Jaringan Komputer"
];

// 4. FUNGSI SEDERHANA
function tampilkanSalam($nama)
{
    return "Selamat datang, " . htmlspecialchars($nama, ENT_QUOTES, "UTF-8") . "!";
}

// Fungsi untuk mengamankan output HTML
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f6fb;
            color: #243247;
            line-height: 1.6;
        }

        .container {
            width: min(920px, 92%);
            margin: 48px auto;
        }

        .header {
            padding: 34px;
            border-radius: 18px;
            color: white;
            background: linear-gradient(135deg, #123b68, #167d9a);
            box-shadow: 0 12px 30px rgba(20, 55, 90, .14);
        }

        .eyebrow {
            margin: 0 0 8px;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: .82;
        }

        h1 {
            margin: 0;
            font-size: clamp(27px, 5vw, 38px);
        }

        .header p:last-child {
            margin-bottom: 0;
            opacity: .9;
        }

        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 22px;
        }

        .card {
            padding: 25px;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 20px rgba(25, 45, 75, .06);
        }

        .card h2 {
            margin: 0 0 18px;
            font-size: 19px;
            color: #123b68;
        }

        .identity-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 11px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .identity-row:last-child {
            border-bottom: 0;
        }

        .label {
            color: #718096;
        }

        .value {
            font-weight: 700;
            text-align: right;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
        }

        .active {
            color: #176b43;
            background: #e2f6eb;
        }

        .inactive {
            color: #9b3434;
            background: #fde8e8;
        }

        .course-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .course-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .course-list li:last-child {
            border-bottom: 0;
        }

        .number {
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            border-radius: 9px;
            color: #12627d;
            background: #e7f4f8;
            font-size: 13px;
            font-weight: 700;
        }

        .greeting {
            margin-top: 20px;
            padding: 16px 20px;
            border-left: 4px solid #16849a;
            border-radius: 8px;
            background: #eaf5f8;
            color: #24536a;
        }

        footer {
            padding: 22px 0;
            color: #8290a3;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            .container {
                margin: 22px auto;
            }

            .header {
                padding: 25px;
            }

            .content {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 21px;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <section class="header">
            <p class="eyebrow">Halaman Profil</p>
            <h1>Profil Mahasiswa</h1>
            <p>Informasi akademik dan daftar mata kuliah mahasiswa.</p>
        </section>

        <section class="content">
            <article class="card">
                <h2>Identitas Mahasiswa</h2>
                <div class="identity-row">
                    <span class="label">Nama</span>
                    <span class="value"><?= e($mahasiswa["nama"]); ?></span>
                </div>
                <div class="identity-row">
                    <span class="label">NIM</span>
                    <span class="value"><?= e($mahasiswa["nim"]); ?></span>
                </div>
                <div class="identity-row">
                    <span class="label">Program Studi</span>
                    <span class="value"><?= e($mahasiswa["prodi"]); ?></span>
                </div>
                <div class="identity-row">
                    <span class="label">Semester</span>
                    <span class="value"><?= e($mahasiswa["semester"]); ?></span>
                </div>
                <div class="identity-row">
                    <span class="label">Status</span>
                    <span class="value">
                        <span class="status <?= e($statusClass); ?>"><?= e($statusTeks); ?></span>
                    </span>
                </div>
            </article>

            <article class="card">
                <h2>Daftar Mata Kuliah</h2>
                <ul class="course-list">
                    <?php foreach ($mataKuliah as $index => $matkul): ?>
                        <li>
                            <span class="number"><?= $index + 1; ?></span>
                            <span><?= e($matkul); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>

        <div class="greeting">
            <?= tampilkanSalam($mahasiswa["nama"]); ?>
        </div>

        <footer>Praktik PHP Dasar &amp; Pemrograman Server-Side — Pertemuan 10</footer>
    </main>
</body>

</html>
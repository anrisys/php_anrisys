<?php
session_start();

// Fungsi untuk membersihkan input
function bersihkan_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Proses form tahap 1 (input baris dan kolom)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['baris']) && isset($_POST['kolom'])) {
    $baris = intval(bersihkan_input($_POST['baris']));
    $kolom = intval(bersihkan_input($_POST['kolom']));
    
    // Validasi input
    if ($baris > 0 && $kolom > 0) {
        $_SESSION['baris'] = $baris;
        $_SESSION['kolom'] = $kolom;
    } else {
        $error = "Jumlah baris dan kolom harus lebih dari 0";
    }
}

// Proses form tahap 2 (input data untuk setiap sel)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sel_data'])) {
    $data_sel = $_POST['sel_data'];
    $_SESSION['data_sel'] = $data_sel;
    header("Location: " . $_SERVER['PHP_SELF'] . "?tampil_hasil=1");
    exit;
}

// Tampilkan hasil
$tampil_hasil = isset($_GET['tampil_hasil']) && $_GET['tampil_hasil'] == 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal A</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        input[type="number"], input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            margin-bottom: 15px;
        }
        .hasil {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 4px;
            border-left: 4px solid #4CAF50;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Soal A</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($tampil_hasil && isset($_SESSION['data_sel'])): ?>
            <!-- TAMPILAN 3: Menampilkan hasil input -->
            <div class="hasil">
                <h2>Hasil Input Data:</h2>
                <?php
                $data_sel = $_SESSION['data_sel'];
                $baris = $_SESSION['baris'];
                $kolom = $_SESSION['kolom'];
                
                for ($i = 1; $i <= $baris; $i++) {
                    for ($j = 1; $j <= $kolom; $j++) {
                        $index = ($i - 1) * $kolom + ($j - 1);
                        $nilai = isset($data_sel[$index]) ? bersihkan_input($data_sel[$index]) : '';
                        echo "<p><strong>$i.$j : $nilai</strong></p>";
                    }
                }
                
                unset($_SESSION['baris']);
                unset($_SESSION['kolom']);
                unset($_SESSION['data_sel']);
                ?>
                <br>
                <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Kembali ke Form Awal</a>
            </div>
            
        <?php elseif (isset($_SESSION['baris']) && isset($_SESSION['kolom'])): ?>
            <!-- TAMPILAN 2: Form input data untuk setiap sel -->
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <table>
                    <?php
                    $baris = $_SESSION['baris'];
                    $kolom = $_SESSION['kolom'];
                    
                    for ($i = 1; $i <= $baris; $i++) {
                        echo "<tr>";
                        for ($j = 1; $j <= $kolom; $j++) {
                            echo "<td>L$i:$j:</td>";
                            echo "<td><input type='text' name='sel_data[]' placeholder='Contoh: a'></td>";
                        }
                        echo "</tr>";
                    }
                    ?>
                </table>
                <input type="submit" value="SUBMIT">
            </form>
            
        <?php else: ?>
            <!-- TAMPILAN 1: Form input baris dan kolom -->
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <table>
                    <tr>
                        <td>Inputkan Jumlah Baris:</td>
                        <td><input type="number" name="baris" min="1" required placeholder="Contoh: 1"></td>
                    </tr>
                    <tr>
                        <td>Inputkan Jumlah Kolom:</td>
                        <td><input type="number" name="kolom" min="1" required placeholder="Contoh: 3"></td>
                    </tr>
                </table>
                <input type="submit" value="SUBMIT">
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
// Koneksi database
$host = "localhost";
$user = "root";   
$pass = "Jraaa##121326";       
$db   = "testdb"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

function bersihkan_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

$search = isset($_GET['search']) ? bersihkan_input($_GET['search']) : "";

// Query
if ($search != "") {
    $stmt = $conn->prepare("SELECT hobi, COUNT(DISTINCT person_id) AS jumlah_person 
                            FROM hobi 
                            WHERE hobi LIKE ? 
                            GROUP BY hobi 
                            ORDER BY jumlah_person DESC");
    $param = "%" . $search . "%";
    $stmt->bind_param("s", $param);
} else { 
    $stmt = $conn->prepare("SELECT hobi, COUNT(DISTINCT person_id) AS jumlah_person 
                            FROM hobi 
                            GROUP BY hobi 
                            ORDER BY jumlah_person DESC");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hobi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 50%; margin-top: 20px; }
        th, td { border: 1px solid #888; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        .form-box { margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>Laporan Jumlah Orang per Hobi</h2>

<div class="form-box">
    <form method="get">
        <label>Cari Hobi:</label>
        <input type="text" name="search" value="search">
        <button type="submit">Search</button>
        <a href="soala2.php">Reset</a>
    </form>
</div>

<table>
    <tr>
        <th>Hobi</th>
        <th>Jumlah Person</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['hobi']) ?></td>
            <td><?= $row['jumlah_person'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

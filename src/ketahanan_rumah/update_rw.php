<?php
$rw = $_POST['rw'];
$score = floatval($_POST['score']);

$file = 'rw_data.json';
$data = json_decode(file_get_contents($file), true);

foreach ($data as &$item) {
    if ($item['rw'] === $rw) {
        // Tambahkan skor baru ke array RW tersebut
        $item['scores'][] = $score;
        // Hitung ulang rata-rata
        $item['avg_score'] = array_sum($item['scores']) / count($item['scores']);
    }
}

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
echo "Data RW $rw berhasil diperbarui!";
?>

<?php

$data = [
    "demam" => $_POST['demam'],
    "batuk" => $_POST['batuk'],
    "pilek" => $_POST['pilek'],
    "nyeri_otot" => $_POST['nyeri_otot'],
    "mual" => $_POST['mual'],
    "sesak" => $_POST['sesak'],
    "bintik_merah" => $_POST['bintik_merah']
];

$ch = curl_init('http://host.docker.internal:5000/diagnosa');

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch,CURLOPT_POST,true);

curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$result = curl_exec($ch);

if(curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
    exit;
}

$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if($httpcode !== 200){
    echo "HTTP error codeL $httpcode";
    exit;
}

$response = json_decode($result, true);
?>

<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosis</title>
</head>
<body>
    <h2>Hasil Diagnosis</h2>
    <p><strong>Hasil: </strong><?php echo htmlspecialchars($response['hasil']); ?></p>
    <p><strong>Saran: </strong><?php echo htmlspecialchars($response['saran']); ?></p>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Penyakit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Sistem Pakar Deteksi Penyakit Sederhana</h2>
        <form action="proses.php" method="post">
            <label for="demam">Apakah Anda mengalami demam tinggi?</label><br>
            <select id="demam" name="demam" required>
                <option value="ya">Ya</option>
                <option value="tidak">Tidak</option>
            </select><br><br>

            <label for="batuk">Apakah Anda mengalami batuk?</label><br>
            <select id="batuk" name="batuk" required>
                <option value="ya">Ya</option>
                <option value="tidak">Tidak</option>
            </select><br><br>

            <label for="pilek">Apakah Anda mengalami pilek?</label><br>
            <select id="pilek" name="pilek" required>
                <option value="ya">Ya</option>
                <option value="tidak">Tidak</option>
            </select><br><br>

            <label for="nyeri_otot">Apakah Anda mengalami nyeri otot ?</label><br>
            <select id="nyeri_otot" name="nyeri_otot" required>
                <option value="ya">Ya</option>
                <option value="tidak">Tidak</option>
            </select><br><br>

            <label for="mual">Apakah Anda mengalami mual?</label><br>
            <select id="mual" name="mual" required>
                <option value="ya">Ya</option>
                <option value="tidak">Tidak</option>
            </select><br><br>

            <label for="sesak">Apakah Anda mengalami sesak?</label><br>
            <select id="sesak" name="sesak" required>
                <option value="ya">Ya</option>
                <option value="tidak">Tidak</option>
            </select><br><br>

            <label for="bintik_merah">Apakah Anda mengalami bintik merah?</label><br>
            <select id="bintik_merah" name="bintik_merah" required>
                <option value="ya">Ya</option>
                <option value="tidak">Tidak</option>
            </select><br><br>

            <button type="submit">Diagnosa</button>
    </form>
    </div>
</body>
</html>
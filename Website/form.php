<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css?v=2.0">
    <title>Formulir 19715</title>

    <style>
        body {
    font-family: 'Arial', sans-serif;
    background-color: #ffefba;
    color: #333;
    margin: 0;
    padding: 20px;
    box-sizing: border-box;
}

h1 {
    text-align: center;
    color: #855f00;
    font-size: 3.5em;
    margin-bottom: 20px;
}

form {
    max-width: 500px;
    margin: 0 auto;
    background: #ffffff;
    padding: 30px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    transition: transform 0.3s ease-in-out;
}

form:hover {
    transform: scale(1.02);
}

.radio-group {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.radio-group label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 1.1em;
}

input, select, button {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1em;
}

input:focus, select:focus {
    border-color: #855f00;
    outline: none;
    box-shadow: 0 0 5px rgba(133, 95, 0, 0.5);
}

button {
    background-color: #855f00;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 1.1em;
    transition: background-color 0.3s;
}

button:hover {
    background-color: #6c4500;
}

button:active {
    background-color: #4d2c00;
}

label {
    font-size: 1.1em;
    margin-bottom: 5px;
}

select, input[type="text"], input[type="radio"] {
    font-size: 1.1em;
}

p {
    font-size: 1.2em;
    color: #855f00;
    margin-bottom: 10px;
}

    </style>
</head>
<body>
    <h1>BIODATA</h1>
    <form method="POST">
        <h2>Isilah Formulir di Bawah Ini</h2>
        <hr>

        <label for="txtNama">Nama Lengkap:</label>
        <input type="text" id="txtNama" name="txtNama" placeholder="Masukkan nama lengkap Anda"><br><br>

        <label for="txtNamaPanggilan">Nama Panggilan:</label>
        <input type="text" id="txtNamaPanggilan" name="txtNamaPanggilan" placeholder="Masukkan nama panggilan Anda"><br><br>

        <label for="jenkel">Jenis Kelamin:</label>
        <div class="radio-group">
            <label><input type="radio" name="jenkel" value="Laki-laki"> Laki-laki</label><br>
            <label><input type="radio" name="jenkel" value="Perempuan"> Perempuan</label>
        </div><br>

        <label for="agama">Agama:</label>
        <select name="agama" id="agama">
            <option value="Islam">Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Katolik">Katolik</option>
            <option value="Hindu">Hindu</option>
            <option value="Buddha">Buddha</option>
            <option value="Konghucu">Konghucu</option>
        </select><br><br>

        <label for="txtHobi">Hobi:</label>
        <input type="text" id="txtHobi" name="txtHobi" placeholder="Masukkan hobi Anda"><br><br>

        <label for="txtAlamat">Alamat:</label>
        <input type="text" id="txtAlamat" name="txtAlamat" placeholder="Masukkan alamat Anda"><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>

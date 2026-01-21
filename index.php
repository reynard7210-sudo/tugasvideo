<?php
include "kalkulasi.php";

$C = $F = $K = $R = "";

function konversiSuhu() {
    global $C, $F, $K, $R;

    if (isset($_GET['dor'])) {

        if ($_GET['dor'] == "hitung_c") {
            $C = cek_data("celcius");
            $F = c_to_f($C);
            $K = c_to_k($C);
            $R = c_to_r($C);
        }
        elseif ($_GET['dor'] == "hitung_f") {
            $F = cek_data("farenheit");
            $C = f_to_c($F);
            $K = c_to_k($C);
            $R = c_to_r($C);
        }
        elseif ($_GET['dor'] == "hitung_k") {
            $K = cek_data("kelvin");
            $C = k_to_c($K);
            $F = c_to_f($C);
            $R = c_to_r($C);
        }
        elseif ($_GET['dor'] == "hitung_r") {
            $R = cek_data("reamur");
            $C = r_to_c($R);
            $F = c_to_f($C);
            $K = c_to_k($C);
        }
    }
}

konversiSuhu();
?>

<html>
    <head>
        <title>Konversi suhu</title>
    </head>
    <body>
        <h1>Celcius =  <?= $C ?> <span>C</span></h1>
        <h1>Farenheit = <?= $F ?> <span>F</span></h1>
        <h1>Kelvin = <?= $K ?> <span>K</span></h1>
        <h1>Reamur = <?= $R ?> <span>R</span></h1>
        <hr>
        <form action="" method="get">
            <label>Celcius</label>
            <input type="number" name="celcius">
            <input type="submit" name="dor" value="hitung_c">
            <br>
            <label>Farenheit</label>
            <input type="number" name="farenheit">
            <input type="submit" name="dor" value="hitung_f">
            <br>
            <label>Kelvin</label>
            <input type="number" name="kelvin">
            <input type="submit" name="dor" value="hitung_k">
            <br>
            <label>Reamur</label>
            <input type="number" name="reamur">
            <input type="submit" name="dor" value="hitung_r">
            <br>
        </form>
         <button>
                <a href="index.php">
                    <p>BERSIHKAN</p>
            </button>
            
    </body>
</html>
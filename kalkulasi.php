<?php
    function cek_data($data){
        if(isset($_GET[$data]) == true){
            if($_GET[$data] == null){
                return 0;
            }else{
                return $_GET[$data];
            }
        }else{
            return 0;
        }
    }

function c_to_f($c){
    return ($c * 9/5) + 32;
}
function c_to_k($c){
    return $c + 273;
}
function c_to_r($c){
    return $c * 4/5;
}

function f_to_c($f){
    return ($f - 32) * 5/9;
}

function k_to_c($k){
    return $k - 273;
}

function r_to_c($r){
    return $r * 5/4;
}

?>
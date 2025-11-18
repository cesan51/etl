<?php

function sanitize($txt){

    return trim($txt);
}

function emailValidate($email){

    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== FALSE;

}

function normalizarNumero($valor){

    $valor = trim($valor);
    $valor = preg_replace('/[^0-9.,-]/', '', $valor);

    if(strpos($valor,'.')  !== false && strpos($valor, ',')){

        if(strrpos($valor,',') > strrpos($valor, '.')){

            $valor = str_replace('.', '', $valor);
            $valor = str_replace(',','.', $valor);
        } else {
            $valor = str_replace(',', '', $valor);
        }

    } elseif(strpos($valor, '.') !== false){

        $partes = explode('.', $valor);

        $esMiles = TRUE;

        for($i=1; $i < count($partes); $i++){

            if(strlen($partes[$i]) !== 3){
                $esMiles = FALSE;
                break;
            }
        }

        if($esMiles){
            $valor = str_replace('.', '', $valor);
        }

    } elseif (strpos($valor, ',') !== false){

        $valor = str_replace('.', '', $valor);
        $valor = str_replace(',', '.', $valor);

    }

    return floatval($valor);

}

?>
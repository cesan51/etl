<?php

function log_errors($msg){
    $ruta_log = __DIR__. '/../../logs/log_errors.log';

    file_put_contents($ruta_log, "[ ". date('Y-m-d H-m-s')." ] $msg\n", FILE_APPEND);
}

?>
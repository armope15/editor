<?php
if (isset($_POST['html'])) {
    $content = $_POST['html'];
    // IMPORTANTE: Asegúrate de que el servidor tenga permisos de escritura en index.html
    file_put_contents('index.html', $content);
    http_response_code(200);
}
?>
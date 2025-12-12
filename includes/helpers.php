<?php
function view($file, $data = []) {
    extract($data);
    require __DIR__ . '/../app/views/layouts/header.php';
    require __DIR__ . '/../app/views/' . $file . '.php';
    require __DIR__ . '/../app/views/layouts/footer.php';
}

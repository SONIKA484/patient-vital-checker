<?php
function scanFolder($path) {
    $items = scandir($path);

    foreach ($items as $item) {
        if ($item == "." || $item == "..") {
            continue;
        }

        $fullPath = $path . DIRECTORY_SEPARATOR . $item;

        if (is_dir($fullPath)) {
            echo "Directory: " . $item . "<br>";
            // Recursive call: function calls itself
            scanFolder($fullPath);
        } else {
            echo "File: " . $item . "<br>";
        }
    }
}
<?php
$filename = "example.txt";


$file_content = "Hello, this is the first line.\n";
if (file_put_contents($filename, $file_content)) {
    echo "File written successfully.<br>";
} else {
    echo "Error writing file.<br>";
}

$append_content = "This line is appended.\n";
if (file_put_contents($filename, $append_content, FILE_APPEND)) {
    echo "Content appended successfully.<br>";
} else {
    echo "Error appending content.<br>";
}

if (file_exists($filename)) {
    $read_content = file_get_contents($filename);
    echo "<h3>File Content:</h3>";
    echo "<pre>$read_content</pre>";
} else {
    echo "File does not exist.";
}
?>
<?php
$root = __DIR__;

/* ekstensi file yang ditampilkan */
$allowedExt = ['php','html','css','js','sql'];

/* folder yang DIKECUALIKAN */
$excludeFolders = ['gambar', 'dompdf', '.git', 'vendor'];

function tampilkanFile($dir, $root, $allowedExt, $excludeFolders) {
    $files = scandir($dir);

    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;

        $path = $dir . DIRECTORY_SEPARATOR . $file;

        /* lewati folder tertentu */
        if (is_dir($path)) {
            if (in_array($file, $excludeFolders)) continue;
            tampilkanFile($path, $root, $allowedExt, $excludeFolders);
        } else {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt)) continue;

            $relative = str_replace($root . DIRECTORY_SEPARATOR, '', $path);
            $content = htmlspecialchars(file_get_contents($path));

            echo "<b style='font-size:18px;'>📄 $relative</b><br>";
            echo "<pre style='margin-top:5px;margin-bottom:40px;'>$content</pre>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Semua Kode Project</title>
<style>
body{
    background:#ffffff;
    color:#000000;
    font-family:"Courier New", monospace;
    font-size:13px;
    padding:20px;
}
pre{
    white-space:pre-wrap;
    word-wrap:break-word;
}
</style>
</head>
<body>

<?php
tampilkanFile($root, $root, $allowedExt, $excludeFolders);
?>

</body>
</html>

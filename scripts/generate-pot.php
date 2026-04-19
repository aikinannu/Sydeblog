<?php
// Simple POT generator for the SydeBlog theme.
// Scans PHP files for common gettext calls and writes a basic languages/sydeblog.pot

$theme_root = realpath(__DIR__ . '/..');
$extensions = ['php', 'inc', 'tpl'];
$functions = ['__', '_e', '_x', 'esc_html__', 'esc_html_e', 'esc_attr__', 'esc_attr_e', '_n', '_ex', '_n_noop', '_nx', 'esc_html_x', 'esc_attr_x'];
$regex = '/\b(?:' . implode('|', array_map('preg_quote', $functions)) . ')\s*\(\s*([\'\"])((?:\\.|(?!\1).)*)\1/su';

$strings = [];
$iter = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($theme_root));
foreach ($iter as $file) {
    if ($file->isDir()) continue;
    $ext = pathinfo($file->getFilename(), PATHINFO_EXTENSION);
    if (!in_array($ext, $extensions, true)) continue;
    $content = @file_get_contents($file->getPathname());
    if ($content === false) continue;
    if (preg_match_all($regex, $content, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $m) {
            $msg = stripcslashes($m[2]);
            $rel = ltrim(str_replace($theme_root, '', $file->getPathname()), DIRECTORY_SEPARATOR);
            if (!isset($strings[$msg])) {
                $strings[$msg] = ['text' => $msg, 'refs' => []];
            }
            // approximate line number by searching for the match in the file
            $pos = strpos($content, $m[0]);
            $line = 1 + substr_count(substr($content, 0, $pos), "\n");
            $strings[$msg]['refs'][] = str_replace('\\', '/', $rel) . ':' . $line;
        }
    }
}

if (!is_dir($theme_root . '/languages')) {
    @mkdir($theme_root . '/languages', 0755, true);
}

$pot_file = $theme_root . '/languages/sydeblog.pot';
$pot = '';
$pot .= "msgid \"\"\n";
$pot .= "msgstr \"\"\n";
$pot .= "\"Project-Id-Version: sydeblog\\n\"\n";
$pot .= "\"POT-Creation-Date: " . date('Y-m-d H:iO') . "\\n\"\n";
$pot .= "\"PO-Revision-Date: YEAR-MO-DA HO:MI+ZONE\\n\"\n";
$pot .= "\"Last-Translator: FULL NAME <EMAIL@ADDRESS>\\n\"\n";
$pot .= "\"Language-Team: English\\n\"\n";
$pot .= "\"MIME-Version: 1.0\\n\"\n";
$pot .= "\"Content-Type: text/plain; charset=UTF-8\\n\"\n";
$pot .= "\"Content-Transfer-Encoding: 8bit\\n\"\n";
$pot .= "\"X-Generator: sydeblog-generate-pot.php\\n\"\n\n";

ksort($strings);
foreach ($strings as $s) {
    foreach ($s['refs'] as $r) {
        $pot .= "#: " . $r . "\n";
    }
    $msg = str_replace('"', '\\"', $s['text']);
    $pot .= 'msgid "' . $msg . "\n";
    $pot .= "msgstr \"\"\n\n";
}

file_put_contents($pot_file, $pot);
echo "Wrote: " . $pot_file . PHP_EOL;

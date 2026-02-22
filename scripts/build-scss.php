<?php



require_once dirname(__DIR__) . '/vendor/autoload.php';

use ScssPhp\ScssPhp\Compiler;
use ScssPhp\ScssPhp\OutputStyle;

$compiler = new Compiler();
$compiler->setImportPaths(dirname(__DIR__) . '/public/scss');
$compiler->setOutputStyle(OutputStyle::COMPRESSED);

$scss   = file_get_contents(dirname(__DIR__) . '/public/scss/main.scss');
$result = $compiler->compileString($scss);

$outPath = dirname(__DIR__) . '/public/css/main.css';
file_put_contents($outPath, $result->getCss());

echo "CSS compiled successfully → public/css/main.css\n";

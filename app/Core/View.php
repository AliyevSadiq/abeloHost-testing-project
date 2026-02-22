<?php



namespace App\Core;

class View
{
    private static ?\Smarty $instance = null;

    private function __construct() {}

    public static function getInstance(): \Smarty
    {
        if (self::$instance === null) {
            $smarty = new \Smarty();

            $smarty->setTemplateDir(BASE_PATH . '/views');
            $smarty->setCompileDir(BASE_PATH . '/storage/smarty/compile');
            $smarty->setCacheDir(BASE_PATH . '/storage/smarty/cache');
            $smarty->setConfigDir(BASE_PATH . '/storage/smarty/config');

            $smarty->caching = \Smarty::CACHING_OFF;

            $smarty->assign('APP_URL', Config::get('app.url'));

            self::$instance = $smarty;
        }

        return self::$instance;
    }
}

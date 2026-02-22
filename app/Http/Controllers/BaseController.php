<?php



namespace App\Http\Controllers;

use App\Core\View;

abstract class BaseController
{
    protected \Smarty $view;

    public function __construct()
    {
        $this->view = View::getInstance();
    }

    protected function render(string $template, array $data = []): void
    {
        foreach ($data as $key => $value) {
            $this->view->assign($key, $value);
        }

        $this->view->display($template);
    }

    protected function abort(int $code = 404): void
    {
        http_response_code($code);
        $this->view->display('errors/404.tpl');
        exit;
    }
}

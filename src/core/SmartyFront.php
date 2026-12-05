<?php
use \Smarty\Smarty;
class SmartyFront extends Smarty
{
    public const SMARTY_TEMPLATES = ROOT . '/smarty/templates/';
    public const SMARTY_COMPILED = ROOT . '/smarty/templates_c/';
    public const SMARTY_CACHE = ROOT . '/smarty/cache/';

    public function __construct()
    {
        $this->setTemplateDir(self::SMARTY_TEMPLATES);
        $this->setCompileDir(self::SMARTY_COMPILED);
        $this->setCacheDir(self::SMARTY_CACHE);
        parent::__construct();
    }
}
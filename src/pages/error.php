<?php
header("HTTP/1.0 404 Not Found");

$title = 'Error';
$description = 'Errors page';

$Smarty = new SmartyFront();
$Smarty->assign('title', $title);
$Smarty->assign('description', $description);
$Smarty->assign('root', ROOT);
$Smarty->assign('content', $Smarty->fetch(TPL_PATH . 'error.tpl'));
$Smarty->display(TPL_PATH . 'index.tpl');

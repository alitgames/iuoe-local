<?php
//login page
$smarty = new SmartyFront();

$title = 'Login | iuoe local';
$description = 'Forecast application for IUOE local';
$titleH1 = 'Sign In';

$smarty->assign('root', ROOT);
$smarty->assign('userLoggedIn', false);
$smarty->assign('title', $title);
$smarty->assign('description', $description);
$smarty->assign('content', $smarty->fetch(TPL_PATH . 'login.tpl'));
$smarty->display(TPL_PATH . 'index.tpl');

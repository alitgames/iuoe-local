<?php
// Home page
$smarty = new SmartyFront();
// cache off
$smarty->setCaching(0);

$locationMessage = 'Please start searching for a city';
$displayUpdateButton = false;
$currentForecastContent = '';
$forecastContent = '';
$forcastDataRaw = false;

// get user data
$cookie = new CookieManager();
if ($userId = $cookie->getLoggedUserId()) {
  $user = new User();
  $userName = $user->getUserNameById($userId);
}

// get location code
$locationCodes = [
  'request' => null,
  'history' => null
];
if (isset($_GET['q']) && intval($_GET['q'])) {
  $locationCodes['request'] = intval($_GET['q']);
}

// get last search location code
$searchHistory = new SearchHistory();
$locationCodes['history'] = $searchHistory->getLocationCodeByUserId($userId);

// request forcast data
$forcast = new ForecastClient();
foreach ($locationCodes as $locationCode) {
  if ($locationCode !== null && ($forcastDataRaw = $forcast->sendRequiest($locationCode)) !== false) {
    $locationMessage = sprintf('%s, %s, %s', $forcastDataRaw['location']['name'], $forcastDataRaw['location']['region'] ?: '', $forcastDataRaw['location']['country']);
    $currentForecastContent = $forcast->prepareCurrentData($forcastDataRaw['current']);
    $forecastContent = $forcast->prepareForecastData($forcastDataRaw['forecast']['forecastday']);
    $searchHistory->storeLocationSearch($locationCode, $userId);

    $displayUpdateButton = true;
    break;
  }
}

// settings for html head (not imortant for this app)
$title = 'Always Sunny Forecast | Home page';
$description = 'Always Sunny Forecast is a simple forecast application.';
$keywords = 'forcast, weather';

// add js
$js = [
  JS_PATH . 'global.min.js',
  JS_PATH . 'city-search.min.js',
  JS_PATH . 'city-search-element.js'
];

$smarty->assign('title', $title);
$smarty->assign('displayUpdateButton', $displayUpdateButton);
$smarty->assign('welcomMessage', !$forcastDataRaw ? 'Welcome to Always Sunny Forecast!' : '');
$smarty->assign('userName', $userName);
$smarty->assign('displayLogoutButton', true);
$smarty->assign('locationMessage', $locationMessage);
$smarty->assign('currentForecastContent', $currentForecastContent);
$smarty->assign('forecastContent', $forecastContent);
$smarty->assign('description', $description);
$smarty->assign('keywords', $keywords);
$smarty->assign('thumbnail', '');
$smarty->assign('js', $js);
$smarty->assign('content', $smarty->fetch(TPL_PATH . 'home.tpl'));
$smarty->assign('root', ROOT);
$smarty->display(TPL_PATH . 'index.tpl');

<?php
// Home page
$smarty = new SmartyFront();
// cache off
$smarty->setCaching(0);

$welcomMessage = '';
$locationMessage = 'Please start searching for a city';
$displayUpdateButton = false;
$currentForecastContent = '';
$forecastContent = '';

// get user data
$cookie = new CookieManager();
$userId = $cookie->getLoggedUserId();
$user = new User();
$userName = $user->getUserNameById($userId);

// get location code
$locationCode = '';
if (isset($_GET['q']) && intval($_GET['q'])) {
  $locationCode = intval($_GET['q']);
}
// get last search location code
$searchHistory = new SearchHistory();
$lastSearchLocationCode = $searchHistory->getLocationCodeByUserId($userId);

// set locationCode if empty request and history exists
if (!$locationCode && $lastSearchLocationCode) {
  $locationCode = $lastSearchLocationCode;
}

if ($locationCode) {
  $forcast = new ForecastClient();

  if (false !== ($forcastData = $forcast->sendRequiest($locationCode))) {
    $locationMessage = sprintf('%s, %s, %s', $forcastData['location']['name'], $forcastData['location']['region'] ?: '', $forcastData['location']['country']);
    $currentForecastContent = $forcast->prepareCurrentData($forcastData['current']);
    $forecastContent = $forcast->prepareForecastData($forcastData['forecast']['forecastday']);
    $searchHistory->storeLocationSearch($locationCode, $userId);

    $displayUpdateButton = true;

  } elseif ($lastSearchLocationCode && false !== ($forcastData = $forcast->sendRequiest($lastSearchLocationCode))) {
    $locationMessage = sprintf('%s, %s, %s', $forcastData['location']['name'], $forcastData['location']['region'] ?: '', $forcastData['location']['country']);
    $currentForecastContent = $forcast->prepareCurrentData($forcastData['current']);
    $forecastContent = $forcast->prepareForecastData($forcastData['forecast']['forecastday']);
    $searchHistory->storeLocationSearch($locationCode, $userId);

    $displayUpdateButton = true;
  }

} else {
  $welcomMessage = 'Welcome to Always Sunny Forecast!';
}

// settings for html head (not imortant for this app)
$title = 'Always Sunny Forecast | Home page';
$description = 'Always Sunny Forecast is a simple forecast application.';
$keywords = 'forcast, weather';

$js = [
  JS_PATH . 'global.min.js',
  JS_PATH . 'city-search.min.js',
  JS_PATH . 'city-search-element.js'
];

$smarty->assign('title', $title);
$smarty->assign('displayUpdateButton', $displayUpdateButton);
$smarty->assign('welcomMessage', $welcomMessage);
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

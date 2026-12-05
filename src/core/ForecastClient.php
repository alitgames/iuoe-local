<?php

final class ForecastClient extends ClientAbstract
{
    protected string $apiKey = '39e68c9caad64f5fb3302335263011';
    protected string $apiUrl = 'https://api.weatherapi.com/v1/forecast.json';
    // some params used to limit data, but don't work. Ex:current_fields,day_fields
    protected array $params = [
        'days' => '5',
        'current_fields' => 'temp_c,wind_kph,temp_c,last_updated,humidity,condition,feelslike_c,chance_of_rain,
chance_of_snow,vis_km',
        'day_fields' => 'temp_c,wind_kph,temp_c,last_updated,humidity,condition,feelslike_c,chance_of_rain,
chance_of_snow,vis_km',
        'aqi' => 'no',
        'pollen' => 'no'
    ];

    public function sendRequiest(int $locationCode, array $params = []): array|bool
    {
        if (true !== Validation::validate($locationCode, 'int', 999999999, 0)) {
            return false;
        }
        // set default params
        if (empty($params)) {
            $params = $this->params;
        }
        // build url
        $params['key'] = $this->apiKey;
        $params['q'] = sprintf('id:%d', $locationCode);
        $params = http_build_query($params);
        $url = sprintf('%s?%s', $this->apiUrl, $params);
        // request data
        $jsonData = file_get_contents($url);

        // validate response
        if ($jsonData === false) {
            return false;
        }
        if (!$data = json_decode($jsonData, true)) {
            return false;
        }
        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }

        return $data;
    }

    public function prepareForecastData(array $data): array
    {
        $formatted = [];
        foreach ($data as $key => $dayData) {
            $timestamp = strtotime($dayData['date']);
            $date = date('l, M j, Y', $timestamp);
            $formatted[$key]['Date'] = $date;
            $formatted[$key]['Condition'] = $dayData['day']['condition']['text'];
            $formatted[$key]['Icon'] = $dayData['day']['condition']['icon'];
            $formatted[$key]['Temperature'] = $dayData['day']['avgtemp_c'] . '&deg;C';
            $formatted[$key]['Humidity'] = $dayData['day']['avghumidity'] . '&#37;';
            $formatted[$key]['Wind'] = $dayData['day']['maxwind_kph'] . 'km/h';
        }
        return $formatted;
    }

    public function prepareCurrentData(array $data): array
    {
        $formatted = [];
        $timestamp = strtotime($data['last_updated']);
        $date = date('l, M j, Y g:i A', $timestamp);
        $formatted['Updated'] = $date;
        $formatted['Condition'] = $data['condition']['text'];
        $formatted['Icon'] = $data['condition']['icon'];
        $formatted['Temperature'] = $data['temp_c'] . '&deg;C';
        $formatted['Feels Like'] = $data['feelslike_c'] . '&deg;C';
        $formatted['Humidity'] = $data['humidity'] . '&#37;';
        $formatted['Wind'] = $data['wind_kph'] . 'km/h';

        return $formatted;
    }

}
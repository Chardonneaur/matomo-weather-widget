<?php
/**
 * Matomo - free/libre analytics platform
 *
 * @link https://matomo.org
 * @license http://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\WeatherWidget\Widgets;

use Piwik\Http;
use Piwik\Piwik;
use Piwik\Widget\Widget;
use Piwik\Widget\WidgetConfig;

class Weather extends Widget
{
    // Coordonnées de Paris, France
    private const LATITUDE = 48.8566;
    private const LONGITUDE = 2.3522;
    private const CITY_NAME = 'Paris, France';

    // Codes météo WMO vers descriptions et icônes
    private const WEATHER_CODES = [
        0 => ['description' => 'Ciel dégagé', 'icon' => '☀️'],
        1 => ['description' => 'Principalement dégagé', 'icon' => '🌤️'],
        2 => ['description' => 'Partiellement nuageux', 'icon' => '⛅'],
        3 => ['description' => 'Couvert', 'icon' => '☁️'],
        45 => ['description' => 'Brouillard', 'icon' => '🌫️'],
        48 => ['description' => 'Brouillard givrant', 'icon' => '🌫️'],
        51 => ['description' => 'Bruine légère', 'icon' => '🌧️'],
        53 => ['description' => 'Bruine modérée', 'icon' => '🌧️'],
        55 => ['description' => 'Bruine dense', 'icon' => '🌧️'],
        56 => ['description' => 'Bruine verglaçante légère', 'icon' => '🌧️'],
        57 => ['description' => 'Bruine verglaçante dense', 'icon' => '🌧️'],
        61 => ['description' => 'Pluie légère', 'icon' => '🌧️'],
        63 => ['description' => 'Pluie modérée', 'icon' => '🌧️'],
        65 => ['description' => 'Pluie forte', 'icon' => '🌧️'],
        66 => ['description' => 'Pluie verglaçante légère', 'icon' => '🌧️'],
        67 => ['description' => 'Pluie verglaçante forte', 'icon' => '🌧️'],
        71 => ['description' => 'Neige légère', 'icon' => '🌨️'],
        73 => ['description' => 'Neige modérée', 'icon' => '🌨️'],
        75 => ['description' => 'Neige forte', 'icon' => '❄️'],
        77 => ['description' => 'Grains de neige', 'icon' => '🌨️'],
        80 => ['description' => 'Averses légères', 'icon' => '🌦️'],
        81 => ['description' => 'Averses modérées', 'icon' => '🌦️'],
        82 => ['description' => 'Averses violentes', 'icon' => '⛈️'],
        85 => ['description' => 'Averses de neige légères', 'icon' => '🌨️'],
        86 => ['description' => 'Averses de neige fortes', 'icon' => '🌨️'],
        95 => ['description' => 'Orage', 'icon' => '⛈️'],
        96 => ['description' => 'Orage avec grêle légère', 'icon' => '⛈️'],
        99 => ['description' => 'Orage avec grêle forte', 'icon' => '⛈️'],
    ];

    public static function configure(WidgetConfig $config)
    {
        $config->setCategoryId('WeatherWidget_Weather');
        $config->setName('WeatherWidget_TodayWeather');
        $config->setOrder(1);
    }

    public function render()
    {
        try {
            $weatherData = $this->fetchWeatherData();
            return $this->renderWeatherWidget($weatherData);
        } catch (\Exception $e) {
            return $this->renderError($e->getMessage());
        }
    }

    private function fetchWeatherData(): array
    {
        $url = sprintf(
            'https://api.open-meteo.com/v1/forecast?latitude=%s&longitude=%s&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m&timezone=Europe/Paris',
            self::LATITUDE,
            self::LONGITUDE
        );

        $response = Http::sendHttpRequest($url, 10);
        $data = json_decode($response, true);

        if (!$data || !isset($data['current'])) {
            throw new \Exception(Piwik::translate('WeatherWidget_ErrorFetchingData'));
        }

        return $data['current'];
    }

    private function getWeatherInfo(int $code): array
    {
        return self::WEATHER_CODES[$code] ?? ['description' => 'Inconnu', 'icon' => '❓'];
    }

    private function renderWeatherWidget(array $data): string
    {
        $weatherCode = (int)($data['weather_code'] ?? 0);
        $weatherInfo = $this->getWeatherInfo($weatherCode);
        $temperature = round($data['temperature_2m'] ?? 0);
        $humidity = $data['relative_humidity_2m'] ?? 0;
        $windSpeed = round($data['wind_speed_10m'] ?? 0);

        $html = <<<HTML
<div style="padding: 20px; text-align: center; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    <div style="font-size: 14px; color: #666; margin-bottom: 10px;">
        📍 %s
    </div>
    <div style="font-size: 64px; margin: 10px 0;">
        %s
    </div>
    <div style="font-size: 36px; font-weight: bold; color: #333; margin: 10px 0;">
        %d°C
    </div>
    <div style="font-size: 16px; color: #555; margin-bottom: 15px;">
        %s
    </div>
    <div style="display: flex; justify-content: center; gap: 30px; font-size: 14px; color: #666;">
        <div>
            💧 %s: %d%%
        </div>
        <div>
            💨 %s: %d km/h
        </div>
    </div>
    <div style="margin-top: 15px; font-size: 11px; color: #999;">
        %s: Open-Meteo.com
    </div>
</div>
HTML;

        return sprintf(
            $html,
            htmlspecialchars(self::CITY_NAME),
            $weatherInfo['icon'],
            $temperature,
            htmlspecialchars($weatherInfo['description']),
            Piwik::translate('WeatherWidget_Humidity'),
            $humidity,
            Piwik::translate('WeatherWidget_Wind'),
            $windSpeed,
            Piwik::translate('WeatherWidget_DataSource')
        );
    }

    private function renderError(string $message): string
    {
        return sprintf(
            '<div style="padding: 30px; text-align: center; color: #c00;">
                <div style="font-size: 48px;">⚠️</div>
                <div style="margin-top: 10px;">%s</div>
                <div style="margin-top: 5px; font-size: 12px; color: #666;">%s</div>
            </div>',
            Piwik::translate('WeatherWidget_ErrorTitle'),
            htmlspecialchars($message)
        );
    }
}

# Weather Widget

## Description

Display real-time weather information directly on your Matomo dashboard. The widget shows current temperature, weather conditions, humidity, and wind speed for any location in the world.

Powered by the free [Open-Meteo API](https://open-meteo.com/) — no API key required.

### Features

- **Configurable location** — Set any city by latitude/longitude from the admin settings
- **Metric & Imperial units** — Switch between °C/km/h and °F/mph
- **Multilingual** — Weather descriptions are fully translated (English and French included)
- **Smart caching** — API responses are cached for 30 minutes to keep your dashboard fast
- **Graceful degradation** — Serves cached data if the weather API is temporarily unavailable
- **Dark mode compatible** — Uses CSS custom properties for theme support

### How it works

Once activated, add the "Today's Weather" widget to any dashboard. Configure the location and units in **Administration > General Settings > WeatherWidget**.

## FAQ

**How do I change the city?**

Go to Administration > General Settings, find the WeatherWidget section, and update the latitude, longitude, city name, and timezone fields.

**Does this plugin make external requests?**

Yes, it calls the Open-Meteo API (api.open-meteo.com) to fetch weather data. Requests are cached for 30 minutes to minimize external calls.

**Do I need an API key?**

No. Open-Meteo provides free weather data without authentication.

## Changelog

### 1.0.0

- Initial release
- Current weather display with temperature, humidity, wind speed
- Configurable location via admin settings (latitude, longitude, city name, timezone)
- Metric and imperial unit support
- 30-minute response caching with stale-cache fallback
- English and French translations
- Dark mode support via CSS custom properties
- Input validation on all settings (numeric ranges, timezone whitelist, length limits)

## Support

Please report issues on the plugin's repository.

## License

GPL v3+

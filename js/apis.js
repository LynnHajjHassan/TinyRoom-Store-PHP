/*
This file calls the Open-Meteo weather API and the Frankfurter currency API.
The comments explain how information moves from the form to the API and back.
*/

// This waits until the HTML page is ready.
document.addEventListener('DOMContentLoaded', function () {
    const weatherForm = document.getElementById('weather-form');
    const currencyForm = document.getElementById('currency-form');

    if (weatherForm) {
        weatherForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const input = document.getElementById('weather-city').value.trim();
            const result = document.getElementById('weather-result');
            result.textContent = 'Loading weather...';
            try {
                const parts = input.split(',');
                const city = parts[0].trim();
                const region = parts.slice(1).join(',').trim().toLowerCase();
                const locations = await fetch(`https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=10&language=en&format=json`).then(r => r.json());
                if (!locations.results?.length) throw new Error('The city could not be found.');
                let place = locations.results[0];
                if (region) {
                    place = locations.results.find(item => [item.admin1,item.admin2,item.country,item.country_code].filter(Boolean).join(' ').toLowerCase().includes(region)) || place;
                }
                const data = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${place.latitude}&longitude=${place.longitude}&current=temperature_2m,apparent_temperature,weather_code&daily=temperature_2m_max,temperature_2m_min&temperature_unit=celsius&timezone=auto&forecast_days=3`).then(r => r.json());
                const rows = data.daily.time.map((date,i) => `<tr><td>${date}</td><td>${data.daily.temperature_2m_min[i]} °C</td><td>${data.daily.temperature_2m_max[i]} °C</td></tr>`).join('');
                result.innerHTML = `<h2>${place.name}${place.admin1 ? ', '+place.admin1 : ''}, ${place.country || ''}</h2><p class="price">${data.current.temperature_2m} °C</p><p>Feels like ${data.current.apparent_temperature} °C.</p><div class="table-wrap"><table><thead><tr><th>Date</th><th>Low</th><th>High</th></tr></thead><tbody>${rows}</tbody></table></div>`;
            } catch (error) { result.textContent = error.message; }
        });
    }

    if (currencyForm) {
        currencyForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const amount = Number(document.getElementById('currency-amount').value);
            const target = document.getElementById('currency-target').value;
            const result = document.getElementById('currency-result');
            result.textContent = 'Loading rate...';
            try {
                const data = await fetch(`https://api.frankfurter.dev/v2/rate/CAD/${target}`).then(r => {
                    if (!r.ok) throw new Error('The currency service did not answer.');
                    return r.json();
                });
                result.innerHTML = `<h2>Conversion result</h2><p class="price">${amount.toFixed(2)} CAD = ${(amount * Number(data.rate)).toFixed(2)} ${target}</p><p>1 CAD = ${Number(data.rate).toFixed(4)} ${target}</p>`;
            } catch (error) { result.textContent = error.message; }
        });
    }
});

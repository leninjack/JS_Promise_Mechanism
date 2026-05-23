const countryEl = document.getElementById('country');
const cityEl = document.getElementById('city');
const resultDiv = document.getElementById('result');


fetch('api.php?action=get_countries')
    .then(res => res.json())
    .then(data => {
        data.forEach(c => {
            let opt = document.createElement('option');
            opt.value = c.id;
            opt.textContent = c.name;
            countryEl.appendChild(opt);
        });
    });


countryEl.addEventListener('change', function() {
    const countryId = this.value;
    if (!countryId) return;

    fetch(`api.php?action=get_cities&country_id=${countryId}`)
        .then(res => res.json())
        .then(data => {
            cityEl.innerHTML = '<option value="">-- Select City --</option>';
            data.forEach(city => {
                let opt = document.createElement('option');
                opt.value = city.id;
                opt.textContent = city.name;
                cityEl.appendChild(opt);
            });
        });
});


document.getElementById('btnTransaction').addEventListener('click', function() {
    // Get text values for display
    const countryName = countryEl.options[countryEl.selectedIndex].text;
    const cityName = cityEl.options[cityEl.selectedIndex].text;
    const currency = document.getElementById('currency').value;

    const payload = {
        client: document.getElementById('client').value,
        email: document.getElementById('email').value,
        country_id: countryEl.value,
        city_id: cityEl.value,
        amount: document.getElementById('amount').value,
        to_currency: currency
    };

    fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                resultDiv.style.display = 'block';

                // Build the detailed summary
                resultDiv.innerHTML = `
                <strong>Transaction Info:</strong><br>
                Client: ${payload.client}<br>
                Email: ${payload.email}<br>
                Location: ${countryName}, ${cityName}
                <hr>
                <strong>Converted Amount: ${data.converted_value} ${currency}</strong>
            `;
            }
        })
        .catch(err => {
            alert("Server error. Please check api.php connection.");
        });
});
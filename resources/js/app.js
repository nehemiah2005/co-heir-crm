import './bootstrap';

const addressPicker = document.querySelector('[data-ncr-address-picker]');

if (addressPicker) {
    const citySelect = addressPicker.querySelector('#city_code');
    const barangaySelect = addressPicker.querySelector('#barangay_code');
    const status = addressPicker.querySelector('[data-address-status]');
    const citiesUrl = addressPicker.dataset.citiesUrl;
    const barangaysUrlTemplate = addressPicker.dataset.barangaysUrlTemplate;
    const oldCity = addressPicker.dataset.oldCity;
    const oldBarangay = addressPicker.dataset.oldBarangay;

    const renderOptions = (select, records, placeholder, selectedValue = '') => {
        select.replaceChildren();

        const placeholderOption = document.createElement('option');
        placeholderOption.value = '';
        placeholderOption.textContent = placeholder;
        select.append(placeholderOption);

        records.forEach((record) => {
            const option = document.createElement('option');
            option.value = record.code;
            option.textContent = record.name;
            select.append(option);
        });

        select.disabled = records.length === 0;
        select.value = selectedValue;
    };

    const fetchOptions = async (url) => {
        const response = await fetch(url, {
            headers: {
                Accept: 'application/json',
            },
        });
        const records = await response.json();

        if (!response.ok) {
            throw new Error(records.message || 'Unable to load NCR address data.');
        }

        if (!Array.isArray(records)) {
            throw new Error('PSA returned an invalid address list.');
        }

        return records;
    };

    const loadBarangays = async (cityCode, selectedBarangay = '') => {
        renderOptions(barangaySelect, [], cityCode ? 'Loading barangays...' : 'Choose a city first');
        status.textContent = '';

        if (!cityCode) {
            return;
        }

        try {
            const url = barangaysUrlTemplate.replace('CITY_CODE', encodeURIComponent(cityCode));
            const barangays = await fetchOptions(url);

            if (citySelect.value !== cityCode) {
                return;
            }

            renderOptions(barangaySelect, barangays, 'Select a barangay', selectedBarangay);

            if (barangays.length === 0) {
                status.textContent = 'No barangays were found for the selected city.';
            }
        } catch (error) {
            if (citySelect.value !== cityCode) {
                return;
            }

            status.textContent = error instanceof Error ? error.message : 'Unable to load NCR barangays.';
            renderOptions(barangaySelect, [], 'Barangays are unavailable');
        }
    };

    citySelect.addEventListener('change', () => {
        loadBarangays(citySelect.value);
    });

    fetchOptions(citiesUrl)
        .then((cities) => {
            renderOptions(citySelect, cities, 'Select a city / municipality', oldCity);

            if (cities.length === 0) {
                status.textContent = 'No NCR cities or municipalities were returned by PSA.';
                return;
            }

            if (citySelect.value) {
                loadBarangays(citySelect.value, oldBarangay);
            }
        })
        .catch((error) => {
            status.textContent = error instanceof Error ? error.message : 'Unable to load NCR cities.';
            renderOptions(citySelect, [], 'NCR cities are unavailable');
        });
}

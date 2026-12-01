const form = document.getElementById('reservation-form');
const statusBox = document.getElementById('form-status');
const dateField = document.getElementById('date');
const today = new Intl.DateTimeFormat('en-CA', {
    timeZone: 'Africa/Nairobi', year: 'numeric', month: '2-digit', day: '2-digit'
}).formatToParts(new Date());
const datePart = type => today.find(part => part.type === type).value;
dateField.min = `${datePart('year')}-${datePart('month')}-${datePart('day')}`;

function showStatus(message, success) {
    statusBox.textContent = message;
    statusBox.className = 'form-status ' + (success ? 'success' : 'error');
}

form.addEventListener('submit', async function (event) {
    event.preventDefault();
    const data = new FormData(form);
    const name = data.get('name').trim();
    const phone = data.get('phone').trim();
    const guests = Number(data.get('guests'));
    if (!name || !/^[+]?[-0-9 ()]+$/.test(phone) ||
        phone.replace(/\D/g, '').length < 7 || phone.replace(/\D/g, '').length > 15 ||
        data.get('date') < dateField.min || !Number.isInteger(guests) || guests < 1 || guests > 30) {
        showStatus('Enter a valid name, telephone number, date and guest count (1–30).', false);
        return;
    }
    const button = form.querySelector('button[type="submit"]');
    button.disabled = true;
    try {
        const response = await fetch(form.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
        const result = await response.json();
        if (!response.ok || !result.success) {
            showStatus(result.message || 'Reservation could not be saved.', false);
        } else {
            showStatus(result.message, true);
            form.reset();
        }
    } catch (error) {
        showStatus('Unable to contact the reservation server. Open the website through XAMPP and try again.', false);
    } finally {
        button.disabled = false;
    }
});

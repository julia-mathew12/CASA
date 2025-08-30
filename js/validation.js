
document.addEventListener('DOMContentLoaded', function() {
    const guardianContact = document.getElementById('guardiancontact');
    const contactError = document.getElementById('contact-error');

    guardianContact.addEventListener('input', function() {
        const value = guardianContact.value;

        // Basic validation for 10-digit number
        if (!/^\d{10}$/.test(value)) {
            contactError.textContent = 'Please enter a valid 10-digit contact number.';
            contactError.style.display = 'block';
        } else {
            contactError.style.display = 'none';
        }
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const phone = document.getElementById('phone');
    const contactError = document.getElementById('contact-error');

    phone.addEventListener('input', function() {
        const value = phone.value;

        // Basic validation for 10-digit number
        if (!/^\d{10}$/.test(value)) {
            contactError.textContent = 'Please enter a valid 10-digit contact number.';
            contactError.style.display = 'block';
        } else {
            contactError.style.display = 'none';
        }
    });
});
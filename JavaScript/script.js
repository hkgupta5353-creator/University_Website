let i = 0, pics = document.querySelectorAll('.img');
        setInterval(next, 3000); 
        function next() { pics[i].style.display = 'none'; i = (i + 1) % pics.length; pics[i].style.display = 'block'; }
document.querySelector('form').addEventListener('submit', function(e) {
    // 1. Get field values
    const fName = document.querySelector('input[name="firstName"]').value;
    const lName = document.querySelector('input[name="lastName"]').value;
    const email = document.querySelector('input[name="email"]').value;
    const contact = document.querySelector('input[name="contact"]').value;
    const address = document.querySelector('textarea[name="address"]').value;

    // 2. Patterns (Regex)
    const nameRegex = /^[A-Za-z\s]+$/;         // Letters and spaces only
    const phoneRegex = /^[0-9]+$/;             // Digits only
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Basic valid email pattern
    const pinRegex = /\b\d{6}\b/;              // Exactly 6 digits anywhere in address

    // 3. Validation Logic
    if (!nameRegex.test(fName) || !nameRegex.test(lName)) {
        alert("Names must only contain letters (no numbers or special characters).");
        e.preventDefault();
    } 
    else if (!emailRegex.test(email)) {
        alert("Please enter a valid email address.");
        e.preventDefault();
    }
    else if (!phoneRegex.test(contact)) {
        alert("Phone number must contain digits only.");
        e.preventDefault();
    }
    else if (!pinRegex.test(address)) {
        alert("Address must include a valid 6-digit PIN code.");
        e.preventDefault();
    }
});
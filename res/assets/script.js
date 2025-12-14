// Define calculateAge function globally
function calculateAge() {
    // Get the birthdate value
    var birthdate = new Date(document.getElementById("bd").value);
    // Get today's date
    var today = new Date();
    // Calculate the age
    var age = today.getFullYear() - birthdate.getFullYear();
    // Check if the birthday hasn't occurred yet this year
    if (today.getMonth() < birthdate.getMonth() || (today.getMonth() == birthdate.getMonth() && today.getDate() < birthdate.getDate())) {
        age--;
    }
    // Populate the age input field
    document.getElementById("age").value = age;

    // Confirm if the calculated age is correct
    var confirmAge = confirm("Is your calculated age " + age + " years old?");
    if (!confirmAge) {
        // If the user doesn't confirm the age, reset the birthdate field
        document.getElementById("bd").value = "";
        // Reset the age input field
        document.getElementById("age").value = "";
    }
}

// Function to go back to the previous page
function goBack() {
    window.history.back();
}

// Function to prevent users from entering letters in the LRN field
function preventLettersLRN(event) {
    const keyCode = event.keyCode || event.which;
    const allowedKeyCodes = [8, 9, 46]; // Allow backspace, tab, and delete keys

    // Allow only numbers and allowed key codes
    if ((keyCode < 48 || keyCode > 57) && !allowedKeyCodes.includes(keyCode)) {
        event.preventDefault();
    }
}

// Function to validate the length of LRN
function validateLengthLRN() {
    const lrn = document.getElementsByName("lrn")[0].value;
    const minLength = 9; // Minimum length of the LRN
    const maxLength = 12; // Maximum length of the LRN

    if (lrn.length < minLength || lrn.length > maxLength) {
        alert("LRN must be between " + minLength + " and " + maxLength + " digits long.");
        document.getElementsByName("lrn")[0].value = ""; // Clear the LRN input field
        return false;
    }

    return true;
}

// Function to handle previewing image
function previewImage() {
    const preview = document.getElementById('preview');
    const fileInput = document.getElementById('pic');
    const file = fileInput.files[0];
    const reader = new FileReader();

    reader.onloadend = function () {
        preview.src = reader.result;
        preview.style.display = 'block';
    }

    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}

// Add event listeners when DOM content is loaded
document.addEventListener("DOMContentLoaded", function() {
    // Add event listener for LRN input field to prevent entering letters
    const lrnInput = document.getElementsByName("lrn")[0];
    if (lrnInput) {
        lrnInput.addEventListener("keypress", preventLettersLRN);
        lrnInput.addEventListener("blur", validateLengthLRN); // Check length when focus is lost
    } else {
        console.error("LRN input field not found.");
    }

    // Get all input containers and add event listeners for focus and blur events
    var inputContainers = document.querySelectorAll('.input-container');
    inputContainers.forEach(function(container) {
        var input = container.querySelector('input, select');

        input.addEventListener('focus', function() {
            // Add invalid-input class to the container when the field is clicked and empty
            if (this.value.trim() === '') {
                container.classList.add('invalid-input');
            }
        });

        input.addEventListener('blur', function() {
            // Add invalid-input class to the container when the field loses focus and is empty
            if (this.value.trim() === '') {
                container.classList.add('invalid-input');
            } else {
                // Remove invalid-input class from the container when the field is not empty
                container.classList.remove('invalid-input');
            }
        });
    });

    // Add event listener for terms link if it exists
    var termsLink = document.getElementById('termsLink');
    if (termsLink) {
        termsLink.addEventListener('click', function(event) {
            event.preventDefault();
            // Show the modal
            $('#termsModal').modal('show');
        });
    } else {
        console.error("Element with ID 'termsLink' not found.");
    }
});

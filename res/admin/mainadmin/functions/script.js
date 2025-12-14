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

// Execute when DOM content is loaded
document.addEventListener("DOMContentLoaded", function() {
    // Function to prevent users from entering letters in the LRN field
    function preventLettersLRN(event) {
        const keyCode = event.keyCode || event.which;
        const allowedKeyCodes = [8, 9, 46]; // Allow backspace, tab, and delete keys

        // Allow only numbers and allowed key codes
        if ((keyCode < 48 || keyCode > 57) && !allowedKeyCodes.includes(keyCode)) {
            event.preventDefault();
        }
    }

    // Function to validate the length of the LRN
    function validateLengthLRN() {
        const lrn = document.getElementsByName("lrn")[0].value;
        const requiredLength = 12; // Required length of the LRN

        if (lrn.length !== requiredLength) {
            alert("LRN must be exactly " + requiredLength + " digits long.");
            return false;
        }

        return true;
    }

    // Event listener for LRN input field to prevent entering letters
    const lrnInput = document.getElementsByName("lrn")[0];

    if (lrnInput) {
        lrnInput.addEventListener("keypress", preventLettersLRN);
        lrnInput.addEventListener("blur", validateLengthLRN); // Check length when focus is lost
    } else {
        console.error("LRN input field not found.");
    }
});

// Execute when DOM content is loaded
document.addEventListener("DOMContentLoaded", function() {
    // Get all input containers
    var inputContainers = document.querySelectorAll('.input-container');

    // Add event listeners for focus and blur events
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
});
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
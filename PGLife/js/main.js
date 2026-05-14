// Alert on page load
console.log("PGLife Loaded");

// Example: Button click alert
function showAlert() {
    alert("Welcome to PGLife!");
}

// Example: Form validation
function validateForm() {
    let city = document.querySelector("input[name='city']").value;

    if (city === "") {
        alert("Please enter a city");
        return false;
    }
    return true;
}
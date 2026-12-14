
let biography = document.getElementById("biography");
let count = document.getElementById("count");

biography.addEventListener("input", function() {
    count.innerHTML = biography.value.length + "/300 characters";
});

let status = new URLSearchParams(window.location.search);

if (status.get("status") == "success") {
    document.getElementById("registrationArea").style.display = "none";
    document.getElementById("successMessage").style.display = "block";
}

if (status.get("status") == "error") {
    document.getElementById("errorMessage").innerHTML =
        "Registration failed. Please check your details and try again.";
}

function openPopup(title, description) {
    let popup = document.getElementById('popup');
    document.getElementById('popup-title').innerText = title;
    document.getElementById('popup-description').innerText = description;
    popup.style.display = "flex"; // Show the popup
}

function closePopup() {
    document.getElementById('popup').style.display = "none"; // Hide the popup
}

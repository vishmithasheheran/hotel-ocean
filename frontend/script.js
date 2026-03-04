function checkAuth() {
    const user = localStorage.getItem('user');
    if(!user && !window.location.href.includes('index.html')) {
        window.location.href = 'index.html';
    }
}

function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.html';
}

function getRoomTypes(selectElementId) {
    fetch('../backend/api/room_types.php')
    .then(response => response.json())
    .then(data => {
        const select = document.getElementById(selectElementId);
        select.innerHTML = '<option value="">Select Room Type</option>';
        if(data && data.length > 0) {
            data.forEach(type => {
                select.innerHTML += `<option value="${type.id}">${type.name} ($${type.rate_per_night}/night)</option>`;
            });
        }
    })
    .catch(err => console.error(err));
}

// Ensure Auth runs globally for pages that include this script
if(!window.location.href.includes('index.html')) {
    document.addEventListener('DOMContentLoaded', checkAuth);
}

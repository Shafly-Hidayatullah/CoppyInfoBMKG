import './bootstrap';

document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("dropdownButton");
    const menu = document.getElementById("dropdownMenu");

    if (btn && menu) {
        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    }
});

function setActive(page) {
    document.querySelectorAll("nav button").forEach(btn => {
        btn.classList.toggle("active", btn.dataset.page === page);
    });
}

function loadPage(page) {
    setActive(page);

    const content = document.getElementById("content");
    content.classList.remove("fade-in");
    content.innerHTML = '<div class="loader"></div>';

    fetch(`/basic-spa/api/page.php?page=${page}`)
        .then(res => res.text())
        .then(data => {
            content.innerHTML = data;
            content.classList.add("fade-in");
        })
        .catch(() => {
            content.innerHTML = "<p class='error'>Failed to load page</p>";
        });
}

loadPage("home");

function toggleTheme() {
    document.body.classList.toggle("dark");
}
document.addEventListener("submit", function (e) {
    if (e.target.id === "contactForm") {
        e.preventDefault();

        const formData = new FormData(e.target);

        fetch("save_message.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(data => {
            document.getElementById("formStatus").innerText =
                data === "success" ? "Message sent " : "Something went wrong ";

            if (data === "success") e.target.reset();
        });
    }
});

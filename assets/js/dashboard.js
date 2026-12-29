// Initialize icons
lucide.createIcons();

const dashboard = document.querySelector(".dashboard");
const menuBtn = document.getElementById("menuBtn");
const pageTitle = document.getElementById("pageTitle");

const navLinks = document.querySelectorAll(".nav-link");
const pages = document.querySelectorAll(".page");
const pageButtons = document.querySelectorAll("[data-page]");

const profileTrigger = document.getElementById("profileTrigger");
const profileDropdown = document.getElementById("profileDropdown");

function closeProfileMenu() {
    if (!profileTrigger || !profileDropdown) {
        return;
    }

    profileTrigger.setAttribute("aria-expanded", "false");
    profileDropdown.setAttribute("aria-hidden", "true");
    profileDropdown.classList.remove("open");
}

if (profileTrigger && profileDropdown) {
    profileTrigger.addEventListener("click", (event) => {
        event.stopPropagation();
        const isOpen = profileTrigger.getAttribute("aria-expanded") === "true";

        profileTrigger.setAttribute("aria-expanded", String(!isOpen));
        profileDropdown.setAttribute("aria-hidden", String(isOpen));
        profileDropdown.classList.toggle("open", !isOpen);
    });

    document.addEventListener("click", (event) => {
        if (!event.target.closest(".profile-menu")) {
            closeProfileMenu();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeProfileMenu();
            profileTrigger.focus();
        }
    });
}

// Sidebar toggle
menuBtn.addEventListener("click", () => {
    dashboard.classList.toggle("collapsed");
});

// Page navigation
function showPage(pageId) {

    // Hide all pages
    pages.forEach(page => {
        page.classList.remove("active");
    });

    // Show selected page
    document.getElementById(pageId).classList.add("active");

    // Remove active navigation
    navLinks.forEach(link => {
        link.classList.remove("active");
    });

    // Activate selected navigation
    const activeLink = document.querySelector(
        `.nav-link[data-page="${pageId}"]`
    );

    activeLink.classList.add("active");

    // Update breadcrumb
    pageTitle.textContent =
        pageId.charAt(0).toUpperCase() + pageId.slice(1);

    // Close mobile sidebar
    if (window.innerWidth <= 768) {
        dashboard.classList.remove("collapsed");
    }

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}

// Navigation buttons
pageButtons.forEach(button => {

    button.addEventListener("click", () => {

        const pageId = button.dataset.page;

        showPage(pageId);
        closeProfileMenu();

    });

});
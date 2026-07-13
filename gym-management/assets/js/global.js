// Dashboard JS - Stable Production Version

document.addEventListener("DOMContentLoaded", function () {

    initSidebar();
    initSidebarDropdowns();
    initSidebarHoverExpand();
    initHeaderDropdowns();
    initUserDropdown();
    initTabs();
    initSearch();
    initResponsive();

});


// ================= SIDEBAR =================

function initSidebar() {

    const sidebar = document.getElementById("sidebar");
    const mobileBtn = document.getElementById("mobileMenuBtn");
    const desktopBtn = document.getElementById("desktopToggleBtn");

    if (!sidebar) return;

    // Desktop collapse
    if (desktopBtn) {

        desktopBtn.addEventListener("click", function () {

            if (window.innerWidth >= 1024) {

                sidebar.classList.toggle("sidebar-collapsed");

                closeAllSidebarDropdowns();

            }

        });

    }

    // Mobile toggle button
    if (mobileBtn) {

        mobileBtn.addEventListener("click", function (e) {

            e.stopPropagation();

            sidebar.classList.toggle("-translate-x-full");

        });

    }

    // Only page links close sidebar (not dropdown buttons)
    const navLinks = sidebar.querySelectorAll("a");

    navLinks.forEach(link => {

        link.addEventListener("click", function () {

            if (window.innerWidth < 1024) {

                sidebar.classList.add("-translate-x-full");

            }

        });

    });

    // Outside click close (mobile only)
    document.addEventListener("click", function (e) {

        if (window.innerWidth < 1024) {

            if (
                !sidebar.contains(e.target) &&
                (!mobileBtn || !mobileBtn.contains(e.target))
            ) {

                sidebar.classList.add("-translate-x-full");

            }

        }

    });

}


// ================= SIDEBAR DROPDOWN =================

function initSidebarDropdowns() {

    const dropdowns = document.querySelectorAll(".sidebar-dropdown");

    dropdowns.forEach((dropdown, index) => {

        const toggle = dropdown.querySelector(".dropdown-toggle");
        const menu = dropdown.querySelector(".dropdown-menu");
        const icon = dropdown.querySelector(".dropdown-icon");

        if (!toggle || !menu) return;

        toggle.addEventListener("click", function () {

            const isOpen = dropdown.classList.contains("open");

            // 🔥 Close all others
            dropdowns.forEach((d, i) => {
                if (i !== index) {
                    d.classList.remove("open");

                    const m = d.querySelector(".dropdown-menu");
                    const ic = d.querySelector(".dropdown-icon");

                    if (m) {
                        m.classList.remove("max-h-96");
                        m.classList.add("max-h-0");
                    }

                    if (ic) ic.classList.remove("rotate-180");
                }
            });

            // 🔥 Toggle current
            if (isOpen) {

                dropdown.classList.remove("open");
                menu.classList.remove("max-h-96");
                menu.classList.add("max-h-0");

                if (icon) icon.classList.remove("rotate-180");

                localStorage.removeItem("activeDropdown");

            } else {

                dropdown.classList.add("open");
                menu.classList.remove("max-h-0");
                menu.classList.add("max-h-96");

                if (icon) icon.classList.add("rotate-180");

                localStorage.setItem("activeDropdown", index);

            }

        });

    });

    // 🔥 Restore after reload
    const savedIndex = localStorage.getItem("activeDropdown");

    if (savedIndex !== null) {

        const dropdown = dropdowns[savedIndex];

        if (dropdown) {

            dropdown.classList.add("open");

            const menu = dropdown.querySelector(".dropdown-menu");
            const icon = dropdown.querySelector(".dropdown-icon");

            if (menu) {
                menu.classList.remove("max-h-0");
                menu.classList.add("max-h-96");
            }

            if (icon) icon.classList.add("rotate-180");

        }

    }

}

// ================= SIDEBAR HOVER EXPAND =================

function initSidebarHoverExpand() {

    const sidebar = document.getElementById("sidebar");

    if (!sidebar) return;

    sidebar.addEventListener("mouseenter", function () {

        if (
            window.innerWidth >= 1024 &&
            sidebar.classList.contains("sidebar-collapsed")
        ) {

            sidebar.classList.add("sidebar-hover-expand");

        }

    });

    sidebar.addEventListener("mouseleave", function () {

        sidebar.classList.remove("sidebar-hover-expand");

    });

}


// ================= USER DROPDOWN =================

function initUserDropdown() {

    const btn = document.getElementById("userMenuBtn");
    const dropdown = document.getElementById("userDropdown");

    if (!btn || !dropdown) return;

    btn.addEventListener("click", function (e) {

        e.stopPropagation();

        dropdown.classList.toggle("hidden");

    });

    document.addEventListener("click", function (e) {

        if (!dropdown.contains(e.target) &&
            !btn.contains(e.target)) {

            dropdown.classList.add("hidden");

        }

    });

}


// ================= HEADER DROPDOWNS =================

function initHeaderDropdowns() {

    const dropdownPairs = [
        { btn: "messageBtn", menu: "messageDropdown" },
        { btn: "notificationBtn", menu: "notificationDropdown" }
    ];

    dropdownPairs.forEach(pair => {

        const btn = document.getElementById(pair.btn);
        const menu = document.getElementById(pair.menu);

        if (!btn || !menu) return;

        btn.addEventListener("click", async function (e) {

            e.stopPropagation();

            document
                .querySelectorAll("#messageDropdown,#notificationDropdown")
                .forEach(el => {
                    if (el !== menu) el.classList.add("hidden");
                });

            menu.classList.toggle("hidden");

            // 🔥 ONLY NOTIFICATION
            if (pair.btn === "notificationBtn") {
                try {
                    await fetch("../actions/notifications/mark-read.php");
                } catch (err) {
                    console.log("Notification error:", err);
                }
            }

        });

    });

    document.addEventListener("click", function () {
        document
            .querySelectorAll("#messageDropdown,#notificationDropdown")
            .forEach(el => el.classList.add("hidden"));
    });

}


// ================= TABS =================

function initTabs() {

    const tabs = document.querySelectorAll(".tab-btn");

    tabs.forEach((tab, index) => {

        tab.addEventListener("click", function () {

            tabs.forEach(t => {

                t.classList.remove("active");
                t.style.borderBottomColor = "transparent";
                t.style.color = "#4b5563";

            });

            this.classList.add("active");
            this.style.borderBottomColor = "#7c3aed";
            this.style.color = "#7c3aed";

        });

        if (index === 0) tab.classList.add("active");

    });

}


// ================= SEARCH =================

function initSearch() {

    const inputs = document.querySelectorAll('input[placeholder*="Search"]');

    inputs.forEach(input => {

        input.addEventListener("focus", function () {

            this.style.borderColor = "#a78bfa";
            this.style.backgroundColor = "#fff";

        });

        input.addEventListener("blur", function () {

            if (!this.value) {

                this.style.borderColor = "#e5e7eb";
                this.style.backgroundColor = "#f3f4f6";

            }

        });

    });

}


// ================= RESPONSIVE =================

function initResponsive() {

    const sidebar = document.getElementById("sidebar");

    if (!sidebar) return;

    function handleResize() {

        if (window.innerWidth >= 1024) {

            sidebar.classList.remove("-translate-x-full");

        } else {

            sidebar.classList.add("-translate-x-full");

        }

    }

    window.addEventListener("resize", handleResize);

    handleResize();

}
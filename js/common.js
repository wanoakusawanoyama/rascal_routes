
document.addEventListener("DOMContentLoaded", function () {

    const menuButton = document.querySelector(".menu-button");
    const headerNav = document.querySelector(".header-nav");

    if (!menuButton || !headerNav) {
        return;
    }

    menuButton.addEventListener("click", function () {

        const isOpen = headerNav.classList.toggle("is-open");

        menuButton.setAttribute("aria-expanded", isOpen);

        menuButton.setAttribute(
            "aria-label",
            isOpen ? "メニューを閉じる" : "メニューを開く"
        );

    });

});

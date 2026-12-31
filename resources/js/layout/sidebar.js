function toggleSidebar() {
    const sidebar = document.querySelector(".sidebar");
    const sidebarlogo = document.querySelector(".sidebar-logo");
    const spans = sidebarlogo.querySelectorAll("span");

    const lettero = document.querySelector(".letter-o");
    const letterc = document.querySelector(".letter-c");
    const lettera = document.querySelector(".letter-a");

    const isCollapsed =
        document.documentElement.classList.toggle("sidebar-colapsado");
    lettero.classList.remove(
        isCollapsed ? "sidebar-letter-normal-o" : "sidebar-letter-collapsed-o",
    );
    lettero.classList.add(
        isCollapsed ? "sidebar-letter-collapsed-o" : "sidebar-letter-normal-o",
    );

    letterc.classList.remove(
        isCollapsed ? "sidebar-letter-normal-c" : "sidebar-letter-collapsed-c",
    );
    letterc.classList.add(
        isCollapsed ? "sidebar-letter-collapsed-c" : "sidebar-letter-normal-c",
    );

    lettera.classList.remove(
        isCollapsed ? "sidebar-letter-normal-a" : "sidebar-letter-collapsed-a",
    );
    lettera.classList.add(
        isCollapsed ? "sidebar-letter-collapsed-a" : "sidebar-letter-normal-a",
    );

    spans.forEach((element) => {
        element.classList.remove(
            isCollapsed ? "sidebar-letter-normal" : "sidebar-letter-collapsed",
        );
        element.classList.add(
            isCollapsed ? "sidebar-letter-collapsed" : "sidebar-letter-normal",
        );
    });

    sidebar.classList.toggle("colapsado", isCollapsed);
    localStorage.setItem("sidebar-colapsado", isCollapsed ? "1" : "0");

    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            refrescarGraficas();
        });
    });
}

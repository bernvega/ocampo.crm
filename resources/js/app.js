import './bootstrap';
import './components';
import './utils/FormValidator';
import Modal from "./utils/Modal";

import { apiRequest } from "./utils/apiclient";
window.Modal = Modal;

const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleSidebarOutside');
let currentSection = 'inicio';
let isTransitioning = false;

document.addEventListener("DOMContentLoaded", () => {

    Modal.registerEscKey();

    document.addEventListener("click", async e => {
        const btnDelete = e.target.closest(".exp-tab-close-button");
        if (btnDelete) {

            const exptab = btnDelete.parentElement;
            const idbucket = btnDelete.dataset.bucketid;
            const idclient = btnDelete.dataset.clientid;
            let response = await apiRequest({
                route: `/accounts/${idbucket}/${idclient}/pop`,
                method: "POST",
            });
            if (response.ok) {
                if (response.errors) {
                    console.log("Error");
                } else {
                    exptab.remove();
                    console.log("Ok");
                }
                return;
            }   


            console.log(`Eliminando cliente ${idclient}`);
        }        
    });
});

(function() {
  
    console.log(sidebar);

    function setActiveMenuItem(section) {
        document.querySelectorAll('.nav-item').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelectorAll('.submenu-link').forEach(link => {
            link.classList.remove('active');
        });
        
        const targetLink = document.querySelector(`.nav-link[data-section="${section}"]`);
        if (targetLink) {
            const parentItem = targetLink.closest('.nav-item');
            if (parentItem) {
                parentItem.classList.add('active');
            }
        }
        
        const submenuLink = document.querySelector(`.submenu-link[data-section="${section}"]`);
        if (submenuLink) {
            submenuLink.classList.add('active');
            const parentItem = submenuLink.closest('.nav-item');
            if (parentItem) {
                parentItem.classList.add('active');
            }
        }
    }
    
    // Función para colapsar/expandir sin efectos visuales extraños
    function toggleSidebar() {
        if (isTransitioning) return;
        
        isTransitioning = true;
        
        // Añadir clase para deshabilitar flotantes durante la transición
        sidebar.classList.add('transitioning');
        const isCollapsed =!sidebar.classList.contains('collapsed');
        
        const sidebarlogo = document.querySelector(".sidebar-logo");
        const spans = sidebarlogo.querySelectorAll("span");
        const topbar = document.querySelector(".topbar");

        const lettero = document.querySelector(".letter-o");
        const letterc = document.querySelector(".letter-c");
        const lettera = document.querySelector(".letter-a");

        if(isCollapsed) {
            topbar.classList.add("collapsed");
        } else {
            topbar.classList.remove("collapsed");
        }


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

        // Realizar el cambio de estado
        if (sidebar.classList.contains('collapsed')) {
            sidebar.classList.remove('collapsed');
            toggleBtn.innerHTML = '◀';
        } else {
            sidebar.classList.add('collapsed');
            toggleBtn.innerHTML = '▶';
            
            document.querySelectorAll('.nav-item.open').forEach(item => {
                item.classList.remove('open');
            });

            sidebar.classList.toggle("colapsado", !isCollapsed);
            localStorage.setItem("sidebar-colapsado", isCollapsed ? "1" : "0");

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                refrescarGraficas();
                });
            });

        }
        
        // Esperar a que termine la transición CSS antes de quitar la clase transitioning
        setTimeout(() => {
            sidebar.classList.remove('transitioning');
            isTransitioning = false;
        }, 320); // Un poco más que la transición (300ms)
    }
    
    toggleBtn.addEventListener('click', toggleSidebar);
    
    const togglers = document.querySelectorAll('.nav-link[data-toggle="submenu"]');
    togglers.forEach(toggler => {
        toggler.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!sidebar.classList.contains('collapsed') && !isTransitioning) {
                const parentItem = toggler.closest('.nav-item');
                if (parentItem) {
                    parentItem.classList.toggle('open');
                }
            }
        });
    });
                    
    const floatingSubmenus = document.querySelectorAll('.sidebar.collapsed .nav-item.has-children .submenu');
    floatingSubmenus.forEach(menu => {
        menu.addEventListener('mouseenter', () => {
            if (!sidebar.classList.contains('transitioning')) {
                menu.style.opacity = '1';
                menu.style.visibility = 'visible';
                menu.style.pointerEvents = 'auto';
            }
        });
        menu.addEventListener('mouseleave', () => {
            const parentItem = menu.closest('.nav-item');
            if (parentItem && !parentItem.matches(':hover')) {
                menu.style.opacity = '';
                menu.style.visibility = '';
                menu.style.pointerEvents = '';
            }
        });
    });
    
})();
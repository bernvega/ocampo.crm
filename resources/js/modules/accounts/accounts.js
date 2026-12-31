import { apiRequest } from "../../utils/apiclient";
import Modal from "../../utils/Modal";

const sectionData = document.getElementById('exp-seccion-data');
const bucket = document.getElementById('bucket').value;
const client = document.getElementById('client').value;

const bucketsRoute = "/accounts"
const tabsContent = {
  "general": null,
  "financial": null,
  "agreements": null,
  "comments": null,
  "payments": null,
  "demographics": null
};
let selectedTab = 'general';

const AppActions = {
    Comment: async function() {
        // Lógica para comentar
        console.log('Comentando...');

        const result = await Modal.open("AddCommentToAccountModal", {
            bucket:bucket,
            account: client
        });

        if(result?.result == Modal.RESULT_SUCCESS){
            tabsContent.comments = null;
            if(selectedTab == 'comments') {
                const activeCard = document.querySelector('.exp-btn-subtab[data-tab="comments"]');
                console.log(activeCard);
                changeFileData(activeCard)
            }

            console.log('Se guardó exitosamente');
        }   

    },
    Phone: async function() {
        const result = await Modal.open("AddTelephoneToAccountModal", {
            bucket:bucket,
            account: client
        });

        console.log(selectedTab);
        if(result?.result == Modal.RESULT_SUCCESS){
            tabsContent.demographics = null;
            if(selectedTab == 'demographics') {
                const activeCard = document.querySelector('.exp-btn-subtab[data-tab="demographics"]');
                console.log(activeCard);
                changeFileData(activeCard)
            }

            console.log('Se guardó exitosamente');
        }   
    }
    ,
    Email: async function DoActionEmail() {
        const result = await Modal.open("AddEmailToAccountModal", {
            bucket:bucket,
            account: client
        });

        console.log(selectedTab);
        if(result?.result == Modal.RESULT_SUCCESS){
            tabsContent.demographics = null;
            if(selectedTab == 'demographics') {
                const activeCard = document.querySelector('.exp-btn-subtab[data-tab="demographics"]');
                console.log(activeCard);
                changeFileData(activeCard)
            }

            console.log('Se guardó exitosamente');
        }   
    }
    ,
};

window.AppActions = AppActions;

document.addEventListener("DOMContentLoaded", () => {
    
    const btndropdownmenus = document.querySelectorAll('.btn-dropdown-menu');
    btndropdownmenus.forEach(element => {
        if (element.getBoundingClientRect().right > window.innerWidth) {
            element.style.left = 'auto';
            element.style.right = '0';
        }        
    });

    document.addEventListener("click", async e => {
        const btnExpTab = e.target.closest(".exp-btn-subtab");
        if(btnExpTab) {
            changeFileData(btnExpTab)
        }

        const btn = e.target.closest(".btn-dropdown-item");
        if (btn) {
            closeAllDropdownMenus(document)

            const actionName = e.target.dataset.name;
            const action = window.AppActions[actionName];
            
            if (typeof action === 'function') {
                action();
            } else {
                console.error(`Acción ${actionName} no encontrada`);
            }
            return;
        }


    });
    
    const outerContainer = document.querySelector('.exp-btn-subtabs');
    const selectedElement = outerContainer.querySelector('.active');
    changeFileData(selectedElement);
});


async function changeFileData(btn) {

    const tabid = btn.dataset.tab;
    const outerContainer = document.querySelector('.exp-btn-subtabs');
    const selectedElement = outerContainer.querySelector('.active');

    if(selectedElement) {
        selectedElement.classList.remove("active");
    }

    if(tabsContent[tabid] !== null) {
        sectionData.innerHTML = tabsContent[tabid];
        btn.classList.add("active");
        lucide.createIcons();
        selectedTab = tabid;
        return;
    }

    let response = await apiRequest({
        route: `${bucketsRoute}/${bucket}/${client}/${tabid}`,
        method: "GET",
    });

    if (response.ok) {
        if (response.errors) {
            inputDatabase.style.borderColor = "red";
        } else {
            sectionData.innerHTML = response.data;
            btn.classList.add("active");
            tabsContent[tabid] = response.data;
            selectedTab = tabid;
        }
        lucide.createIcons();
    }
    
}


import { apiRequest } from "../../utils/apiclient";
import Dialog from "../../utils/dialog";

const serversRoute = "/telephony-servers"
document.addEventListener("DOMContentLoaded", () => {
    document.addEventListener("click", async e => {
        const btnDelete = e.target.closest(".btn-delete-field");
        if (btnDelete) {
            deleteServer(btnDelete, e)
        }        
    });
});

async function deleteServer(btn, e) {

    const idbucket = btn.dataset.id;
    const row = document.querySelector('[data-id="'+idbucket+'"]');
    const nameFieldDelete = row.querySelector(".col-name").textContent;

    const confirmacion = await Dialog.confirm(`¿Confirma que desea eliminar el servidor ${nameFieldDelete}?`);
    if(confirmacion){
        let response = await apiRequest({
            route: `${serversRoute}/${idbucket}`,
            method: "DELETE",
        });
        if (response.ok) {
            if (response.errors) {
                showErrorsByFieldName(response.errors);
            } else {
                const row = document.querySelector('[data-id="'+idbucket+'"]');
                row.remove();
            }
            return;
        }   
    }
}


import { apiRequest } from "../../utils/apiclient";
import Dialog from "../../utils/dialog";

const rolesRoute = "/roles"

document.addEventListener("DOMContentLoaded", () => {
    document.addEventListener("click", async e => {
        const btnDelete = e.target.closest(".btn-delete-field");

        if (btnDelete) {
            deleteRole(btnDelete, e)
        }        

    });
});

async function deleteRole(btn, e) {

    const idrole = btn.dataset.id;
    const row = document.querySelector('[data-id="'+idrole+'"]');
    const nameFieldDelete = row.querySelector(".col-name").textContent;

    const confirmacion = await Dialog.confirm(`¿Confirma que desea eliminar este rol de usuario ${nameFieldDelete}?`);
    if(confirmacion){
        let response = await apiRequest({
            route: `${rolesRoute}/${idrole}`,
            method: "DELETE",
        });
        if (response.ok) {
            if (response.errors) {
                showErrorsByFieldName(response.errors);
            } else {
                const row = document.querySelector('[data-id="'+idrole+'"]');
                row.remove();
            }
            return;
        }   
    }
}



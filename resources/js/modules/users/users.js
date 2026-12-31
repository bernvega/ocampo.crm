import { apiRequest } from "../../utils/apiclient";
import Dialog from "../../utils/dialog";

const usersRoute = "/users"

document.addEventListener("DOMContentLoaded", () => {
    document.addEventListener("click", async e => {
        const btnDelete = e.target.closest(".btn-delete-field");
        const btnAuthorize = e.target.closest(".btn-authorized-field");
        const btnUnAuthorize = e.target.closest(".btn-unauthorize-field");

        if (btnDelete) {
            deleteUser(btnDelete, e)
        }        

        if (btnAuthorize) {
            toogleAuthorizeUser(btnAuthorize, e, true)
        }

        if (btnUnAuthorize) {
            toogleAuthorizeUser(btnUnAuthorize, e, false)
        }


    });
});

async function deleteUser(btn, e) {

    const iduser = btn.dataset.id;
    const row = document.querySelector('[data-id="'+iduser+'"]');
    const nameFieldDelete = row.querySelector(".col-name").textContent;

    const confirmacion = await Dialog.confirm(`¿Confirma que desea eliminar el usuario ${nameFieldDelete}?`);
    if(confirmacion){
        let response = await apiRequest({
            route: `${usersRoute}/${iduser}`,
            method: "DELETE",
        });
        if (response.ok) {
            if (response.errors) {
                showErrorsByFieldName(response.errors);
            } else {
                const row = document.querySelector('[data-id="'+iduser+'"]');
                row.remove();
            }
            return;
        }   
    }
}

async function toogleAuthorizeUser(btn, e, authorize) {

    const iduser = btn.dataset.id;
    const row = document.querySelector('[data-id="'+iduser+'"]');
    const nameFieldAuthorize = row.querySelector(".col-name").textContent;
    let confirmacion=false;

    console.log(authorize);

    if(authorize) {
        confirmacion = await Dialog.confirm(`¿Confirma que desea autorizar el acceso al usuario ${nameFieldAuthorize}?`);
    } else {
        confirmacion = await Dialog.confirm(`¿Confirma que desea bloquear el acceso al usuario ${nameFieldAuthorize}?`);
    }

    console.log(confirmacion);

    if(confirmacion){
        let response = await apiRequest({
            route: `${usersRoute}/${iduser}/authorize`,
            method: "POST",
        });
        if (response.ok) {
            if (response.errors) {
                showErrorsByFieldName(response.errors);
            } else {
                btn.remove();
            }
            return;
        }   
    }
}


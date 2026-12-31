import { apiRequest } from "../../utils/apiclient";
import Dialog from "../../utils/dialog";

const employeesRoute = "/employees"
const inputsearch = document.getElementById('search_text');
const employeesresults = document.getElementById('employees-results');

let searchTimer;

document.addEventListener("DOMContentLoaded", () => {
    document.addEventListener("click", async e => {
        const btnDelete = e.target.closest(".btn-delete-field");
        if (btnDelete) {
            deleteEmployee(btnDelete, e)
        }
    });

});

async function deleteEmployee(btn, e) {

    const idemployee = btn.dataset.id;
    const row = document.querySelector('[data-id="'+idemployee+'"]');
    const nameFieldDelete = row.querySelector(".col-name").textContent;

    const confirmacion = await Dialog.confirm(`¿Confirma que desea eliminar el empleado ${nameFieldDelete}?`);
    if(confirmacion){
        let response = await apiRequest({
            route: `${employeesRoute}/${idemployee}`,
            method: "DELETE",
        });
        if (response.ok) {
            if (!response.errors) {
                console.log('Eliminado');
                const row = document.querySelector('[data-id="'+idemployee+'"]');
                row.remove();
            } else {
                await Dialog.error(response.errors);
            }
            return;
        }   
    }
}


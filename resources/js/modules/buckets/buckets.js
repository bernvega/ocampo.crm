import { apiRequest } from "../../utils/apiclient";
import Dialog from "../../utils/dialog";

const bucketsRoute = "/buckets"
document.addEventListener("DOMContentLoaded", () => {
    document.addEventListener("click", async e => {
        const btnDelete = e.target.closest(".btn-delete-field");
        if (btnDelete) {
            deleteBucket(btnDelete, e)
        }        
    });
});

async function deleteBucket(btn, e) {

    const idbucket = btn.dataset.id;
    const row = document.querySelector('[data-id="'+idbucket+'"]');
    const nameFieldDelete = row.querySelector(".col-name").textContent;

    const confirmacion = await Dialog.confirm(`¿Confirma que desea eliminar el bucket ${nameFieldDelete}?`);
    if(confirmacion){
        let response = await apiRequest({
            route: `${bucketsRoute}/${idbucket}`,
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


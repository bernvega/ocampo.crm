import { apiRequest } from "../../utils/apiclient";
import Dialog from "../../utils/dialog";
import Modal from "../../utils/Modal";

const userHasEmployeeInput = document.getElementById("has-employee");
const sectionAssociate = document.getElementById("employee-content");
const btnAssign = document.getElementById("associate-employee");

console.log(btnAssign);

document.addEventListener("DOMContentLoaded", () => {

    if (btnAssign) {
        btnAssign.addEventListener("click", async e => {
            assignEmployee(btnAssign, e)
        });
    }  
});

async function assignEmployee(btn, e) {
    const userid = document.getElementById("userid").value;
    const userHasEmployee = userHasEmployeeInput.value;

    closeAllDropdownMenus(document);

    if(userHasEmployee==1) {
        const confirmacion = await Dialog.confirm(`¿Confirma que desea desasociar el empleado?`);
        if(confirmacion){

            let response = await apiRequest({
                route: `/users/${userid}/unset-relation`,
                method: "POST"
            });

            if (response.ok) {
                if (response.errors) {
                    showErrorsByFieldName(response.errors);
                } else {
                    sectionAssociate.innerHTML = "<div>El usuario aún no tiene un empleado asociado</div>";
                    btnAssign.innerHTML = `<i data-lucide="user-plus"></i> Asociar empleado`;
                    userHasEmployeeInput.value = "0";
                    lucide.createIcons();
                }
                return;
            }   
        }

    } else {

        const result = await Modal.open("UserEmployeeRelationController", {
            user:userid
        });
    
        if(result?.result == Modal.RESULT_SUCCESS){
            console.log(result);
            userHasEmployeeInput.value = "1";
            sectionAssociate.innerHTML = result.data;
            btnAssign.innerHTML = `<i data-lucide="user-x"></i> Desasociar`;
            lucide.createIcons();

        }                           
    }

}


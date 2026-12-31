import { apiRequest } from "../../utils/apiclient";
import Dialog from "../../utils/dialog";
import Modal from "../../utils/Modal";

const employeeHasUserInput = document.getElementById("has-user");
const sectionAssociate = document.getElementById("user-content");
const btnAssign = document.getElementById("asociate-user");

document.addEventListener("DOMContentLoaded", () => {

    if (btnAssign) {
        btnAssign.addEventListener("click", async e => {
            assignUser(btnAssign, e)
        });
    }  
});

async function assignUser(btn, e) {
    const employeeid = document.getElementById("employeid").value;
    const employeeHasUser = employeeHasUserInput.value;

    closeAllDropdownMenus(document);

    if(employeeHasUser==1) {
        const confirmacion = await Dialog.confirm(`¿Confirma que desea desasociar el usuario?`);
        if(confirmacion){

            let response = await apiRequest({
                route: `/employees/${employeeid}/unset-relation`,
                method: "POST"
            });

            if (response.ok) {
                if (response.errors) {
                    showErrorsByFieldName(response.errors);
                } else {
                    sectionAssociate.innerHTML = "<div>El empleado aún no tiene usuario asociado</div>";
                    btnAssign.innerHTML = `<i data-lucide="user-plus"></i> Asociar usuario`;
                    employeeHasUserInput.value = "0";
                    lucide.createIcons();
                }
                return;
            }   
        }

    } else {

        const result = await Modal.open("EmployeeUserRelationController", {
            employee:employeeid
        });
    
        if(result?.result == Modal.RESULT_SUCCESS){
            console.log(result);
            employeeHasUserInput.value = "1";
            sectionAssociate.innerHTML = result.data;
            btnAssign.innerHTML = `<i data-lucide="user-x"></i> Desasociar`;
            lucide.createIcons();

        }                           
    }

}


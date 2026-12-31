import Modal from "../utils/Modal";
import { apiRequest } from "../utils/apiclient";
import FormValidator from '../utils/FormValidator';

export default {

    init(params) {

        const btnSave = document.getElementById("btn-save-comment");
        const actionDropdown = document.getElementById("actioncode-dropdown");
        const resultDropdown = document.getElementById("resultcode-dropdown");
        const commentColorDropdown = document.getElementById("color-dropdown");
        
        if (!actionDropdown) {
            console.error("No se encontró actioncode-dropdown");
            return;
        }

        if (!resultDropdown) {
            console.error("No se encontró resultcode-dropdown");
            return;
        }

        if (!btnSave){
            console.log('El elemento aún no existe en el DOM');
            return;
        }


        actionDropdown.addEventListener("change", async (e) => {
            let response = await apiRequest({
                route: `/resultcodes/${params.bucket}/${actionDropdown.value}`,
                method: "GET",
            });

            if (response.ok) {
                if (response.errors) {
                    inputDatabase.style.borderColor = "red";
                } else {
                    resultDropdown.innerHTML = response.data;
                    resultDropdown.removeAttribute('disabled');
                }
            }
        });


        btnSave.addEventListener("click", async () => {

            FormValidator.clearErrors();            
            const comment = document.getElementById("input-comment").value;

            let response = await apiRequest({
                route: `/accounts/${params.bucket}/${params.account}/store-comment`,
                method: "POST",
                data: { 
                    bucket:params.bucket,
                    client:params.account,
                    ca:actionDropdown.value,
                    cr:resultDropdown.value,
                    comment:comment,
                    color:commentColorDropdown.value
                 }
            });

            if (response.ok) {
                if (response.errors) {

                    FormValidator.showErrors(
                        response.errors
                    );

                    return;
                }

                Modal.close({
                    result:Modal.RESULT_SUCCESS,
                    action:'comment-created'

                });

            }   
        });
    }
};
import Modal from "../utils/Modal";
import { apiRequest } from "../utils/apiclient";
import FormValidator from '../utils/FormValidator';

export default {

    init(params) {

        const btnSave = document.getElementById("btn-save-comment");
        
        if (!btnSave){
            console.log('El elemento aún no existe en el DOM');
            return;
        }


        btnSave.addEventListener("click", async () => {

            FormValidator.clearErrors();            
            const email = document.getElementById("input-email").value;
            const name = document.getElementById("input-name").value;
            const comment = document.getElementById("input-comment").value;

            let response = await apiRequest({
                route: `/accounts/${params.bucket}/${params.account}/store-email`,
                method: "POST",
                data: { 
                    bucket:params.bucket,
                    client:params.account,
                    email:email,
                    name:name,
                    comment:comment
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
                    action:'email-created'
                });

            }   
        });
    }
};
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
            const telephone = document.getElementById("input-telephone").value;
            const belongs = document.getElementById("input-belongs").value;
            const observations = document.getElementById("input-observations").value;

            let response = await apiRequest({
                route: `/accounts/${params.bucket}/${params.account}/store-telephone`,
                method: "POST",
                data: { 
                    bucket:params.bucket,
                    client:params.account,
                    telephone:telephone,
                    belongs:belongs,
                    observations:observations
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
                    action:'telephone-created'
                });

            }   
        });
    }
};
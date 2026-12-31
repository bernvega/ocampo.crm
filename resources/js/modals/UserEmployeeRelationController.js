import Modal from "../utils/Modal";
import { apiRequest } from "../utils/apiclient";
import FormValidator from '../utils/FormValidator';

export default {

    init(params) {

        console.log(params);
        const buscador = document.getElementById('employee-search');
        const filas = document.querySelectorAll('#resultsBody tr');
        const filteredrows = document.getElementById('filtered_rows_total');
        

        if(buscador) {
            buscador.addEventListener('keyup', function(e) {
                const termino = e.target.value.toLowerCase();
                let counter = 0;
                filas.forEach(fila => {
                    const textoFila = fila.textContent.toLowerCase();
                    if (textoFila.includes(termino)) {
                        fila.style.display = '';
                        counter++;
                    } else {
                        fila.style.display = 'none';
                    }
                });
        
                if (termino.length <= 0) {
                    filteredrows.classList.add('hidden');
                    return;
                }
                filteredrows.innerHTML = counter;
                filteredrows.classList.remove('hidden');
            });
        }


        document.addEventListener("click", async e => {
            const btnSelectEmployee = e.target.closest(".btn-select-employee");
            
            if(btnSelectEmployee) {
                selectEmployeeForAssign(btnSelectEmployee)
            }

        });

        
        async function selectEmployeeForAssign(btn) {
            const employeeid = btn.dataset.employee;
            console.log("Employee ID");
            console.log(employeeid);

            let response = await apiRequest({
                route: `/users/${params.user}/set-relation`,
                method: "POST",
                data: { 
                    employeeid:employeeid,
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
                    action:'employee-assigned',
                    data:response.data
                });

            }   

        }

    }
};
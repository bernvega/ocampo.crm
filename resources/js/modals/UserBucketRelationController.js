import Modal from "../utils/Modal";
import { apiRequest } from "../utils/apiclient";
import FormValidator from '../utils/FormValidator';

export default {

    init(params) {

        const btnSave = document.getElementById("btn-save-user-bucket");
        const btnSearchUser = document.getElementById("user-bucket-relation-btn");
        const textsearch = document.getElementById("username-search");
        const viewresults = document.getElementById("user-bucket-relation-results");

        document.addEventListener("click", async e => {
            const btnExpTab = e.target.closest(".exp-btn-subtab");
            const btnSelectUser = e.target.closest(".btn-select-user");
            
            if(btnExpTab) {
                changeFileData(btnExpTab)
            }

            if(btnSelectUser) {
                selectUserForAssign(btnSelectUser)
            }


        });

        
        if (!btnSearchUser) {
            console.error("No se encontró actioncode-dropdown");
            return;
        }

        if (!btnSave){
            console.log('El elemento aún no existe en el DOM');
            return;
        }

        btnSearchUser.addEventListener("click", async (e) => {
            let response = await apiRequest({
                route: `/users/${params.bucket}/user-bucket-search`,
                method: "POST",
                data: { 
                    searchtext:textsearch.value
                 }
            });

            if (response.ok) {
                if (response.errors) {
                    inputDatabase.style.borderColor = "red";
                } else {
                    viewresults.innerHTML = response.data;
                }
                lucide.createIcons();
                btnSave.setAttribute('disabled',true);
            }
        });


        btnSave.addEventListener("click", async () => {

            const selectedUser = viewresults.querySelector(".btn-success");
            const userid = selectedUser.dataset.user;

            console.log(selectedUser);

            let response = await apiRequest({
                route: `/users/${params.bucket}/${params.user}/set-relation`,
                method: "POST",
                data: { 
                    userid:userid,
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

        async function changeFileData(btn) {

            const tabid = btn.dataset.tab;
            const outerContainer = document.querySelector('.exp-btn-subtabs');
            const selectedElement = outerContainer.querySelector('.active');
            const elementtoactivate = document.getElementById(tabid);
            const elementtoinactivate = document.getElementById(selectedElement.dataset.tab);

            if(selectedElement) {
                const prevtabresults = document.getElementById(selectedElement.dataset.results);;
                const nexttabresults = document.getElementById(btn.dataset.results);;
                selectedElement.classList.remove("active");
                elementtoinactivate.classList.remove('active');
                elementtoactivate.classList.add('active');
                btn.classList.add("active");
            }

        }

        async function selectUserForAssign(btn) {
            const tabid = btn.dataset.user;
            const unselectButtons = viewresults.querySelectorAll(".btn-select-user");
            unselectButtons.forEach(element => {
                if(element.classList.contains('btn-success')){
                    if(tabid != element.dataset.user){
                        element.classList.remove('btn-success');
                        element.classList.add('btn-primary');
                    }
                }
            });

            if(btn.classList.contains('btn-primary')){
                btn.classList.remove('btn-primary');
            }
            btn.classList.add('btn-success');
            btnSave.removeAttribute('disabled');
        }

    }
};
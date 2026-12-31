import { apiRequest } from "../../utils/apiclient";
import Dialog from "../../utils/dialog";
import Modal from "../../utils/Modal";


document.addEventListener("DOMContentLoaded", () => {
    document.addEventListener("click", async e => {
        const btnAssign = e.target.closest(".btn-assign-bucket");
        if (btnAssign) {
            assignBucket(btnAssign, e)
        }
    });
});

async function assignBucket(btn, e) {

    const iduser = btn.dataset.user;
    const idbucket = btn.dataset.bucket;
    console.log(iduser,idbucket);

    const result = await Modal.open("UserBucketRelationController", {
        bucket:idbucket,
        user: iduser
    });

    const parenttr = btn.closest('tr'); 

    if(result?.result == Modal.RESULT_SUCCESS){
        const element = parenttr.querySelector('[data-content="status"]');
        const innerspan = element.querySelector('span'); 
        innerspan.classList.remove('badge-muted');
        innerspan.classList.add('badge-success');        
        innerspan.innerHTML = `<i data-lucide="lock-keyhole-open"></i> Con acceso`;
        lucide.createIcons();
        console.log('Se guardó exitosamente');
    }   

}


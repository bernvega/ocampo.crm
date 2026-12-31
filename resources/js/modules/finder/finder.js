import { apiRequest } from "../../utils/apiclient.js";
import BucketStore from "../../stores/BucketStore.js";
import Loader from '../../utils/loader.js';
import Dialog from "../../utils/dialog.js";
import FormValidator from '../../utils/FormValidator.js';

const finderRoute = "/finder"
const bucketStore = new BucketStore();
const btnBuscar = document.getElementById('buscarBtn');
const messages = document.getElementById('results');
const tbodyResults = document.getElementById("resultsBody");
const finderResults = document.getElementById("finderResults");

const name = document.getElementById('name');
const phone = document.getElementById('phone');
const email = document.getElementById('email');

document.addEventListener("DOMContentLoaded", async () => {
    await loadBuckets();
});

btnBuscar.addEventListener("click", searchClients);
async function loadBuckets() {
    let response = await apiRequest({
        route: `/buckets/list`,
        method: "POST",
    });
    const rawBuckets = JSON.parse(response.data);
    bucketStore.load(rawBuckets);
}


async function searchClients() {
    const includeinactive = document.getElementById('includeinactive').checked;
    let hasValidationErrors=false;
    let responserrors=null;

    if (name.value === '' && phone.value === '' && email.value==='') {
        const confirmacion = await Dialog.error(`Ingrese al menos un criterio de búsqueda`);
        return;        
    }
    if (!validateInputs()) {
        return;
    }   

    FormValidator.clearErrors();            

    tbodyResults.innerHTML ="";
    Loader.show("Procesando búsqueda...");
    for (const b of bucketStore.buckets) {
        console.log(b);
        Loader.setText("Buscando en " + b.name);
        let response = await apiRequest({
            route: `${finderRoute}/find`,
            method: "POST",
            data: {
                name:name.value,
                phone:phone.value,
                email:email.value,
                includeinactive:includeinactive,
                bucket:b.id,
            }
        });
        if(response.ok) {
            if(response.errors) {
                hasValidationErrors=true;
                responserrors = response.errors;
                break;
            }

            if(!response.empty) {
                tbodyResults.insertAdjacentHTML('beforeend', response.data);
            }
        }
    }

    if(hasValidationErrors) {
        Loader.setText( "Error de validación");
        FormValidator.showErrors(responserrors);
    } else {
        Loader.setText( tbodyResults.rows.length + " registros encontrados");
    }

    setTimeout(() => {
        Loader.hide();
    }, 1000);            

    if(!hasValidationErrors) {
        finderResults.classList.remove('hidden');
        lucide.createIcons();
    }
    
}


function validateInputs() {
    let errorvalidate = true;
    if(name.value != '') {
        let inputFormField = name.closest(".field-row");
        if(name.value.length <= 5) {
            inputFormField.classList.add('field-row-error');
            errorvalidate = false;
        } else {
            inputFormField.classList.remove('field-row-error');
        }
    }
    return errorvalidate;
}

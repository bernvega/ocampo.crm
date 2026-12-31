import { apiRequest } from "../../utils/apiclient";

const btnVerifyUrl = document.getElementById('validateButton');
const validationResult = document.getElementById('validation-result-url');
const urlString = document.getElementById('url');
const btnSave = document.getElementById('saveBtn');
const serversRoute = "/telephony-servers";

btnVerifyUrl.addEventListener("click", async function() {

    if(urlString.value.length <= 0 ) {
        validationResult.innerHTML = "<span style='color:var(--color-error)'>Ingresa la url de la api del servidor de telefonía</span>";
        return;
    }

    const url = `${urlString.value}`
    
    let response = await apiRequest({
        route: `${serversRoute}/test`,
        method: "POST",
        data: {
            base_url:url
        }
    });

    if (response.ok) {
        if (response.errors) {
            urlString.style.borderColor = "red";
            btnVerifyUrl.style.backgroundColor="red";
            validationResult.innerHTML = "Url incorrecta, intente de nuevo";
        } else {
            btnVerifyUrl.style.backgroundColor="green";
            validationResult.innerHTML = "";
            btnSave.removeAttribute('disabled');
        }
    }
});



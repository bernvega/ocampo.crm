import { apiRequest } from "../../utils/apiclient";

const btnVerifyDatabase = document.getElementById('validateButton');
const resultadoValidacion = document.getElementById('resultadoValidacion');
const btnSave = document.getElementById('saveBtn');
const bucketsRoute = "/buckets";

btnVerifyDatabase.addEventListener("click", async function() {

    const name = document.getElementById("database").value;
    const inputDatabase = document.getElementById("database");
    const datadiv = document.getElementById("database-div");

    if(name.length <= 0 ) {
        resultadoValidacion.innerHTML = "<span style='color:var(--color-error)'>Ingresa un nombre de base de datos</span>";
        return;
    }
    
    let response = await apiRequest({
        route: `${bucketsRoute}/verify`,
        method: "POST",
        data: {
            database: name
        }
    });

    if (response.ok) {
        if (response.errors) {
            inputDatabase.style.borderColor = "red";
            btnVerifyDatabase.classList.add("btn-red");
            resultadoValidacion.innerHTML = "<span style='color:var(--color-error)'>Base de datos incorrecta, intente de nuevo</span>";
        } else {
            inputDatabase.style.borderColor = "green";
            btnVerifyDatabase.classList.add("btn-success");
            resultadoValidacion.innerHTML = "";
            btnSave.removeAttribute('disabled');
        }
    }
});



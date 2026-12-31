const filteredrows = document.getElementById("filtered_rows_total");
const datesummary = document.getElementById("date");
const userId = document.getElementById("userid");
const usersRoute = "/users"
const contenedor = document.getElementById('summary');

const formatter = new Intl.DateTimeFormat('es-ES', 
    {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
});

const boton = document.getElementById('btnVolverArriba');

if(contenedor) {
    contenedor.addEventListener('scroll', () => {
        if (contenedor.scrollTop > 100) {
        boton.style.opacity = '1';
        } else {
        boton.style.opacity = '0';
        }
    });

    boton.addEventListener('click', () => {
        contenedor.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

}


document.addEventListener('DOMContentLoaded', function() {
    const buscador = document.getElementById('filter_text');
    const filas = document.querySelectorAll('#resultsBody tr');

    datesummary.addEventListener("change", async e => {
        const sumdate = new Date(datesummary.value + "T00:00:00");
        const url = `${window.APP_URL}${usersRoute}/${userId.value}/summary?date=${formatter.format(sumdate).replace(/\//g, '-')}`;
        window.location.href=url;
    });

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

});

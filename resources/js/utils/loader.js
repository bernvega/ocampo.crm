const Loader = (() => {
    const el = document.getElementById("loader");
    const textMessageLoading = document.getElementById("searchText");
    const spinnerLoading = el.querySelector(".spinner");

    textMessageLoading.innerText = "Buscando...";

    function show(text = "Cargando...") {
        spinnerLoading.classList.remove("check");
        setText(text);
        el.classList.remove("hidden");
        requestAnimationFrame(() => {
            el.classList.add("show");
        });
    }

    function hide() {
        //setText("Listo");
        spinnerLoading.classList.add("check");
        setTimeout(() => {
            el.classList.remove("show");
            setTimeout(() => el.classList.add("hidden"), 400);
        }, 900);            
    }

    function hideError() {
        spinnerLoading.classList.add("error");
        setTimeout(() => {
            el.classList.remove("show");
            setTimeout(() => el.classList.add("hidden"), 400);
        }, 900);            
    }

    function setText(text) {
        textMessageLoading.textContent = text;
    }

    return { show, hide, setText, fetch, hideError };
})();

export default Loader;
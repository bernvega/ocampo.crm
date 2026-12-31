class ModalManager {

    static async open({ url, controller = null }) {

        const response = await fetch(url);
        const html = await response.text();

        const container = document.getElementById("modal-container");
        container.innerHTML = html;

        this.show();
        console.log(controller);
        if (controller && typeof controller.init === "function") {
            console.log("iniciando el controller");
            controller.init();
        }
    }

    static show() {
        document.querySelector(".modal").classList.remove("hidden");
    }

    static close() {
        document.getElementById("modal-container").innerHTML = "";
    }
}

export default ModalManager;
import { ModalRegistry } from "../../modals/ModalRegistry";

class Modal {

    static async open(name, params = {}) {

        const config = ModalRegistry[name];

        if (!config) {
            throw new Error(`Modal "${name}" no registrado`);
        }

        const response = await fetch(config.url(params));
        const html = await response.text();

        const container = document.getElementById("modal-container");
        container.innerHTML = html;

        this.show();

        console.log(config.controller);

        if (config.controller) {
            const module = await config.controller();
            if (module.default?.init) {
                module.default.init(params);
            }
        }
    }

    static show() {
        document.querySelector(".modal").classList.remove("hidden");
    }

    static close() {
        document.getElementById("modal-container").innerHTML = "";
    }
}
export default Modal;
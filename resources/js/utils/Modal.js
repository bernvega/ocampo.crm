import { ModalRegistry } from "../modals/ModalRegistry";

class Modal {

    static resolver = null;
    static RESULT_SUCCESS='success';
    static RESULT_CANCEL='cancel';

    static async open(name, params = {}) {

        // Por si hubiera otro modal abierto
        this.close();

        return new Promise(async (resolve) => {

            this.resolver = resolve;

            const config = ModalRegistry[name];

            if (!config) {
                throw new Error(`Modal "${name}" no registrado`);
            }

            try {

                const response = await fetch(config.url(params));

                if (!response.ok) {
                    throw new Error("Error cargando modal");
                }

                const html = await response.text();

                const container = document.getElementById("modal-container");

                container.innerHTML = html;


                this.show();


                if (config.controller) {

                    console.log('Inicializando controller');

                    const module = await config.controller();

                    if (module.default?.init) {

                        module.default.init(params);

                    }

                }

            }
            catch (error) {

                console.error(error);

                this.close({
                    result:Modal.RESULT_CANCEL,
                });

            }

        });

    }



    static show() {

        const modal = document.querySelector(".modal");
        if (modal) {
            modal.classList.remove("hidden");
        }
        lucide.createIcons();

    }




    static close(result = null) {

        const modal = document.querySelector(".modal");

        if (modal) {
            modal.classList.add("hidden");
        }


        const container = document.getElementById("modal-container");

        if (container) {
            container.innerHTML = "";
        }


        if (this.resolver) {

            this.resolver(result);

            this.resolver = null;

        }

    }


    static registerEscKey() {

        document.addEventListener("keydown", (e) => {

            if (e.key !== "Escape") return;


            const modal = document.querySelector(".modal");


            if(modal){

                Modal.close({
                    result:Modal.RESULT_CANCEL,
                });

            }

        });

    }



}

export default Modal;
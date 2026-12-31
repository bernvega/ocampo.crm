class Dialog {

    static show({message="", showCancel=false, typeDialog='info'}){

        return new Promise((resolve)=>{

            const dlg = document.getElementById("DialogSistema");
            const box = document.getElementById("dialogBox");
            const icon = document.getElementById("dialogIcon");
            const msgEl = document.getElementById("alertMensaje");
            const okBtn = document.getElementById("dialogOk");
            const cancelBtn = document.getElementById("dialogCancel");

            msgEl.textContent = message;

            box.classList.remove("confirm");
            cancelBtn.classList.toggle("hidden", !showCancel);

            dlg.classList.remove("hidden");
            box.classList.remove("confirm");

            const clean = ()=>{
                dlg.classList.add("hidden");

                okBtn.removeEventListener("click", okHandler);
                cancelBtn.removeEventListener("click", cancelHandler);
            }

            const okHandler = ()=>{
                clean();
                resolve(true);
            }

            const cancelHandler = ()=>{
                clean();
                resolve(false);
            }

            okBtn.addEventListener("click", okHandler);
            cancelBtn.addEventListener("click", cancelHandler);
            icon.innerHTML=`<i data-lucide="${typeDialog}" data-size="28"></i>`
            lucide.createIcons();
        });
    }

    static alert(message){
        return this.show({
            title:"Aviso",
            message,
            showCancel:false,
        });
    }

    static confirm(message){
        return this.show({
            message,
            showCancel:true,
            typeDialog:'circle-question-mark'
        });
    }

    static success(message){
        return this.show({
            message,
            showCancel:false,
            typeDialog:'circle-question-mark'
        });
    }

    static error(message){
        return this.show({
            message,
            showCancel:false,
            typeDialog:'alert-triangle'
        });
    }

}

export default Dialog;
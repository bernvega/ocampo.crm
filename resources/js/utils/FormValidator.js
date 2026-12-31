class FormValidator {

    static clearErrors(){

        document.querySelectorAll('.field-error').forEach(e=>{
            e.textContent = '';
        });

        document.querySelectorAll('.field-row-error').forEach(e=>{
            e.classList.remove('field-row-error');
        });

        document.querySelectorAll('.is-invalid').forEach(e=>{
            e.classList.remove('is-invalid');
        });

    }


    static showErrors(errors){

        this.clearErrors();
        console.log(errors);

        Object.entries(errors).forEach(([field,messages])=>{

            const input = document.querySelector(
                `[name="${field}"]`
            );
            if(input){
                const parentElement = input.closest('.field-row');
                if(parentElement) {
                    parentElement.classList.add('field-row-error');
                } else {
                    input.classList.add('is-invalid');
                }
            }

            const error = document.querySelector(
                `[data-error-for="${field}"]`
            );

            if(error){
                error.textContent = messages[0];
            }

        });

    }

}


export default FormValidator;
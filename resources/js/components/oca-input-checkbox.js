import { LitElement, html, css } from 'lit';
import '@dile/ui/components/checkbox/checkbox.js';

export class OcaInputCheckbox extends LitElement {
    static get styles() {
        return css`
          :host {
            display: block;
            --dile-checkbox-checked-color:var(--color-primario, #12af51);
          }
        `;
      }    

    static get properties() {
        return {
            name:{type:String},
            value:{type:String},
            checked:{type:Boolean},
            label:{type:String}
        };
    }

    firstUpdated() {
        this.input = document.createElement("input");
        this.input.setAttribute("type", "checkbox");
        this.input.setAttribute("name", this.name);
        this.input.setAttribute("value", this.value);
        this.input.checked = this.checked;
        this.input.style="display:none";
        this.appendChild(this.input);
    }

    constructor() {
        super();
        this.checked = true;
        //this.elcheck = this.shadowRoot.getElementById("elcheck");
    }

    changeChecked(e) {
        this.input.checked = e.detail.checked;
        this.checked = e.detail.checked;
    }

    render() {
    return html`
        <dile-checkbox 
            ?checked="${this.checked}"
            id="elcheck"
            @dile-checkbox-changed="${this.changeChecked}"
        >
            <slot></slot>
        </dile-checkbox>  
    `;
    }
    
}
customElements.define('oca-input-checkbox', OcaInputCheckbox);

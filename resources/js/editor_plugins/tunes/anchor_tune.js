export default class AnchorTune {
    constructor({ api, data, config, block }) {
        this.api = api;
        this.block = block;

        this.data = {
            id: data?.id || data?.anchorTune?.id || null
        };

        if (this.data.id) {
            setTimeout(() => this.applyId(), 0);
        }
    }

    static get isTune() {
        return true;
    }

    render() {
        if (this.api.readOnly.isEnabled) {
            return document.createElement("div");
        }

        const wrapper = document.createElement("div");
        wrapper.classList.add("tune-wrap", "tune-wrap--anchor");

        const title = document.createElement("div");
        title.className = "tune-title";
        title.innerText = "ID якоря";

        const inputGroup = document.createElement("div");
        inputGroup.className = "tune-input-group";

        const input = document.createElement("input");
        input.type = "text";
        input.className = "tune-input tune-input--text";
        input.placeholder = "Введите ID якоря";
        input.value = this.data.id || "";

        input.addEventListener("input", () => {
            this.data.id = input.value.trim();
            this.applyId();
            this.block.dispatchChange();
        });

        inputGroup.appendChild(input);
        wrapper.appendChild(title);
        wrapper.appendChild(inputGroup);
        return wrapper;
    }

    save() {
        return {
            id: this.data.id || null,
        };
    }

    applyId() {
        const blockElement = this.block.holder;
        if (this.data.id) {
            blockElement.setAttribute("id", this.data.id);
        } else {
            blockElement.removeAttribute("id");
        }
    }
}

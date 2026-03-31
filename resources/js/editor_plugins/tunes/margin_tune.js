export default class MarginTune {
    static get isTune() {
        return true;
    }

    constructor({ api, data, block }) {
        this.api = api;
        this.block = block;

        const savedData = data?.marginTune || data;

        this.data = {
            enabled: savedData?.enabled === true,
            value: savedData?.value ?? 0,
            mode: savedData?.mode ?? 'both'
        };

        setTimeout(() => this.apply(), 0);
    }

    render() {
        const wrap = document.createElement('div');
        wrap.className = 'tune-wrap tune-wrap--margin';

        const title = document.createElement('div');
        title.className = 'tune-title';
        title.innerText = 'Отступ (px)';

        const toggleGroup = document.createElement('div');
        toggleGroup.className = 'tune-toggle-group';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.className = 'tune-checkbox';
        checkbox.id = 'margin-toggle-' + Date.now();
        checkbox.checked = this.data.enabled;

        const checkboxLabel = document.createElement('label');
        checkboxLabel.className = 'tune-checkbox-label';
        checkboxLabel.htmlFor = checkbox.id;
        checkboxLabel.innerText = 'Включить отступы';

        checkbox.addEventListener('change', () => {
            this.data.enabled = checkbox.checked;
            this._updateInputsState();
            this.apply();
            this.block.dispatchChange();
        });

        toggleGroup.appendChild(checkbox);
        toggleGroup.appendChild(checkboxLabel);

        const inputGroup = document.createElement('div');
        inputGroup.className = 'tune-input-group';

        const input = document.createElement('input');
        input.type = 'number';
        input.className = 'tune-input tune-input--number';
        input.value = this.data.value;
        input.min = '0';
        input.placeholder = '0';
        input.disabled = !this.data.enabled;

        const select = document.createElement('select');
        select.className = 'tune-select';
        select.innerHTML = `
      <option value="top">Сверху</option>
      <option value="bottom">Снизу</option>
      <option value="both">Сверху и снизу</option>
    `;
        select.value = this.data.mode;
        select.disabled = !this.data.enabled;

        input.oninput = () => {
            this.data.value = Number(input.value);
            this.apply();
            this.block.dispatchChange();
        };

        select.onchange = () => {
            this.data.mode = select.value;
            this.apply();
            this.block.dispatchChange();
        };

        this.input = input;
        this.select = select;
        this.checkbox = checkbox;

        inputGroup.appendChild(input);
        inputGroup.appendChild(select);
        wrap.appendChild(title);
        wrap.appendChild(toggleGroup);
        wrap.appendChild(inputGroup);
        return wrap;
    }

    _updateInputsState() {
        if (this.input) {
            this.input.disabled = !this.data.enabled;
        }
        if (this.select) {
            this.select.disabled = !this.data.enabled;
        }
    }

    apply() {
        const holder = this.block.holder;
        if (!holder) return;

        holder.style.marginTop = '';
        holder.style.marginBottom = '';

        if (!this.data.enabled) {
            return;
        }

        const v = this.data.value + 'px';

        if (this.data.mode === 'top' || this.data.mode === 'both') {
            holder.style.marginTop = v;
        }

        if (this.data.mode === 'bottom' || this.data.mode === 'both') {
            holder.style.marginBottom = v;
        }
    }

    save() {
        if (!this.data.enabled) {
            return null;
        }
        return {
            enabled: true,
            value: this.data.value,
            mode: this.data.mode
        };
    }
}

export default class extends window.Controller {
    static values = {
        watch: Boolean,
        targetId: String,
        slugId: String,
    };

    connect() {
        this.slugInput = document.getElementById(this.slugIdValue);

        this.autoCheckbox = this.element.querySelector('input[type="checkbox"]');
        this.updateButton = this.element.querySelector('[data-action="slug#manualUpdate"]');

        const fieldName = this.dotToBrackets(this.targetIdValue);
        this.targetInput = document.querySelector(`[name="${fieldName}"]`);

        if (this.targetInput) {
            this.targetInput.addEventListener("input", () => this.autoUpdate());
            this.autoCheckbox?.addEventListener("change", () => this.autoUpdate());
        }

        this.updateButton?.addEventListener("click", () => this.manualUpdate());
    }

    slugify(str) {
        const map = {
            'а': 'a', 'б': 'b', 'в': 'v', 'г': 'g', 'д': 'd',
            'е': 'e', 'ё': 'yo', 'ж': 'zh', 'з': 'z', 'и': 'i',
            'й': 'y', 'к': 'k', 'л': 'l', 'м': 'm', 'н': 'n',
            'о': 'o', 'п': 'p', 'р': 'r', 'с': 's', 'т': 't',
            'у': 'u', 'ф': 'f', 'х': 'h', 'ц': 'ts', 'ч': 'ch',
            'ш': 'sh', 'щ': 'sch', 'ъ': '', 'ы': 'y', 'ь': '',
            'э': 'e', 'ю': 'yu', 'я': 'ya',

            'А': 'A', 'Б': 'B', 'В': 'V', 'Г': 'G', 'Д': 'D',
            'Е': 'E', 'Ё': 'Yo', 'Ж': 'Zh', 'З': 'Z', 'И': 'I',
            'Й': 'Y', 'К': 'K', 'Л': 'L', 'М': 'M', 'Н': 'N',
            'О': 'O', 'П': 'P', 'Р': 'R', 'С': 'S', 'Т': 'T',
            'У': 'U', 'Ф': 'F', 'Х': 'H', 'Ц': 'Ts', 'Ч': 'Ch',
            'Ш': 'Sh', 'Щ': 'Sch', 'Ъ': '', 'Ы': 'Y', 'Ь': '',
            'Э': 'E', 'Ю': 'Yu', 'Я': 'Ya',
        };

        return str
            .split('')
            .map(char => map[char] || char)
            .join('')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    autoUpdate() {
        if (this.autoCheckbox?.checked) {
            this.slugInput.value = this.slugify(this.targetInput.value);
        }
    }

    manualUpdate() {
        this.slugInput.value = this.slugify(this.targetInput.value);
    }

    dotToBrackets(dot) {
        return dot.split('.').reduce((res, part, index) => {
            return index === 0 ? part : `${res}[${part}]`;
        }, '');
    }
}

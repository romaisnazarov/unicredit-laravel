export default class ParagraphTypeTune {
    constructor({ api, data, config, block }) {
        this.api = api;

        this.typeClassNames = [
            { label: 'Обычный', typeClassName: 'text-body', icon: this._iconColor('rgba(0,0,0,0.6)') },
            { label: 'Заголовок', typeClassName: 'text-hero', icon: this._iconColor('rgba(0,0,0,0.9)') },
            { label: 'Подзаголовок', typeClassName: 'text-subtitle', icon: this._iconColor('rgba(0,0,0,0.75)') },
            { label: 'Мелкий', typeClassName: 'text-body-disclaimer', icon: this._iconColor('rgba(0,0,0,0.3)') }
        ];

        this.data = {
            typeClassName:  data?.paragraphType?.typeClassName
                || data?.typeClassName
                || this.typeClassNames[0].typeClassName,
        };

        this.config = config || {};
        this.block = block;
        this.wrapper = null;


    }

    static get isTune() {
        return true;
    }

    static get isInternal() {
        return false;
    }

    wrap(blockContent) {
        blockContent.classList.add(this.data.typeClassName);

        return blockContent;
    }

    render() {
        return {
            icon: this._iconPaint(),
            label: this.api.i18n.t('Тип текста'),
            children: {
                items: this.typeClassNames.map(opt => ({
                    icon: opt.icon,
                    title: opt.label,
                    isActive: this.data.typeClassName === opt.typeClassName,
                    closeOnActivate: true,
                    onActivate: () => {this.setType(opt.typeClassName)}
                }))
            }
        };
    }

    setType(typeClassName) {
        if (!typeClassName) return;

        this.data.typeClassName = typeClassName;
        this._applyClass(typeClassName);

        this.block.dispatchChange();
    }

    _applyClass(className) {
        const wrapper = this.block.holder.querySelector('.ce-block__content');

        if (!wrapper) {
            return;
        }

        wrapper.classList.remove(...this.typeClassNames.map(t => t.typeClassName));
        wrapper.classList.add(className);

        this.data.typeClassName = className;
    }

    save() {
        return {
            typeClassName: this.data?.typeClassName || this.typeClassNames[0].typeClassName
        };
    }

    _iconColor(color) {
        const div = document.createElement('div');
        div.style.width = '8px';
        div.style.height = '8px';
        div.style.borderRadius = '50%';
        div.style.background = color;
        return div.outerHTML;
    }

    _iconPaint() {
        const span = document.createElement('span');
        span.innerHTML = '<?xml version="1.0" encoding="UTF-8"?><svg height=800px version=1.1 viewBox="0 0 512 512" width=800px xml:space=preserve xmlns=http://www.w3.org/2000/svg><g fill=#F4B2B0><polygon points="241.05 158.56 281.42 273.54 371.64 273.54 280.59 14.54 238.99 14.54 141.94 273.54 198.04 273.54"/><polygon points="430.54 441.06 394.91 339.7 304.51 339.7 340.12 441.06"/><polygon points="173.11 339.7 117.17 339.7 79.189 441.06 135.36 441.06"/></g><g fill=#B3404A><path d="m239.04 325.16h-100.9l13.886-37.078h219.62c0.557 0 1.105-0.038 1.646-0.099 0.145-0.016 0.288-0.045 0.433-0.065 0.403-0.058 0.801-0.128 1.192-0.218 0.154-0.035 0.305-0.077 0.458-0.118 0.385-0.102 0.762-0.218 1.134-0.35 0.141-0.051 0.282-0.1 0.42-0.154 0.397-0.156 0.782-0.329 1.162-0.516 0.103-0.051 0.208-0.096 0.31-0.15 0.951-0.5 1.838-1.102 2.649-1.791 0.125-0.106 0.241-0.22 0.364-0.33 0.276-0.252 0.544-0.51 0.8-0.782 0.124-0.131 0.246-0.265 0.365-0.401 0.26-0.297 0.505-0.605 0.74-0.922 0.061-0.083 0.132-0.156 0.192-0.238 0.023-0.033 0.042-0.071 0.065-0.105 0.618-0.887 1.138-1.845 1.549-2.862 0.047-0.116 0.086-0.236 0.129-0.353 0.144-0.384 0.273-0.774 0.385-1.173 0.044-0.157 0.083-0.316 0.122-0.474 0.087-0.362 0.16-0.727 0.221-1.098 0.029-0.179 0.06-0.358 0.081-0.537 0.044-0.358 0.07-0.72 0.087-1.085 9e-3 -0.185 0.026-0.368 0.028-0.553 0-0.055 9e-3 -0.109 9e-3 -0.166 0-0.409-0.028-0.808-0.061-1.208-6e-3 -0.079-4e-3 -0.157-0.012-0.236-0.054-0.553-0.144-1.093-0.259-1.627-0.02-0.097-0.051-0.193-0.074-0.291-0.105-0.441-0.227-0.874-0.369-1.297-0.019-0.054-0.028-0.111-0.047-0.164l-91.054-259c-2.047-5.822-7.546-9.719-13.717-9.719h-41.6c-6.062 0-11.488 3.762-13.616 9.438l-97.043 259c0 1e-3 -1e-3 3e-3 -1e-3 6e-3l-24.773 66.146c-1e-3 3e-3 -3e-3 4e-3 -3e-3 7e-3l-34.445 91.922h-37.541c-8.031 0-14.54 6.511-14.54 14.54v56.404c0 8.029 6.51 14.54 14.54 14.54h147.31c8.031 0 14.54-6.511 14.54-14.54v-56.404c0-8.029-6.51-14.54-14.54-14.54h-22.589l26.917-72.279h55.831c8.031 0 14.54-6.511 14.54-14.54 2e-3 -8.03-6.508-14.541-14.539-14.541zm-20.029-66.159 21.611-57.772 20.283 57.772h-41.894zm30.059-229.92h21.22l80.827 229.92h-59.393l-36.95-105.25c-2.028-5.774-7.452-9.662-13.572-9.723-0.049-1e-3 -0.099-1e-3 -0.15-1e-3 -6.059 0-11.491 3.762-13.617 9.445l-39.476 105.53h-25.035l86.146-229.91zm-84.728 453.84h-118.23v-27.323h118.23v27.323h1e-3zm-39.081-56.404h-25.094l27.083-72.279h24.927l-26.916 72.279z"/><path d="m480.43 426.52h-39.588l-32.222-91.643c-2.047-5.822-7.546-9.717-13.717-9.717h-90.398c-4.715 0-9.137 2.286-11.864 6.135-2.726 3.847-3.418 8.777-1.854 13.226l28.809 82.001h-23.771c-8.031 0-14.54 6.511-14.54 14.54v56.404c0 8.029 6.51 14.54 14.54 14.54h87.938c8.031 0 14.54-6.511 14.54-14.54s-6.51-14.54-14.54-14.54h-73.397v-27.324h155.52v27.323h-15.768c-8.031 0-14.54 6.511-14.54 14.54s6.51 14.54 14.54 14.54h30.308c8.031 0 14.54-6.511 14.54-14.54v-56.404c-1e-3 -8.03-6.511-14.541-14.541-14.541zm-130.01 0-25.393-72.279h59.578l25.414 72.279h-59.599z"/></g></svg>'
        return span.outerHTML;
    }
}

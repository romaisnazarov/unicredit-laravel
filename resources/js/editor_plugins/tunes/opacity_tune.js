export default class OpacityTune {
    constructor({ api, data, config, block }) {
        this.api = api;

        this.opacityClasses = [
            { label: 'По умолчанию', className: '', icon: this._iconOpacity(1) },
            { label: 'Обычный', className: 'primary-k10', icon: this._iconOpacity(1) },
            { label: 'Средняя', className: 'primary-k7', icon: this._iconOpacity(0.7) },
            { label: 'Светлый', className: 'primary-k3', icon: this._iconOpacity(0.3) }
        ];

        this.data = {
            opacityClass: data?.opacityClass || ''
        };

        this.config = config || {};
        this.block = block;
    }

    static get isTune() {
        return true;
    }

    wrap(blockContent) {
        if (this.data.opacityClass) {
            blockContent.classList.add(this.data.opacityClass);
        }
        return blockContent;
    }

    render() {
        return {
            icon: this._iconPaint(),
            label: this.api.i18n.t('Прозрачность'),
            children: {
                items: this.opacityClasses.map(opt => ({
                    icon: opt.icon,
                    title: opt.label,
                    isActive: this.data.opacityClass === opt.className,
                    closeOnActivate: true,
                    onActivate: () => this.setOpacity(opt.className)
                }))
            }
        };
    }

    setOpacity(className) {
        this.data.opacityClass = className;
        this._applyClass(className);
        this.block.dispatchChange();
    }

    _applyClass(className) {
        const wrapper = this.block.holder.querySelector('.ce-block__content');
        if (!wrapper) return;

        this.opacityClasses.forEach(opt => {
            if (opt.className) {
                wrapper.classList.remove(opt.className);
            }
        });

        if (className) {
            wrapper.classList.add(className);
        }
    }

    save() {
        return {
            opacityClass: this.data.opacityClass
        };
    }

    _iconOpacity(opacity) {
        const div = document.createElement('div');
        div.style.width = '8px';
        div.style.height = '8px';
        div.style.borderRadius = '50%';
        div.style.background = `rgba(0,0,0,${opacity})`;
        return div.outerHTML;
    }

    _iconPaint() {
        const span = document.createElement('span');
        span.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M12,2C6.48,2,2,6.48,2,12s4.48,10,10,10s10-4.48,10-10S17.52,2,12,2z M12,20c-4.42,0-8-3.58-8-8s3.58-8,8-8s8,3.58,8,8 S16.42,20,12,20z"/></svg>';
        return span.outerHTML;
    }
}

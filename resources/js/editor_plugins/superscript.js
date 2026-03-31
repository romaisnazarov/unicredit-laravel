/**
 * Build styles
 */
// require('./index.css').toString();

/**
 * Superscript Tool for the Editor.js
 * Allows to wrap inline fragment and style it somehow.
 */
export default class Superscript {
    static get CSS() {
        return 'cdx-superscript';
    };

    constructor({api}) {
        this.api = api;

        this.button = null;

        this.tag = 'SUP';

        this.iconClasses = {
            base: this.api.styles.inlineToolButton,
            active: this.api.styles.inlineToolButtonActive
        };
    }

    static get isInline() {
        return true;
    }

    render() {
        this.button = document.createElement('button');
        this.button.type = 'button';
        this.button.classList.add(this.iconClasses.base);
        this.button.innerHTML = this.toolboxIcon;

        return this.button;
    }

    surround(range) {
        if (!range) {
            return;
        }

        let termWrapper = this.api.selection.findParentTag(this.tag, Superscript.CSS);

        if (termWrapper) {
            this.unwrap(termWrapper);
        } else {
            this.wrap(range);
        }
    }

    wrap(range) {
        let supElement = document.createElement(this.tag);

        supElement.appendChild(range.extractContents());
        range.insertNode(supElement);

        this.api.selection.expandToTag(supElement);
    }

    unwrap(termWrapper) {
        this.api.selection.expandToTag(termWrapper);

        let sel = window.getSelection();
        let range = sel.getRangeAt(0);

        let unwrappedContent = range.extractContents();

        termWrapper.parentNode.removeChild(termWrapper);

        range.insertNode(unwrappedContent);

        sel.removeAllRanges();
        sel.addRange(range);
    }

    checkState() {
        const termTag = this.api.selection.findParentTag(this.tag, Superscript.CSS);

        this.button.classList.toggle(this.iconClasses.active, !!termTag);
    }

    get toolboxIcon() {
        return `<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-superscript"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 7l8 10m-8 0l8 -10" /><path d="M21 11h-4l3.5 -4a1.73 1.73 0 0 0 -3.5 -2" /></svg>`;
    }

    static get sanitize() {
        return {
            sup: {
                class: Superscript.CSS
            }
        };
    }
}

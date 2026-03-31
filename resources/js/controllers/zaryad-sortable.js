import ApplicationController from "../../../vendor/orchid/platform/resources/js/controllers/application_controller.js"
import Sortable              from 'sortablejs';

export default class extends ApplicationController {

    static values = {
        model:  String,
        action:  String,
        selector: {
            type: String,
            default: '.reorder-handle',
        },
        successMessage: {
            type: String,
            default: 'Сортировка сохранена успешно.',
        },
        failureMessage: {
            type: String,
            default: 'Ошибка сохранения сортировки',
        },
    }

    connect() {
        this.sortable = new Sortable(this.element, {
            animation: 150,
            handle: this.selectorValue,
            onEnd: () => this.reorderElements(),
        });
    }

    /**
     * Reorder the elements based on the new order
     */
    reorderElements() {
        const params = {
            model: this.modelValue,
            items: [],
        };

        let elements = this.element.querySelectorAll(this.selectorValue);

        const gap = 10;

        elements.forEach((element, index) => {
            const position = index * gap + gap;
            const span = element.querySelector('.sort-value');

            let needChangePosition = false;

            if(span && span.textContent !== position){
                const nextElement = elements[index + 1];
                const prevElement = elements[index - 1];
                if (
                    (prevElement && prevElement.querySelector('.sort-value').textContent >= span.textContent)
                    || (nextElement && nextElement.querySelector('.sort-value').textContent <= span.textContent)
                ) {
                    needChangePosition = true;
                }
            }

            if (needChangePosition === true) {
                params.items.push({
                    id: element.getAttribute('data-model-id'),
                    sortOrder: position,
                });
                span.textContent = position;
            }
        });

        axios
            .post(this.actionValue, params)
            .then(() => this.toast(this.successMessageValue))
            .catch((error) => {
                console.error(error);
                this.toast(this.failureMessageValue, 'danger')
            });
    }
}

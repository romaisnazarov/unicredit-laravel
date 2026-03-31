import { createApp } from "vue"
import PageTree from "../vue/components/page-tree/PageTree.vue";
import vClickOutside from 'click-outside-vue3'
export default class extends window.Controller {
    static values = {
        apiGetTree: String,
        apiSorting: String,
        apiSortModel: String,
        apiTreeMove: String,
        csrf: String,
    }

    connect() {
        const app = createApp(PageTree, {
            apiGetTree: this.apiGetTreeValue,
            apiTreeMove: this.apiTreeMoveValue,
            apiSorting: this.apiSortingValue,
            apiSortModel: this.apiSortModelValue,
            csrf: this.csrfValue
        })
        app.use(vClickOutside)
        app.mount(this.element)
    }
}

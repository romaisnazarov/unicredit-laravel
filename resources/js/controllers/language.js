import axios from "axios";

export default class extends window.Controller {

    static get targets() {
        return [ "select"]
    }

    select() {
        axios({
            method: 'post',
            url: this.data.get('route'),
            data: {
                locale: this.selectTarget.value,
            }
        })
            .then(() => window.location.reload());
    }
}

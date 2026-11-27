import axios from 'axios';

export function frontend() {

    function redirect(link) {
        window.location.replace(this.url+ '/WebApp/' + link)
    }

    return {
        redirect,
    }
}

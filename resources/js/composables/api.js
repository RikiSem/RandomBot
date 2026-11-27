import axios from 'axios';

export function useApi() {

    function getUser(mainApi, userId, username) {
        let response = axios
            .post(mainApi + '/bot/user/get', {
                userId: userId,
                username: username,
            })
        return response.then((res) => {
            return res.data;
        })
    }

    function sendInvoice(mainApi, userId, username, rouletteCount, type) {
        let response = axios
            .post(mainApi + '/bot/payment/invoice', {
                username: username,
                userId: userId,
                rouletteCount: rouletteCount,
                invoiceType: type
            })
        return response.then((res) => {
            return res.data;
        })
    }

    return {
        sendInvoice,
        getUser,
    }
}

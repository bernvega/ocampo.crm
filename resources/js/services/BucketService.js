import { apiRequest } from "../utils/apiclient";

class BucketService {
    static async getAll() {
        let response = await apiRequest({
            route: `/buckets/list`,
            method: "POST",
        });
        return JSON.parse(response.data);
    }

    static async getAllWithMetrics() {
        let response = await apiRequest({
            route: `/buckets/list/metrics`,
            method: "POST",
        });
        return JSON.parse(response.data);
    }

}

export default BucketService;
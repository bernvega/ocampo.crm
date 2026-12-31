import Bucket from '../models/Bucket.js';
import BucketMetric from '../models/BucketMetric.js';

export default class BucketStore {

    constructor() {
        this.buckets = [];
    }

    load(rawBuckets) {
        this.buckets = rawBuckets.map(b => new Bucket(b));
    }

    loadWithMetrics(rawBuckets) {
        this.buckets = rawBuckets.map(b => new BucketMetric(b));
    }

    resetAll() {
        this.buckets.forEach(b => b.reset());
    }

    getById(id) {
        return this.buckets.find(b => b.id === id);
    }

    resetAll() {
        this.forEach(bucket => bucket.reset());
    }    

    forEach(callback) {
        this.buckets.forEach(callback);
    }

    map(callback) {
        return this.buckets.map(callback);
    }

}
<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
            </div>
        </div>
        <div class="row pb-3" id="table-hover-row">
            <div class="col-12">
                <div class="card-one py-0 my-0 bg-white">
                    <div class="row pt-1 w-1/8 px-2">
                        <div class="col-12 col-md-3 form-group">
                            <label>Customer/Receiver</label>
                            <input type="text" class="form-control"
                                   placeholder="Name" v-model="filter.query">
                        </div>
                        <div class="col-12 col-md-3 form-group pl-md-0">
                            <label>Date From</label>
                            <input type="date" class="form-control"
                                   placeholder="from" v-model="filter.date_from">
                        </div>
                        <div class="col-12 col-md-3 form-group pl-md-0">
                            <label>Date To</label>
                            <input type="date" class="form-control"
                                   placeholder="To" v-model="filter.date_to">
                        </div>
                        <div class="col-12 col-md-3 form-group pl-md-0">
                            <label>Type</label>
                            <select class="form-control" id="type" name="type" v-model="filter.type">
                                <option value='money_outstanding'>
                                    Money Outstanding
                                </option>
                                <option value='money_sent'>
                                    Money Sent
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="row pt-0 w-1/8 px-2">
                        <div class="col-12 col-md-3 form-group">
                            <label>Sent to</label>
                            <select class="form-control" id="meny_sent_to" name="meny_sent_to"
                                    v-model="filter.collection_station">
                                <option value="all">
                                    All
                                </option>
                                <option v-for="station in collection_stations" :value="station.station">
                                    {{ station.station }}
                                </option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 form-group pl-md-0">
                            <label>Supplier</label>
                            <select class="form-control" id="supplier" name="supplier"
                                    v-model="filter.supplier">
                                <option value="all">
                                    All
                                </option>
                                <option v-for="supplier in suppliers" :value="supplier.supplier_name">
                                    {{ supplier.supplier_name }}
                                </option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 form-group mt-1 mt-md-2 pl-0">
                            <div class="row report-action">
                                <div class="col-6 pr-1">
                                    <button type="button" id="asc" @click="getData"
                                            class="btn btn-primary font-small font-weight-normal report-btn">
                                        Run Report
                                    </button>
                                </div>
                                <div class="col-6 pr-1 text-right">
                                    <a :href="route('report.export',filter)" class="pr-0.5">
                                        <button class="btn border px-1 line-height font-small font-weight-normal"
                                                type="button">
                                            <i class="bx bx-xs bx-download pr-0.5 pb-0.5"></i><span
                                            class="pl-0.5 pt-3">CSV</span>
                                        </button>
                                    </a>
                                    <a :href="route('report.export.pdf',filter)" class="ml-0.5">
                                        <button class="btn border px-1 line-height font-small font-weight-normal"
                                                type="button">
                                            <i class="bx bx-xs bx-download pr-0.5 pb-0.5"></i><span
                                            class="pl-0.5 pt-3">PDF</span>
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 form-group mt-2">

                        </div>
                        <div class="dropdown-divider py-0 my-0"></div>
                        <div class="col-12">
                            <p>

                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="table-responsive" v-if="this.transfers.data.length > 0">
                            <table class="table table-borderless mb-0 small">
                                <thead>
                                <tr>
                                    <th class="pl-2">Date</th>
                                    <th class="text-truncate text-right">USL ID</th>
                                    <th class="text-right">ID</th>
                                    <th class="text-left">Sender Name</th>
                                    <th class="text-left">Address</th>
                                    <th v-if="grid_type != 'money_outstanding'" class="text-left">Receiver Name</th>
                                    <th v-if="grid_type != 'money_outstanding'" class="text-right">£</th>
                                    <th v-if="grid_type != 'money_outstanding'" class="text-right">Rate</th>
                                    <th v-if="grid_type != 'money_outstanding'" class="text-right">Rs</th>
                                    <th v-if="grid_type != 'money_outstanding'" class="text-left">Station</th>
                                    <th v-if="grid_type != 'money_outstanding'" class="text-left">Supplier</th>
                                    <th v-if="grid_type == 'money_outstanding'" class="text-right">Total Outstanding
                                    </th>
                                    <th v-if="grid_type != 'money_outstanding'" class="text-right">Pin(s)</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="transfer in transfers.data">
                                    <td class="text-truncate pl-2">{{ formatDate(transfer.date) }}</td>
                                    <td class="text-right">{{ transfer.id }}</td>
                                    <td class="text-right">{{ transfer.customer ? transfer.customer.id : '' }}</td>
                                    <td>{{
                                            transfer.customer ? (transfer.customer.first_name ?
                                                transfer.customer.first_name + ' ' : '') +
                                                (transfer.customer.middle_name ?
                                                    transfer.customer.middle_name + ' ' : '') +
                                                (transfer.customer.surname ? transfer.customer.surname : '') : ''
                                        }}
                                    </td>
                                    <td v-if="transfer.customer && transfer.customer.address1" class="text-left">
                                        {{
                                            (transfer.customer.house_no !== '' &&
                                            transfer.customer.house_no !== null ?
                                                transfer.customer.house_no : '') + " " +
                                            (transfer.customer.address1 !== '' &&
                                            transfer.customer.address1 !== 'NULL' &&
                                            transfer.customer.address1 !== null ?
                                                transfer.customer.address1 : '') + "" +
                                            (transfer.customer.address2 !== '' &&
                                            transfer.customer.address2 !== 'NULL' &&
                                            transfer.customer.address2 !== null ?
                                                transfer.customer.address2 : '') + ", " +
                                            (transfer.customer.town !== '' &&
                                            transfer.customer.town !== 'NULL' &&
                                            transfer.customer.town !== null ?
                                                transfer.customer.town + ", " : '') +
                                            (transfer.customer.county !== '' &&
                                            transfer.customer.county !== 'NULL' &&
                                            transfer.customer.county !== null ?
                                                transfer.customer.county + ", " : '') +
                                            (transfer.customer.post_code !== '' &&
                                            transfer.customer.post_code !== 'NULL' &&
                                            transfer.customer.post_code !== null ?
                                                transfer.customer.post_code + " " : '')
                                        }}
                                    </td>
                                    <td v-else></td>
                                    <td v-if="grid_type != 'money_outstanding'">

                                        {{
                                            (transfer.beneficiary ? transfer.beneficiary.first_name + ' ' : '') +
                                            (transfer.beneficiary ? transfer.beneficiary.surname + ' ' : '') +
                                            (transfer.beneficiary ? (transfer.beneficiary.relation &&
                                                transfer.beneficiary.rel_first_name) || (
                                                transfer.beneficiary && transfer.beneficiary.rel_surname) ?
                                                transfer.beneficiary.relation + ' ' : '' : '') +
                                            (((transfer.beneficiary && transfer.beneficiary.relation) &&
                                                (transfer.beneficiary && transfer.beneficiary.rel_first_name)) ?
                                                transfer.beneficiary.rel_first_name + ' ' : '') +
                                            (((transfer.beneficiary && transfer.beneficiary.relation) &&
                                                (transfer.beneficiary && transfer.beneficiary.rel_surname)) ?
                                                transfer.beneficiary.rel_surname : '')
                                        }}
                                    </td>
                                    <td v-if="grid_type != 'money_outstanding'" class="text-right">
                                        £{{
                                            (parseFloat(transfer.amount_sent ? transfer.amount_sent : 0) +
                                                parseFloat(transfer.inc_charge ? transfer.inc_charge : 0)
                                                + parseFloat(transfer.nxt_day_charge ?
                                                    transfer.nxt_day_charge : 0)).toFixed(2)
                                        }}
                                    </td>
                                    <td v-if="grid_type != 'money_outstanding'" class="text-right">{{ transfer.rate }}
                                    </td>
                                    <td v-if="grid_type != 'money_outstanding'" class="text-right">
                                        {{ transfer.amount_rs }}
                                    </td>
                                    <td v-if="grid_type != 'money_outstanding'" class="text-center">
                                        {{ (transfer.station_data ? transfer.station_data.station : '') }}
                                    </td>
                                    <td v-if="grid_type != 'money_outstanding'" class="text-center">
                                        {{ transfer.supplier }}
                                    </td>
                                    <td v-if="grid_type == 'money_outstanding'" class="text-right">
                                        £{{ transfer.total_out_standing }}
                                    </td>
                                    <td v-if="grid_type != 'money_outstanding'" class="text-right">
                                        <!--                                        <span v-if="transfer.pins">{{transfer.pins}}</span>-->
                                        <span v-for="transferPin in transfer.customer_pins">
                                            {{ transferPin.pin }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-if="this.transfers.length > 0">
                                    <td colspan="5">Total</td>
                                    <td colspan="2">£{{ total_sent }}</td>
                                    <td colspan="4">{{ total_rs }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-1" v-else>No Records.</div>
                    </div>
                </div>
            </div>
            <div class="col-12 ">
                <pagination :links="transfers.links" class="float-right"></pagination>
            </div>
        </div>
    </admin-layout>
</template>

<script>

import Button from "../../Jetstream/Button";
import Pagination from "../../admin/Pagination";
import AdminLayout from "../../Layouts/AdminLayout";
import DialogModal from "../../Jetstream/DialogModal";

export default {
    props: [
        "transfers",
        "params",
        "suppliers",
        "collection_stations"
    ],
    name: "index",
    components: {
        DialogModal,
        Button,
        AdminLayout,
        Pagination
    },
    data() {
        return {
            grid_type: '',
            query: {
                query: '',
                id: false,
                supplier_name: false,
                address1: false,
                tel1: false,
                direction: null,
                total_sent: null,
                total_rs: null
            },
            filter: {
                query: '',
                date_from: '',
                date_to: '',
                collection_station: 'all',
                supplier: 'all',
                type: 'money_sent'
            },
            total_sent: 0,
            total_rs: 0,
        }
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Reports";
    },
    mounted() {

        console.log(this.transfers);
        this.transfers.data.filter((el) => {
            this.total_sent = this.total_sent + el.amount_sent;
            this.total_rs = this.total_rs + el.amount_rs;
        });
        if (this.params.length == 0) {
            var date = new Date();
            var currentDate = date.toISOString().slice(0, 10);
            this.filter.date_from = currentDate;
            this.filter.date_to = currentDate;
        } else {
            this.filter = this.params;
            this.grid_type = this.params.type;
            if (!('supplier' in this.params)) {
                this.filter.supplier = 'all'
            }
            if (!('collection_station' in this.params)) {
                this.filter.collection_station = 'all'
            }
        }
    },
    methods: {
        resetQuery() {
            this.query = {}
            this.loadData()
        },
        formatDate(date) {
            return moment(date).format('DD MMM YY');
        },
        getData() {
            let filter = {};

            if (this.filter.query) {
                Object.assign(filter, {'query': this.filter.query})
            }
            if (this.filter.date_from) {
                Object.assign(filter, {'date_from': this.filter.date_from})
            }
            if (this.filter.date_to) {
                Object.assign(filter, {'date_to': this.filter.date_to})
            }
            if (this.filter.type) {
                Object.assign(filter, {'type': this.filter.type})
            }
            if (this.filter.collection_station && this.filter.collection_station !== 'all') {
                Object.assign(filter, {'collection_station': this.filter.collection_station})
            }
            if (this.filter.supplier && this.filter.supplier !== 'all') {
                Object.assign(filter, {'supplier': this.filter.supplier})
            }
            this.$inertia.visit(route('report.index'), {
                method: 'get',
                data: {
                    ...filter
                }
            });
        },
    },
}
</script>

<style scoped>

.bx-download:before {
    content: "\ea86";
}

.download-btn {
    font-size: 15px !important;
}

.card {
    border: 1px solid #d2d6dc;
    border-radius: 0px !important;
}

.card-one {
    border: 1px solid #d2d6dc;
    border-bottom: 0px;
}

table thead th {
    vertical-align: bottom;
    border-bottom: 1px solid #d2d6dc;
}

@media (max-width: 575.98px) {

    .report-btn {
        font-size: smaller !important;
        padding-left: 22px !important;

    }

    .report-action {
        padding-left: 15px !important;
    }
}

</style>

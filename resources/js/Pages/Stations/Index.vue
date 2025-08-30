<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
                <inertia-link :href="route('stations.create')" class="btn btn-primary" data-repeater-create="">
                    Add Station
                </inertia-link>
            </div>
        </div>
        <div class="row pb-3" id="table-hover-row">
            <div class="col-12 ">
                <div class="card-one py-0 my-0 bg-white">
                    <div class="card-content">
                        <div data-repeater-list="group-a">
                            <div>
                                <div class="top d-flex flex-wrap">
                                    <div class="action-filters flex-grow-1">
                                        <div id="DataTables_Table_0_filter" class="dataTables_filter"><label
                                                class="w-100 pl-2 pr-1"><input
                                                type="search" class="form-control"
                                                placeholder="Search" aria-controls="DataTables_Table_0"
                                                v-model="query.query" @change="search"></label>
                                        </div>
                                    </div>
                                    <div class="actions action-btns d-flex align-items-center">
                                        <div class="dropdown invoice-options w-100 pr-2">
                                            <button class="btn border dropdown-toggle w-100" type="button"
                                                    id="invoice-options-btn" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                Sort
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 aria-labelledby="invoice-options-btn" @click="stopPropagation">
                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Sort</h6>
                                                        <span class="primary pl-20 ml-2 pointer" @click="resetSort">Reset</span>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input type="checkbox" name="id" id="id"
                                                                   v-model="query.id">
                                                            <label class="pl-1 py-0 my-0" for="id">ID</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="name" id="name"
                                                                   v-model="query.name">
                                                            <label class="pl-1 py-0 my-0" for="name">Name</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="station" id="station"
                                                                   v-model="query.station">
                                                            <label class="pl-1 py-0 my-0" for="station">Station</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="address1" id="address_line1"
                                                                   v-model="query.address_line1">
                                                            <label class="pl-1 py-0 my-0"
                                                                   for="address_line1">Address</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="phone1" id="phone1"
                                                                   v-model="query.phone1">
                                                            <label class="pl-1 py-0 my-0" for="phone1">Phone</label>
                                                        </p>

                                                    </div>
                                                </div>
                                                <div class="dropdown-divider py-0 my-0"></div>
                                                <div class="col-12 pl-2 d-inline-flex">
                                                    <p class="pt-1">
                                                        <button type="button" id="asce" @click="sort('asc')"
                                                                class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                                            Asc
                                                        </button>
                                                    </p>
                                                    <p class="pt-1 pl-3">
                                                        <button type="button" id="desc" @click="sort('desc')"
                                                                class=" btn btn-sm btn-light-secondary font-small font-weight-normal stock-order">
                                                            Desc
                                                        </button>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Supplier Name</th>
                                    <th class="text-left">Station</th>
                                    <th class="text-left">Name</th>
                                    <th class="text-left">Address</th>
                                    <th class="text-left">phone</th>
                                    <th class="text-center">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="stat in stations.data">
                                    <td>{{stat.id}}</td>
                                    <td v-if="stat.supplier">{{stat.supplier.supplier_name}}</td>
                                    <td v-else></td>
                                    <td class="text-left">{{stat.station}}</td>
                                    <td class="text-left">{{stat.name}}</td>
                                    <td>
                                        {{(stat.address_line1 ? stat.address_line1:'') +
                                        (stat.address_line2 ? ", " +stat.address_line2:'')+
                                        (stat.address_line3 ? ", " +stat.address_line3:'')
                                        }}
                                    </td>
                                    <td class="text-left text-truncate">{{stat.phone1}}</td>
                                    <td class="text-center">
                                            <span class="d-inline-flex align-items-center">
                                                <inertia-link :href="route('stations.edit',stat.id)">
                                                    <span class="badge-circle badge-circle-light-secondary">
                                                        <i class="bx bx-edit font-medium-1 align-items-center text-center"></i>
                                                    </span>
                                            </inertia-link>
                                            <button v-on:click="confirmDelete(stat.id)">
                                                <span class="badge-circle badge-circle-light-secondary ">
                                                    <i class="bx bx-trash font-medium-1 text-center"></i>
                                                </span>
                                            </button></span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <ConfirmatiomModal v-if="sweetAlert" :sweetAlert="sweetAlert" @clicked="Clicked"
                               @deleteitem="deleteItem"></ConfirmatiomModal>
            <div class="col-12 ">
                <pagination :links="stations.links" class="float-right"></pagination>
            </div>

        </div>
    </admin-layout>
</template>
<script>

    import AdminLayout from "../../Layouts/AdminLayout";
    import Button from "../../Jetstream/Button";
    import Pagination from "../../admin/Pagination";
    import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";
    import DeletedModal from "../SweetAlert/DeletedModal";


    export default {

        name: "index",
        props: ["stations", "params"],
        components: {
            Button,
            AdminLayout,
            Pagination,
            ConfirmatiomModal,
        },
        data() {
            return {
                query: {
                    query: '',
                    id: false,
                    name: false,
                    address_line1: false,
                    station: false,
                    phone1: false,
                    direction: null
                },
                sweetAlert: false,
                itemId: '',
                confirmationDelete: false
            }
        },
        beforeMount() {
            document.title = process.env.MIX_APP_NAME + " - Stations";
        },
        mounted() {
            if (this.params) {
                Object.assign(this.query, this.params);
            }
        },
        methods: {
            Clicked() {
                this.sweetAlert = false
            },
            deleteItem() {
                this.sweetAlert = false
                this.$inertia.delete(`/stations/${this.itemId}`)
            },
            confirmDelete(id) {
                this.sweetAlert = true;
                this.itemId = id;
            },
            search() {

                this.loadData()
            },
            filter() {
                this.loadData();
            },
            sort(direction) {
                this.query.direction = direction;
                this.loadData();
            },
            loadData() {
                let query = {};
                for (let item in this.query) {
                    if (this.query[item]) {
                        Object.assign(query, {[item]: this.query[item]})
                    }
                }
                this.$inertia.visit(route('stations.index'), {
                    method: 'get',
                    data: {
                        ...query
                    }
                })
            },

            stopPropagation(e) {
                e.stopPropagation();
            },
            resetSort() {
                this.query.id = '';
                this.query.name = '';
                this.query.address_line1 = '';
                this.query.station = '';
                this.query.phone1 = '';
                this.query.direction = '';
                this.loadData();
            }
        },
    }
</script>

<style scoped>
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

    .custom-dropdown {
        margin-top: 0.5rem !important;
    }
</style>

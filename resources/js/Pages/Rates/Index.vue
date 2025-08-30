<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
                <inertia-link :href="route('rates.create')" class="btn btn-primary" data-repeater-create="">
                    Add Rate
                </inertia-link>
            </div>
        </div>
        <div class="row pb-3" id="table-hover-row">
            <div class="col-12">
                <div class="card-one py-0 my-0 bg-white">
                    <div class="card-content">
                        <div data-repeater-list="group-a">
                            <div>
                                <div class="top d-flex flex-wrap">
                                    <div class="action-filters flex-grow-1">
                                        <div id="DataTables_Table_0_filter" class="dataTables_filter">
                                            <div class="input-group form-group d-flex position-relative mt-1 px-2 pr-md-0">
                                                <input type="text" class="form-control border-light-gray btn-height"
                                                       placeholder="Search..."
                                                       aria-label="Search"
                                                       aria-describedby="basic-addon2"  v-model="query.query" @change="search">
                                                <div class="input-group-append">
                                                    <button class="input-group-text search-btn" @change="search">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                             class="feather feather-search feather-16 pb-0 mb-0 mt-0">
                                                            <circle cx="11" cy="11" r="8"></circle>
                                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                                        </svg>
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="actions action-btns d-flex align-items-center flex flex-wrap sort-dropdown">
                                        <div class="dropdown md:w-1/2 sm:w-1 pl-1 pr-2 w-100 sort-dropdown2">
                                            <button class="btn border dropdown-toggle w-100" type="button"
                                                    data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                Sort
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 aria-labelledby="" @click="stopPropagation">
                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Sort</h6>
                                                        <span class="primary pl-20 ml-2 pointer" @click="resetSort">Reset</span>
                                                    </div>
                                                    <div class="text-base pt-1">
                                                        <p class="tag">
                                                            <input type="checkbox" name="id" id="id"
                                                                   v-model="query.id">
                                                            <label class="pl-1 py-0 my-0" for="id">Id</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="rate" id="rate"
                                                                   v-model="query.rate">
                                                            <label
                                                                class="pl-1 py-0 my-0" for="rate">Rate</label>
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
                                    <th class="pl-2">Supplier</th>
                                    <th class="text-left">Country</th>
                                    <th class="text-center">Currency</th>
                                    <th class="text-right">Rate</th>
                                    <th class="text-right"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="rate in rates.data">
                                    <td class="pl-2 text-left">{{rate.supplier.supplier_name}}</td>
                                    <td class="text-left">{{rate.country_data.value}}</td>
                                    <td class="text-center">{{rate.currency}}
                                    </td>
                                    <td class="text-right">{{rate.rate}}</td>
                                    <td class="text-right">
                                        <span class="d-inline-flex align-items-center">

                                             <inertia-link :href="route('rateEdit',rate.id)">
                                                    <span class="badge-circle badge-circle-light-secondary">
                                                        <i class="bx bx-edit font-medium-1 align-items-center text-center"></i>
                                                    </span>
                                                </inertia-link>
<!--                                            <button v-on:click="confirmDelete(rate.id)" class="ml-1/6">-->
<!--                                                <span class="badge-circle badge-circle-light-secondary">-->
<!--                                                    <i class="bx bx-trash font-medium-1 text-center"></i>-->
<!--                                                </span>-->
<!--                                            </button>-->
                                        </span>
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
                <pagination :links="rates.links" class="float-right"></pagination>
            </div>
        </div>
    </admin-layout>
</template>

<script>

    import AdminLayout from "../../Layouts/AdminLayout";
    import Button from "../../Jetstream/Button"
    import Pagination from "../../admin/Pagination";
    import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";
    import DeletedModal from "../SweetAlert/DeletedModal";


    export default {

        name: "index",
        props: ['rates', 'params'],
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
                    rate: false,
                    direction: null
                },
                sweetAlert: false,
                itemId: '',
            }
        },
        beforeMount() {
            document.title = process.env.MIX_APP_NAME + " - Rates";
        },
        mounted() {
            if (this.params) {
                let params = Object.keys(this.params);
                for (let i of params) {
                    Object.assign(this.query, {[i]: this.params[i]});
                }
            }
        },
        methods: {
            resetQuery() {
                this.query = {}
                this.loadData()
            },
            Clicked() {
                this.sweetAlert = false
            },
            deleteItem() {
                this.sweetAlert = false
                this.$inertia.delete(`/rates/${this.itemId}`)
            },
            confirmDelete(id) {
                this.sweetAlert = true;
                this.itemId = id;
            },

            stopPropagation(e) {
                e.stopPropagation();
            },
            resetSort(e) {
                this.query.id = '';
                this.query.rate = '';
                this.query.direction = '';
                this.loadData();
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
                if (this.query.query) {
                    Object.assign(query, {'query': this.query.query})
                }

                if (this.query.id) {
                    Object.assign(query, {'id': this.query.id})
                }
                if (this.query.rate) {
                    Object.assign(query, {'rate': this.query.rate})
                }

                if (this.query.direction) {
                    Object.assign(query, {'direction': this.query.direction})
                }
                this.$inertia.visit(route('rates.index'), {
                    method: 'get',
                    data: {
                        ...query
                    }
                })
            },
        }
    }
</script>

<style scoped>

    .line-height {
        line-height: 1.7rem !important;
    }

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

    .custom-dropdown {
        margin-top: 0.5rem !important;
    }

    @media (max-width: 575.98px) {

        .sort-dropdown{
            width: 100% !important;
            padding-left: 0px !important;
            padding-right: 0px !important;
        }

        .sort-dropdown2{
            width: 100% !important;
            padding-left: 22px !important;
        }
    }
</style>

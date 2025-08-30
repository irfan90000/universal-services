<template>
    <admin-layout>
        <div class="col-12 px-0"></div>
        <div class="row pb-3" id="table-hover-row">
            <div class="col-12">
                <div class="card-one py-0 my-0 bg-white">
                    <div class="card-content">
                        <div data-repeater-list="group-a">
                            <div>
                                <div class="top d-flex flex-wrap py-1">
                                    <div class="action-filters flex-grow-1">
                                        <div id="DataTables_Table_0_filter" class="dataTables_filter"><label
                                            class="w-100 px-1"><input
                                            type="search" class="form-control"
                                            placeholder="Search..." aria-controls="DataTables_Table_0"
                                            v-model="query.query" @change="search"></label>
                                        </div>
                                    </div>
                                    <div class="actions action-btns d-flex align-items-center flex flex-wrap">
                                        <div class="dropdown invoice-filter-action md:w-1/2 sm:w-1 pr-1">
                                            <button class="btn border dropdown-toggle w-100" type="button"
                                                    id="invoice-filter-btn" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                Filter
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 @click="stopPropagation"
                                                 aria-labelledby="invoice-filter-btn">
                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Status</h6>
                                                        <span class="primary pl-20 ml-2"
                                                              @click="resetFilter">Reset</span>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input type="checkbox" name="enable" id="enable"
                                                                   v-model="query.enable">
                                                            <label class="pl-1 py-0 my-0" for="enable">Enable</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="disable" id="disable"
                                                                   v-model="query.disable">
                                                            <label
                                                                class="pl-1 py-0 my-0" for="disable">Disable</label>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider py-0 my-0"></div>
                                                <div class="col-12 pl-2">
                                                    <p class="pt-1">
                                                        <button type="button" id="asc" @click="filter"
                                                                class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                                            Filter
                                                        </button>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="dropdown invoice-options md:w-1/2 sm:w-1 pr-2">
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
                                                        <span class="primary pl-20 ml-2" @click="resetSort">Reset</span>
                                                    </div>
                                                    <div class="text-base pt-1">
                                                        <p class="tag">
                                                            <input type="checkbox" name="id" id="id"
                                                                   v-model="query.id">
                                                            <label class="pl-1 py-0 my-0" for="id">Id</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="value" id="value"
                                                                   v-model="query.value">
                                                            <label
                                                                class="pl-1 py-0 my-0" for="value">Value</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="order" id="order"
                                                                   v-model="query.order">
                                                            <label class="pl-1 py-0 my-0" for="order">Order</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="type" id="type"
                                                                   v-model="query.type">
                                                            <label class="pl-1 py-0 my-0" for="type">Type</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="slug" id="slug"
                                                                   v-model="query.slug">
                                                            <label class="pl-1 py-0 my-0" for="slug">Slug</label>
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
                                    <th class="text-left">Name</th>
                                    <th>Email</th>
                                    <th class="text-left pl-5">Phone</th>
                                    <th class="left">Address</th>
                                    <th class="text-center">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="beneficiary in beneficiaries">
                                    <td>{{beneficiary.id}}</td>
                                    <td class="text-left">{{((beneficiary.first_name ? beneficiary.first_name +' ':'')+
                                        (beneficiary.middle_name ? beneficiary.middle_name +' ':'')+
                                        (beneficiary.last_name ? beneficiary.last_name +' ':'')+
                                        (beneficiary.surname ? beneficiary.surname:''))
                                        }}
                                    </td>
                                    <td>{{beneficiary.email}}</td>
                                    <td class="text-left pl-5">{{beneficiary.phone}}</td>
                                    <td class="text-left ">{{((beneficiary.city ? beneficiary.city +', ':'')+
                                        (beneficiary.city ? beneficiary.state +', ':'')+
                                        (beneficiary.city ? beneficiary.country:'')
                                        )}}
                                    </td>
                                    <td class="text-center">
                                            <span class="d-inline-flex align-items-center">
                                                <inertia-link :href="route('settings.edit',1)">
                                                    <span class="badge-circle badge-circle-light-secondary ">
                                                        <i class="bx bx-edit font-medium-1 align-items-center text-center"></i>
                                                    </span>
                                                </inertia-link>
                                                <!--                                                <button v-on:click.once="destroy(lookup.id)" class="ml-1/6">-->
                                                <!--                                                    <span class="badge-circle badge-circle-light-secondary">-->
                                                <!--                                                        <i class="bx bx-trash font-medium-1 text-center"></i>-->
                                                <!--                                                    </span>-->
                                                <!--                                                </button>-->
                                            </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 ">
                <!--                <pagination :links="lookups.links" class="float-right"></pagination>-->
            </div>
        </div>
    </admin-layout>
</template>

<script>

    import AdminLayout from "../../Layouts/AdminLayout";
    import Button from "../../Jetstream/Button"
    import Pagination from "../../admin/Pagination";

    export default {
        name: "index",
        props: ['beneficiaries'],
        components: {
            Button,
            AdminLayout,
            Pagination
        },
        data() {
            return {
                query: {
                    checkedNames: [],
                    query: '',
                    id: false,
                    type: false,
                    enable: false,
                    disable: false,
                    value: false,
                    order: false,
                    slug: false,
                    direction: null
                },
            }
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
            stopPropagation(e) {
                e.stopPropagation();
            },
            resetSort(e) {
                this.query.id = '';
                this.query.type = '';
                this.query.slug = '';
                this.query.order = '';
                this.query.value = '';
            },
            resetFilter() {
                this.query.enable = '';
                this.query.disable = '';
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
                if (this.query.slug) {
                    Object.assign(query, {'slug': this.query.slug})
                }
                if (this.query.id) {
                    Object.assign(query, {'id': this.query.id})
                }
                if (this.query.type) {
                    Object.assign(query, {'type': this.query.type})
                }
                if (this.query.enable) {
                    Object.assign(query, {'enable': this.query.enable})
                }
                if (this.query.disable) {
                    Object.assign(query, {'disable': this.query.disable})
                }
                if (this.query.value) {
                    Object.assign(query, {'value': this.query.value})
                }
                if (this.query.order) {
                    Object.assign(query, {'order': this.query.order})
                }
                if (this.query.direction) {
                    Object.assign(query, {'direction': this.query.direction})
                }
                this.$inertia.visit(route('lookups.index'), {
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
    .card {
        border: 1px solid #d2d6dc;
        border-radius: 0px !important;
    }

    .card-one {
        border: 1px solid #d2d6dc;
        border-bottom: 0px;
    }

    /*.custom-dropdown {*/
    /*    margin-top: 0.5rem !important;*/
    /*}*/

    table thead th {
        vertical-align: bottom;
        border-bottom: 1px solid #d2d6dc;
    }

    .custom-dropdown {
        margin-top: 0.5rem !important;
    }
</style>

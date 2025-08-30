<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
                <inertia-link :href="route('suppliers.create')" class="btn btn-primary" data-repeater-create="">
                    Add Supplier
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
                                        <div id="DataTables_Table_0_filter" class="dataTables_filter">
                                            <div
                                                class="input-group form-group d-flex position-relative mt-1 px-2 pr-md-0">
                                                <input type="text" class="form-control border-light-gray btn-height"
                                                       placeholder="Search..."
                                                       aria-label="Search"
                                                       aria-describedby="basic-addon2" v-model="query.query"
                                                       @change="search">
                                                <div class="input-group-append">
                                                    <button class="input-group-text search-btn" @change="search">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                             stroke-width="2" stroke-linecap="round"
                                                             stroke-linejoin="round"
                                                             class="feather feather-search feather-16 pb-0 mb-0 mt-0">
                                                            <circle cx="11" cy="11" r="8"></circle>
                                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                                        </svg>
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--                                    <div class="actions action-btns d-flex align-items-center flex flex-wrap pr-1">-->
                                    <!--                                        <div class="input-group-append ">-->
                                    <!--                                            <button class="input-group-text search-btn" @change="search">-->
                                    <!--                                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"-->
                                    <!--                                                     viewBox="0 0 24 24" fill="none" stroke="currentColor"-->
                                    <!--                                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"-->
                                    <!--                                                     class="feather feather-search feather-16 pb-0 mb-0 mt-0">-->
                                    <!--                                                    <circle cx="11" cy="11" r="8"></circle>-->
                                    <!--                                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>-->
                                    <!--                                                </svg>-->
                                    <!--                                            </button>-->
                                    <!--                                        </div>-->
                                    <!--                                    </div>-->
                                    <div class="actions action-btns d-flex align-items-center sort-dropdown pl-1">
                                        <div class="dropdown w-100 pr-2 sort-dropdown2">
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
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input type="checkbox" name="supplier_name"
                                                                   id="supplier_name"
                                                                   v-model="query.supplier_name">
                                                            <label class="pl-1 py-0 my-0" for="supplier_name"
                                                            >Supplier name</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="address1" id="address1"
                                                                   v-model="query.address1">
                                                            <label class="pl-1 py-0 my-0" for="address1">Address</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="tel1" id="type"
                                                                   v-model="query.type">
                                                            <label class="pl-1 py-0 my-0" for="type">Type</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="tel1" id="tel1"
                                                                   v-model="query.tel1">
                                                            <label class="pl-1 py-0 my-0" for="tel1">Phone</label>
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
                                    <th class="pl-2">supplier name</th>
                                    <th class="text-left">Address</th>
                                    <th class="text-left">Type</th>
                                    <th class="text-center">Phone</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-right"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="supplier in suppliers.data">
                                    <td class="pl-2">{{ supplier.supplier_name }}</td>
                                    <td class="text-left">
                                        {{
                                            (supplier.address1 ? supplier.address1 && !supplier.address2 ?
                                                supplier.address1 + ", " : supplier.address1 + " " : '') +
                                            (supplier.address2 ?
                                                supplier.address2 + ", " : '') +
                                            (supplier.town ? (supplier.county || supplier.postcode) ? supplier.town + ", " :
                                                supplier.town : '') +
                                            (supplier.county ? supplier.postcode ? supplier.county + ", " :
                                                supplier.county : '') +
                                            (supplier.postcode ?
                                                supplier.postcode : '')
                                        }}
                                    </td>
                                    <td>{{ supplier.type ? supplier.type : '' }}</td>
                                    <td class="text-center text-truncate">{{ supplier.tel1 }}</td>
                                    <td class="text-center">
                                        <span v-if="supplier.active == 1" class="badge badge-light-success badge-pill">Active</span>
                                        <span v-else class="badge badge-light-danger badge-pill">Inactive</span>
                                    </td>
                                    <td class="text-right">
                                        <span class="d-inline-flex align-items-center">
                                            <inertia-link :href="route('suppliers.show',supplier.id)">
                                                <span class="badge-circle badge-circle-light-secondary">
                                                    <i class="bx bxs-show font-medium-1 align-items-center text-center"></i>
                                                </span>
                                        </inertia-link>
                                        <button v-on:click="confirmDelete(supplier.id)">
                                            <span class="badge-circle badge-circle-light-secondary ml-1/6">
                                                <i class="bx bx-trash font-medium-1 text-center"></i>
                                            </span>
                                        </button>
                                        </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <PasswordConfirmationModal v-if="passwordConfirmation" :password-confirmation="passwordConfirmation"
                                       @clicked="Clicked"
                                       @deleteitem="deleteItem"></PasswordConfirmationModal>
            <DeletedModal v-if="deleteConfirmation" :delete-confirmation="deleteConfirmation"
                          @clicked="Clicked"></DeletedModal>
            <div class="col-12 ">
                <pagination :links="suppliers.links" class="float-right"></pagination>
            </div>
        </div>
    </admin-layout>
</template>

<script>

import AdminLayout from "../../Layouts/AdminLayout";
import Button from "../../Jetstream/Button";
import Pagination from "../../admin/Pagination";
import Label from "../../Jetstream/Label";
import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";
import PasswordConfirmationModal from "../SweetAlert/PasswordConfirmationModal";
import DeletedModal from "../SweetAlert/DeletedModal";


export default {
    props: ["suppliers", "params"],
    name: "index",
    components: {
        Label,
        Button,
        AdminLayout,
        Pagination,
        ConfirmatiomModal,
        PasswordConfirmationModal,
        DeletedModal
    },
    data() {
        return {
            query: {
                query: '',
                id: false,
                supplier_name: false,
                address1: false,
                tel1: false,
                direction: null,
                type: false
            },
            sweetAlert: false,
            itemId: '',
            confirmationDelete: false,
            passwordConfirmation: false,
            deleteConfirmation: false
        }
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Suppliers";
    },
    mounted() {
        if (this.$page.is_delete == 0) {
            this.deleteConfirmation = true
            this.$page.is_delete = ''
        }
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
            this.passwordConfirmation = false;
            this.deleteConfirmation = false;
        },
        deleteItem(pass) {
            this.sweetAlert = false;
            this.$inertia.visit(`/suppliers/${this.itemId}`, {
                method: 'delete', data: {
                    'pass': pass
                }
            })
        },
        confirmDelete(id) {
            this.passwordConfirmation = true,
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

            if (this.query.query) {
                Object.assign(query, {'query': this.query.query})
            }
            if (this.query.id) {
                Object.assign(query, {'id': this.query.id})
            }
            if (this.query.supplier_name) {
                Object.assign(query, {'supplier_name': this.query.supplier_name})
            }
            if (this.query.type) {
                Object.assign(query, {'type': this.query.type})
            }
            if (this.query.tel1) {
                Object.assign(query, {'tel1': this.query.tel1})
            }
            if (this.query.address1) {
                Object.assign(query, {'address1': this.query.address1})
            }

            if (this.query.direction) {
                Object.assign(query, {'direction': this.query.direction})
            }
            this.$inertia.visit(route('suppliers.index'), {
                method: 'get',
                data: {
                    ...query
                }
            })
        },
        destroy(id) {
            this.$inertia.delete(`/suppliers/${id}`)
        },
        stopPropagation(e) {
            e.stopPropagation();
        },
        resetSort(e) {
            this.query.id = '';
            this.query.supplier_name = '';
            this.query.tel1 = '';
            this.query.address1 = '';
            this.query.direction = '';
            this.loadData();
        },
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

@media (max-width: 575.98px) {
    .sort-dropdown {
        width: 100% !important;
        padding-left: 0px !important;
        padding-right: 0px !important;
    }

    .sort-dropdown2 {
        padding-left: 22px !important;
    }
}
</style>

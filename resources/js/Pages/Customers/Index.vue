<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
                <inertia-link :href="route('customers.create')" class="btn btn-primary" data-repeater-create="">
                    Add Customer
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

                                    <div
                                        class="actions action-btns d-flex align-items-center flex flex-wrap pl-md-1 sm:pl-2 filter-dropdown">
                                        <div class="dropdown md:w-1/2 sm:w-1 xs:w-1 pr-1 filter-dropdown2">
                                            <button class="btn border dropdown-toggle w-100" type="button"
                                                    data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                Filter
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 @click="stopPropagation"
                                                 aria-labelledby="">
                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Status</h6>
                                                        <span class="primary pl-20 ml-2 pointer"
                                                              @click="resetFilter">Reset</span>
                                                    </div>
                                                    <div class="align-items-center text-base py-1">
                                                        <p class="tag">
                                                            <input type="checkbox" name="excellent"
                                                                   v-model="query.excellent" id="excellent"><label
                                                            class="pl-1 py-0 my-0" for="excellent">Excellent</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="good"
                                                                   v-model="query.good" id=good><label
                                                            class="pl-1 py-0 my-0" for="good">Good</label>
                                                        </p>
                                                        <p class="tag py-0 my-0">
                                                            <input type="checkbox" name="bad"
                                                                   v-model="query.bad" id="bad"><label
                                                            class="pl-1 py-0 my-0" for="bad">Bad</label>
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
                                        <div class="dropdown  md:w-1/2 sm:w-1 pr-2 export-btn sort-dropdown">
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
                                                            <input type="checkbox" name="id"
                                                                   v-model="query.id" id="id"><label
                                                            class="pl-1 py-0 my-0" for="id">Id</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="name"
                                                                   v-model="query.name" id="name"><label
                                                            class="pl-1 py-0 my-0" for="name">Name</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="address"
                                                                   v-model="query.address" id="address"><label
                                                            class="pl-1 py-0 my-0" for="address">Address</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="mobile"
                                                                   v-model="query.mobile" id="mobile"><label
                                                            class="pl-1 py-0 my-0" for="mobile">Mobile</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="date_of_birth"
                                                                   v-model="query.date_of_birth" id="dob"><label
                                                            class="pl-1 py-0 my-0" for="dob">Date of birth</label>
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
                                    <th class="px-2">Name</th>
                                    <th>Address</th>
                                    <th>Mobile</th>
                                    <th class="text-center">DOB</th>
                                    <th class="text-right pr-1"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="customer in customers.data" class="py-0 my-0">

                                    <td @mouseout="hideTooltip(customer.id)" class="px-2">
                                        {{
                                            (customer.title ? customer.title : '') +
                                            (customer.first_name ? " " + customer.first_name : '') +
                                            (customer.middle_name ? " " + customer.middle_name : '') +
                                            (customer.surname ? " " + customer.surname : '')
                                        }}
                                    </td>
                                    <td v-if="customer.previous_customer.length > 0">
                                         <span data-placement="bottom" :data-toggle="customer.id"
                                               @click="showTooltip(customer.id)" data-container="body"
                                               type="button" data-html="true" href="#" id="login">
                                        <span class="underline-dotted border-gray">
                                        {{
                                                (customer.house_no ?
                                                    customer.house_no : '') + " " +
                                                (customer.address1 ?
                                                    customer.address1 && !customer.address2 ? customer.address1 + ", " :
                                                        customer.address1 + " " : '') +
                                                (customer.address2 ?
                                                    customer.address2 + ", " : '') +
                                                (customer.town ?
                                                    customer.town && (customer.county || customer.post_code) ? customer.town + ", "
                                                        : customer.town : '') +
                                                (customer.county ?
                                                    customer.county && customer.post_code ? customer.county + ", " : customer.county
                                                    : '')
                                                + (customer.post_code ?
                                                    customer.post_code : '')
                                            }}
                                        </span>
                                        </span>
                                        <div class="container">
                                            <div :id="'popover-content-'+customer.id" class="d-none">
                                                <div class="row custom-popover popover-max">
                                                    <div class="col-12 px-2">
                                                        <span class="font-weight-bold h5 mb-1 small">
                                                            Previous Addresses
                                                        </span>
                                                        <p v-for="customer_date in customer.previous_customer"
                                                           class="py-0 mb-0 small">
                                                            {{
                                                                (customer_date.house_no ?
                                                                    customer_date.house_no : '') + " " +
                                                                (customer_date.address1 ?
                                                                    customer_date.address1 &&
                                                                    !customer_date.address2 ?
                                                                        customer_date.address1 + ", " :
                                                                        customer_date.address1 : '') +
                                                                (customer_date.address2 ?
                                                                    customer_date.address2 + ", " : '') +
                                                                (customer_date.town ?
                                                                    (customer_date.county ||
                                                                        customer_date.post_code) ?
                                                                        customer_date.town + ", "
                                                                        : customer_date.county : '')
                                                                + (customer_date.county ?
                                                                    customer_date.post_code ?
                                                                        customer_date.county + ", " :
                                                                        customer_date.county : '')
                                                                + (customer_date.post_code ?
                                                                    customer_date.post_code : '')
                                                            }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td @mouseout="hideTooltip(customer.id)" v-else>
                                        {{
                                            (customer.house_no ?
                                                customer.house_no : '') + " " +
                                            (customer.address1 ?
                                                customer.address1 && !customer.address2 ? customer.address1 + ", " :
                                                    customer.address1 : '') +
                                            (customer.address2 ?
                                                customer.address2 + ", " : '') +
                                            (customer.town ?
                                                customer.town && (customer.county || customer.post_code) ? customer.town + ", "
                                                    : customer.town : '') +
                                            (customer.county ?
                                                customer.county && customer.post_code ? customer.county + ", " : customer.county
                                                : '')
                                            + (customer.post_code ?
                                                customer.post_code : '')
                                        }}
                                    </td>
                                    <td @mouseout="hideTooltip(customer.id)">{{ customer.mobile_no }}</td>
                                    <td class="text-center" @mouseout="hideTooltip(customer.id)">{{
                                            customer.dob |
                                                formatDate('dd/mm/yy')
                                        }}
                                    </td>
                                    <td class="pr-2 text-right">
                                     <span class="d-inline-flex align-items-center">
                                         <inertia-link :href="route('customers.show',customer.id)">
                                             <span class="badge-circle badge-circle-light-secondary edit">
                                                 <i class="bx bxs-show font-medium-1 text-center"></i>
                                             </span>
                                         </inertia-link>
                                         <button v-on:click="confirmDelete(customer.id)" class="px-0">
                                             <span class="badge-circle badge-circle-light-secondary">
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
                <pagination :links="customers.links" class="float-right"></pagination>
            </div>

        </div>
    </admin-layout>
</template>
<script>
import AdminLayout from "../../Layouts/AdminLayout";
import Pagination from "../../admin/Pagination";
import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";
import PasswordConfirmationModal from "../SweetAlert/PasswordConfirmationModal";
import DeletedModal from "../SweetAlert/DeletedModal";


export default {
    props: ["customers", "params"],
    name: "Index",
    components: {
        AdminLayout,
        Pagination,
        ConfirmatiomModal,
        PasswordConfirmationModal,
        DeletedModal
    },
    data() {
        return {
            sortDropdown: false,
            query: {
                query: '',
                id: false,
                excellent: false,
                good: false,
                bad: false,
                name: false,
                address: false,
                mobile: false,
                date_of_birth: false,
                direction: null
            },
            id: null,
            sweetAlert: false,
            itemId: '',
            passwordConfirmation: false,
            deleteConfirmation: false
        }
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Customer";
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
            this.$inertia.visit(`/customers/${this.itemId}`, {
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
            if (this.query.excellent) {
                Object.assign(query, {'excellent': this.query.excellent})
            }
            if (this.query.good) {
                Object.assign(query, {'good': this.query.good})
            }
            if (this.query.bad) {
                Object.assign(query, {'bad': this.query.bad})
            }
            if (this.query.name) {
                Object.assign(query, {'name': this.query.name})
            }
            if (this.query.address) {
                Object.assign(query, {'address': this.query.address})
            }
            if (this.query.mobile) {
                Object.assign(query, {'mobile': this.query.mobile})
            }
            if (this.query.date_of_birth) {
                Object.assign(query, {'date_of_birth': this.query.date_of_birth})
            }
            if (this.query.direction) {
                Object.assign(query, {'direction': this.query.direction})
            }
            this.$inertia.visit(route('customers.index'), {
                method: 'get',
                data: {
                    ...query
                }
            })
        },

        resetSort(e) {
            this.query.id = '';
            this.query.name = '';
            this.query.address = '';
            this.query.mobile = '';
            this.query.value = '';
            this.query.date_of_birth = '';
            this.query.direction = '';
            this.loadData();
        },
        resetFilter(e) {
            this.query.excellent = '';
            this.query.good = '';
            this.query.bad = '';
            this.query.direction = '';
            this.loadData();
        },
        destroy(id) {
            this.$inertia.delete(`/customers/${id}`)
        },
        showTooltip(id) {
            if (this.id == null) {
                this.id = id;
                $("[data-toggle=" + id + "]").popover({
                    html: true,
                    content: function () {
                        return $('#popover-content-' + id).html();
                    }
                });
                $("[data-toggle=" + id + "]").popover('show')
            } else if (this.id == id) {
                $("[data-toggle=" + this.id + "]").popover('dispose');
                this.id = null;
            } else {
                $("[data-toggle=" + this.id + "]").popover('dispose');
                this.id = id;
                $("[data-toggle=" + id + "]").popover({
                    html: true,
                    content: function () {
                        return $('#popover-content-' + id).html();
                    }
                });
                $("[data-toggle=" + id + "]").popover('show')
            }
        },
        hideTooltip(id) {
            $("[data-toggle=" + this.id + "]").popover('dispose');
            this.id = null;
        },
        stopPropagation(e) {
            e.stopPropagation();
        },
    },
    mounted() {
        if (this.$page.is_delete == 0) {
            this.deleteConfirmation = true
            this.$page.is_delete = ''
        }
        if (this.params) {
            Object.assign(this.query, this.params);
        }
    }
}
</script>

<style scoped>

.card {
    border: 1px solid #d2d6dc;
    border-radius: 0px !important;
    height: auto !important;
}

.card-one {
    border: 1px solid #d2d6dc;
    border-bottom: 0px;
}

table thead th {
    vertical-align: bottom;
    border-bottom: 1px solid #d2d6dc;
}

.dropdown-menu-right {
    width: max-content;
}

.popover-content h4 {
    color: #00A1FF;
}

.popover-content h4 small {
    color: black;
}

.popover-content button.btn-primary {
    color: #00A1FF;
    border-color: #00A1FF;
    background: white;
}

.popover-content button.btn-default {
    color: gray;
    border-color: gray;
}

.edit {
    margin-left: 6px !important;
    margin-right: 6px !important;
}

.custom-dropdown {
    margin-top: 0.5rem !important;
}

.row.custom-popover {
    width: 300px !important;
}

@media (max-width: 575.98px) {

    .filter-dropdown {
        width: 100% !important;
        padding-right: 22px !important;
    }

    .filter-dropdown2 {
        width: 100% !important;
        padding-right: 0px !important;
    }

    .sort-dropdown {
        width: 100% !important;
        padding-right: 0px !important;
        padding-top: 15px !important;
    }
}

</style>




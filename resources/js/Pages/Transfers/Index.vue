<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
                <inertia-link :href="route('transfers.create')" class="btn btn-primary" data-repeater-create="">
                    Add Transfer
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
                                            <div class="input-group form-group d-flex position-relative mt-1 px-2 pr-md-0">
                                                <input type="text" class="form-control border-light-gray btn-height"
                                                       placeholder="Search..."
                                                       aria-label="Search"
                                                       aria-describedby="basic-addon2"  v-model="query.query" @change="search">
                                                <div class="input-group-append md:pr-4">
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

                                    <div class="actions action-btns d-flex align-items-center flex flex-wrap filter-dropdown">
                                        <div class="dropdown  md:w-1/2 sm:w-1 pr-1 filter-dropdown2">
                                            <button class="btn border dropdown-toggle w-100" type="button"
                                                    data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                Filter
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 aria-labelledby="" @click="stopPropagation">
                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Filter</h6>
                                                        <span class="primary pl-20 ml-2 pointer"
                                                              @click="resetFilter">Reset</span>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input type="checkbox" name="id" id="paid"
                                                                   v-model="query.paid"><label
                                                            class="pl-1" for="paid">Paid</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="name"
                                                                   v-model="query.un_paid" id="un_paid"><label
                                                            class="pl-1" for="un_paid">Un Paid</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="address"
                                                                   v-model="query.partially_paid"
                                                                   id="partially_paid"><label
                                                            class="pl-1" for="partially_paid">Partially Paid</label>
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
                                        <div class="dropdown  md:w-1/2 sm:w-1 pr-2 sort-dropdown">
                                            <button class="btn border dropdown-toggle w-100" type="button"
                                                    data-toggle="dropdown"
                                                    aria-haspopup="true"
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
                                                            <input type="checkbox" name="date"
                                                                   v-model="query.date" id="date"><label
                                                            class="pl-1" for="date">date</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="id"
                                                                   v-model="query.id" id="id"><label
                                                            class="pl-1" for="id">Tran Id</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="rel_first_name"
                                                                   v-model="query.rel_first_name"
                                                                   id="rel_first_name"><label
                                                            class="pl-1" for="rel_first_name">Receiver Name</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="Amount"
                                                                   v-model="query.amount_sent" id="amount_sent"><label
                                                            class="pl-1" for="amount_sent">Amount</label>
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
                <div class="card ">
                    <div class="card-content">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                <tr>
                                    <th class="pl-2">Date</th>
                                    <th class="text-trancate">Tran Id</th>
                                    <th>Customer</th>
                                    <th>Receiver</th>
                                    <th>Amount</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-right"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(transfer, index) in transfers.data" class="py-0 my-0">
                                    <td @mouseout="hideTooltip(transfer.id)" class="pl-2">
                                        {{transfer.date ? formatDate(transfer.date) : ''}}

                                    </td>
                                    <td class="text cursor-pointer" data-toggle="modal"
                                        :data-target="'#tran-'+transfer.id" v-on:click="tran_id = transfer.id"
                                        @click="transferData" @mouseout="hideTooltip(transfer.id)">
                                        <div class="modal fade text-left w-100" :id="'tran-'+transfer.id" tabindex="-1"
                                             role="dialog" aria-labelledby="myModalLabel16" aria-hidden="true">
                                            <div
                                                class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                role="document" @click="stopPropagation">
                                                <div class="modal-content">
                                                    <div class="modal-header justify-content-center border-0 pb-0">
                                                        <h4 class="modal-title" id="myModalLabel16">Link Customer</h4>
                                                    </div>
                                                    <div class="modal-body px-2 h-100 overflow-hidden">
                                                        <div class="col-12 px-0 h-100">
                                                            <div class="input-group md-form form-sm form-2 pl-0">
                                                                <input class="form-control my-0 py-1 lime-border"
                                                                       ref="searchCustomer"
                                                                       name="customerQuery" v-model="cus_query"
                                                                       @change="customerSearch"
                                                                       type="text" placeholder="Search"
                                                                       aria-label="Search">
                                                                <div class="input-group-append">
                                                                        <span
                                                                            class="input-group-text lime lighten-2 search-btn"
                                                                            @click="customerSearch"
                                                                            id="basic-text1"><svg
                                                                            xmlns="http://www.w3.org/2000/svg"
                                                                            width="24"
                                                                            height="24"
                                                                            viewBox="0 0 24 24"
                                                                            fill="none"
                                                                            stroke="currentColor"
                                                                            stroke-width="2"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            class="feather feather-search feather-16 pb-0 mb-0 mt-0 customerSearch"><circle
                                                                            cx="11"
                                                                            cy="11"
                                                                            r="8"></circle><line
                                                                            x1="21"
                                                                            y1="21"
                                                                            x2="16.65"
                                                                            y2="16.65"></line></svg>
                                                                        </span>
                                                                </div>
                                                            </div>
                                                            <div v-if="error"
                                                                 class="alert bg-rgba-danger alert-dismissible text-center my-1"
                                                                 role="alert">
                                                                <button type="button" class="close"
                                                                        data-dismiss="alert" aria-label="Close">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="bx bx-error"></i>
                                                                    <span>Please select at least one customer</span>
                                                                </div>
                                                            </div>
                                                            <section id="table-chechbox" v-if="customers.length"
                                                                     class="h-100 overflow-hidden">
                                                                <div class="card mt-1 h-100 overflow-hidden">
                                                                    <div class="table-responsive">
                                                                        <div id="table-extended-chechbox_wrapper"
                                                                             class="dataTables_wrapper no-footer overflow-y-scroll h-100">
                                                                            <table id="table-extended-chechbox"
                                                                                   class="table table-transparent dataTable no-footer"
                                                                                   role="grid">
                                                                                <thead>
                                                                                <tr>
                                                                                    <th>name</th>
                                                                                    <th>Mobile</th>
                                                                                    <th>Date of Birth</th>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                <tr v-for="customer in customers"
                                                                                    role="row">
                                                                                    <td class="">
                                                                                        <input type="checkbox"
                                                                                               id="checkinput"
                                                                                               class="dt-checkboxes mr-1"
                                                                                               v-on:change="checkBox(customer.id)"
                                                                                               :checked="customer_id == customer.id">
                                                                                        {{(customer.first_name ? " "+
                                                                                        customer.first_name:'') +
                                                                                        (customer.middle_name ? " "+
                                                                                        customer.middle_name:'') +
                                                                                        (customer.surname ? " "+
                                                                                        customer.surname:'')
                                                                                        }}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{customer.mobile_no}}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{customer.dob |
                                                                                        formatDate('dd/mm/yy')}}
                                                                                    </td>
                                                                                </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </section>
                                                            <section v-else>
                                                                <div class="customer-flag d-block pb-1">
                                                                    <div
                                                                        class="row font-weight-bolder h4 text-dark d-flex justify-content-center">
                                                                        <img src="/img/search.png" alt="">
                                                                    </div>
                                                                    <div
                                                                        class="row font-weight-bolder h4 d-flex justify-content-center text-dark">
                                                                        Search customer to link this transaction
                                                                    </div>
                                                                    <div class="row text-dark text-lightslategray ">
                                                                        <div class="col-md-3"></div>
                                                                        <div class="col-md-6 text-center">
                                                                            Customer links allow you to manually update
                                                                            a
                                                                            customer for transaction.
                                                                            you can search customer by
                                                                            ID, name, address and phone number.
                                                                        </div>
                                                                        <div class="col-md-3"></div>
                                                                    </div>
                                                                </div>
                                                            </section>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 " v-if="customers.length">
                                                        <button type="button"
                                                                class="btn btn-light-secondary close-modal"
                                                                data-dismiss="modal" ref="closeModal">
                                                            <i class="bx bx-x d-block d-sm-none close-modal"></i>
                                                            <span class="d-none d-sm-block close-modal">Close</span>
                                                        </button>
                                                        <button type="button" class="btn btn-primary ml-1"
                                                                @click="customerUpdate(index)"
                                                                data-dismiss="modal">
                                                            <i class="bx bx-check d-block d-sm-none"></i>
                                                            <span class="d-none d-sm-block">Link</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="underline-dotted border-gray">
                                        {{transfer.id}}
                                        </span>
                                    </td>
                                    <td v-if="transfer.previous_customer_detail.length > 0 && transfer.customer">
                                    <span data-placement="bottom" :data-toggle="transfer.id"
                                          @click="showTooltip(transfer.id)" data-container="body"
                                          type="button" data-html="true" href="#" id="login">
                                        <span class="underline-dotted border-gray">
                                 {{(transfer.customer.first_name ? " "+ transfer.customer.first_name: '') +
                                             (transfer.customer.middle_name ? " "+ transfer.customer.middle_name: '') +
                                         (transfer.customer.surname ? " "+ transfer.customer.surname:'')}}
                                        </span>
                                    </span>
                                        <div class="container">
                                            <div :id="'popover-content-'+transfer.id" class="d-none">
                                                <div class="row">
                                                    <div class="col-12 px-2">
                                                        <h5 class="font-weight-bold py-0 my-0 small">
                                                            Current Address
                                                        </h5>
                                                        <p class="mb-1 small">
                                                            {{(transfer.customer.house_no ?
                                                            transfer.customer.house_no:'') +" "+
                                                            (transfer.customer.address1 ?
                                                            transfer.customer.address1 &&
                                                            !transfer.customer.address2 ?
                                                            transfer.customer.address1+",":transfer.customer.address1:'')
                                                            +
                                                            (transfer.customer.address2 ?
                                                            transfer.customer.address2 +", ":'')
                                                            +
                                                            (transfer.customer.town ?
                                                            (transfer.customer.county ||
                                                            transfer.customer.post_code) ?
                                                            transfer.customer.town+", " :
                                                            transfer.customer.town:'')
                                                            + (transfer.customer.county ?
                                                            transfer.customer.post_code ?
                                                            transfer.customer.county +", ":
                                                            transfer.customer.county:'')
                                                            +
                                                            (transfer.customer.post_code ?
                                                            transfer.customer.post_code:'')
                                                            }}
                                                        </p>
                                                        <h5 class="font-weight-bold py-0 my-0 small">
                                                            Previous Addresses
                                                        </h5>
                                                        <p v-for="previousAddress in transfer.previous_customer_detail"
                                                           class="py-0 mb-0 small">
                                                            {{(previousAddress.house_no ?
                                                            previousAddress.house_no:'') +" "+
                                                            (previousAddress.address1 ?
                                                            previousAddress.address1 &&
                                                            !previousAddress.address2 ?
                                                            previousAddress.address1+", ":previousAddress.address1:'')
                                                            +
                                                            (previousAddress.address2 ?
                                                            previousAddress.address2 +", ":'')
                                                            +
                                                            (previousAddress.town ?
                                                            (previousAddress.county ||
                                                            previousAddress.post_code) ?
                                                            previousAddress.town+", " :
                                                            previousAddress.town:'')
                                                            + (previousAddress.county ?
                                                            previousAddress.post_code ?
                                                            previousAddress.county +", ":
                                                            previousAddress.county:'')
                                                            +
                                                            (previousAddress.post_code ?
                                                            previousAddress.post_code:'')
                                                            }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td @mouseout="hideTooltip(transfer.id)" v-else><span class="tooltip-light"
                                                                                          data-toggle="tooltip"
                                                                                          data-placement="bottom">
                                        {{(transfer.customer ?
                                         (transfer.customer.first_name ? transfer.customer.first_name +' ': '') +
                                         (transfer.customer.surname ? transfer.customer.surname :''):'')}}
                                    </span>
                                    </td>
                                    <td @mouseout="hideTooltip(transfer.id)" v-if="transfer.beneficiary">
                                        {{
                                            (transfer.beneficiary ? transfer.beneficiary.first_name +' ':'') +
                                            (transfer.beneficiary ? transfer.beneficiary.surname+ ' ':'')+
                                            (transfer.beneficiary ? (transfer.beneficiary.relation && transfer.beneficiary.rel_first_name) || (
                                                transfer.beneficiary && transfer.beneficiary.rel_surname) ? transfer.beneficiary.relation +' ':'':'')+
                                            (((transfer.beneficiary && transfer.beneficiary.relation) && (transfer.beneficiary && transfer.beneficiary.rel_first_name)) ? transfer.beneficiary.rel_first_name +' ':'')+
                                            (((transfer.beneficiary && transfer.beneficiary.relation) && (transfer.beneficiary && transfer.beneficiary.rel_surname)) ? transfer.beneficiary.rel_surname:'')
                                        }}
                                    </td>
                                    <td @mouseout="hideTooltip(transfer.id)" v-else>
                                        {{
                                            (transfer.first_name ? transfer.first_name +' ':'') +
                                            (transfer.surname ? transfer.surname+ ' ':'')+
                                            (transfer.relation ? (transfer.relation && transfer.rel_first_name) || (
                                                transfer.relation && transfer.rel_surname) ? transfer.relation +' ':'':'')+
                                            (transfer.rel_first_name ? transfer.rel_first_name +' ':'')+
                                            (transfer.rel_surname ? transfer.rel_surname:'')
                                        }}
                                    </td>
                                    <td class="small text-right py-0 my-0 text-truncate text-right">
                                        <span data-placement="bottom" @click="showReceiverTooltip(transfer.id)"
                                              :data-toggle="'receiver'+transfer.id"
                                              data-container="body"
                                              type="button" data-html="true">
                                            <span class="underline-dotted border-gray">
                                                {{(transfer.amount_sent ? "£"+sumAmountSent(transfer):'')}}
                                            </span>
                                        </span>
                                        <div class="container">
                                            <div :id="'popover-receiver-content-'+transfer.id"
                                                 class="d-none">
                                                <div class="row">
                                                    <div class="col-12 px-2">
                                                        <div class="py-0 my-0 small">
                                                            {{"£"+transfer.amount_sent}}
                                                            {{(transfer.inc_charge ? "+ £" + transfer.inc_charge +" charge" :'')}}
                                                            {{(transfer.nxt_day_charge ? "+ £" +transfer.nxt_day_charge + " same day":'')}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center" @mouseout="hideTooltip(transfer.id)"><span
                                        v-if="transfer.status == 'un_paid'"
                                        class="badge badge-light-danger badge-pill">UNPAID</span>
                                        <span
                                            v-else-if="transfer.status == 'partially_paid'"
                                            class="badge badge-light-warning badge-pill">PARTIALY PAID</span>
                                        <span v-else class="badge badge-light-success badge-pill">PAID</span>
                                    </td>
                                    <td class="text-right pr-2">
                                        <span class="d-inline-flex align-items-center">
                                            <inertia-link :href="route('transfers.edit', { id: transfer.id })">
                                            <span class="badge-circle badge-circle-light-secondary edit"> <i
                                                class=" bx bx-edit font-medium-1  text-center"></i></span>
                                            </inertia-link>
                                            <button v-on:click="confirmDelete(transfer.id)">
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
            <div class="col-12 ">
                <pagination :links="transfers.links" class="float-right"></pagination>
            </div>
            <PasswordConfirmationModal v-if="passwordConfirmation" :password-confirmation="passwordConfirmation"
                                       @clicked="Clicked"
                                       @deleteitem="deleteItem"></PasswordConfirmationModal>
            <DeletedModal v-if="deleteConfirmation" :delete-confirmation="deleteConfirmation"
                          @clicked="Clicked"></DeletedModal>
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
        props: ["transfers", "params"],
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
                form: this.$inertia.form({
                    search: ''
                }),
                query: {
                    query: '',
                    id: false,
                    rel_first_name: false,
                    date: false,
                    amount_sent: false,
                    direction: null,
                    paid: false,
                    un_paid: false,
                    partially_paid: false,
                    page: 1
                },
                id: null,
                show: null,
                cus_query: '',
                customers: [],
                tran_id: null,
                customer_id: null,
                error: false,
                receiver_id: false,
                sweetAlert: false,
                passwordConfirmation: false,
                deleteConfirmation: false
            }
        },
        beforeMount() {
            document.title = process.env.MIX_APP_NAME + " - Transfers";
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
            Clicked() {
                this.passwordConfirmation = false;
                this.deleteConfirmation = false;
            },
            confirmDelete(id) {
                this.passwordConfirmation = true,
                this.itemId = id;
            },
            deleteItem(pass) {
                this.sweetAlert = false;
                this.$inertia.visit(`/transfers/${this.itemId}`, {
                    method: 'delete', data: {
                        'pass': pass
                    }
                })
            },
            sumAmountSent(transfer) {
                return (parseFloat(transfer.amount_sent) + parseFloat(transfer.inc_charge ? transfer.inc_charge : 0) + (transfer.nxt_day_charge == null ? 0 : parseFloat(transfer.nxt_day_charge))).toFixed(2);
            },
            destroy(id) {
                this.$inertia.delete(`/transfers/${id}`)
            },
            resetQuery() {
                this.query = {}
                this.loadData()
            },
            checkBox(id) {
                this.customer_id = id;
            },
            customerSearch() {
                axios.get('/search', {
                    params: {
                        cus_query: this.cus_query,
                    }
                }).then(response => {
                    this.customers = response.data
                })
            },
            customerUpdate(index) {
                this.error = false;
                this.$page.flash = '';
                if (!this.customer_id) {
                    this.error = true
                    setTimeout(() => this.error = false, 3000)
                } else {
                    axios.patch('/update/customer/' + this.tran_id, {
                        customer_id: this.customer_id
                    }).then(response => {
                        this.customers = response;
                        this.$refs.closeModal[index].click();
                        this.$page.flash = 'Transfer updated successfully'
                        var obj = this;
                        setTimeout(function () {
                            obj.loadData();
                        }, 5000)
                    })
                }
            },
            transferData() {
                var obj = this;
                setTimeout(function () {
                    obj.customers = []
                }, 200)
                this.customer_id = ''
                this.cus_query = ''
            },
            resetSort(e) {
                this.query.id = '';
                this.query.rel_first_name = '';
                this.query.date = '';
                this.query.amount_sent = '';
                this.query.direction = '';
                this.query.page = '';
                this.loadData();
            },
            resetFilter(e) {
                this.query.paid = '';
                this.query.un_paid = '';
                this.query.partially_paid = '';
                this.query.direction = '';
                this.query.page = '';
                this.loadData();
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
            showReceiverTooltip(id) {
                if (this.receiver_id == null) {
                    this.receiver_id = id;
                    $("[data-toggle=receiver" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-receiver-content-' + id).html();
                        }
                    });
                    $("[data-toggle=receiver" + id + "]").popover('show')
                } else if (this.receiver_id == id) {
                    $("[data-toggle=receiver" + this.receiver_id + "]").popover('dispose');
                    this.receiver_id = null;
                } else {
                    $("[data-toggle=receiver" + this.receiver_id + "]").popover('dispose');
                    this.receiver_id = id;
                    $("[data-toggle=receiver" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-receiver-content-' + id).html();
                        }
                    });
                    $("[data-toggle=receiver" + id + "]").popover('show')
                }
            },
            hideTooltip(id) {
                $("[data-toggle=" + this.id + "]").popover('dispose');
                $("[data-toggle=receiver" + this.receiver_id + "]").popover('dispose');
                this.receiver_id = null;
                this.id = null;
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
                let filter = [];

                if (this.query.query) {
                    Object.assign(query, {'query': this.query.query})
                }
                if (this.query.id) {
                    Object.assign(query, {'id': this.query.id})
                }
                if (this.query.rel_first_name) {
                    Object.assign(query, {'rel_first_name': this.query.rel_first_name})
                }
                if (this.query.date) {
                    Object.assign(query, {'date': this.query.date})
                }
                if (this.query.amount_sent) {
                    Object.assign(query, {'amount_sent': this.query.amount_sent})
                }
                if (this.query.direction) {
                    Object.assign(query, {'direction': this.query.direction})
                }
                if (this.query.paid) {
                    Object.assign(query, {'paid': this.query.paid});
                }
                if (this.query.un_paid) {
                    Object.assign(query, {'un_paid': this.query.un_paid});
                }
                if (this.query.partially_paid) {
                    Object.assign(query, {'partially_paid': this.query.partially_paid});
                }
                if (this.query.page) {
                    Object.assign(query, {'page': this.query.page});
                }
                this.$inertia.visit(route('transfers.index'), {
                    method: 'get',
                    data: {
                        ...query
                    }
                })
            },
            formatDate(date) {
                return moment(date).format('DD/MM/YYYY')
            },
            checkStatus(transfer) {
                var amount = transfer.amount + transfer.amount.inc_charge;
                var paid = transfer.amount + transfer.amount.inc_charge;
            },
            stopPropagation(e) {
                if (!($(e.target)).hasClass('close-modal')) {
                    e.stopPropagation();
                }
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

    .container {
        padding: 0px;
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

    .custom-dropdown {
        margin-top: 0.5rem !important;
    }

    .edit {
        margin-left: 6px !important;
        margin-right: 6px !important;
    }

    .input-group-text {
        padding: 0px !important;
        padding-left: 10px !important;
        padding-right: 10px !important;
    }
    @media (max-width: 575.98px) {

        .filter-dropdown{
            width: 100% !important;
            padding-right: 22px !important;
        }
        .filter-dropdown2{
            width: 100% !important;
            padding-right: 0px !important;
        }
        .sort-dropdown{
            width: 100% !important;
            padding-right: 0px !important;
            padding-top: 15px !important;
        }
    }
</style>

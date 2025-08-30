<template>
    <div class="row pb-0" id="table-hover-row">
        <div class="col-12">
            <div class="card-one py-0 my-0 bg-white">
                <div class="card-content">
                    <div data-repeater-list="group-a">
                        <div>
                            <div class="top d-flex flex-wrap">
                                <div class="action-filters flex-grow-1">
                                    <div id="DataTables_Table_0_filter" class="dataTables_filter">
                                        <fieldset class="form-group position-relative mt-1 pl-1">
                                            <input type="text"
                                                   class="form-control float-left search-input" id="iconLeft2"
                                                   placeholder="Search..."
                                                   v-model="query.query" @change="search">
                                            <div class="form-control-position" @click="resetQuery"
                                                 v-if="query.query">
                                                <i class="bx bx-x"></i>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                                <div class="actions action-btns d-flex align-items-center flex flex-wrap pr-1">
                                    <div class="input-group-append ">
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
                                <div class="action-btns d-flex align-items-center flex flex-wrap">
                                    <div class="dropdown md:w-1/2 sm:w-1 pr-1">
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
                                                    <span class="primary pl-20 ml-2 pointer"
                                                          @click="resetFilter">Reset</span>
                                                </div>
                                                <div class="align-items-center text-base pt-1">
                                                    <p class="tag">
                                                        <input type="checkbox" name="enable" id="cash_office"
                                                               v-model="query.cash_office">
                                                        <label class="pl-1 py-0 my-0" for="enable">Cash In
                                                            Office</label>
                                                    </p>
                                                    <p class="tag">
                                                        <input type="checkbox" name="cash_bank" id="cash_in_bank"
                                                               v-model="query.cash_bank">
                                                        <label
                                                                class="pl-1 py-0 my-0" for="disable">Cash In
                                                            Bank</label>
                                                    </p>
                                                    <p class="tag">
                                                        <input type="checkbox" name="disable" id="disable"
                                                               v-model="query.bank_transfer">
                                                        <label
                                                                class="pl-1 py-0 my-0" for="disable">Bank
                                                            Transfer</label>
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
                                    <div class="dropdown md:w-1/2 sm:w-1 pr-1">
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
                                                    <span class="primary pl-20 ml-2 pointer"
                                                          @click="resetSort">Reset</span>
                                                </div>
                                                <div class="text-base pt-1">
                                                    <p class="tag">
                                                        <input type="checkbox" name="tran_id" id="tran_id"
                                                               v-model="query.tran_id">
                                                        <label class="pl-1 py-0 my-0" for="tran_id">Tran ID</label>
                                                    </p>
                                                    <p class="tag">
                                                        <input type="checkbox" name="type" id="type"
                                                               v-model="query.type">
                                                        <label
                                                                class="pl-1 py-0 my-0" for="type">Type</label>
                                                    </p>
                                                    <p class="tag">
                                                        <input type="checkbox" name="amount" id="amount"
                                                               v-model="query.amount">
                                                        <label class="pl-1 py-0 my-0" for="amount">Amount</label>
                                                    </p>
                                                    <p class="tag">
                                                        <input type="checkbox" name="date_paid" id="date_paid"
                                                               v-model="query.date_paid">
                                                        <label class="pl-1 py-0 my-0" for="date_paid">Paid Date</label>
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
                                <div
                                        class="actions action-btns d-flex align-items-center flex flex-wrap mr-1">
                                    <a :href="route('export-customer-payment', {id: paymentCustomeId})">
                                        <button class="btn border px-1 line-height font-small font-weight-normal"
                                                type="button">
                                            <i class="bx bx-xs bx-upload pr-0.5 pb-0.5"></i><span class="pl-0.5 pt-3">Export</span>
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card mb-1">
                <div class="card-content">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                            <tr>
                                <th class="text-left py-0 my-0 text-truncate t-header">Tran ID</th>
                                <th class="text-left py-0 my-0 text-truncate t-header">Type</th>
                                <th class="text-right py-0 my-0 text-truncate t-header">Amount</th>
                                <th class="text-center py-0 my-0 text-truncate t-header">Paid Date</th>
                                <th class="text-right text-truncate t-header"></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="payment in payments.data" class="py-0 my-0">
                                <td class="text-left text-small cursor-pointer py-0 my-0 text-truncate">
                                    {{payment.tran_id}}
                                </td>
                                <td class="text-left text-small cursor-pointer py-0 my-0 text-truncate">
                                    {{payment.type}}
                                </td>
                                <td class="text-right text-small cursor-pointer py-0 my-0 text-truncate">
                                    £{{payment.amount}}
                                </td>
                                <td class="text-center text-small cursor-pointer py-0 my-0 text-truncate">
                                    {{ payment.date_paid | formatDate('dd/mm/yy')}}
                                </td>
                                <td class="text-right text-small action pr-1">
                                    <span class="d-inline-flex align-items-center"
                                          @click="paymentEdit(payment.id)" data-toggle="modal"
                                          data-target="#paymentForm">
                                         <span class="badge-circle badge-circle-light-secondary ">
                                            <i class="bx bx-edit font-medium-1 align-items-center text-center"></i>
                                        </span>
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
            <pagination :links="payments.links" class="float-right"></pagination>
        </div>
        <div class="modal fade text-left"
             id="paymentForm" tabindex="-1"
             role="dialog"
             aria-labelledby="myModalLabel33"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                 role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title font-weight-bold"
                            id="myModalLabel33">
                            Edit Payment </h4>
                        <button type="button"
                                class="close"
                                data-dismiss="modal"
                                aria-label="Close">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="submit"
                          class="form form-horizontal">
                        <div class="modal-body" style="overflow: visible;">
                            <label>Paid
                                Date *</label>
                            <div class="form-group">
                                <input
                                        name="date_paid"
                                        v-model="form.date_paid"
                                        type="date"
                                        placeholder=""
                                        class="form-control">
                                <jet-input-error
                                        :message="form.error('date_paid')"
                                        class="mt-2 error"/>
                            </div>
                            <label>Tran ID *</label>
                            <div class="form-group">
                                <select
                                        class="form-control small"
                                        name="tran_id"
                                        v-model="form.tran_id">
                                    <option value=""></option>
                                    <option v-for="transfer in transfers.data" :value="transfer.id">{{transfer.id}}</option>
                                </select>
                                <jet-input-error
                                        :message="form.error('tran_id')"
                                        class="mt-2 error"/>
                            </div>
                            <label>Type *</label>
                            <div class="form-group">
                                <select
                                        class="form-control small"
                                        name="status"
                                        v-model="form.status">
                                    <option value="bank_transfer">
                                        Bank
                                        Transfer
                                    </option>
                                    <option
                                            value="cash_bank">
                                        Cash in
                                        Bank
                                    </option>
                                    <option value="cash_office">
                                        Cash in
                                        office
                                    </option>

                                    <option value="cheque">
                                        Cheque
                                    </option>
                                </select>
                                <jet-input-error
                                        :message="form.error('cash_office')"
                                        class="mt-2 error"/>
                            </div>
                            <label>Amount *</label>
                            <div class="form-group">
                                <input name="amount" ref="input"
                                       v-model.lazy="form.amount"
                                       type="text"
                                       placeholder=""
                                       class="form-control">
                                <jet-input-error
                                        :message="form.error('amount')"
                                        class="mt-2 error"/>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button"
                                    class="btn btn-light-secondary"
                                    id="modal-hidden"
                                    data-dismiss="modal"
                                    ref="closeModall">
                                <i class="bx bx-x d-block d-sm-none"></i>
                                <span
                                        class="d-none d-sm-block">Close</span>
                            </button>
                            <button type="submit"
                                    @click="stopPropagation"
                                    class="btn btn-primary ml-1"
                                    data-dismiss="modal">
                                <i class="bx bx-check d-block d-sm-none"></i>
                                <span
                                        class="d-none d-sm-block">Save</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <Toastr v-if="success" :message="message" :type="type"></Toastr>
        <ConfirmatiomModal v-if="sweetAlert" :sweetAlert="sweetAlert" @clicked="Clicked"
                           @deleteitem="deleteItem"></ConfirmatiomModal>
    </div>
</template>
<script>

    import AdminLayout from "../../Layouts/AdminLayout";
    import Button from "../../Jetstream/Button";
    import Label from "../../Jetstream/Label";
    import Pagination from "../../admin/Pagination";
    import JetInputError from './../../Jetstream/InputError'
    import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";
    import Toastr from "../../components/Toastr"

    export default {
        props: ['params', 'payments', 'total_paid', 'paymentCustomeId', 'transfers'],
        name: "Payment",
        components: {
            Label,
            Button,
            AdminLayout,
            Pagination,
            JetInputError,
            ConfirmatiomModal,
            Toastr
        },
        data() {
            return {
                form: this.$inertia.form({
                    tran_id: '',
                    customer_id: '',
                    amount: '',
                    date_paid: '',
                    status: ''
                }),
                query: {
                    query: '',
                    id: false,
                    type: false,
                    amount: false,
                    date_paid: false,
                    paid_by: false,
                    tran_id: false,
                    cash_office: false,
                    cash_bank: false,
                    bank_transfer: false,
                    direction: null,
                    payment_table: true
                },
                sweetAlert: false,
                itemId: '',
                confirmationDelete: false,
                payment: [],
                payment_id: '',
                success: false,
                message: '',
                type: '',
            }
        },
        mounted() {
            this.success = false;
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
            paymentEdit(id) {
                var data = this.payments.data.find(payment => payment.id === id);
                this.payment_id = data.id;
                this.customer_id = data.customer_id;
                Object.assign(data, {
                    '_method': 'PUT',
                    'status': (data.cash_bank ? 'cash_bank' : '') + (data.cash_office ? 'cash_office' : '') + (data.bank_transfer ? 'bank_transfer' : '') + (data.cheque ? 'cheque' : ''),
                });
                this.form = this.$inertia.form(data);
                var split = data.date_paid.split(' ');
                this.form.date_paid = split[0];
                if (this.$inertia.page.props.errorBags) {
                    this.$inertia.page.props.errorBags.default = {}
                }
            },
            submit() {
                var obj = this;
                this.form.post(route('payments.update', this.payment_id)).then((response) => {
                    if (Object.keys(this.$inertia.page.props.errors).length === 0) {
                        $('#modal-hidden').trigger('click');
                        this.success = true
                        this.message = 'Payment update successfully';
                        this.type = 'success';

                        setTimeout(function () {
                            obj.success = false;
                        }, 5100)
                    }
                });
            },
            formatDate(date) {
                return moment(date).format('DD/MM/YYYY')
            },
            Clicked() {
                this.sweetAlert = false
            },
            deleteItem() {
                this.sweetAlert = false
                this.$inertia.delete(`/suppliers/${this.itemId}`)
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
                if (this.query.payment_table) {
                    Object.assign(query, {'payment_table': this.query.payment_table})
                }
                if (this.query.query) {
                    Object.assign(query, {'query': this.query.query})
                }
                if (this.query.id) {
                    Object.assign(query, {'id': this.query.id})
                }
                if (this.query.type) {
                    Object.assign(query, {'type': this.query.type})
                }
                if (this.query.amount) {
                    Object.assign(query, {'amount': this.query.amount})
                }
                if (this.query.date_paid) {
                    Object.assign(query, {'date_paid': this.query.date_paid})
                }
                if (this.query.tran_id) {
                    Object.assign(query, {'tran_id': this.query.tran_id})
                }
                if (this.query.cash_office) {
                    Object.assign(query, {'cash_office': this.query.cash_office})
                }
                if (this.query.cash_bank) {
                    Object.assign(query, {'cash_bank': this.query.cash_bank})
                }
                if (this.query.bank_transfer) {
                    Object.assign(query, {'bank_transfer': this.query.bank_transfer})
                }
                if (this.query.direction) {
                    Object.assign(query, {'direction': this.query.direction})
                }
                this.$inertia.visit(route('customers.show', this.payments.data[0].customer_id), {
                    method: 'get',
                    data: {
                        ...query
                    }
                })
            },
            stopPropagation(e) {
                e.stopPropagation();
            },
            resetSort(e) {
                this.query.direction = '';
                this.query.payment_table = '';
                this.query.id = '';
                this.query.type = '';
                this.query.amount = '';
                this.query.paid_date = '';
                this.query.tran_id = '';
                this.loadData();
            },
            resetFilter() {
                this.query.direction = '';
                this.query.payment_table = '';
                this.query.cash_office = '';
                this.query.cash_bank = '';
                this.query.bank_transfer = '';
                this.loadData();
            },
        },
    }
</script>

<style scoped>
    .t-header {
        padding-top: 10px !important;
        padding-bottom: 10px !important;
    }

    .action {
        padding-top: 4px !important;
        padding-bottom: 4px !important;
    }

    .bx-download:before {
        content: "\ea86";
    }

    .download-btn {
        font-size: 15px !important;
    }

    .line {
        border-top: 1px dashed #C7CFD6;
        width: 100%;
    }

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

    .custom-dropdown {
        margin-top: 0.5rem !important;
    }

    .error {
        margin-top: 0px !important;
    }
</style>

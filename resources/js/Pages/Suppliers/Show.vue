<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row match-height">
                    <div class="col-md-12 col-lg-9 col-xl-9 col-12">
                        <div class="card invoice-print-area">
                            <div class="card-header pb-0 mb-0">
                                <h1 class="card-title" v-if="supplier.supplier_name">
                                    {{supplier.supplier_name}}
                                </h1>
                            </div>
                            <div class="px-2">
                                <hr class="line">
                            </div>
                            <div class="card-content">
                                <div class="card-body pb-2 mx-25 px-2">
                                    <div class="row mt-0" v-if="supplier.type">
                                        <div class="col-2">
                                            Type:
                                        </div>
                                        <div class="col-10">
                                            {{supplier.type}}
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="supplier.tel1">
                                        <div class="col-2">
                                            Phone 1:
                                        </div>
                                        <div class="col-10">
                                            {{supplier.tel1}}
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="supplier.tel2">
                                        <div class="col-2">
                                            Phone 2:
                                        </div>
                                        <div class="col-10">
                                            {{supplier.tel2}}
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="supplier.email">
                                        <div class="col-2">
                                            Email:
                                        </div>
                                        <div class="col-10">
                                            {{supplier.email}}
                                        </div>
                                    </div>
                                    <div class="row my-1"
                                         v-if="supplier.town||supplier.address1 || supplier.address2 ||supplier.town ||supplier.county || supplier.postcode">
                                        <div class="col-2">
                                            Address:
                                        </div>
                                        <div class="col-10">
                                            {{
                                            (supplier.address1 ?
                                            supplier.address1 &&
                                            !supplier.address2 ?
                                            supplier.address1+ ", ":
                                            supplier.address1:'') +
                                            (supplier.address2 ?
                                            supplier.address2 +", ":'') +
                                            (supplier.town ?
                                            (supplier.county ||
                                            supplier.postcode) ?
                                            supplier.town +", "
                                            :supplier.county:'')
                                            + (supplier.county ?
                                            supplier.postcode ?
                                            supplier.county+", ":
                                            supplier.county:'')
                                            + (supplier.postcode ?
                                            supplier.postcode:'')
                                            }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row pb-0.5">
                                            <div class="col-10">
                                                <h2 class="card-title mb-0 pt-1">Supplier Rate</h2>
                                            </div>
                                            <div class="col-2">
                                                <div class="col form-group pr-0 pb-0.5">
                                                    <i class="bx bxs-plus-circle pt-1 primary float-right add-btn font-large-1"
                                                       data-toggle="modal"
                                                       data-target="#rateForm" @click="addRate">
                                                    </i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" v-if="supplier.rates.length > 0">
                                            <div class="row col-12 pr-0 ng-repeat-start" id="table-hover-row">
                                                <div class="col-12 pr-0">
                                                    <div class="card-one py-0 my-0 bg-white">
                                                        <div class="card-content">
                                                            <div data-repeater-list="group-a">
                                                                <div>
                                                                    <div class="top d-flex flex-wrap">
                                                                        <div class="action-filters flex-grow-1">
                                                                            <div id="DataTables_Table_0_filter"
                                                                                 class="dataTables_filter">
                                                                                <fieldset
                                                                                    class="form-group position-relative mt-1 pl-1">
                                                                                    <input type="text"
                                                                                           class="form-control float-left search-input"
                                                                                           id="iconLeft2"
                                                                                           placeholder="Search..."
                                                                                           v-model="query.query"
                                                                                           @change="search">
                                                                                    <div class="form-control-position"
                                                                                         @click="resetQuery"
                                                                                         v-if="query.query">
                                                                                        <i class="bx bx-x"></i>
                                                                                    </div>
                                                                                </fieldset>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="actions action-btns d-flex align-items-center flex flex-wrap">
                                                                            <div class="input-group-append ">
                                                                                <button
                                                                                    class="input-group-text search-btn"
                                                                                    @change="search">
                                                                                    <svg
                                                                                        xmlns="http://www.w3.org/2000/svg"
                                                                                        width="23" height="23"
                                                                                        viewBox="0 0 24 24" fill="none"
                                                                                        stroke="currentColor"
                                                                                        stroke-width="2"
                                                                                        stroke-linecap="round"
                                                                                        stroke-linejoin="round"
                                                                                        class="feather feather-search feather-16 pb-0 mb-0 mt-0">
                                                                                        <circle cx="11" cy="11"
                                                                                                r="8"></circle>
                                                                                        <line x1="21" y1="21" x2="16.65"
                                                                                              y2="16.65"></line>
                                                                                    </svg>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="actions action-btns d-flex align-items-center flex flex-wrap">
                                                                            <div class="dropdown md:w-1/2 sm:w-1 px-1">
                                                                                <button
                                                                                    class="btn border dropdown-toggle w-100"
                                                                                    type="button"

                                                                                    data-toggle="dropdown"
                                                                                    aria-haspopup="true"
                                                                                    aria-expanded="false">
                                                                                    Sort
                                                                                </button>
                                                                                <div
                                                                                    class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                                                    @click="stopPropagation">
                                                                                    <div class="col-12 pl-2 pt-1">
                                                                                        <div
                                                                                            class="d-inline-flex w-100">
                                                                                            <h6 class="py-0 my-0">
                                                                                                Sort</h6>
                                                                                            <span
                                                                                                class="primary pl-20 ml-2 pointer"
                                                                                                @click="resetSort">Reset</span>
                                                                                        </div>
                                                                                        <div class="text-base pt-1">
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="rate"
                                                                                                       id="rate"
                                                                                                       v-model="query.rate">
                                                                                                <label
                                                                                                    class="pl-1 py-0 my-0"
                                                                                                    for="rate">Rate</label>
                                                                                            </p>
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="country"
                                                                                                       id="country"
                                                                                                       v-model="query.country">
                                                                                                <label
                                                                                                    class="pl-1 py-0 my-0"
                                                                                                    for="country">Country</label>
                                                                                            </p>
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="currency"
                                                                                                       id="currency"
                                                                                                       v-model="query.currency">
                                                                                                <label
                                                                                                    class="pl-1 py-0 my-0"
                                                                                                    for="currency">Currency</label>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="dropdown-divider py-0 my-0"></div>
                                                                                    <div
                                                                                        class="col-12 pl-2 d-inline-flex">
                                                                                        <p class="pt-1">
                                                                                            <button type="button"
                                                                                                    id="asce"
                                                                                                    @click="sort('asc')"
                                                                                                    class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                                                                                Asc
                                                                                            </button>
                                                                                        </p>
                                                                                        <p class="pt-1 pl-3">
                                                                                            <button type="button"
                                                                                                    id="desc"
                                                                                                    @click="sort('desc')"
                                                                                                    class=" btn btn-sm btn-light-secondary font-small font-weight-normal stock-order">
                                                                                                Desc
                                                                                            </button>
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="dropdown md:w-1/2 sm:w-1 export-btn">
                                                                                <a :href="route('export-supplier-rate', {id: supplier.id})">
                                                                                    <button
                                                                                        class="btn border pl-1 pr-2 line-height font-small font-weight-normal"
                                                                                        type="button">
                                                                                        <i class="bx bx-xs bx-upload pr-0.5 pb-0.5"></i><span
                                                                                        class="pl-0.5 pt-3">Export</span>
                                                                                    </button>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 pr-0">
                                                    <div class="card pr-0 pb-0 mb-1">
                                                        <div class="card-content">
                                                            <div class="table-responsive">
                                                                <table class="table table-hover mb-0">
                                                                    <thead>
                                                                    <tr>
                                                                        <th class="text-left pl-1 py-0 my-0 text-truncate t-header">
                                                                            Country
                                                                        </th>
                                                                        <th class="text-center py-0 my-0 text-truncate t-header">
                                                                            Currency
                                                                        </th>
                                                                        <th class="text-right py-0 my-0 text-truncate t-header">
                                                                            Rate
                                                                        </th>
                                                                        <th class="text-right r py-0 my-0 text-truncate t-header"></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr v-for="rate in supplier.rates"
                                                                        class="py-0 my-0">
                                                                        <td class="text-left small cursor-pointer px-1 py-0 my-0 text-truncate">
                                                                            {{rate.country_data.value}}
                                                                        </td>
                                                                        <td class="text-center small cursor-pointer py-0 my-0 text-truncate">
                                                                            {{rate.currency}}
                                                                        </td>
                                                                        <td class="text-right small cursor-pointer py-0 my-0 text-truncate">
                                                                            {{rate.rate}}
                                                                        </td>
                                                                        <td class="text-right text-small action pr-1">
                                                                        <span class="d-inline-flex align-items-center"
                                                                              @click="rateEdit(rate.id)"
                                                                              data-toggle="modal"
                                                                              data-target="#rateForm">
                                                                           <span
                                                                               class="badge-circle badge-circle-light-secondary ">
                                                                             <i class="bx bx-edit font-medium-1 align-items-center text-center"></i>
                                                                           </span>
                                                                        </span>
                                                                            <span
                                                                                class="d-inline-flex align-items-center"
                                                                                v-on:click="confirmDelete(rate.id)">
                                                                                  <span
                                                                                      class="badge-circle badge-circle-light-secondary">
                                                                                    <i class="bx bx-trash font-medium-1 text-center"></i>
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
                                                <div class="col-12 "></div>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <hr class="line mb-0 mt-0.5">
                                            <p class="mt-1">Seems you do not have any rates for this supplier.</p>
                                        </div>
                                    </div>
                                    <div v-if="stations || show_station" class="">
                                        <Station v-if="stations || show_station" :stations="stations"
                                                 :params="stationParams" :currencies="currencies" :countries="countries"
                                                 :supplier_id="supplier.id" :paramss="paramss"
                                                 :station-modal="stationModal"
                                                 @dismisstation="dismisStationModal">

                                        </Station>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-3 col-md-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 form-group py-0">
                                            <div class="position-relative has-icon-left">
                                                <inertia-link :href="route('suppliers.edit',supplier.id)">
                                                         <span
                                                             class="btn btn-primary btn-lg btn-block text-small">
                                                     Edit
                                                        </span>
                                                </inertia-link>
                                            </div>
                                        </div>
                                        <div class="col-md-12 form-group py-0">
                                            <div class="position-relative has-icon-left">
                                                <button type="button"
                                                        class="btn btn-light-primary btn-lg btn-block text-small"
                                                        data-toggle="modal"
                                                        data-target="#rateForm"
                                                        @click="addRate">Add Supplier Rate
                                                </button>

                                            </div>
                                        </div>
                                        <div class="col-md-12 form-group py-0 mb-0">
                                            <div class="position-relative has-icon-left">
                                                <button type="button"
                                                        class="btn btn-light-primary btn-lg btn-block text-small"
                                                        @click="addStation">
                                                    Add Collection Station
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade text-left"
                                 id="rateForm" tabindex="-1"
                                 role="dialog"
                                 aria-labelledby="myModalLabel33"
                                 aria-hidden="true">
                                <div
                                    class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                                    role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title font-weight-bold"
                                                id="myModalLabel33">
                                                Supplier Rate </h4>
                                            <button type="button"
                                                    class="close"
                                                    data-dismiss="modal"
                                                    aria-label="Close">
                                                <i class="bx bx-x"></i>
                                            </button>
                                        </div>
                                        <form @submit.prevent="submit"
                                              class="form form-horizontal">
                                            <div class="modal-body">
                                                <label>Country *</label>
                                                <div class="form-group">
                                                    <select class="form-control" v-model.lazy="form.country"
                                                            id="country">
                                                        <option v-for="country in countries"
                                                                :value="country.slug">
                                                            {{country.value}}
                                                        </option>
                                                    </select>
                                                    <jet-input-error
                                                        :message="form.error('country')"
                                                        class="mt-2 error"/>
                                                </div>
                                                <label>Currency *</label>
                                                <div class="form-group">
                                                    <select class="form-control" v-model.lazy="form.currency"
                                                            id="currency">
                                                        <option v-for="currency in currencies"
                                                                :value="currency.alpha3">
                                                            {{currency.name}}
                                                        </option>
                                                    </select>
                                                    <jet-input-error
                                                        :message="form.error('currency')"
                                                        class="mt-2 error"/>
                                                </div>
                                                <label>Rate *</label>
                                                <div class="form-group">
                                                    <input name="rate"
                                                           id="rate"
                                                           v-model="form.rate"
                                                           type="text"
                                                           placeholder=""
                                                           class="form-control">
                                                    <jet-input-error
                                                        :message="form.error('rate')"
                                                        class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button"
                                                        class="btn btn-light-secondary"
                                                        id="modal-hide"
                                                        data-dismiss="modal">
                                                    <i class="bx bx-x d-block d-sm-none"
                                                       ref="closeModall"></i>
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
                        </div>
                    </div>
                </div>
            </section>
            <PasswordConfirmationModal v-if="passwordConfirmation" :password-confirmation="passwordConfirmation"
                                       @clicked="Clicked"
                                       @deleteitem="deleteItem"></PasswordConfirmationModal>
            <DeletedModal v-if="deleteConfirmation" :delete-confirmation="deleteConfirmation"
                          @clicked="Clicked"></DeletedModal>
            <Toastr v-if="success" :message="message" :type="type"></Toastr>
        </div>
    </admin-layout>
</template>
<script>
    import AdminLayout from "../../Layouts/AdminLayout";
    import Label from "../../Jetstream/Label";
    import JetInputError from './../../Jetstream/InputError'
    import Pagination from "../../admin/Pagination";
    import Toastr from "../../components/Toastr"
    import Station from "./Station";
    import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";
    import PasswordConfirmationModal from "../SweetAlert/PasswordConfirmationModal";
    import DeletedModal from "../SweetAlert/DeletedModal";

    export default {
        name: "Show",
        props: ['supplier', 'countries', 'currencies', 'rates', 'params', 'stationParams', 'stations', 'paramss', 'stationsSearch'],
        components: {
            Label,
            AdminLayout,
            JetInputError,
            Pagination,
            Toastr,
            Station,
            ConfirmatiomModal,
            PasswordConfirmationModal,
            DeletedModal
        },
        computed: {
            country() {
                return this.form.country
            },
            currency() {
                return this.form.currency
            }
        },
        watch: {
            country: function (val) {
                let currency = this.currencies.findIndex(function (c) {
                    if (Array.isArray(c.country)) {
                        return c.country.findIndex(function (co) {
                            return co == val
                        }) > -1;
                    } else {
                        return c.country == val;
                    }
                });
                if (currency > -1) {
                    this.form.currency = this.currencies[currency].alpha3
                }
            },
            currency: function (val) {
                let currency = this.currencies.findIndex(function (c) {
                    return c.alpha3 == val;
                });
                if (currency > -1) {
                    if (Array.isArray(this.currencies[currency].country)) {
                        this.form.country = this.currencies[currency].country[0]
                    } else {
                        this.form.country = this.currencies[currency].country
                    }
                }
            }
        },
        data() {
            return {
                form: this.$inertia.form({
                    country: '',
                    currency: '',
                    rate: '',
                    supplier_id: ''
                }),
                query: {
                    query: '',
                    country: '',
                    currency: '',
                    rate: '',
                    page: 1,
                    transfer_request: true
                },
                success: false,
                type: '',
                message: '',
                rate_id: null,
                searchData: false,
                show_station: true,
                stationModal: false,
                sweetAlert: false,
                passwordConfirmation: false,
                deleteConfirmation: false
            }
        },
        beforeMount() {
            document.title = process.env.MIX_APP_NAME + " - Show Supplier";
            if (this.rates) {
                this.supplier.rates = this.rates;
            }
            if (this.stationsSearch) {
                this.searchData = true;
                this.stations = this.stationsSearch.data;
            }
            if (this.params) {
                let params = Object.keys(this.params);
                for (let i of params) {
                    Object.assign(this.query, {[i]: this.params[i]});
                }
            }
        },
        mounted() {
            if (this.$page.is_delete == 0) {
                this.deleteConfirmation = true
                this.$page.is_delete = ''
            }
            this.update = false;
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
                this.$inertia.visit(`/rates/${this.itemId}`, {
                    method: 'delete', data: {
                        'pass': pass
                    }
                })
                // this.sweetAlert = false
                // this.$inertia.delete(`/rates/${this.itemId}`)
            },
            resetQuery() {
                this.query = {}
                this.loadData()
            },
            dismisStationModal() {
                this.stationModal = false;
            },
            addStation() {
                this.stationModal = true;
            },
            addRate() {
                if (this.update) {
                    this.update = false;
                }

                this.searchData = false;
                if (this.$inertia.page.props.errorBags) {
                    this.$inertia.page.props.errorBags.default = {}
                }
                this.form.country = '';
                this.form.currency = '';
                this.form.rate = '';
                this.form.supplier_id = this.supplier.id;
            },
            stopPropagation(e) {
                e.stopPropagation();
            },
            submit() {
                this.resetSort();
                if (this.$inertia.page.props.errorBags) {
                    this.$inertia.page.props.errorBags.default = {}
                }
                if (this.update) {
                    var obj = this;
                    this.form.post(route('rates.update', this.rate_id)).then((response) => {
                        if (Object.keys(this.$inertia.page.props.errors).length === 0) {
                            $('#modal-hide').trigger('click');
                            this.success = true
                            this.message = 'Supplier rate updated successfully';
                            this.type = 'success';
                            setTimeout(function () {
                                obj.success = false;
                            }, 5100)
                        }
                    });
                } else {
                    var obj = this;

                    this.form.post('/rates').then((response) => {
                        if (Object.keys(this.$inertia.page.props.errors).length === 0) {
                            $('#modal-hide').trigger('click');
                            this.success = true
                            this.message = 'Supplier rate created successfully';
                            this.type = 'success';
                            setTimeout(function () {
                                obj.success = false;
                            }, 5100)
                        }
                    });
                }
            },
            rateEdit(id) {
                var data = this.supplier.rates.find(rate => rate.id === id);
                this.rate_id = data.id;
                this.update = true;
                Object.assign(data, {
                    '_method': 'PUT',
                });
                this.form = this.$inertia.form(data);

                if (this.$inertia.page.props.errorBags) {
                    this.$inertia.page.props.errorBags.default = {}
                }

            },
            resetSort() {
                this.query.id = '';
                this.query.country = '';
                this.query.currency = '';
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
                let filter = [];
                if (this.query.query) {
                    Object.assign(query, {'query': this.query.query})
                }
                if (this.query.id) {
                    Object.assign(query, {'id': this.query.id})
                }
                if (this.query.country) {
                    Object.assign(query, {'country': this.query.country})
                }
                if (this.query.currency) {
                    Object.assign(query, {'currency': this.query.currency})
                }
                if (this.query.rate) {
                    Object.assign(query, {'rate': this.query.rate})
                }
                if (this.query.direction) {
                    Object.assign(query, {'direction': this.query.direction})
                }

                if (this.query.page) {
                    Object.assign(query, {'page': this.query.page});
                }
                if (this.query.transfer_request) {
                    Object.assign(query, {'transfer_request': this.query.transfer_request});
                }
                this.$inertia.visit(route('suppliers.show', this.supplier.id), {
                    method: 'get',
                    data: {
                        ...query
                    }
                })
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

    .table-font {
        font-size: small !important;
    }

    .text-small {
        font-size: 14px !important;
    }

    .line {
        border-top: 1px dashed #C7CFD6;
        width: 100%;
    }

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

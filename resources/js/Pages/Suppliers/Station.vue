<template>
    <div class="row pb-0" id="table-hover-row">
        <div class="col-12">
            <div class="row">
                <div class="col-10">
                    <h2 class="card-title mb-0 pt-1">Collection Station</h2>
                </div>
                <div class="col-2">
                    <div class="col form-group pr-0">
                        <i id="modal-open"
                           class="bx bxs-plus-circle pt-1 pb-0.5 primary float-right add-btn font-large-1"
                           data-toggle="modal" data-target="#inlineForm" @click="addStation">
                        </i>
                    </div>
                </div>
            </div>
            <div class="card-one py-0 my-0 bg-white" v-if="stations.length > 0">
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
                                <div class="actions action-btns d-flex align-items-center flex flex-wrap">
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
                                <div class="actions action-btns d-flex align-items-center flex flex-wrap">
                                    <div class="dropdown  md:w-1/2 sm:w-1 px-1">
                                        <button class="btn border dropdown-toggle w-100"
                                                type="button"
                                                data-toggle="dropdown"
                                                aria-haspopup="true"
                                                aria-expanded="false">
                                            Sort
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                             @click="stopPropagation">
                                            <div class="col-12 pl-2 pt-1">
                                                <div class="d-inline-flex w-100">
                                                    <h6 class="py-0 my-0">Sort</h6>
                                                    <span
                                                        class="primary pl-20 ml-2 pointer"
                                                        @click="resetSort">Reset</span>
                                                </div>
                                                <div class="text-base pt-1">
                                                    <p class="tag">
                                                        <input type="checkbox" name="amount" id="station"
                                                               v-model="query.station">
                                                        <label class="pl-1 py-0 my-0" for="station">Station</label>
                                                    </p>
                                                    <p class="tag">
                                                        <input type="checkbox" name="name" id="name"
                                                               v-model="query.name">
                                                        <label
                                                            class="pl-1 py-0 my-0" for="name">Name</label>
                                                    </p>
                                                    <p class="tag">
                                                        <input type="checkbox" name="phone1" id="phone1"
                                                               v-model="query.phone1">
                                                        <label class="pl-1 py-0 my-0" for="phone1">Phone</label>
                                                    </p>
                                                </div>
                                            </div>
                                            <div
                                                class="dropdown-divider py-0 my-0"></div>
                                            <div class="col-12 pl-2 d-inline-flex">
                                                <p class="pt-1">
                                                    <button type="button" id="asce"
                                                            @click="sort('asc')"
                                                            class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                                        Asc
                                                    </button>
                                                </p>
                                                <p class="pt-1 pl-3">
                                                    <button type="button" id="desc"
                                                            @click="sort('desc')"
                                                            class=" btn btn-sm btn-light-secondary font-small font-weight-normal stock-order">
                                                        Desc
                                                    </button>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown  md:w-1/2 sm:w-1 export-btn">
                                        <a :href="route('export-supplier-station',{id: supplier_id})">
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
        <div class="col-12" v-if="stations.length > 0">
            <div class="card">
                <div class="card-content">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                            <tr>
                                <th class="px-1 text-left py-0 my-0 text-truncate t-header">Station</th>
                                <th class="text-left py-0 my-0 text-truncate t-header">NAME</th>
                                <th class="text-center py-0 my-0 text-truncate t-header">phone</th>
                                <th class="text-right py-0 my-0 text-truncate t-header"></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="stat in stations" class="py-0 my-0">
                                <td class="text-left text-small cursor-pointer px-1 py-0 my-0 text-truncate">
                                    {{ stat.station }}
                                </td>
                                <td class="text-left text-small cursor-pointer py-0 my-0 text-truncate">
                                    {{ stat.name }}
                                </td>
                                <td class="text-center text-small cursor-pointer py-0 my-0 text-truncate">
                                    {{ stat.phone1 }}
                                </td>
                                <td class="text-right text-small action px-1">
                                    <span class="d-inline-flex align-items-center"
                                          @click="stationEdit(stat.id)" data-toggle="modal"
                                          data-target="#inlineForm">
                                         <span class="badge-circle badge-circle-light-secondary ">
                                            <i class="bx bx-edit font-medium-1 align-items-center text-center"></i>
                                        </span>
                                    </span>
                                    <span class="d-inline-flex align-items-center"
                                          v-on:click="confirmDelete(stat.id)">
                                        <span class="badge-circle badge-circle-light-secondary">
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
        <div v-else class="col-12">
            <hr class="line mb-0">
            <p class="mt-1">Seems you do not have any stations for this supplier.</p>
        </div>
        <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog"
             aria-labelledby="myModalLabel33" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                 role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel33">Collection Station </h4>
                        <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="submit">
                        <div class="modal-body">
                            <label>Station *</label>
                            <div class="form-group">
                                <input type="text" id="station" v-model="form.station"
                                       class="form-control"
                                       name="station" placeholder="">
                                <jet-input-error :message="form.error('station')"
                                                 class="mt-2 error"/>
                            </div>
                            <label>Name *</label>
                            <div class="form-group">
                                <input type="text" id="name" v-model.lazy="form.name"
                                       class="form-control"
                                       name="name" placeholder="">
                                <jet-input-error :message="form.error('name')"
                                                 class="mt-2 error"/>
                            </div>
                            <label>Address 1</label>
                            <div class="form-group">
                                <input type="text" id="address1"
                                       v-model.lazy="form.address_line1"
                                       class="form-control"
                                       name="address1" placeholder="">
                                <jet-input-error :message="form.error('address_line1')"
                                                 class="mt-2 error"/>
                            </div>
                            <label>Address 2</label>
                            <div class="form-group">
                                <input type="text" id="address2"
                                       v-model.lazy="form.address_line2"
                                       class="form-control"
                                       name="address2" placeholder="">
                                <jet-input-error :message="form.error('address_line2')"
                                                 class="mt-2 error"/>
                            </div>
                            <label>Address 3</label>
                            <div class="form-group">
                                <input type="text" id="address3"
                                       v-model.lazy="form.address_line3"
                                       class="form-control"
                                       name="address3" placeholder="">
                                <jet-input-error :message="form.error('address_line3')"
                                                 class="mt-2 error"/>
                            </div>
                            <label>Phone 1</label>
                            <div class="form-group">
                                <input type="text" id="phone1" v-model.lazy="form.phone1"
                                       class="form-control"
                                       name="phone1" placeholder="">
                                <jet-input-error :message="form.error('phone1')"
                                                 class="mt-2 error"/>
                            </div>
                            <label>Phone 2</label>
                            <div class="form-group">
                                <input type="text" id="phone2" v-model.lazy="form.phone2"
                                       class="form-control"
                                       name="phone2" placeholder="">
                                <jet-input-error :message="form.error('phone2')"
                                                 class="mt-2 error"/>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-secondary "
                                    id="modal-disable"
                                    ref="closeMod"
                                    data-dismiss="modal">
                                <i class="bx bx-x d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Close</span>
                            </button>
                            <button type="submit" class="btn btn-primary ml-1"
                                    @click="stopPropagation"
                                    data-dismiss="modal">
                                <i class="bx bx-check d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Save</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <Toastr v-if="success" :message="message" :type="type"></Toastr>
        <PasswordConfirmationModal v-if="passwordConfirmation" :password-confirmation="passwordConfirmation"
                                   @clicked="Clicked"
                                   @deleteitem="deleteItem"></PasswordConfirmationModal>
        <DeletedModal v-if="deleteConfirmation" :delete-confirmation="deleteConfirmation"
                      @clicked="Clicked"></DeletedModal>
    </div>
</template>
<script>
import AdminLayout from "../../Layouts/AdminLayout";
import Button from "../../Jetstream/Button";
import Label from "../../Jetstream/Label";
import JetInputError from './../../Jetstream/InputError'
import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";
import Toastr from "../../components/Toastr"
import PasswordConfirmationModal from "../SweetAlert/PasswordConfirmationModal";
import DeletedModal from "../SweetAlert/DeletedModal";

export default {
    props: ['paramss', 'stations', 'currencies', 'countries', 'supplier_id', 'stationModal'],
    name: "Station",
    components: {
        Label,
        Button,
        AdminLayout,
        JetInputError,
        ConfirmatiomModal,
        Toastr,
        PasswordConfirmationModal,
        DeletedModal

    },
    data() {
        return {
            form: this.$inertia.form({
                'supplier_id': this.supplier_id,
                'station': '',
                'name': '',
                'address_line1': '',
                'address_line2': '',
                'address_line3': '',
                'phone1': '',
                'phone2': '',
            }),
            query: {
                query: '',
                id: false,
                type: false,
                amount: false,
                date_paid: false,
                paid_by: false,
                tran_id: false,
                direction: null,
                station_request: 'true'
            },
            sweetAlert: false,
            itemId: '',
            confirmationDelete: false,
            payment: [],
            station_id: '',
            success: false,
            message: '',
            type: '',
            dataStore: false,
            passwordConfirmation: false,
            deleteConfirmation: false
        }
    },
    watch: {
        stationModal: function (val) {
            if (val) {
                $('#modal-open').trigger('click');
                this.$emit('dismisstation')
            }
        }
    },
    beforeMount() {
        if (this.paramss) {
            let paramss = Object.keys(this.paramss);
            for (let i of paramss) {
                Object.assign(this.query, {[i]: this.paramss[i]});
            }
        }
        this.success = false;
    },
    mounted() {
        if (this.$page.is_delete == 0) {
            this.deleteConfirmation = true
            this.$page.is_delete = ''
        }
        this.supplier_id;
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
            this.$inertia.visit(`/stations/${this.itemId}`, {
                method: 'delete', data: {
                    'pass': pass
                }
            })
        },
        resetQuery() {
            this.query = {}
            this.loadData()
        },
        addStation() {
            if (this.$inertia.page.props.errorBags) {
                this.$inertia.page.props.errorBags.default = {}
            }
            this.form = this.$inertia.form({
                'supplier_id': this.supplier_id,
                'station': '',
                'name': '',
                'address_line1': '',
                'address_line2': '',
                'address_line3': '',
                'phone1': '',
                'phone2': '',
            }),
                this.update = false;
        },
        stationEdit(id) {
            this.success = false;
            var data = this.stations.find(station => station.id === id);
            this.station_id = data.id;
            this.update = true;
            Object.assign(data, {
                '_method': 'PUT',
            });
            this.form = this.$inertia.form(data);
            if (this.$inertia.page.props.errorBags) {
                this.$inertia.page.props.errorBags.default = {}
            }
        },
        submit() {
            this.resetSort();
            var obj = this;
            if (this.update) {
                this.form.post(route('stations.update', this.station_id)).then((response) => {
                    if (Object.keys(this.$inertia.page.props.errors).length === 0) {
                        $('#modal-disable').trigger('click');
                        this.dataStore = true;
                        this.success = true;
                        this.message = 'Collection station updated successfully';
                        this.type = 'success';
                    }
                });
            } else {
                this.form.post('/stations').then((response) => {
                    if (Object.keys(this.$inertia.page.props.errors).length === 0) {
                        this.success = true;
                        this.message = 'Collection station created successfully';
                        this.type = 'success';
                        $('#modal-disable').trigger('click');
                        this.dataStore = true;

                    }
                });
            }
            setTimeout(function () {
                obj.success = false;
            }, 5100)
            setTimeout(function () {
                this.$page.flash = '';
            }, 5100)
        },
        formatDate(date) {
            return moment(date).format('DD/MM/YYYY')
        },
        search() {
            this.success = false;
            this.loadData()
        },
        sort(direction) {
            this.success = false;
            this.query.direction = direction;
            this.loadData();
        },
        loadData() {
            let query = {};
            this.success = false;
            if (this.query.query) {
                Object.assign(query, {'query': this.query.query})
            }
            if (this.query.id) {
                Object.assign(query, {'id': this.query.id})
            }
            if (this.query.name) {
                Object.assign(query, {'name': this.query.name})
            }
            if (this.query.station) {
                Object.assign(query, {'station': this.query.station})
            }
            if (this.query.phone1) {
                Object.assign(query, {'phone1': this.query.phone1})
            }
            if (this.query.station_request) {
                Object.assign(query, {'station_request': this.query.station_request})
            }
            if (this.query.direction) {
                Object.assign(query, {'direction': this.query.direction})
            }
            this.$inertia.visit(route('suppliers.show', this.supplier_id), {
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
            this.loadData();
            this.success = false;
            this.query.id = '';
            this.query.name = '';
            this.query.station = '';
            this.query.phone1 = '';
            this.query.direction = '';
        },
    },
}
</script>

<style scoped>
.t-header {
    padding-top: 10px !important;
    padding-bottom: 10px !important;
}

.download-btn {
    font-size: 15px !important;
}

.action {
    padding-top: 4px !important;
    padding-bottom: 4px !important;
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

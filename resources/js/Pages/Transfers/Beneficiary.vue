<template>
    <div class="row pb-0" id="table-hover-row">

        <div class="col-12 px-0">
            <div class="row form-group">
                <div class="col-md-12 form-group px-1">
                    <div class="col-12" v-if="receivers.length >0">
                        <div class="card pb-0 mb-0 ">
                            <div class="card-content">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                        <tr>
                                            <th class="px-1 text-left py-0 my-0 text-truncate t-header">
                                                Name
                                            </th>
                                            <th class="text-center py-0 my-0 text-truncate t-header">
                                                phone
                                            </th>
                                            <th class="text-right py-0 my-0 text-truncate t-header"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="receiver in receivers">
                                            <td class="text-left text-small cursor-pointer px-1 py-0 my-0 text-truncate">

                                                <fieldset>
                                                    <div class="radio radio-primary radio-glow">
                                                        <input type="radio"
                                                               :id="'receiver-'+receiver.id"
                                                               name="radioGlow"
                                                               v-model="form.beneficiary_id"
                                                               v-bind:value="receiver.id"
                                                                v-bind:checked="receiver.id == 106 ? 'checked' : ''"
                                                               @change="beneficiarySubmition(receiver.id)">
                                                        <label :for="'receiver-'+receiver.id"
                                                               class="receiver-detail">
                                                            {{
                                                                (receiver.first_name ? receiver.first_name + ' ' : '') +
                                                                (receiver.surname ? receiver.surname + ' ' : '') +
                                                                (receiver.relation ? (receiver.relation && receiver.rel_first_name) || (
                                                                    receiver.relation && receiver.rel_surname) ? receiver.relation + ' ' : '' : '') +
                                                                (receiver.rel_first_name ? receiver.rel_first_name + ' ' : '') +
                                                                (receiver.rel_surname ? receiver.rel_surname : '')
                                                            }}
                                                        </label>
                                                    </div>
                                                </fieldset>
                                            </td>
                                            <td class="text-center text-small cursor-pointer py-0 my-0 text-truncate">
                                                {{ receiver.phone }}
                                            </td>
                                            <td class="text-right text-small action px-1">
                                                                                <span
                                                                                    class="d-inline-flex align-items-center"
                                                                                    data-target="#inlineForm">
    <!--                                                                                  @click="stationEdit(stat.id)" data-toggle="modal"-->
                                                                                     <span
                                                                                         class="badge-circle badge-circle-light-secondary ">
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
                    <div class="col-12" v-else>
                        <p>No record found.</p>
                    </div>
                </div>
                <jet-input-error :message="form.error('beneficiary_id')" class="px-2 error benficiary-error"/>
            </div>
            <div class="modal fade text-left"
                 id="BeneficiaryForm" tabindex="-1"
                 role="dialog"
                 aria-labelledby="myModalLabel33"
                 aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"
                     role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title font-weight-bold"
                                id="myModalLabel33">
                                Add Beneficiary </h4>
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

                                <div class="row pb-1">
                                    <div class="col-3">
                                        <label>Title</label>
                                        <div class="form-group">
                                            <select class="form-control" id="ben_title" name="ben_title"
                                                    v-model="form.title">
                                                <option value=""></option>
                                                <option v-for="title in data.titles" :value="title.value">
                                                    {{ title.value }}
                                                </option>
                                            </select>
                                            <jet-input-error :message="form.error('title')"
                                                             class="mt-2 error "/>
                                        </div>
                                    </div>

                                    <div class="col-3">
                                        <label>First Name*</label>
                                        <div class="form-group">

                                            <input name="first_name" type="text" class="form-control"
                                                   v-model="form.first_name">
                                            <jet-input-error
                                                :message="form.error('first_name')"
                                                class="mt-2 error"/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>Middle Name</label>
                                        <div class="form-group">
                                            <input name="middle_name" type="text" class="form-control"
                                                   v-model="form.middle_name">
                                            <jet-input-error
                                                :message="form.error('middle_name')"
                                                class="mt-2 error"/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>Surname</label>
                                        <div class="form-group">
                                            <input name="surname" type="text" class="form-control"
                                                   v-model="form.surname">
                                            <jet-input-error :message="form.error('surname')" class="mt-2 error"/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>Phone</label>
                                        <div class="form-group">
                                            <input name="phone" type="text" class="form-control"
                                                   v-model="form.phone">
                                            <jet-input-error :message="form.error('phone')" class="mt-2 error"/>
                                        </div>
                                    </div>

                                    <div class="col-3">
                                        <label>Email</label>
                                        <div class="form-group">
                                            <input name="email" type="text" class="form-control"
                                                   v-model="form.email">
                                            <jet-input-error :message="form.error('email')" class="mt-2 error"/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>Country</label>
                                        <div class="form-group">
                                            <input name="country" type="text" class="form-control"
                                                   v-model="form.country">
                                            <jet-input-error :message="form.error('country')" class="mt-2 error"/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>City</label>
                                        <div class="form-group">
                                            <input name="city" type="text" class="form-control"
                                                   v-model="form.city">
                                            <jet-input-error :message="form.error('city')" class="mt-2 error"/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>State</label>
                                        <div class="form-group">
                                            <input name="state" type="text" class="form-control"
                                                   v-model="form.state">
                                            <jet-input-error :message="form.error('state')" class="mt-2 error"/>
                                        </div>
                                    </div>

                                </div>
                                <p class="py-0">Relation Information</p>
                                <hr class="line pb-0 mb-0 my-0.5">
                                <div class="row pt-2">
                                    <div class="col-3">
                                        <label>Relation</label>
                                        <div class="form-group">
                                            <select class="form-control" id="relation" name="relation"
                                                    v-model="form.relation">
                                                <option value=""></option>
                                                <option v-for="relation in data.relations"
                                                        :value="relation.value">{{ relation.value }}
                                                </option>

                                            </select>
                                            <jet-input-error :message="form.error('relation')"
                                                             class="mt-2 error "/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>Relation Title</label>
                                        <div class="form-group">
                                            <select class="form-control" id="rel_title" name="rel_title"
                                                    v-model="form.rel_title">
                                                <option value=""></option>
                                                <option v-for="title in data.titles" :value="title.value">
                                                    {{ title.value }}
                                                </option>
                                            </select>
                                            <jet-input-error :message="form.error('rel_title')"
                                                             class="mt-2 error "/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>Relation First Name</label>
                                        <div class="form-group">
                                            <input type="text" id="rel_first_name" class="form-control"
                                                   name="rel_first_name" placeholder=""
                                                   v-model="form.rel_first_name">
                                            <jet-input-error :message="form.error('rel_first_name')"
                                                             class="mt-2 error "/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>Relation Middle Name</label>
                                        <div class="form-group">
                                            <input type="text" id="rel_middle_name" class="form-control"
                                                   name="rel_middle_name" placeholder=""
                                                   v-model="form.rel_middle_name">
                                            <jet-input-error :message="form.error('rel_middle_name')"
                                                             class="mt-2 error "/>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label>Relation Surname</label>
                                        <div class=" form-group">
                                            <input type="text" id="rel_surname" class="form-control"
                                                   name="rel_surname" placeholder=""
                                                   v-model="form.rel_surname">
                                            <jet-input-error :message="form.error('rel_surname')"
                                                             class="mt-2 error "/>
                                        </div>
                                    </div>

                                </div>


                                <!--                            <label>Last Name</label>-->
                                <!--                            <div class="form-group">-->
                                <!--                                <input name="last_name" type="text" class="form-control">-->
                                <!--                                <jet-input-error :message="form.error('last_name')" class="mt-2 error"/>-->
                                <!--                            </div>-->
                                <!--                            <label>Surname</label>-->
                                <!--                            <div class="form-group">-->
                                <!--                                <input name="surname" type="text" class="form-control">-->
                                <!--                                <jet-input-error :message="form.error('surname')" class="mt-2 error"/>-->
                                <!--                            </div>-->

                                <!--                            <label>Type *</label>-->
                                <!--                            <div class="form-group">-->
                                <!--                                <select-->
                                <!--                                    class="form-control small"-->
                                <!--                                    name="status">-->
                                <!--                                    <option value="bank_transfer">-->
                                <!--                                        Bank-->
                                <!--                                        Transfer-->
                                <!--                                    </option>-->
                                <!--                                    <option-->
                                <!--                                        value="cash_bank">-->
                                <!--                                        Cash in-->
                                <!--                                        Bank-->
                                <!--                                    </option>-->
                                <!--                                    <option value="cash_office">-->
                                <!--                                        Cash in-->
                                <!--                                        office-->
                                <!--                                    </option>-->

                                <!--                                    <option value="cheque">-->
                                <!--                                        Cheque-->
                                <!--                                    </option>-->
                                <!--                                </select>-->
                                <!--                                <jet-input-error-->
                                <!--                                    :message="form.error('cash_office')"-->
                                <!--                                    class="mt-2 error"/>-->
                                <!--                            </div>-->
                                <!--                            <label>Amount *</label>-->
                                <!--                            <div class="form-group">-->
                                <!--                                <input name="amount" ref="input"-->
                                <!--                                       type="text"-->
                                <!--                                       placeholder=""-->
                                <!--                                       class="form-control">-->
                                <!--                                <jet-input-error-->
                                <!--                                    :message="form.error('amount')"-->
                                <!--                                    class="mt-2 error"/>-->
                                <!--                            </div>-->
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
        </div>
    </div>
</template>

<script>
import AdminLayout from "../../Layouts/AdminLayout";
import Label from "../../Jetstream/Label";
import JetInputError from './../../Jetstream/InputError'

export default {
    name: "Beneficiary",
    props: ['receivers', 'data','transfer', 'selected_customer_id','customerTransaction_id'],
    components: {
        Label,
        AdminLayout,
        JetInputError,
    },
    data() {
        return {
            form: this.$inertia.form({
                title: '',
                first_name: '',
                middle_name: '',
                surname: '',
                relation: '',
                rel_title: '',
                rel_first_name: '',
                rel_middle_name: '',
                rel_surname: '',
                customer_id: '',
                phone:''
            }),
            beneficiary_id: '',
        }
    },

    mounted() {
     console.log(this.receivers,'re')
        console.log(this.transfer,'tra')
    },
    methods: {
        beneficiarySubmition(receiver_id) {
            this.$emit('clicked-beneficiary', receiver_id);
        },
        stopPropagation(e) {
            if (!($(e.target)).hasClass('close-modal')) {
                e.stopPropagation();
            }
        },
        submit() {
            if (this.update) {
                // this.form.post(route('beneficiaries.update', this.transfer.id))
            } else {
                this.form.customer_id = this.selected_customer_id
                this.form.post('/beneficiaries').then((response) => {
                    console.log(response);
                    if (Object.keys(this.$inertia.page.props.errors).length === 0) {
                        $('#modal-hidden').trigger('click');
                        this.loadData();
                    }
                });
            }
        },
        loadData() {
           var customer_id = this.selected_customer_id

            console.log(this.selected_customer_id,'gfd');
            // let query = {};
            // if (this.query.query) {
            //     Object.assign(query, {'customer_id': this.query.customer_id})
            // }
            this.$inertia.visit(route('transfers.create'), {
                method: 'get',
                data: {
                    customer_id:this.selected_customer_id
                }
            })
        }

    }
}
</script>

<style scoped>
.receiver-detail {
    font-size: 12px !important;
    font-weight: 400 !important;
}

.benficiary-error {
    margin-top: -45px !important;
}

.card {
    border: 1px solid #d2d6dc;
    border-radius: 0px !important;
    height: auto !important;
}

.t-header {
    padding-top: 10px !important;
    padding-bottom: 10px !important;
}

.action {
    padding-top: 4px !important;
    padding-bottom: 4px !important;
}

table thead th {
    vertical-align: bottom;
    border-bottom: 1px solid #d2d6dc;
}

.add-btn {
    padding-right: 11px;
    padding-bottom: 9px;
    padding-left: 5px;
}

.line {
    border-top: 1px dashed #C7CFD6;
    width: 100%;
}

.error {
    margin-top: 0px !important;
}

.input-group-text {
    padding: 0px !important;
    padding-left: 10px !important;
    padding-right: 10px !important;
}
</style>

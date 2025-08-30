<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header py-0 mt-1">
                                <h4 v-if="update" class="card-title">Edit Transfer</h4>
                                <h4 v-else class="card-title">Add Transfer</h4>
                                <div class="header  mt-1" v-if="Object.keys(errors).length > 0">
                                    <div class="alert bg-rgba-danger alert-dismissible mb-2 message" role="alert">
                                        <div class="d-flex align-items-center" v-for="error in errors">
                                            <i class="bx bx-error"></i>
                                            <span>
                                                  <jet-input-error :message="error" class="mt-2 error "/>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <form class="form form-horizontal" @submit.prevent="submit">
                                        <div class="form-body">
                                            <hr class="line">
                                            <div class="row form-group"></div>
                                            <div class="col-12 px-0">
                                                <div v-if="firstName">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <h4 class="card-title">Customer</h4>
                                                        </div>
                                                        <div class="col-6">
                                                            <button data-toggle="modal"
                                                                    class="btn btn-light-primary btn-sm float-right add-btn"
                                                                    data-repeater-create type="button"
                                                                    data-target="#attach-customer-modal" @click="focus">
                                                                <i class="bx bx-edit small"></i>Edit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-else>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <h4 class="card-title">Customer</h4>
                                                        </div>
                                                        <div class="col-6">
                                                            <button data-toggle="modal"
                                                                    class="btn btn-light-primary btn-sm float-right add-btn"
                                                                    data-repeater-create type="button"
                                                                    data-target="#attach-customer-modal" @click="focus">
                                                                <i class="bx bx-plus"></i>Add
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Title</label>
                                                </div>
                                                <div class="col-xl-2 col-md-3 col-lg-3 col-6 form-group">
                                                    <input type="text" name="title" id="title" readonly
                                                           data-toggle="modal" data-target="#attach-customer-modal"
                                                           class="form-control"
                                                           placeholder=""
                                                           v-model="form.cust_title">
                                                    <jet-input-error :message="form.error('cust_title')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>First Name *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="first-name" readonly class="form-control"
                                                           data-toggle="modal" data-target="#attach-customer-modal"
                                                           name="first_name" placeholder=""
                                                           v-model="form.cust_first_name">
                                                    <jet-input-error :message="form.error('cust_first_name')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Middle Name</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="middle-name" readonly class="form-control"
                                                           data-toggle="modal" data-target="#attach-customer-modal"
                                                           name="middle_name" placeholder=""
                                                           v-model="form.cust_middle_name">
                                                    <jet-input-error :message="form.error('cust_middle_name')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Surname</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="last-name" readonly class="form-control"
                                                           data-toggle="modal" data-target="#attach-customer-modal"
                                                           name="surname" placeholder=""
                                                           v-model="form.cust_surname">
                                                    <jet-input-error :message="form.error('cust_surname')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>


                                            <!--                                            //irfan-->
                                            <div v-if="firstName">
                                                <hr class="line pb-0 mb-0">
                                                <div class="row form-group"></div>
                                                <div class="row pb-0.5">
                                                    <div class="col-10">
                                                        <h2 class="card-title mb-0 pt-1">
                                                            Receiver</h2>
                                                    </div>
                                                    <div class="col-2" v-if="!transfer">
                                                        <div class="col form-group pr-0 pb-0.5">
                                                            <inertia-link
                                                                :href="route('add-beneficiary',selected_customer.id)"
                                                                class="px-0">
                                                                <i class="bx bxs-plus-circle pt-1 primary float-right add-btn font-large-1"></i>
                                                            </inertia-link>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 px-0">
                                                    <div class="row form-group">
                                                        <div class="col-md-12 form-group px-0">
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
                                                                                            <div
                                                                                                class="radio radio-primary radio-glow">
                                                                                                <input type="radio"
                                                                                                       :id="receiver.id"
                                                                                                       name="radioGlow"
                                                                                                       v-model="form.beneficiary_id"
                                                                                                       v-bind:value="receiver.id"
                                                                                                       @change="beneficiaryData(receiver.id)">
                                                                                                <label
                                                                                                    :for="receiver.id"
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

                                                                                        <inertia-link
                                                                                            :href="route('beneficiaries.edit',receiver.id)"
                                                                                            class="px-0">
                                                                                             <span
                                                                                                 class="badge-circle badge-circle-light-secondary "
                                                                                                 v-if="!transfer">
                                                                                        <i class="bx bx-edit font-medium-1 align-items-center text-center"></i>
                                                                                    </span>
                                                                                        </inertia-link>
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
                                                        <jet-input-error :message="form.error('beneficiary_id')"
                                                                         class="px-2 error benficiary-error"/>
                                                    </div>
                                                    <div class="modal fade text-left"
                                                         id="BeneficiaryForm" tabindex="-1"
                                                         role="dialog"
                                                         aria-labelledby="myModalLabel33"
                                                         aria-hidden="true">
                                                        <div
                                                            class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"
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
                                                                                    <select class="form-control"
                                                                                            id="ben_title"
                                                                                            name="ben_title"
                                                                                            v-model="form.title">
                                                                                        <option value=""></option>
                                                                                        <option
                                                                                            v-for="title in data.titles"
                                                                                            :value="title.value">
                                                                                            {{ title.value }}
                                                                                        </option>
                                                                                    </select>
                                                                                    <jet-input-error
                                                                                        :message="form.error('title')"
                                                                                        class="mt-2 error "/>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-3">
                                                                                <label>First Name*</label>
                                                                                <div class="form-group">

                                                                                    <input name="first_name" type="text"
                                                                                           class="form-control"
                                                                                           v-model="form.first_name">
                                                                                    <jet-input-error
                                                                                        :message="form.error('first_name')"
                                                                                        class="mt-2 error"/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>Middle Name</label>
                                                                                <div class="form-group">
                                                                                    <input name="middle_name"
                                                                                           type="text"
                                                                                           class="form-control"
                                                                                           v-model="form.middle_name">
                                                                                    <jet-input-error
                                                                                        :message="form.error('middle_name')"
                                                                                        class="mt-2 error"/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>Surname</label>
                                                                                <div class="form-group">
                                                                                    <input name="surname" type="text"
                                                                                           class="form-control"
                                                                                           v-model="form.surname">
                                                                                    <jet-input-error
                                                                                        :message="form.error('surname')"
                                                                                        class="mt-2 error"/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>Phone</label>
                                                                                <div class="form-group">
                                                                                    <input name="phone" type="text"
                                                                                           class="form-control"
                                                                                           v-model="form.phone">
                                                                                    <jet-input-error
                                                                                        :message="form.error('phone')"
                                                                                        class="mt-2 error"/>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-3">
                                                                                <label>Email</label>
                                                                                <div class="form-group">
                                                                                    <input name="email" type="text"
                                                                                           class="form-control"
                                                                                           v-model="form.email">
                                                                                    <jet-input-error
                                                                                        :message="form.error('email')"
                                                                                        class="mt-2 error"/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>Country</label>
                                                                                <div class="form-group">
                                                                                    <input name="country" type="text"
                                                                                           class="form-control"
                                                                                           v-model="form.country">
                                                                                    <jet-input-error
                                                                                        :message="form.error('country')"
                                                                                        class="mt-2 error"/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>City</label>
                                                                                <div class="form-group">
                                                                                    <input name="city" type="text"
                                                                                           class="form-control"
                                                                                           v-model="form.city">
                                                                                    <jet-input-error
                                                                                        :message="form.error('city')"
                                                                                        class="mt-2 error"/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>State</label>
                                                                                <div class="form-group">
                                                                                    <input name="state" type="text"
                                                                                           class="form-control"
                                                                                           v-model="form.state">
                                                                                    <jet-input-error
                                                                                        :message="form.error('state')"
                                                                                        class="mt-2 error"/>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                        <p class="py-0">Relation Information</p>
                                                                        <hr class="line pb-0 mb-0 my-0.5">
                                                                        <div class="row pt-2">
                                                                            <div class="col-3">
                                                                                <label>Relation</label>
                                                                                <div class="form-group">
                                                                                    <select class="form-control"
                                                                                            id="relation"
                                                                                            name="relation"
                                                                                            v-model="form.relation">
                                                                                        <option value=""></option>
                                                                                        <option
                                                                                            v-for="relation in data.relations"
                                                                                            :value="relation.value">
                                                                                            {{ relation.value }}
                                                                                        </option>

                                                                                    </select>
                                                                                    <jet-input-error
                                                                                        :message="form.error('relation')"
                                                                                        class="mt-2 error "/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>Relation Title</label>
                                                                                <div class="form-group">
                                                                                    <select class="form-control"
                                                                                            id="rel_title"
                                                                                            name="rel_title"
                                                                                            v-model="form.rel_title">
                                                                                        <option value=""></option>
                                                                                        <option
                                                                                            v-for="title in data.titles"
                                                                                            :value="title.value">
                                                                                            {{ title.value }}
                                                                                        </option>
                                                                                    </select>
                                                                                    <jet-input-error
                                                                                        :message="form.error('rel_title')"
                                                                                        class="mt-2 error "/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>Relation First Name</label>
                                                                                <div class="form-group">
                                                                                    <input type="text"
                                                                                           id="rel_first_name"
                                                                                           class="form-control"
                                                                                           name="rel_first_name"
                                                                                           placeholder=""
                                                                                           v-model="form.rel_first_name">
                                                                                    <jet-input-error
                                                                                        :message="form.error('rel_first_name')"
                                                                                        class="mt-2 error "/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>Relation Middle Name</label>
                                                                                <div class="form-group">
                                                                                    <input type="text"
                                                                                           id="rel_middle_name"
                                                                                           class="form-control"
                                                                                           name="rel_middle_name"
                                                                                           placeholder=""
                                                                                           v-model="form.rel_middle_name">
                                                                                    <jet-input-error
                                                                                        :message="form.error('rel_middle_name')"
                                                                                        class="mt-2 error "/>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <label>Relation Surname</label>
                                                                                <div class=" form-group">
                                                                                    <input type="text" id="rel_surname"
                                                                                           class="form-control"
                                                                                           name="rel_surname"
                                                                                           placeholder=""
                                                                                           v-model="form.rel_surname">
                                                                                    <jet-input-error
                                                                                        :message="form.error('rel_surname')"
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

                                            <hr class="line">
                                            <div class="row form-group"></div>
                                            <div class="col-12 px-0">
                                                <h4 class="card-title">Money Transfer</h4>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Supplier</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <select class="form-control" id="supplier" name="supplier"
                                                            @change="addCountry()"
                                                            v-model="form.supplier">
                                                        <option value=""></option>
                                                        <option v-for="supplier in data.suppliers"
                                                                :value="supplier.supplier_name">
                                                            {{ supplier.supplier_name }}
                                                        </option>
                                                    </select>
                                                    <jet-input-error :message="form.error('supplier')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Destination Country</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <select class="form-control" id="dst_country" name="dst_country"
                                                            @change="addRate()"
                                                            v-model="form.dst_country">
                                                        <option value=""></option>
                                                        <option v-for="country in destCountries"
                                                                :value="country.country">
                                                            {{ country.country_data.value }}
                                                        </option>
                                                    </select>
                                                    <jet-input-error :message="form.error('dst_country')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Type *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <select class="form-control" id="type" name="type"
                                                            data-toggle="modal" data-target="#accountAttach"
                                                            v-model="form.type" @click="bankAccount">
                                                        <option value=""></option>
                                                        <option v-for="type in data.types">{{ type.value }}</option>
                                                    </select>
                                                    <jet-input-error :message="form.error('type')" class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Date</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="date" name="date" id="date" class="form-control"
                                                           v-model="form.date">
                                                    <jet-input-error :message="form.error('date')" class="mt-2 error"/>
                                                </div>
                                            </div>

                                            <div class="row form-group" v-if="form.type == 'CASH'">
                                                <div class="col-md-3">
                                                    <label>Station *</label>
                                                </div>
                                                <div class="col-md-4 form-group">

                                                    <select class="form-control" id="collection_station"
                                                            name="collection_station"
                                                            v-model="form.collection_station">
                                                        <option value=""></option>
                                                        <option v-for="station in stations" :value="station.station">
                                                            {{ station.station }}
                                                        </option>
                                                    </select>
                                                    <jet-input-error :message="form.error('collection_station')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group"
                                                 v-if="form.type == 'BANK'">
                                                <div class="col-md-3">
                                                    <label>Bank *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <select class="form-control" id="bank" name="bank"
                                                            v-model="form.bank">
                                                        <option value=""></option>
                                                        <option v-for="bank in data.banks">{{ bank.value }}</option>
                                                    </select>
                                                    <jet-input-error :message="form.error('bank')" class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group" v-if="form.type == 'BANK'">
                                                <div class="col-md-3">
                                                    <label>Branch *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="branch" class="form-control"
                                                           name="branch" placeholder=""
                                                           v-model="form.branch">
                                                    <jet-input-error :message="form.error('branch')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group" v-if="form.type == 'BANK'">
                                                <div class="col-md-3">
                                                    <label>Sort code *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="sort_code" class="form-control"
                                                           name="sort_code" placeholder=""
                                                           v-model="form.sort_code">
                                                </div>
                                            </div>
                                            <div class="row form-group" v-if="form.type == 'BANK'">
                                                <div class="col-md-3">
                                                    <label>Account No *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="account" class="form-control"
                                                           name="phone" placeholder=""
                                                           v-model="form.account_no">
                                                    <jet-input-error :message="form.error('account_no')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Same Day</label>
                                                </div>
                                                <div class="col-md-6 form-group pb-0 mb-0">
                                                    <div
                                                        class="custom-control custom-switch custom-switch-success mr-2 mb-1">
                                                        <input v-if="form.same_day == 1" type="checkbox"
                                                               class="custom-control-input"
                                                               v-model="form.same_day"
                                                               checked id="customSwitch1">
                                                        <input v-else type="checkbox" class="custom-control-input"
                                                               v-model="form.same_day" id="customSwitch1">
                                                        <label class="custom-control-label" for="customSwitch1">
                                                            <span class="switch-icon-left"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr class="line">
                                            <div class="col-12 px-0">
                                                <h4 class="card-title">Amount</h4>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Rate *</label>
                                                </div>
                                                <div class="col-md-2 form-group">
                                                    <input type="text" id="rate" class="form-control"
                                                           name="rate" placeholder="" v-model="form.rate"
                                                           @keyup="calAmount('rate')">
                                                    <jet-input-error :message="form.error('rate')" class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Amount Sent *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="amount" class="form-control"
                                                           name="amount" placeholder=""
                                                           v-model="form.amount_sent"
                                                           @keyup="calAmount('amount_sent')">
                                                    <jet-input-error :message="form.error('amount_sent')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Amount Rs *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="amount_rs" class="form-control"
                                                           name="amount_rs" placeholder=""
                                                           v-model="form.amount_rs" @keyup="calAmount('amount_rs')">
                                                    <jet-input-error :message="form.error('amount_rs')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Inc Charge *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="inc_charge" class="form-control"
                                                           name="rate" placeholder=""
                                                           v-model="form.inc_charge"
                                                           v-on:keyup="calAmount('inc_charge')">
                                                    <jet-input-error :message="form.error('inc_charge')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group" v-if="form.same_day">
                                                <div class="col-md-3">
                                                    <label>Same Day Charge *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="same_day_charge"
                                                           @change="calAmount('same_day_charge')" class="form-control"
                                                           name="same_day_charge" placeholder=""
                                                           v-model="form.same_day_charge">
                                                    <jet-input-error :message="form.error('same_day_charge')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Total</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="total" class="form-control" readonly
                                                           name="total" placeholder="" v-bind:value="form.total">
                                                    <jet-input-error :message="form.error('total')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <hr class="line">
                                            <div class="col-12 px-0">
                                                <h4 class="card-title">Payment</h4>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Cash in office</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="cash_in_office" class="form-control"
                                                           name="cash_in_office" placeholder=""
                                                           v-model="form.cash_in_office">
                                                    <jet-input-error :message="form.error('cash_in_office')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Cash in bank</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="cash_in_bank" class="form-control"
                                                           name="cash_in_bank" placeholder=""
                                                           v-model="form.cash_in_bank">
                                                    <jet-input-error :message="form.error('cash_in_bank')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Bank tranfer</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="bank_tranfer" class="form-control"
                                                           name="bank_tranfer" placeholder=""
                                                           v-model="form.bank_tranfer">
                                                    <jet-input-error :message="form.error('bank_tranfer')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Cheque amount</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="cheque" class="form-control"
                                                           name="cheque" placeholder=""
                                                           v-model="form.cheque">
                                                    <jet-input-error :message="form.error('cheque')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div>
                                                <hr class="line my-2">
                                                <div class="row mb-n2">
                                                    <div class="col-10">
                                                        <h2 class="card-title mb-0 pt-1">Pins</h2>
                                                    </div>
                                                    <div class="col-2">
                                                        <div class="col form-group pr-0 pb-0.5">
                                                            <i class="bx bxs-plus-circle pt-1 primary float-right add-btn font-large-1"
                                                               @click="addPin">
                                                            </i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="invoice-product-details pb-1">
                                                    <form class="form invoice-item-repeater">
                                                        <div data-repeater-list="group-a">
                                                            <div class="col-md-6 col-lg-6 col-xl-6 col-12 px-0">
                                                                <div v-if="form.pins.length > 0"
                                                                     v-for="(pinss, index) in form.pins"
                                                                     class="input-group form-group d-flex position-relative mt-1 pr-md-0">
                                                                    <input type="text"
                                                                           class="form-control border-light-gray btn-height"
                                                                           v-model="pinss.pin"
                                                                           aria-describedby="basic-addon2">
                                                                    <div class="input-group-append">
                                                                        <label class="input-group-text search-btn"
                                                                               @click="deletePin(index)">
                                                                            <i class="bx bx-x"></i>
                                                                        </label>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                            </div>

                                            <hr class="line">
                                            <div class="col-12 px-0">
                                                <h4 class="card-title">Misc</h4>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Reason *</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <select class="form-control" id="reason" name="reason"
                                                            v-model="form.reason">
                                                        <option value=""></option>
                                                        <option v-for="reason in data.reasons" :value="reason.value">
                                                            {{ reason.value }}
                                                        </option>
                                                    </select>
                                                    <jet-input-error :message="form.error('reason')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Special Instructions</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <textarea class="form-control" id="special_instructions" rows="3"
                                                              name="special_instructions"
                                                              placeholder=""
                                                              v-model="form.special_instructions"></textarea>
                                                    <jet-input-error :message="form.error('special_instructions')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>


                                            <div class="col-sm-11 d-flex justify-content-start px-0">
                                                <button type="submit" class="btn btn-primary mr-1 mb-1"
                                                        v-if="form.processing" disabled>
                                                    <span class="spinner-border spinner-border-sm pb-0.5" role="status"
                                                          aria-hidden="true"></span>
                                                    <span class="">Saving...</span>
                                                </button>
                                                <button type="submit" class="btn btn-primary mr-1 mb-1" v-else
                                                        :disabled="form.processing">Save
                                                </button>

                                                <inertia-link :href="route('transfers.index')" type="button"
                                                              class="btn btn-light-secondary mr-1 mb-1">
                                                    Back
                                                </inertia-link>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="modal fade text-left w-100" id="attach-customer-modal" @click="serachData" tabindex="-1"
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
                                <input class="form-control my-0 py-1 lime-border" ref="search"
                                       name="customerQuery" v-model="cus_query" @change="customerSearch"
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
                            <section id="table-chechbox" v-if="customers.length > 0"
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
                                                               v-on:change="checkBox(customer)"
                                                               :checked="cus_id == customer.id">
                                                        {{
                                                            (customer.first_name ? " " +
                                                                customer.first_name : '') +
                                                            (customer.middle_name ? " " +
                                                                customer.middle_name : '') +
                                                            (customer.surname ? " " +
                                                                customer.surname : '')
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{ customer.mobile_no }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            customer.dob |
                                                                formatDate('dd/mm/yy')
                                                        }}
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </section>
                            <section v-if="customers.length < 1">
                                <div class="customer-flag d-block pb-1">
                                    <div class="row font-weight-bolder h4 text-dark d-flex justify-content-center">
                                        <img src="/img/search.png" alt="">
                                    </div>
                                    <div class="row font-weight-bolder h4 d-flex justify-content-center text-dark">
                                        Search customer to link this transaction
                                    </div>
                                    <div class="row text-dark text-lightslategray ">
                                        <div class="col-md-3"></div>
                                        <div class="col-md-6 text-center">
                                            Customer links allow you to manually add a
                                            customer to a transaction.
                                            You can search customer by
                                            ID, name, address and phone number.
                                        </div>
                                        <div class="col-md-3"></div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                    <div class="modal-footer border-0 " v-if="customers.length > 0">
                        <button type="button"
                                class="btn btn-light-secondary close-modal" @click="CancelModal"
                                data-dismiss="modal" ref="closeModal">
                            <i class="bx bx-x d-block d-sm-none close-modal"></i>
                            <span class="d-none d-sm-block close-modal">Close</span>
                        </button>
                        <button type="button" class="btn btn-primary ml-1"
                                @click="customerAttach()"
                                data-dismiss="modal">
                            <i class="bx bx-check d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Link</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!--                                            //iqbal-->
        <div class="modal fade text-left w-100" id="accountAttach" @click="serachBankAccount" tabindex="-1"
             role="dialog" aria-labelledby="myModalLabel16" aria-hidden="true">
            <div
                class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                role="document" @click="stopPropagation">
                <div class="modal-content">
                    <div class="modal-header justify-content-center border-0 pb-0">
                        <h4 class="modal-title">Link Account</h4>
                    </div>
                    <div class="modal-body px-2 h-100 overflow-hidden">
                        <div class="col-12 px-0 h-100">
<!--                            <div class="input-group md-form form-sm form-2 pl-0">-->
<!--                                <input class="form-control my-0 py-1 lime-border" ref="search"-->
<!--                                       name="customerQuery" v-model="cus_query" @change="AccountSearch"-->
<!--                                       type="text" placeholder="Search"-->
<!--                                       aria-label="Search">-->
<!--                                <div class="input-group-append">-->
<!--                                                                        <span-->
<!--                                                                            class="input-group-text lime lighten-2 search-btn"-->
<!--                                                                            @click="AccountSearch"-->
<!--                                                                            id="basic-text1"><svg-->
<!--                                                                            xmlns="http://www.w3.org/2000/svg"-->
<!--                                                                            width="24"-->
<!--                                                                            height="24"-->
<!--                                                                            viewBox="0 0 24 24"-->
<!--                                                                            fill="none"-->
<!--                                                                            stroke="currentColor"-->
<!--                                                                            stroke-width="2"-->
<!--                                                                            stroke-linecap="round"-->
<!--                                                                            stroke-linejoin="round"-->
<!--                                                                            class="feather feather-search feather-16 pb-0 mb-0 mt-0 customerSearch"><circle-->
<!--                                                                            cx="11"-->
<!--                                                                            cy="11"-->
<!--                                                                            r="8"></circle><line-->
<!--                                                                            x1="21"-->
<!--                                                                            y1="21"-->
<!--                                                                            x2="16.65"-->
<!--                                                                            y2="16.65"></line></svg>-->
<!--                                                                        </span>-->
<!--                                </div>-->
<!--                            </div>-->
                            <section id="table-chechbox" v-if="accounts.length > 0"
                                     class="h-100 overflow-hidden">
                                <div class="card mt-1 h-100 overflow-hidden">
                                    <div class="table-responsive">
                                        <div id="table-extended-chechbox_wrapper"
                                             class="dataTables_wrapper no-footer overflow-y-scroll h-100">
                                            <table id="table-extended-chechbox" v-if="bankTable"
                                                   class="table table-transparent dataTable no-footer"
                                                   role="grid">
                                                <thead>
                                                <tr>
                                                    <th>Account</th>
                                                    <th>Bank</th>
                                                    <th>Branch</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="account in accounts"
                                                    role="row">
                                                    <td>
                                                        <input type="checkbox"
                                                               id="checkinput"
                                                               class="dt-checkboxes mr-1"
                                                               v-on:change="checkAccBox(account)"
                                                               :checked="acc_id == account.id">
                                                        {{
                                                            account.account_no ? account.account_no : ''
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{ account.bank }}
                                                    </td>
                                                    <td>
                                                        {{ account.branch }}
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <table id="table-extended-chechbox" v-if="cashTable"
                                                   class="table table-transparent dataTable no-footer"
                                                   role="grid">
                                                <thead>
                                                <tr>
                                                    <th class="pl-6">Collection Station</th>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="account in accounts"
                                                    role="row">
                                                    <td>
                                                        <input type="checkbox"
                                                               id="checkinput"
                                                               class="dt-checkboxes mr-1"
                                                               v-on:change="checkAccBox(account)"
                                                               :checked="acc_id == account.id">
                                                        {{
                                                            account.collection_station ? account.collection_station : ''
                                                        }}
                                                    </td>

                                                </tr>
                                                </tbody>
                                            </table>


                                        </div>
                                    </div>

                                </div>
                            </section>
                            <section v-if="accounts.length < 1">
                                <div class="customer-flag d-block pb-1">
                                    <div class="row font-weight-bolder h4 text-dark d-flex justify-content-center">
                                        <img src="/img/search.png" alt="">
                                    </div>
                                    <div class="row font-weight-bolder h4 d-flex justify-content-center text-dark">
                                        Search customer to link this transaction
                                    </div>
                                    <div class="row text-dark text-lightslategray ">
                                        <div class="col-md-3"></div>
                                        <div class="col-md-6 text-center">
                                            Customer links allow you to manually add a
                                            customer to a transaction.
                                            You can search customer by
                                            ID, name, address and phone number.
                                        </div>
                                        <div class="col-md-3"></div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                    <div class="modal-footer border-0 " v-if="accounts.length > 0">
                        <button type="button"
                                class="btn btn-light-secondary close-modal" @click="CancelModal"
                                data-dismiss="modal" ref="closeModal">
                            <i class="bx bx-x d-block d-sm-none close-modal"></i>
                            <span class="d-none d-sm-block close-modal">Close</span>
                        </button>
                        <button type="button" class="btn btn-primary ml-1"
                                @click="accountAttach()"
                                data-dismiss="modal">
                            <i class="bx bx-check d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Link</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>


    </admin-layout>
</template>
<script>
import AdminLayout from "../../Layouts/AdminLayout";
import Label from "../../Jetstream/Label";
import JetInputError from './../../Jetstream/InputError'
import Beneficiary from "./Beneficiary";


export default {
    name: "Create",
    props: ["transfer", "data", "customerTransaction", "errors"],
    components: {
        Label,
        AdminLayout,
        JetInputError,
        Beneficiary
    },
    data() {
        return {
            update: false,
            form: this.$inertia.form({
                date: '',
                cust_title: '',
                cust_first_name: '',
                cust_middle_name: '',
                cust_surname: '',
                account_no: '',
                relation: '',
                type: '',
                amount_sent: '',
                cheque: '',
                rate: '',
                inc_charge: parseFloat(0).toFixed(2),
                bank: '',
                branch: '',
                amount_rs: '',
                sort_code: '',
                collection_station: '',
                bank_tranfer: '',
                same_day: false,
                same_day_charge: parseFloat(0).toFixed(2),
                total: parseFloat(0).toFixed(2),
                reason: '',
                special_instructions: '',
                customer_id: '',
                supplier: '',
                dst_country: '',
                cash_in_office: '',
                cash_in_bank: '',
                beneficiary_id: '',
                pins: [{'id': null, 'pin': ''}]
            }),

            customers: [],
            accounts: [],
            receivers: [],
            selected_customer: {},
            selected_account: {},
            cus_id: '',
            acc_id: '',
            cus_query: '',
            supplier_name: '',
            destCountries: [],
            stations: [],
            supplier_id: '',
            bankTable: false,
            cashTable: false

        }

    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + (this.transfer ? " - Edit Transfer" : " - Create Transfer");
    },
    mounted() {
        console.log(this.data, 'supplier')
        if (this.customerTransaction) {
            this.selected_customer = this.customerTransaction
            this.form.cust_title = this.customerTransaction.title;
            this.form.cust_first_name = this.customerTransaction.first_name;
            this.form.cust_middle_name = this.customerTransaction.middle_name;
            this.form.cust_surname = this.customerTransaction.surname;
            this.form.customer_id = this.customerTransaction.id;
            this.receiverSearch();
        }

        if (this.transfer) {
            this.selected_customer = this.transfer.customer;
            this.receiverSearch();
            this.update = true;
            let data = this.transfer;
            data['pins'] = this.transfer.customer_pins;
            data['same_day'] = this.transfer.nxt_day ? this.transfer.nxt_day : false;
            data['same_day_charge'] = this.transfer.nxt_day_charge ? this.transfer.nxt_day_charge : '';
            Object.assign(data, {
                '_method': 'PUT',
            });

            this.form = this.$inertia.form(data);

            // console.log(this.form.);
            this.form.cust_title = this.transfer.customer.title;
            this.form.cust_first_name = this.transfer.customer.first_name;
            this.form.cust_middle_name = this.transfer.customer.middle_name;
            this.form.cust_surname = this.transfer.customer.surname;
            this.form.customer_id = this.transfer.customer.id;
            var split = this.transfer.date.split(' ');
            this.form.date = split[0];
            this.form.same_day = this.transfer.nxt_day ? true : false;
            this.form.same_day_charge = this.transfer.nxt_day_charge;
            this.form.total = parseFloat(this.transfer.amount_sent) + parseFloat(this.transfer.inc_charge ? this.transfer.inc_charge : 0) + (this.transfer.nxt_day_charge ? parseFloat(this.transfer.nxt_day_charge) : 0);
            this.editCountry(this.form.supplier);
            this.editStation(this.form.supplier);

            if (this.transfer.type === 'CASH') {
                this.form.type = 'CASH';
                this.data.suppliers.push({'supplier_name': this.transfer.supplier});
            } else if (this.transfer.type === 'BANK') {
                this.form.type = 'BANK';
                this.data.suppliers.push({'supplier_name': this.transfer.supplier});
            }
        } else {
            var date = new Date();
            var currentDate = date.toISOString().slice(0, 10);
            this.form.date = currentDate;
        }

    },
    computed: {
        sameDayCharge() {
            return this.form.same_day_charge
        },
        incCharge() {
            return this.form.inc_charge
        },
        firstName() {
            return this.form.cust_first_name;
        },
        amountSent() {
            return this.form.amount_sent;
        }

    },
    watch: {
        sameDayCharge: function (val) {
            this.form.total = (parseFloat(this.form.amount_sent ? this.form.amount_sent : 0) + parseFloat(this.form.inc_charge ? this.form.inc_charge : 0) + parseFloat(this.form.same_day_charge ? this.form.same_day_charge : 0)).toFixed(2);
        },
        incCharge: function (val) {
            this.form.total = (parseFloat(this.form.amount_sent ? this.form.amount_sent : 0) + parseFloat(this.form.inc_charge ? this.form.inc_charge : 0) + parseFloat(this.form.same_day_charge ? this.form.same_day_charge : 0)).toFixed(2);
        },
        amountSent: function (val) {
            this.form.total = (parseFloat(this.form.amount_sent ? this.form.amount_sent : 0) + parseFloat(this.form.inc_charge ? this.form.inc_charge : 0) + parseFloat(this.form.same_day_charge ? this.form.same_day_charge : 0)).toFixed(2);
        }
    },
    methods: {
        bankAccount() {

            if (this.form.type == 'BANK') {
                this.cashTable = false;
                this.bankTable = true;
            }
            if (this.form.type == 'CASH') {
                this.bankTable = false;
                this.cashTable = true;
            }

            axios.get('/search/bank', {
                params: {
                    beneficiary_id: this.form.beneficiary_id,
                    type: this.form.type
                }
            }).then(response => {

                this.accounts = response.data
                console.log(this.accounts, 'accounts');

                // this.form.bank = response.data.bank;
                // this.form.bank = response.data.bank;
                // this.form.branch = response.data.branch;
                // this.form.sort_code = response.data.sort_code;
                // this.form.account_no = response.data.account_no;
            })

            // console.log(this.form.beneficiary_id)
            // this.form.beneficiary_id
            // console.log(this.receivers, 'dhhuuh');

        },
        addPin() {
            this.form.pins.push({
                'id': null,
                'pin': '',
                'tran_id': this.transfer?.id,
                'cust_id': this.transfer?.customer_id
            });
        },
        deletePin(index) {
            this.form.pins.splice(index, 1);
        },
        addRate() {
            axios.get('/search/rate', {
                params: {
                    supplier_name: this.form.supplier,
                    dst_country: this.form.dst_country
                }
            }).then(response => {
                this.form.rate = response.data;
            })
        },
        editCountry(supplier) {
            axios.get('/search/supplier', {
                params: {
                    supplier_name: supplier,
                }
            }).then(response => {
                this.destCountries = response.data;
            })
        },
        async editStation(supplier) {
            var obj = this;
            await axios.get('/collections', {
                params: {
                    supplier_id: supplier,
                }
            }).then(response => {
                this.stations = response.data;
            }).finally(response => {
                if (this.stations.length < 1) {
                    this.stations = this.data.stations;
                }
                obj.stations.forEach(function (item) {
                    if (item.station === obj.form.collection_station) {
                        obj.form.collection_station = item.station;
                    }
                });
            })
        },
        addCountry() {
            axios.get('/search/supplier', {
                params: {
                    supplier_name: this.form.supplier,
                }
            }).then(response => {
                this.destCountries = response.data;
            })

            axios.get('/collections', {
                params: {
                    supplier_id: this.form.supplier,
                }
            }).then(response => {
                this.stations = response.data;
            })
        },

        beneficiaryData(beneficiary_id) {
            this.form.beneficiary_id = beneficiary_id
        },
        beneficiarySubmition() {
            this.receiver_form.receiver_customer_id = this.selected_customer.id;

        },
        submit() {
            if (this.update) {
                this.form.post(route('transfers.update', this.transfer.id))
            } else {

                this.form.post('/transfers')
            }
        },

        addCheque() {
            this.form.cheques.push({'id': '', 'cheque_no': '', 'bank_name': '', 'amount': '', 'chq_date': ''});
        },
        deleteCheque(index) {
            this.form.cheques.splice(index, 1);
        },
        checkAccBox(account) {
            this.acc_id = account.id;
            this.selected_account = account;
        },
        checkBox(customer) {
            this.cus_id = customer.id;
            this.selected_customer = customer;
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

        // AccountSearch() {
        //     axios.get('/account/search', {
        //         params: {
        //             cus_query: this.cus_query,
        //         }
        //     }).then(response => {
        //         this.customers = response.data
        //     })
        // },
        //irfan search
        customerAttach() {
            this.form.cust_title = this.selected_customer.title;
            this.form.cust_first_name = this.selected_customer.first_name;
            this.form.cust_middle_name = this.selected_customer.middle_name;
            this.form.cust_surname = this.selected_customer.surname;
            this.form.customer_id = this.selected_customer.id;
            this.$refs.closeModal.click();
            this.searchInstruction = false;
            this.receiverSearch();

        },
        accountAttach() {

            axios.get('/search-beneficiary-account', {
                params: {
                    selected_account: this.selected_account.id,
                }
            }).then(response => {

              console.log(response)
                this.$refs.closeModal.click();
              if(response.data.type == 'BANK')
              {
                  this.form.bank = response.data.bank;
                  this.form.branch = response.data.branch;
                  this.form.sort_code = response.data.sort_code;
                  this.form.account_no = response.data.account_no;
              }
              else{
                  this.form.collection_station = response.data.collection_station;
              }


            })
        },


        receiverSearch() {
            // if (this.customerTransaction) {
            //     this.selected_customer.id = this.customerTransaction.id
            // }

            axios.get('/search-receiver', {
                params: {
                    selected_customer: this.selected_customer.id,
                }
            }).then(response => {
                this.receivers = response.data;

                console.log(this.receivers);
            })
        },
        serachData() {
            this.customers = [];
            this.cus_query = '';
        },

        serachBankAccount() {
            this.accounts = [];
            this.cus_query = '';
        },
        CancelModal() {
            var obj = this;
            this.$refs.closeModal.click();
            setTimeout(function () {
                obj.customers = [];
            }, 2000)
            this.cus_id = ''
            this.cus_query = ''
            this.customers = [];
        },
        calAmount(type) {

            if (type == 'rate') {
                let rs_amount = (this.form.amount_sent ? this.form.amount_sent : 0) * (this.form.rate ? this.form.rate : 1);
                let rsAmount = rs_amount.toFixed(2);
                this.form.amount_rs = rsAmount;
                this.form.amount_sent = ((this.form.amount_rs ? this.form.amount_rs : 0) / (this.form.rate ? this.form.rate : 1)).toFixed(2);
            }
            if (type == 'amount_sent') {
                let rs_amount = (this.form.amount_sent ? this.form.amount_sent : 0) * (this.form.rate ? this.form.rate : 1);
                let rsAmount = rs_amount.toFixed(2);
                this.form.amount_rs = rsAmount;
            }
            if (type == 'amount_rs') {
                this.form.amount_sent = ((this.form.amount_rs ? this.form.amount_rs : 0) / (this.form.rate ? this.form.rate : 1)).toFixed(2);
            }
            this.form.total = '';
            this.form.total = (parseFloat(this.form.amount_sent ? this.form.amount_sent : 0) + parseFloat(this.form.inc_charge ? this.form.inc_charge : 0) + parseFloat(this.form.same_day_charge ? this.form.same_day_charge : 0)).toFixed(2);
        },
        formatDate(date) {
            return moment(date).format('DD/MM/YYYY')
        },
        stopPropagation(e) {
            if (!($(e.target)).hasClass('close-modal')) {
                this.cus_id = ''
                e.stopPropagation();
            }
        },


        focus() {
            var obj = this;
            obj.$nextTick(function () {
                setTimeout(function () {
                    obj.$refs.search.focus()
                }, 500)
            })
        }

    },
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
    padding-top: 12px !important;
    padding-bottom: 12px !important;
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

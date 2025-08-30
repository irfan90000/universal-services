<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header pb-0 mb-0">
                                <h4 v-if="supplier" class="card-title">Edit Supplier</h4>
                                <h4 v-else class="card-title">Add Supplier</h4>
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
                            <div class="px-2 pb-1">
                                <hr class="line">
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <form @submit.prevent="submit" class="form form-horizontal">
                                        <div class="form-body">
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Supplier Name *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="supplier_name"
                                                           v-model.lazy="form.supplier_name"
                                                           class="form-control"
                                                           name="supplier_name" placeholder="">
                                                    <jet-input-error :message="form.error('supplier_name')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Address 1</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="address1" v-model.lazy="form.address1"
                                                           class="form-control"
                                                           name="address1" placeholder="">
                                                    <jet-input-error :message="form.error('address1')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Address 2</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="address2" v-model.lazy="form.address2"
                                                           class="form-control"
                                                           name="address2" placeholder="">
                                                    <jet-input-error :message="form.error('address2')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Town</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="town" v-model.lazy="form.town"
                                                           class="form-control"
                                                           name="town" placeholder="">
                                                    <jet-input-error :message="form.error('town')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>County</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="county" v-model.lazy="form.county"
                                                           class="form-control"
                                                           name="county" placeholder="">
                                                    <jet-input-error :message="form.error('county')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Postcode</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="postcode" v-model.lazy="form.postcode"
                                                           class="form-control"
                                                           name="postcode" placeholder="">
                                                    <jet-input-error :message="form.error('postcode')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Email</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="email" v-model.lazy="form.email"
                                                           class="form-control"
                                                           name="email" placeholder="">
                                                    <jet-input-error :message="form.error('email')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Phone 1</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="tel1" v-model.lazy="form.tel1"
                                                           class="form-control"
                                                           name="tel1" placeholder="">
                                                    <jet-input-error :message="form.error('tel1')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Phone 2</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="tel2" v-model.lazy="form.tel2"
                                                           class="form-control"
                                                           name="tel2" placeholder="">
                                                    <jet-input-error :message="form.error('tel2')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Type</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <select class="form-control" v-model.lazy="form.type" id="type">
                                                        <option v-for="supplierType in supplierTpyes"
                                                                :value="supplierType.value">
                                                            {{supplierType.value}}
                                                        </option>
                                                    </select>

                                                    <jet-input-error :message="form.error('type')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>status</label>
                                                </div>
                                                <div class="col-md-6 form-group pb-0 mb-0">
                                                    <div
                                                        class="custom-control custom-switch custom-switch-success mr-2 mb-1">
                                                        <input v-if="form.active == 1" type="checkbox"
                                                               class="custom-control-input"
                                                               v-model="form.active"
                                                               checked id="customSwitch1">
                                                        <input v-else type="checkbox" class="custom-control-input"
                                                               v-model="form.active" id="customSwitch1">
                                                        <label class="custom-control-label" for="customSwitch1">
                                                            <span class="switch-icon-left"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr data-v-0ce5e168="" class="line">
                                            <div data-v-0ce5e168="" class="col-12 px-0">
                                                <h4 data-v-0ce5e168="" class="card-title">Bank</h4>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Account Number</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="acc" v-model.lazy="form.acc"
                                                           class="form-control"
                                                           name="acc" placeholder="">
                                                    <jet-input-error :message="form.error('acc')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Sortcode</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="sort" v-model.lazy="form.sort"
                                                           class="form-control"
                                                           name="sort" placeholder="">
                                                    <jet-input-error :message="form.error('sort')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="col-sm-11 d-flex justify-content-start px-0">
                                                <button type="submit" class="btn btn-primary mr-1 mb-1"
                                                        v-if="form.processing" disabled>
                                                    <span class="spinner-border spinner-border-sm pb-0.5" role="status"
                                                          aria-hidden="true"></span>
                                                    <span class="">Saving...</span>
                                                </button>
                                                <button type="submit" class="btn btn-primary mr-1 mb-1"  v-else>
                                                    Save
                                                </button>
                                                <inertia-link :href="route('suppliers.index')" type="button"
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
    </admin-layout>
</template>
<script>
    import AdminLayout from "../../Layouts/AdminLayout";
    import Label from "../../Jetstream/Label";
    import JetInputError from './../../Jetstream/InputError';
    import RightBar from "../../admin/RightBar";

    export default {
        name: "Create",
        props: ["supplier", "supplierTpyes", "errors"],

        components: {
            Label,
            AdminLayout,
            JetInputError,
            RightBar
        },
        data() {
            return {
                form: this.$inertia.form({
                    'id': '',
                    'supplier_name': '',
                    'address1': '',
                    'address2': '',
                    'town': '',
                    'county': '',
                    'postcode': '',
                    'tel1': '',
                    'tel2': '',
                    'email': '',
                    'type': '',
                    'acc': '',
                    'sort': '',
                    'active': false
                })
            }
        },
        beforeMount() {
            document.title = process.env.MIX_APP_NAME + (this.supplier ? " - Edit Supplier" : " - Create Supplier");
            if (this.supplier) {
                this.update = true;
                let data = this.supplier;
                Object.assign(data, {
                    '_method': 'PUT',
                });
                this.form = this.$inertia.form(data);
            }
        },
        methods: {
            submit() {
                if (this.update) {
                    this.form.post(route('suppliers.update', this.supplier.id))
                } else {
                    this.form.post('/suppliers');
                }
            },

        }
    }
</script>

<style scoped>

    .line {
        border-top: 1px dashed #C7CFD6;
        width: 100%;
    }

    .error {
        margin-top: 0px !important;
    }

</style>

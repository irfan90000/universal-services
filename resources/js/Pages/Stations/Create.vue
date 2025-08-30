<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header pb-0 mb-0">
                                <h4 v-if="station" class="card-title">Edit Collection Station</h4>
                                <h4 v-else class="card-title">Add Collection Station</h4>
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
                                                    <label>Supplier</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <select class="form-control" name="supplier_id"
                                                            v-model.lazy="form.supplier_id" id="supplier_id">
                                                        <option v-for="supplier in suppliers" :value="supplier.id">
                                                            {{supplier.supplier_name}}
                                                        </option>
                                                    </select>
                                                    <jet-input-error :message="form.error('supplier_id')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Station</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="station" v-model.lazy="form.station"
                                                           class="form-control"
                                                           name="station" placeholder="">
                                                    <jet-input-error :message="form.error('station')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Name</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="name" v-model.lazy="form.name"
                                                           class="form-control"
                                                           name="name" placeholder="">
                                                    <jet-input-error :message="form.error('name')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Address 1</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="address1" v-model.lazy="form.address_line1"
                                                           class="form-control"
                                                           name="address1" placeholder="">
                                                    <jet-input-error :message="form.error('address_line1')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Address 2</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="address2" v-model.lazy="form.address_line2"
                                                           class="form-control"
                                                           name="address2" placeholder="">
                                                    <jet-input-error :message="form.error('address_line2')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Address 3</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="address3" v-model.lazy="form.address_line3"
                                                           class="form-control"
                                                           name="address3" placeholder="">
                                                    <jet-input-error :message="form.error('address_line3')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Phone 1</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="phone1" v-model.lazy="form.phone1"
                                                           class="form-control"
                                                           name="phone1" placeholder="">
                                                    <jet-input-error :message="form.error('phone1')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Phone 2</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="phone2" v-model.lazy="form.phone2"
                                                           class="form-control"
                                                           name="phone2" placeholder="">
                                                    <jet-input-error :message="form.error('phone2')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="col-sm-11 d-flex justify-content-start px-0">
                                                <button class="btn btn-primary mr-1 mb-1" :disabled="form.processing">
                                                    Save
                                                </button>
                                                <inertia-link :href="route('stations.index')" type="button"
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
    import JetInputError from './../../Jetstream/InputError'
    import RightBar from "../../admin/RightBar";

    export default {
        name: "Craete",
        props: {
            suppliers: Array,
            station: Object
        },
        components: {
            Label,
            AdminLayout,
            JetInputError,
            RightBar
        },
        data() {
            return {
                form: this.$inertia.form({
                    'supplier_id': '',
                    'station': '',
                    'name': '',
                    'address_line1': '',
                    'address_line2': '',
                    'address_line3': '',
                    'phone1': '',
                    'phone2': '',
                })
            }
        },
        beforeMount() {
            document.title = process.env.MIX_APP_NAME + (this.station ? " - Edit Station" : " - Create Station");
            if (this.station) {
                this.update = true;
                let data = this.station;
                Object.assign(data, {
                    '_method': 'PUT',
                    'supplier_id': this.station.supplier_id
                });

                this.form = this.$inertia.form(data);
            }
        },
        methods: {
            submit() {
                if (this.update) {
                    this.form.post(route('stations.update', this.station.id))
                } else {
                    this.form.post('/stations');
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

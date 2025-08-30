<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row match-height">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header pb-0 mb-0">
                                <h4 class="card-title" v-if="rate">Edit Supplier Rate</h4>
                                <h4 class="card-title" v-else>Add Supplier Rate</h4>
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
                                                    <label>Rate *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="rate" v-model="form.rate"
                                                           class="form-control"
                                                           name="rate">
                                                    <jet-input-error :message="form.error('rate')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Supplier *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <select class="form-control" v-model="form.supplier_id"
                                                            id="supplier">
                                                        <option v-for="supplier in data.suppliers"
                                                                :value="supplier.id">
                                                            {{ supplier.supplier_name }}
                                                        </option>
                                                    </select>

                                                    <jet-input-error :message="form.error('supplier_id')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Country *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <select class="form-control" v-model="form.country"
                                                            id="country">
                                                        <option v-for="country in data.countries"
                                                                :value="country.slug">
                                                            {{ country.value.split(',')[0] }}
                                                        </option>
                                                    </select>

                                                    <jet-input-error :message="form.error('country')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Currency *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <select class="form-control" v-model.lazy="form.currency"
                                                            id="type">
                                                        <option v-for="currency in data.currencies"
                                                                :value="currency.slug">
                                                            {{ currency.value.split(',')[0] }}
                                                        </option>
                                                    </select>

                                                    <jet-input-error :message="form.error('currency')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="col-sm-11 d-flex justify-content-start px-0">
                                                <button type="submit" class="btn btn-primary mr-1 mb-1"
                                                        :disabled="form.processing">Save
                                                </button>
                                                <inertia-link :href="route('rates.index')" type="button"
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

export default {
    name: "Create",
    props: ['data', 'rate'],
    components: {
        Label,
        AdminLayout,
        JetInputError,
    },
    data() {
        return {
            form: this.$inertia.form({
                'rate': '',
                'country': '',
                'supplier_id': '',
                'currency': '',
                'rateForm': 1
            })
        }
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Create Rate";
    },
    mounted() {
        if (this.rate) {
            this.update = true;
            let data = this.rate;
            Object.assign(data, {
                '_method': 'PUT',
                'rateForm':1
            });
            this.form = this.$inertia.form(data)
        }
    },
    methods: {
        submit() {
            if (this.update) {

                this.form.post(route('rates.update', this.rate.id))
            } else {

                this.form.rateForm = 1
                this.form.post('/rates');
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

.image-card {
    border: 1px solid #d2d6dc;
    border-radius: 0px !important;
}

.image {
    width: auto !important;
    height: 89px !important;
}

.error {
    margin-top: 0px !important;
}


</style>

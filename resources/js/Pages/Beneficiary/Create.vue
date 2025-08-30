<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row match-height">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Add Beneficiary</h4>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <form @submit.prevent="submit" class="form form-horizontal">
                                        <div class="form-body">
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Title</label>
                                                </div>
                                                <div class="col-md-6 form-group">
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
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>First Name*</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input name="first_name" type="text" class="form-control"
                                                           v-model="form.first_name">
                                                    <jet-input-error
                                                        :message="form.error('first_name')"
                                                        class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Middle Name</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input name="middle_name" type="text" class="form-control"
                                                           v-model="form.middle_name">
                                                    <jet-input-error
                                                        :message="form.error('middle_name')"
                                                        class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Surname</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input name="surname" type="text" class="form-control"
                                                           v-model="form.surname">
                                                    <jet-input-error :message="form.error('surname')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Date of Birth</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input name="dob" type="text" class="form-control"
                                                           v-model="form.dob"
                                                           placeholder="01 Aug 2000"
                                                           data-date-format="DD MMMM YYYY">
                                                    <jet-input-error :message="form.error('dob')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>


                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Place of Birth</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="pob" v-model="form.pob"
                                                           class="form-control"
                                                           name="pob">
                                                    <jet-input-error :message="form.error('pob')" class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Phone</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input name="phone" type="text" class="form-control"
                                                           v-model="form.phone">
                                                    <jet-input-error :message="form.error('phone')" class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Email</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input name="email" type="text" class="form-control"
                                                           v-model="form.email">
                                                    <jet-input-error :message="form.error('email')" class="mt-2 error"/>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>City</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="city" v-model="form.city"
                                                           class="form-control"
                                                           name="city" placeholder="">
                                                    <jet-input-error :message="form.error('city')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>State</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="state" v-model="form.state"
                                                           class="form-control"
                                                           name="state" placeholder="">
                                                    <jet-input-error :message="form.error('state')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Country</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <div class="form-group">
                                                        <select class="form-control" id="country" name="country"
                                                                v-model="form.country">
                                                            <option value=""></option>
                                                            <option v-for="country in data.countries"
                                                                    :value="country.value">{{ country.value }}
                                                            </option>
                                                        </select>
                                                        <jet-input-error :message="form.error('country')"
                                                                         class="mt-2 error"/>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="py-0">Relation Information</p>
                                            <hr class="line pb-0 mb-0 my-0.5">
                                            <div class="row form-group pt-3">
                                                <div class="col-md-3">
                                                    <label>Relation</label>
                                                </div>
                                                <div class="col-md-6 form-group">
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

                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Relation Title</label>
                                                </div>
                                                <div class="col-md-6 form-group">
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


                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Relation First Name</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="rel_first_name" class="form-control"
                                                           name="rel_first_name" placeholder=""
                                                           v-model="form.rel_first_name">

                                                    <jet-input-error :message="form.error('rel_first_name')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Relation Middle Name</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="rel_middle_name" class="form-control"
                                                           name="rel_middle_name" placeholder=""
                                                           v-model="form.rel_middle_name">
                                                    <jet-input-error :message="form.error('rel_middle_name')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Relation Surname</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="rel_surname" class="form-control"
                                                           name="rel_surname" placeholder=""
                                                           v-model="form.rel_surname">
                                                    <jet-input-error :message="form.error('rel_surname')"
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
                                                <button type="submit" class="btn btn-primary mr-1 mb-1" v-else>
                                                    Save
                                                </button>
                                                <inertia-link :href="route('customers.index')" type="button"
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
    props: ['customer', 'beneficiary', 'data'],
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
                country: '',
                city: '',
                state: '',
                phone: '',
                email: '',
                relation: '',
                rel_title: '',
                rel_first_name: '',
                rel_middle_name: '',
                rel_surname: '',
                customer_id: '',
                dob: '',
                pob: ''
            }),
        }
    },
    mounted() {
        // this.form.customer_id = this.customer.id
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Create Beneficiary";

        if (this.beneficiary) {
            // console.log(this.form.dob = moment(this.beneficiary.dob).format('DD MMM YYYY'));
            this.update = true;
            let data = this.beneficiary;

            console.log(this.beneficiary.dob,'dob')


            Object.assign(data, {
                '_method': 'PUT',
                'dob': this.beneficiary.dob ? moment(this.beneficiary.dob).format('DD MMM YYYY') : ''
            })
            // if (data.dob) {
            //     this.form.dob = moment(data.dob).format('DD MMM YYYY');
            // } else {
            //     this.form.dob = '';
            // }

            this.form = this.$inertia.form(data);
        }
    },
    methods: {
        submit() {
            if (this.update) {
                this.form.post(route('beneficiaries.update', this.beneficiary.id))
            } else {
                this.form.customer_id = this.customer.id
                this.form.post('/beneficiaries').then((response) => {
                    console.log(response);
                    if (Object.keys(this.$inertia.page.props.errors).length === 0) {
                    }
                });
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

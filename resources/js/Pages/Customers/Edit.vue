<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row match-height">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header pb-0 mb-0">
                                <h1 class="card-title">Edit Customer</h1>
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
                                                    <label>Title</label>
                                                </div>
                                                <div class="col-md-2 form-group">
                                                    <select class="form-control" v-model="form.title" id="title">
                                                        <option v-for="title in titles" :value="title.value">
                                                            {{title.value}}
                                                        </option>
                                                    </select>
                                                    <jet-input-error :message="form.error('title')" class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group ">
                                                <div class="col-md-3">
                                                    <label>First Name *</label>
                                                </div>
                                                <div class="col-md-6 form-group ">
                                                    <input type="text" v-model.lazy="form.first_name"
                                                           class="form-control"
                                                           placeholder="">
                                                    <jet-input-error :message="form.error('first_name')"
                                                                     class="mt-2 error "/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Middle Name</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="middle-name" v-model.lazy="form.middle_name"
                                                           class="form-control"
                                                           name="middle_name" placeholder="">
                                                    <jet-input-error :message="form.error('middle_name')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Surname</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="surname" v-model.lazy="form.surname"
                                                           class="form-control"
                                                           name="surname" placeholder="">
                                                    <jet-input-error :message="form.error('surname')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Date of birth</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="date-of-birth" v-model.lazy="form.dob"
                                                           class="form-control"
                                                           name="dob" placeholder="">
                                                    <jet-input-error :message="form.error('dob')" class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <hr class="line ">
                                            <div class="col-12 px-0">
                                                <h4 class="card-title">Contact Info</h4>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Mobile</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="mobile-no" v-model.lazy="form.mobile_no"
                                                           class="form-control"
                                                           name="mobile_no" placeholder="">
                                                    <jet-input-error :message="form.error('mobile_no')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Home Phone</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="home_no" v-model.lazy="form.home_no"
                                                           class="form-control"
                                                           name="" placeholder="">
                                                    <jet-input-error :message="form.error('home_no')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Work Phone</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="work-no" v-model.lazy="form.work_no"
                                                           class="form-control"
                                                           name="work_no" placeholder="">
                                                    <jet-input-error :message="form.error('work_no')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Email</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="email" id="email-id" v-model.lazy="form.email_address"
                                                           class="form-control"
                                                           name="email_address" placeholder="">
                                                    <jet-input-error :message="form.error('email_address')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>

                                            <hr class="line">
                                            <div class="row form-group"></div>
                                            <div class="col-12 px-0">
                                                <h4 class="card-title">Address</h4>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>House Number</label>
                                                </div>
                                                <div class="col-md-2 form-group">
                                                    <input type="text" id="house-no" v-model.lazy="form.house_no"
                                                           class="form-control"
                                                           name="house_no" placeholder="">
                                                    <jet-input-error :message="form.error('house_no')"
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
                                                    <input type="text" id="Address2" v-model.lazy="form.address2"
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
                                                    <jet-input-error :message="form.error('town')" class="mt-2 error"/>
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
                                                <div class="col-md-4 form-group">
                                                    <input type="text" id="post-code" v-model.lazy="form.post_code"
                                                           class="form-control"
                                                           name="" placeholder="">
                                                    <jet-input-error :message="form.error('post_code')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <hr class="line">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h4 class="card-title">Documents</h4>
                                                </div>
                                                <div class="col-xl-3 col-md-6 col-sm-12 ">
                                                    <div class="">
                                                        <div class="card-header pb-1">
                                                            <h1 class="card-title text-center">License</h1>
                                                        </div>
                                                        <div class="card-content image-card">
                                                            <div class="card-body pb-0 mb-0 px-1">
                                                                <div class="card pt-1 mb-1 image-border">
                                                                    <img class="image"
                                                                         id="image_path1"
                                                                         :src="this.customer.image_path1 ? this.customer.image_path1 :'/img/license.png'"/>
                                                                    <input type="file"
                                                                           @change="preview_image('image_path1')"
                                                                           id="license-upload"
                                                                           style="display:none"/>
                                                                    <label for="license-upload"
                                                                           class="btn btn-light-secondary btn-block mt-1 small">
                                                                        Add License
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-6 col-sm-12 ">
                                                    <div class="">
                                                        <div class="card-header pb-1">
                                                            <h1 class="card-title text-center">Passport</h1>
                                                        </div>
                                                        <div class="card-content image-card">
                                                            <div class="card-body pb-0 mb-0 px-1">
                                                                <div class="card pt-1 mb-1  image-border ">
                                                                    <img class="image"
                                                                         id="image_path2"
                                                                         :src="this.customer.image_path2 ? this.customer.image_path2 :'/img/passport.png'"/>
                                                                    <input type="file"
                                                                           @change="preview_image('image_path2')"
                                                                           id="passport-upload"
                                                                           style="display:none"/>
                                                                    <label for="passport-upload"
                                                                           class="btn btn-light-secondary btn-block mt-1">
                                                                        Add Passport
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-6 col-sm-12 ">
                                                    <div class="">
                                                        <div class="card-header pb-1">
                                                            <h1 class="card-title text-center">ID Card</h1>
                                                        </div>
                                                        <div class="card-content image-card">
                                                            <div class="card-body pb-0 mb-0 px-1">
                                                                <div class="card pt-1 mb-1  image-border">
                                                                    <img class="image"
                                                                         id="image_path3"
                                                                         :src="this.customer.image_path3 ? this.customer.image_path3 :'/img/idcard.png'"/>
                                                                    <input type="file"
                                                                           @change="preview_image('image_path3')"
                                                                           id="idcard-upload"
                                                                           style="display:none"/>
                                                                    <label for="idcard-upload"
                                                                           class="btn btn-light-secondary btn-block mt-1">
                                                                        Add Id Card
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-6 col-sm-12 ">
                                                    <div class="">
                                                        <div class="card-header pb-1">
                                                            <h1 class="card-title text-center">Bill</h1>
                                                        </div>
                                                        <div class="card-content image-card">
                                                            <div class="card-body pb-0 mb-0 px-1">
                                                                <div class="card pt-1 mb-1  image-border">
                                                                    <img class="image"
                                                                         id="image_path4"
                                                                         :src="this.customer.image_path4 ? this.customer.image_path4 :'/img/bill.png'"/>
                                                                    <input type="file"
                                                                           @change="preview_image('image_path4')"
                                                                           id="bill-upload"
                                                                           style="display:none"/>
                                                                    <label for="bill-upload"
                                                                           class="btn btn-light-secondary btn-block mt-1 ">
                                                                        Add Bill
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="line my-2">
                                            <div class="col-12 px-0">
                                                <h4 class="card-title">General</h4>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Customer Rating</label>
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <select class="form-control" v-model.lazy="form.status" id="status"
                                                            name="status">
                                                        <option value="excellent">Excellent</option>
                                                        <option value="good">Good</option>
                                                        <option value="bad">Bad</option>
                                                    </select>
                                                    <jet-input-error :message="form.error('status')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Comments</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <textarea class="form-control no-resize" id="notes"
                                                              v-model.lazy="form.notes" name="notes" rows="3"
                                                              placeholder=""></textarea>
                                                    <jet-input-error :message="form.error('notes')" class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="col-sm-11 d-flex justify-content-start px-0">
                                                <button type="submit" class="btn btn-primary mr-1 mb-1"
                                                        v-if="form.processing" disabled>
                                                    <span class="spinner-border spinner-border-sm pb-0.5" role="status"
                                                          aria-hidden="true"></span>
                                                    <span class="">Saving...</span>
                                                </button>

                                                <button type="submit" class="btn btn-primary mr-1 mb-1" v-else>Save
                                                </button>
                                                <inertia-link :href="route('customers.index')" type="reset"
                                                              class="btn btn-light-secondary mr-1 mb-1">
                                                    Cancel
                                                </inertia-link>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <form class="form form-horizontal">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="col-md-12 form-group py-0">
                                                    <div class="position-relative has-icon-left" @click="submit">
                                                        <span
                                                            class="btn btn-primary btn-lg btn-block button-font text-small">
                                                            Update
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 form-group py-0 mb-0">
                                                    <div class="position-relative has-icon-left">
                                                        <inertia-link :href="route('customer.transaction',customer.id)">
                                                            <button type="submit"
                                                                    class="btn btn-light-primary btn-lg btn-block button-font text-small">
                                                                Add
                                                                Transfer Money
                                                            </button>
                                                        </inertia-link>
                                                    </div>
                                                </div>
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
        name: "Edit",
        props: ["customer", "titles", "errors"],
        components: {
            Label,
            AdminLayout,
            JetInputError
        },
        data() {
            return {
                form: this.$inertia.form({
                    '_method': 'PUT',
                    title: this.customer.title,
                    first_name: this.customer.first_name,
                    middle_name: this.customer.middle_name,
                    surname: this.customer.surname,
                    house_no: this.customer.house_no,
                    address1: this.customer.address1,
                    address2: this.customer.address2,
                    dob: '',
                    town: this.customer.town,
                    county: this.customer.county,
                    post_code: this.customer.post_code,
                    email_address: this.customer.email_address,
                    home_no: this.customer.home_no,
                    mobile_no: this.customer.mobile_no,
                    status: (this.customer.excellent ? 'excellent' : this.customer.good ? 'good' : this.customer.bad ? 'bad' : ''),
                    work_no: this.customer.work_no,
                    notes: this.customer.notes,
                    image_path1: '',
                    image_path2: '',
                    image_path3: '',
                    image_path4: '',
                    file1: '',
                    file2: '',
                    file3: '',
                    file4: '',
                }),
                loader: false,
            }
        },
        beforeMount() {
            document.title = process.env.MIX_APP_NAME + " - Edit Customer";
            if (this.customer.dob) {
                this.form.dob = moment(this.customer.dob).format('DD MMM YYYY');
            } else {
                this.form.dob = '';
            }
        },
        methods: {
            preview_image(data) {
                var reader = new FileReader();
                reader.onload = function () {
                    if (data == 'image_path1') {
                        var output = document.getElementById('image_path1');
                    }
                    if (data == 'image_path2') {
                        var output = document.getElementById('image_path2');
                    }
                    if (data == 'image_path3') {
                        var output = document.getElementById('image_path3');
                    }
                    if (data == 'image_path4') {
                        var output = document.getElementById('image_path4');
                    }
                    output.src = reader.result;
                }
                reader.readAsDataURL(event.target.files[0]);
            },
            submit() {
                this.loader = true;
                let keys = Object.keys(this.form)
                let formData = new FormData();
                for (let key in keys) {
                    formData.append(keys[key], this.form[keys[key]]);
                }
                if (document.getElementById('license-upload').files.length) {
                    this.form.file1 = document.getElementById('license-upload').files[0];
                }
                if (document.getElementById('passport-upload').files.length) {
                    this.form.file2 = document.getElementById('passport-upload').files[0];
                }
                if (document.getElementById('idcard-upload').files.length) {
                    this.form.file3 = document.getElementById('idcard-upload').files[0];
                }
                if (document.getElementById('bill-upload').files.length) {
                    this.form.file4 = document.getElementById('bill-upload').files[0];
                }

                this.form.post(route('customers.update', this.customer.id));
            }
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
    .image-border{
        border: 0 !important;
    }

    .image {
        width: auto !important;
        height: 89px !important;
    }

    .card {
        border: 1px solid #d2d6dc;
        border-radius: 0px !important;
        height: auto !important;
    }

    .error {
        margin-top: 0px !important;
    }

    @media (max-width: 1199px) {
        .button-font {
            font-size: 12px !important;
            font-weight: 600 !important;
        }

        .text-small {
            font-size: 11px !important;
        }
    }

    @media (min-width: 1200px) {
        .text-small {
            font-size: 14px !important;
        }
    }
</style>

<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header pb-0 mb-0">
                                <h4 v-if="lookup" class="card-title">Edit Lookup</h4>
                                <h4 v-else class="card-title">Add Lookup</h4>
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
                                                    <label>Type *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="type" v-model.lazy="form.type"
                                                           class="form-control"
                                                           name="type" placeholder="">
                                                    <jet-input-error :message="form.error('type')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Value *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="value" v-model.lazy="form.value"
                                                           class="form-control"
                                                           name="slug" placeholder="">
                                                    <jet-input-error :message="form.error('value')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Slug *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="slug" v-model.lazy="form.slug"
                                                           class="form-control"
                                                           name="slug" placeholder="">
                                                    <jet-input-error :message="form.error('slug')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Order *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="order" v-model.lazy="form.order"
                                                           class="form-control"
                                                           name="order" placeholder="">
                                                    <jet-input-error :message="form.error('order')"
                                                                     class="mt-2 error"/>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Status</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <div
                                                            class="custom-control custom-switch custom-switch-success mr-2 mb-1">
                                                        <input type="checkbox" class="custom-control-input"
                                                               v-model.lazy="form.enable" v-if="form.enable == 1"
                                                               checked id="customSwitch11">
                                                        <input type="checkbox" class="custom-control-input"
                                                               v-model.lazy="form.enable" v-else id="customSwitch11">
                                                        <label class="custom-control-label" for="customSwitch11">
                                                            <span class="switch-icon-left"><i
                                                                    class="bx bx-check"></i></span>
                                                            <span class="switch-icon-right"><i class="bx bx-check"></i></span>
                                                        </label>
                                                    </div>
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
                                                <inertia-link :href="route('lookups.index')" type="button"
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
        name: "Create",
        props: ["lookup", "errors"],
        components: {
            Label,
            AdminLayout,
            JetInputError,
            RightBar
        },
        data() {
            return {
                form: this.$inertia.form({
                    'type': '',
                    'slug': '',
                    'value': '',
                    'order': '',
                    'enable': false
                })
            }
        },
        beforeMount() {
            document.title = process.env.MIX_APP_NAME + (this.lookup ? " - Edit Lookup" : " - Create Lookup");
            if (this.lookup) {
                this.update = true;
                let data = this.lookup;
                Object.assign(data, {
                    '_method': 'PUT',
                    'enable': this.lookup.enable,
                });
                this.form = this.$inertia.form(data);
            }
        },
        methods: {
            submit() {
                if (this.update) {
                    this.form.post(route('lookups.update', this.lookup.id))
                } else {
                    this.form.post('/lookups');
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

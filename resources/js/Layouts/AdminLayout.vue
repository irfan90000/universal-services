<template>
    <div class="vh-100 page-color">
        <div class="pace pace-inactive">
            <div class="pace-progress" data-progress-text="100%" data-progress="99"
                 style="transform: translate3d(100%, 0px, 0px);">
                <div class="pace-progress-inner"></div>
            </div>
            <div class="pace-activity"></div>
        </div>
        <div>
            <Header></Header>
            <SideBar></SideBar>
        </div>
        <div class="app-content content">
            <div class="content-overlay"></div>
            <main class="content-wrapper page-color">
                <toastr type="success" :message="$page.flash" v-if="$page.flash"/>
                <slot></slot>
            </main>
        </div>
    </div>
</template>

<script>
    import Header from "./../admin/Header";
    import SideBar from "../admin/SideBar";
    import Toastr from "../components/Toastr";

    export default {
        name: "AdminLayout",
        components: {
            Header,
            SideBar,
            Toastr
        },
        mounted() {
            let obj = this;
            setTimeout(function () {
                obj.$page.flash = '';
            }, 51000)

        }
    }
</script>


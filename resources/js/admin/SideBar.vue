<template>
    <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow"
         data-scroll-to-active="true">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mr-auto">
                    <div class="brand-logo mt-1">
                        <inertia-link :href="route('customers.index')">
                            <img class="logo" style="width: 190px" src="/img/logo.png"/>
                        </inertia-link>
                    </div>
                </li>
                <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
                    <i class="bx bx-x d-block d-xl-none font-medium-4 primary toggle-icon">
                    </i>
                </a>
                </li>
            </ul>
        </div>
        <div class="shadow-bottom"></div>
        <div class="main-menu-content ps ps--active-y">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation"
                data-icon-style="">
                <li :class="$page.currentRouteName == 'customers.index' || $page.currentRouteName == 'customers.create' || $page.currentRouteName == 'customers.edit' || $page.currentRouteName == 'customers.show' ?'active nav-item':'nav-item'">
                    <inertia-link :href="route('customers.index')">
                        <i class="bx bx-user"></i>
                        <span class="menu-title" data-i18n="Chat">Customers</span>
                    </inertia-link>
                </li>
                <li class="navigation-header"><span>Money</span>
                </li>
                <li :class="$page.currentRouteName == 'transfers.index' || $page.currentRouteName == 'transfers.create' || $page.currentRouteName == 'transfers.edit' ?'active nav-item':'nav-item'">
                    <inertia-link :href="route('transfers.index')">
                        <i class="bx bx-money"></i>
                        <span class="menu-title" data-i18n="Chat">Money Transfer</span>
                    </inertia-link>
                </li>
                <li :class="$page.currentRouteName == 'report.index' || $page.currentRouteName == 'report.export' ? 'active nav-item ':'nav-item'">
                    <inertia-link :href="route('report.index')">
                        <i class="bx bx-bar-chart-square"></i>
                        <span class="menu-title" data-i18n="Chat">Reports</span>
                    </inertia-link>
                </li>
                <li :class="$page.currentRouteName == 'suppliers.index' || $page.currentRouteName == 'suppliers.create' || $page.currentRouteName == 'suppliers.edit' || $page.currentRouteName == 'suppliers.show'? 'active nav-item':'nav-item'">
                    <inertia-link :href="route('suppliers.index')">
                        <i class="bx bxs-truck"></i>
                        <span class="menu-title" data-i18n="Chat">Suppliers</span>
                    </inertia-link>
                </li>
                <li :class="$page.currentRouteName == 'rates.index' || $page.currentRouteName == 'rates.create' || $page.currentRouteName == 'rates.edit' ? 'active nav-item ':'nav-item'">
                    <inertia-link :href="route('rates.index')">
                        <i class="bx bxs-dollar-circle"></i>
                        <span class="menu-title" data-i18n="Chat">Supplier Rates</span>
                    </inertia-link>
                </li>
                <li class="navigation-header"><span>Settings</span>
                <li :class="$page.currentRouteName == 'imports.index'?'active nav-item':'nav-item'">
                    <inertia-link :href="route('imports.index')">
                        <i class="bx bx-download"></i>
                        <span class="menu-title" data-i18n="Chat">Import</span>
                    </inertia-link>
                </li>
                <li :class="$page.currentRouteName == 'users.index' || $page.currentRouteName == 'users.create' || $page.currentRouteName == 'users.edit' ? 'active nav-item':'nav-item'">
                    <inertia-link :href="route('users.index')">
                        <i class="bx bx-user"></i>
                        <span class="menu-title" data-i18n="Chat">Users</span>
                    </inertia-link>
                </li>


                <li :class="$page.currentRouteName == 'lookups.index' || $page.currentRouteName == 'lookups.create' || $page.currentRouteName == 'lookups.edit' ? 'active nav-item ':'nav-item'">
                    <inertia-link :href="route('lookups.index')">
                        <i class="bx bx-list-ul"></i>
                        <span class="menu-title" data-i18n="Chat">Lookups</span>
                    </inertia-link>
                </li>

                <li :class="$page.currentRouteName == 'settings.index' || $page.currentRouteName == 'settings.create' || $page.currentRouteName == 'settings.edit' ? 'active nav-item ':'nav-item'">
                    <inertia-link :href="route('settings.index')">
                        <i class="bx bxs-cog"></i>
                        <span class="menu-title" data-i18n="Chat">Settings</span>
                    </inertia-link>
                </li>

            </ul>
            <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
            </div>
            <div class="ps__rail-y" style="top: 0px; height: 466px; right: 0px;">
                <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 90px;"></div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "SideBar"
    }
</script>

<style scoped>

</style>

<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row match-height">
                    <div class="col-md-12 col-lg-9 col-xl-9 col-12">
                        <div class="card invoice-print-area">
                            <div class="card-header pb-0 mb-0">
                                <h1 class="card-title">
                                    {{(customer.title ? customer.title+' '
                                    :'') +
                                    (customer.first_name ? customer.first_name+' ' :'')+
                                    (customer.middle_name ? customer.middle_name+' ' :'') +
                                    (customer.surname ? customer.surname :'')}}
                                </h1>
                            </div>
                            <div class="px-2">
                                <hr class="line">
                            </div>
                            <div class="card-content">
                                <div class="card-body pb-1 mx-25">
                                    <div class="row mt-0" v-if="customer.dob">
                                        <div class="col-2">
                                            Date of Birth:
                                        </div>
                                        <div class="col-10">
                                            {{formatDate(customer.dob)}}
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="customer.home_no">
                                        <div class="col-2">
                                            Home Phone:
                                        </div>
                                        <div class="col-10">
                                            {{customer.home_no}}
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="customer.mobile_no">
                                        <div class="col-2">
                                            Mobile:
                                        </div>
                                        <div class="col-10">
                                            {{customer.mobile_no}}
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="customer.work_no">
                                        <div class="col-2">
                                            Work Phone:
                                        </div>
                                        <div class="col-10">
                                            {{customer.work_no}}
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="customer.email_address">
                                        <div class="col-2">
                                            Email:
                                        </div>
                                        <div class="col-10">
                                            {{customer.email_address}}
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="customer.address_exists">
                                        <div class="col-2">
                                            Address:
                                        </div>
                                        <div class="col-10">
                                            {{(customer.house_no ?
                                            customer.house_no:'') +" "+
                                            (customer.address1 ?
                                            customer.address1 &&
                                            !customer.address2 ?
                                            customer.address1+ ", ":
                                            customer.address1+" ":'') +
                                            (customer.address2 ?
                                            customer.address2 +", ":'') +
                                            (customer.town ?
                                            (customer.county ||
                                            customer.post_code) ?
                                            customer.town +", "
                                            :customer.county:'')
                                            + (customer.county ?
                                            customer.post_code ?
                                            customer.county+", ":
                                            customer.county:'')
                                            + (customer.post_code ?
                                            customer.post_code:'')
                                            }}
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="customer.previous_address_exists">
                                        <div class="col-2">
                                            Previous Addresses:
                                        </div>
                                        <div class="col-10">
                                            <div class="text-small"
                                                 v-for="previousAddress in customer.previous_customer">
                                                {{(previousAddress.house_no ?
                                                previousAddress.house_no:'') +" "+
                                                (previousAddress.address1 ?
                                                previousAddress.address1 &&
                                                !previousAddress.address2 ?
                                                previousAddress.address1+ ", ":
                                                previousAddress.address1:'') +
                                                (previousAddress.address2 ?
                                                previousAddress.address2 +", ":'') +
                                                (previousAddress.town ?
                                                (previousAddress.county ||
                                                previousAddress.post_code) ?
                                                previousAddress.town +", "
                                                :previousAddress.county:'')
                                                + (previousAddress.county ?
                                                previousAddress.post_code ?
                                                previousAddress.county+", ":
                                                previousAddress.county:'')
                                                + (previousAddress.post_code ?
                                                previousAddress.post_code:'')}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="customer.documents_exists">
                                        <div class="col-2">
                                            Documents:
                                        </div>
                                        <div class="col-10">
                                            <div class="row">
                                                <div class="col-xl-3 col-md-3 col-sm-12" v-if="customer.image_path1">
                                                    <div class="card-content image-card">
                                                        <div class="card-body pb-0 mb-0 px-1">
                                                            <div class="card img pt-1 mb-1" data-toggle="modal"
                                                                 data-target="#images-zoom"
                                                                 @click="imageZoom(customer.image_path1,'License')">
                                                                <img class="image" id="license_image"
                                                                     :src="customer.image_path1 ? customer.image_path1 :'/img/license.png'"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-3 col-sm-12" v-if="customer.image_path2">
                                                    <div class="card-content image-card">
                                                        <div class="card-body pb-0 mb-0 px-1">
                                                            <div class="card img pt-1 mb-1" data-toggle="modal"
                                                                 data-target="#images-zoom"
                                                                 @click="imageZoom(customer.image_path2,'Passport')">
                                                                <img class="image" id="passport_image"
                                                                     :src="customer.image_path2 ? customer.image_path2 :'/img/passport.png'"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-3 col-sm-12" v-if="customer.image_path3">
                                                    <div class="card-content image-card">
                                                        <div class="card-body pb-0 mb-0 px-1">
                                                            <div class="card img pt-1 mb-1" data-toggle="modal"
                                                                 data-target="#images-zoom"
                                                                 @click="imageZoom(customer.image_path3,'ID Crad')">
                                                                <img class="image" id="idcard_image"
                                                                     :src="customer.image_path3 ? customer.image_path3 :'/img/idcard.png'"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-3 col-sm-12" v-if="customer.image_path4">
                                                    <div class="card-content image-card">
                                                        <div class="card-body img pb-0 mb-0 px-1" data-toggle="modal"
                                                             data-target="#images-zoom"
                                                             @click="imageZoom(customer.image_path4,'Bill')">
                                                            <div class="card img pt-1 mb-1">
                                                                <img class="image" id="bill_image"
                                                                     :src="customer.image_path4 ? customer.image_path4 :'/img/bill.png'"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="customer.notes">
                                        <div class="col-2">
                                            Comments:
                                        </div>
                                        <div class="col-10">
                                            <div class="text-small">
                                                {{customer.notes}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row my-1" v-if="customer.rating">
                                        <div class="col-2">
                                            Customer rating:
                                        </div>
                                        <div class="col-10">
                                            <div class="text-small">
                                                {{customer.rating}}
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="transfers.data.length >0">
                                        <div class="row pb-0.5">
                                            <div class="col-10">
                                                <h2 class="card-title mb-0 pt-1">Transfers</h2>
                                            </div>
                                            <div class="col-2">
                                                <div class="col form-group pr-0 pb-0.5">
                                                    <inertia-link :href="route('customer.transaction',customer.id)"
                                                                  class="px-0">
                                                        <i class="bx bxs-plus-circle pt-1 primary float-right add-btn font-large-1"></i>
                                                    </inertia-link>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="row col-12 pr-0" id="table-hover-row">
                                                <div class="col-12 pr-0">
                                                    <div class="card-one py-0 my-0 bg-white">
                                                        <div class="card-content">
                                                            <div data-repeater-list="group-a">
                                                                <div>
                                                                    <div class="top d-flex flex-wrap">
                                                                        <div class="action-filters flex-grow-1">
                                                                            <div id="DataTables_Table_0_filter"
                                                                                 class="dataTables_filter">
                                                                                <fieldset
                                                                                        class="form-group position-relative mt-1 pl-1">
                                                                                    <input type="text"
                                                                                           class="form-control float-left search-input"
                                                                                           id="iconLeft2"
                                                                                           placeholder="Search..."
                                                                                           v-model="query.query"
                                                                                           @change="search">
                                                                                    <div class="form-control-position"
                                                                                         @click="resetQuery"
                                                                                         v-if="query.query">
                                                                                        <i class="bx bx-x"></i>
                                                                                    </div>
                                                                                </fieldset>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                                class="actions action-btns d-flex align-items-center flex flex-wrap pr-1">
                                                                            <div class="input-group-append ">
                                                                                <button
                                                                                        class="input-group-text search-btn"
                                                                                        @change="search">
                                                                                    <svg
                                                                                            xmlns="http://www.w3.org/2000/svg"
                                                                                            width="23" height="37"
                                                                                            viewBox="0 0 24 24"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-width="2"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            class="feather feather-search feather-16 pb-0 mb-0 mt-0">
                                                                                        <circle cx="11" cy="11"
                                                                                                r="8"></circle>
                                                                                        <line x1="21" y1="21" x2="16.65"
                                                                                              y2="16.65"></line>
                                                                                    </svg>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                                class="actions action-btns d-flex align-items-center flex flex-wrap">
                                                                            <div class="dropdown md:w-1/2 sm:w-1 pr-1">
                                                                                <button
                                                                                        class="btn border dropdown-toggle w-100"
                                                                                        type="button"
                                                                                        id="invoice-filter-btn"
                                                                                        data-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                    Filter
                                                                                </button>
                                                                                <div
                                                                                        class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                                                        aria-labelledby="invoice-filter-btn"
                                                                                        @click="stopPropagation">
                                                                                    <div class="col-12 pl-2 pt-1">
                                                                                        <div
                                                                                                class="d-inline-flex w-100">
                                                                                            <h6 class="py-0 my-0">
                                                                                                Filter</h6>
                                                                                            <span
                                                                                                    class="primary pl-20 ml-2 pointer"
                                                                                                    @click="resetFilter">Reset</span>
                                                                                        </div>
                                                                                        <div
                                                                                                class="align-items-center text-base pt-1">
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="id"
                                                                                                       id="paid"
                                                                                                       v-model="query.paid"><label
                                                                                                    class="pl-1"
                                                                                                    for="paid">Paid</label>
                                                                                            </p>
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="name"
                                                                                                       v-model="query.un_paid"
                                                                                                       id="un_paid"><label
                                                                                                    class="pl-1"
                                                                                                    for="un_paid">Un
                                                                                                Paid</label>
                                                                                            </p>
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="address"
                                                                                                       v-model="query.partially_paid"
                                                                                                       id="partially_paid"><label
                                                                                                    class="pl-1"
                                                                                                    for="partially_paid">Partially
                                                                                                Paid</label>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                            class="dropdown-divider py-0 my-0"></div>
                                                                                    <div class="col-12 pl-2">
                                                                                        <p class="pt-1">
                                                                                            <button type="button"
                                                                                                    id="asc"
                                                                                                    @click="filter"
                                                                                                    class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                                                                                Filter
                                                                                            </button>
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="dropdown md:w-1/2 sm:w-1 pr-1">
                                                                                <button
                                                                                        class="btn border dropdown-toggle w-100"
                                                                                        type="button"
                                                                                        id="invoice-options-btn"
                                                                                        data-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                    Sort
                                                                                </button>
                                                                                <div
                                                                                        class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                                                        aria-labelledby="invoice-options-btn"
                                                                                        @click="stopPropagation">
                                                                                    <div class="col-12 pl-2 pt-1">
                                                                                        <div
                                                                                                class="d-inline-flex w-100">
                                                                                            <h6 class="py-0 my-0">
                                                                                                Sort</h6>
                                                                                            <span
                                                                                                    class="primary pl-20 ml-2 pointer"
                                                                                                    @click="resetSort">Reset</span>
                                                                                        </div>
                                                                                        <div
                                                                                                class="align-items-center text-base pt-1">
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="id"
                                                                                                       v-model="query.id"
                                                                                                       id="id"><label
                                                                                                    class="pl-1"
                                                                                                    for="id">Tran
                                                                                                Id</label>
                                                                                            </p>
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="date"
                                                                                                       v-model="query.date"
                                                                                                       id="date"><label
                                                                                                    class="pl-1"
                                                                                                    for="date">date</label>
                                                                                            </p>
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="amount_sent"
                                                                                                       v-model="query.amount_sent"
                                                                                                       id="amount_sent"><label
                                                                                                    class="pl-1"
                                                                                                    for="amount_sent">Amount</label>
                                                                                            </p>
                                                                                            <p class="tag">
                                                                                                <input type="checkbox"
                                                                                                       name="first_name"
                                                                                                       v-model="query.first_name"
                                                                                                       id="first_name"><label
                                                                                                    class="pl-1"
                                                                                                    for="first_name">Receiver
                                                                                                Name</label>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                            class="dropdown-divider py-0 my-0"></div>
                                                                                    <div
                                                                                            class="col-12 pl-2 d-inline-flex">
                                                                                        <p class="pt-1">
                                                                                            <button type="button"
                                                                                                    id="asce"
                                                                                                    @click="sort('asc')"
                                                                                                    class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                                                                                Asc
                                                                                            </button>
                                                                                        </p>
                                                                                        <p class="pt-1 pl-3">
                                                                                            <button type="button"
                                                                                                    id="desc"
                                                                                                    @click="sort('desc')"
                                                                                                    class=" btn btn-sm btn-light-secondary font-small font-weight-normal stock-order">
                                                                                                Desc
                                                                                            </button>
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                                class="actions action-btns d-flex align-items-center flex flex-wrap mr-1">
                                                                            <a :href="route('export-customer-transfer', {id: customer.id})">
                                                                                <button
                                                                                        class="btn border px-1 line-height font-small font-weight-normal"
                                                                                        type="button">
                                                                                    <i class="bx bx-xs bx-upload pr-0.5 pb-0.5"></i><span
                                                                                        class="pl-0.5 pt-3">Export</span>
                                                                                </button>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 pr-0">
                                                    <div class="card pr-0 pb-0 mb-1">
                                                        <div class="card-content">
                                                            <div class="table-responsive">
                                                                <table class="table table-hover mb-0">
                                                                    <thead>
                                                                    <tr>
                                                                        <th class="text-left py-0 my-0 text-truncate t-header">
                                                                            Tran ID
                                                                        </th>
                                                                        <th class="text-center py-0 my-0 text-truncate t-header">
                                                                            Date
                                                                        </th>
                                                                        <th class="py-0 my-0 text-truncate t-header text-right">
                                                                            Amount
                                                                        </th>
                                                                        <th class="text-left py-0 my-0 text-truncate t-header">
                                                                            Pins
                                                                        </th>
                                                                        <th class="text-left py-0 my-0 text-truncate t-header">
                                                                            Receiver
                                                                        </th>
                                                                        <th class="py-0 my-0 text-truncate t-header text-center">
                                                                            Status
                                                                        </th>
                                                                        <th class="text-right py-0 my-0 text-truncate t-header px-0 mx-0">

                                                                        </th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr v-for="(transfer, index) in transfers.data"
                                                                        class="py-0 my-0 px-0 mx-0">
                                                                        <td class="text-left small cursor-pointer py-0 my-0 text-truncate"
                                                                            @mouseout="hideTooltip(transfer.id)">
                                                                            {{transfer.id}}
                                                                        </td>
                                                                        <td class="small text-center py-0 my-0 text-truncate"
                                                                            @mouseout="hideTooltip(transfer.id)">
                                                                            {{formatDate(transfer.date)}}
                                                                        </td>
                                                                        <td class="small text-right py-0 my-0 text-truncate text-right">
                                                                            <span data-placement="bottom"
                                                                                  :data-toggle="transfer.id"
                                                                                  @click="showTooltip(transfer.id)"
                                                                                  data-container="body"
                                                                                  type="button" data-html="true"
                                                                                  href="#" id="login">
                                                                              <span
                                                                                      class="underline-dotted border-gray">
                                                                            {{(transfer.amount_sent ?
                                                                            "£"+sumAmountSent(transfer):'')
                                                                                  }}
                                                                                  </span>
                                                                            </span>
                                                                            <div class="container">
                                                                                <div :id="'popover-content-'+transfer.id"
                                                                                        class="d-none">
                                                                                    <div class="row">
                                                                                        <div class="col-12 px-2">
                                                                                            <div class="py-0 my-0 small">
                                                                                                {{"£"+transfer.amount_sent}}
                                                                                                {{(transfer.inc_charge ?
                                                                                                "+ £" +
                                                                                                transfer.inc_charge
                                                                                                +"charge" :'')}}
                                                                                                {{(transfer.nxt_day_charge
                                                                                                ? "+ £"
                                                                                                +transfer.nxt_day_charge
                                                                                                + " same day":'')}}
                                                                                            </div>
<!--                                                                                            <div v-if="transfer.customer_pins.length > 0 ||transfer.pins"-->
<!--                                                                                                    class="mt-0.5 pt-0.5">-->
<!--                                                                                                <h5 class="font-weight-bold small mt-0.5 pt-0.5 mb-0 pb-0"-->
<!--                                                                                                    style="margin-top: 20px">-->
<!--                                                                                                    Pins</h5>-->
<!--                                                                                                <p class="py-0 mb-0 small">-->
<!--                                                                                                    {{transfer.pins}}-->
<!--                                                                                                </p>-->
<!--                                                                                            </div>-->
<!--                                                                                            <div-->
<!--                                                                                                    v-if="transfer.customer_pins.length > 0">-->
<!--                                                                                                <p v-if="transfer.customer_pins.length > 0"-->
<!--                                                                                                   v-for="customer_pin in transfer.customer_pins"-->
<!--                                                                                                   class="py-0 mb-0 small">-->
<!--                                                                                                    {{(customer_pin.pin-->
<!--                                                                                                    != transfer.pins-->
<!--                                                                                                    ?-->
<!--                                                                                                    customer_pin.pin:'')-->
<!--                                                                                                    }}-->
<!--                                                                                                </p>-->
<!--                                                                                            </div>-->
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="small text-left py-0 my-0 text-truncate">
                                                                            <span data-placement="bottom"
                                                                                  :data-toggle="'pins'+transfer.id"
                                                                                  @click="showPinToolTip(transfer.id)"
                                                                                  data-container="body"
                                                                                  type="button" data-html="true"
                                                                                  href="#" id="login" v-if="transfer.customer_pins.length >1">
                                                                              <span class="underline-dotted border-gray">
                                                                                   {{transfer.pins ? transfer.pins :transfer.customer_pins[0].pin}}
                                                                                  </span>

                                                                            </span>
                                                                            <span  @mouseout="hideTooltip(transfer.id)"  v-else>
                                                                                   {{transfer.pins ? transfer.pins :(transfer.customer_pins.length >0 ? transfer.customer_pins[0].pin :'')}}
                                                                            </span>
                                                                            <div class="container">
                                                                                <div :id="'popover-pins-content-'+transfer.id"
                                                                                     class="d-none">
                                                                                    <div class="row">
                                                                                        <div class="col-12 px-2">
                                                                                            <div
                                                                                                v-if="transfer.customer_pins.length > 0">
                                                                                                <p v-if="transfer.customer_pins.length > 0"
                                                                                                   v-for="customer_pin in transfer.customer_pins"
                                                                                                   class="py-0 mb-0 small">
                                                                                                    {{(customer_pin.pin
                                                                                                != transfer.pins
                                                                                                    ?
                                                                                                    customer_pin.pin:'')
                                                                                                    }}
                                                                                                </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td v-if="transfer.beneficiary"
                                                                            class="small text-left py-0 my-0 text-truncate">
                                                                            <span class="underline-dotted border-gray"
                                                                                  data-placement="bottom"
                                                                                  :data-toggle="'receiver'+transfer.id"
                                                                                  @click="showReceiverTooltip(transfer.id)"
                                                                                  data-container="body"
                                                                                  type="button" data-html="true">
                                                                                {{(transfer.beneficiary.first_name ?
                                                                                transfer.beneficiary.first_name +' ': '') +
                                                                                (transfer.beneficiary.surname ?
                                                                                transfer.beneficiary.surname :'')}}
                                                                            </span>
                                                                            <div class="container">
                                                                                <div
                                                                                        :id="'popover-receiver-content-'+transfer.id"
                                                                                        class="d-none">
                                                                                    <div class="row"
                                                                                         v-if="transfer.beneficiary">
                                                                                        <div class="col-12 px-2 text-small">
                                                                                            {{
                                                                                                (transfer.beneficiary ? transfer.beneficiary.first_name +' ':'') +
                                                                                                (transfer.beneficiary ? transfer.beneficiary.surname+ ' ':'')+
                                                                                                (transfer.beneficiary ? (transfer.beneficiary.relation && transfer.beneficiary.rel_first_name) || (
                                                                                                    transfer.beneficiary && transfer.beneficiary.rel_surname) ? transfer.beneficiary.relation +' ':'':'')+
                                                                                                (((transfer.beneficiary && transfer.beneficiary.relation) && (transfer.beneficiary && transfer.beneficiary.rel_first_name)) ? transfer.beneficiary.rel_first_name +' ':'')+
                                                                                                (((transfer.beneficiary && transfer.beneficiary.relation) && (transfer.beneficiary && transfer.beneficiary.rel_surname)) ? transfer.beneficiary.rel_surname:'')
                                                                                            }}
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td v-else
                                                                            class="small text-left py-0 my-0 text-truncate"
                                                                            @mouseout="hideTooltip(transfer.id)">
                                                                            {{
                                                                            (transfer.first_name ? transfer.first_name +' ':'') +
                                                                            (transfer.surname ? transfer.surname+ ' ':'')+
                                                                            (transfer.relation ? (transfer.relation && transfer.rel_first_name) || (
                                                                            transfer.relation && transfer.rel_surname) ? transfer.relation +' ':'':'')+
                                                                            (transfer.rel_first_name ? transfer.rel_first_name +' ':'')+
                                                                            (transfer.rel_surname ? transfer.rel_surname:'')
                                                                            }}
                                                                        </td>
                                                                        <td class="small py-0 my-0 text-truncate text-center"
                                                                            @mouseout="hideTooltip(transfer.id)"><span
                                                                                v-if="transfer.status == 'un_paid'"
                                                                                class="badge badge-light-danger badge-pill">UNPAID</span>
                                                                            <span
                                                                                    v-else-if="transfer.status == 'partially_paid'"
                                                                                    class="badge badge-light-warning badge-pill">PARTIALY PAID</span>
                                                                            <span v-else
                                                                                  class="badge badge-light-success badge-pill">PAID</span>
                                                                        </td>
                                                                        <td class="text-right text-small action-transfer pr-1">
                                                                              <span
                                                                                      class="d-inline-flex align-items-center">
                                                                                	&nbsp;
                                                                                  <inertia-link
                                                                                          :href="route('transfers.edit', { id: transfer.id })">
                                                                                      <span
                                                                                              class="badge-circle badge-circle-light-secondary ">
                                                                                         <i class="bx bx-edit font-medium-1 align-items-center text-center"></i>
                                                                                      </span>
                                                                                 </inertia-link>
                                                                              </span>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 ">
                                                <pagination :links="transfers.links"
                                                            class="float-right"></pagination>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row px-1" v-if="payments.data.length > 0 && payment_show">
                                        <div class="col-10 px-0">
                                            <h2 class="card-title mb-0 pt-1">Payments</h2>
                                        </div>
                                        <div class="col-2 px-0">
                                            <div class="col form-group pr-0">
                                                <span class="px-2" data-toggle="modal" data-target="#inlineForm"
                                                      @click="loadedData(customer.id)">
                                                    <i class="bx bxs-plus-circle pt-1 mb-0.5 primary float-right add-btn font-large-1"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div>
                                            <Payment v-if="payments.data.length > 0 && show_payment"
                                                     :payments="payments"
                                                     :params="paymentParams" :paymentCustomeId="customer.id"
                                                     :total_paid="customer.total_paid" :transfers="transfers"></Payment>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <Toastr v-if="success" :message="message" :type="type"></Toastr>
                    <div class="col-lg-3 col-xl-3 col-md-6 col-12">
                        <div class="card mb-2">
                            <div class="card-content">
                                <div class="card-body py-2 px-2">
                                    <div class="row">
                                        <div class="col-md-12 form-group py-0">
                                            <div>
                                                Transfers:
                                                <span class="float-right">£{{((customer.total_amount_sent > 0 ? customer.total_amount_sent : 0)).toFixed(2)}}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-12 form-group py-0">
                                            <div>
                                                Payments:
                                                <span class="float-right">£{{(customer.total_paid > 0 ? customer.total_paid : '0.00')}}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-12 form-group py-0 my-0">
                                            <div>
                                                Balance:
                                                <span class="float-right">£{{((customer.ballance > 0 ? customer.ballance : 0)).toFixed(2)}}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body px-2 py-2">
                                    <div class="row">
                                        <div class="col-md-12 form-group py-0">
                                            <div class="position-relative has-icon-left">
                                                <inertia-link :href="route('customers.edit',customer.id)">
                                                    <span
                                                            class="btn btn-primary btn-lg btn-block text-small">Edit</span>
                                                </inertia-link>
                                            </div>
                                        </div>
                                        <div class="col-md-12 form-group py-0">
                                            <div class="position-relative has-icon-left">
                                                <inertia-link :href="route('customer.transaction',customer.id)">
                                                    <button type="submit"
                                                            class="btn btn-light-primary btn-lg btn-block text-small">
                                                        Add
                                                        Transfer Money
                                                    </button>
                                                </inertia-link>
                                            </div>
                                        </div>
                                        <div class="col-md-12 form-group py-0 my-0">
                                            <div class="position-relative has-icon-left">
                                                <button type="button" data-toggle="modal" data-target="#inlineForm"
                                                        @click="loadedData(customer.id)"
                                                        class="btn btn-light-primary btn-lg btn-block text-small">
                                                    Add Payment
                                                </button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div class="modal fade text-left"
                 id="inlineForm" tabindex="-1"
                 role="dialog"
                 aria-labelledby="myModalLabel33"
                 aria-hidden="true">
                <div
                        class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                        role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title font-weight-bold"
                                id="myModalLabel33">
                                Add Payment </h4>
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
                                <label>Paid
                                    Date *</label>
                                <div class="form-group">
                                    <input
                                            name="date_paid"
                                            v-model="form.date_paid"
                                            type="date"
                                            placeholder=""
                                            class="form-control">
                                    <jet-input-error
                                            :message="form.error('date_paid')"
                                            class="mt-2 error"/>
                                </div>
                                <label>Tran ID *</label>
                                <div class="form-group">
                                    <select
                                            class="form-control small"
                                            name="tran_id"
                                            v-model="form.tran_id">
                                        <option value=""></option>
                                        <option v-for="transfer in transfers.data" :value="transfer.id">{{transfer.id}}
                                        </option>
                                    </select>
                                    <jet-input-error
                                            :message="form.error('tran_id')"
                                            class="mt-2 error"/>
                                </div>
                                <label>Type *</label>
                                <div class="form-group">
                                    <select
                                            class="form-control small"
                                            name="type"
                                            v-model="form.type">
                                        <option
                                                value="bank_transfer">
                                            Bank
                                            Transfer
                                        </option>
                                        <option
                                                value="cash_bank">
                                            Cash in
                                            Bank
                                        </option>
                                        <option
                                                value="cash_office">
                                            Cash in
                                            office
                                        </option>

                                        <option
                                                value="cheque">
                                            Cheque
                                        </option>
                                    </select>
                                    <jet-input-error
                                            :message="form.error('type')"
                                            class="mt-2 error"/>
                                </div>
                                <label>Amount *</label>
                                <div class="form-group">
                                    <input name="amount"
                                           v-model="form.amount"
                                           type="text"
                                           placeholder=""
                                           class="form-control">
                                    <jet-input-error
                                            :message="form.error('amount')"
                                            class="mt-2 error"/>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button"
                                        class="btn btn-light-secondary"
                                        id="modal-hide"
                                        data-dismiss="modal">
                                    <i class="bx bx-x d-block d-sm-none"
                                       ref="closeModall"></i>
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
            <div class="modal fade text-left"
                 id="images-zoom" tabindex="-1"
                 role="dialog"
                 aria-labelledby="myModalLabel3"
                 aria-hidden="true">
                <div
                        class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                        role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4></h4>
                            <h4 class=" modal-title font-weight-bold"
                                id="myModalLabel3">
                                {{imageType}} </h4>
                            <button type="button"
                                    class="close"
                                    data-dismiss="modal"
                                    aria-label="Close">
                                <i class="bx bx-x"></i>
                            </button>
                        </div>
                        <form @submit.prevent="submit"
                              class="form form-horizontal">
                            <div class="modal-body">
                                <div style="text-align: -webkit-center">
                                    <img class="" id="license_image"
                                         :src="imagePath ? imagePath :'/img/license.png'"/>
                                </div>
                            </div>

                        </form>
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
    import Pagination from "../../admin/Pagination";
    import Payment from "./Payment";
    import Toastr from "../../components/Toastr"

    export default {
        name: "Show",
        props: ['customer', 'transfers', 'params', 'payments'],

        components: {
            Label,
            AdminLayout,
            JetInputError,
            Pagination,
            Payment,
            Toastr
        },
        data() {
            return {
                form: this.$inertia.form({
                    tran_id: '',
                    customer_id: '',
                    amount: '',
                    type: '',
                    date_paid: '',
                }),
                query: {
                    query: '',
                    id: false,
                    first_name: false,
                    date: false,
                    amount_sent: false,
                    direction: null,
                    paid: false,
                    un_paid: false,
                    partially_paid: false,
                    page: 1,
                    transfer_request: true
                },
                data: {
                    id: this.customer.id,
                    title: this.customer.title,
                    first_name: this.customer.first_name,
                    middle_name: this.customer.middle_name,
                    surname: this.customer.surname,
                    email_address: this.customer.email_address,
                    work_no: this.customer.work_no,
                    house_no: this.customer.house_no,
                    address1: this.customer.address1,
                    address2: this.customer.address2,
                    status: (this.customer.excellent ? 'Excellent' : this.customer.good ? 'Good' : 'Bad'),
                    supplier: (this.customer.hafiz ? 'Hafiz' : this.customer.ria ? 'Ria' : ''),
                    town: this.customer.town,
                    county: this.customer.county,
                    post_code: this.customer.post_code,
                    home_no: this.customer.home_no,
                    mobile_no: this.customer.mobile_no,
                    dob: this.customer.dob,
                    notes: this.customer.notes,
                    imagepath1: this.customer.image_path1,
                    imagepath2: this.customer.image_path2,
                    imagepath3: this.customer.image_path3,
                    imagepath4: this.customer.image_path4,
                    total: null,

                },
                cheques_tab: true,
                pins_tab: false,
                transfers_tab: true,
                payments_tab: false,
                id: null,
                receiver_id: null,
                pin_id: null,
                show: null,
                cus_query: '',
                customers: [],
                trans_id: null,
                error: false,
                tran_id: '',
                show_payment: true,
                success: false,
                message: '',
                type: '',
                paymentParams: '',
                payment_show: false,
                paymentCustomeId: '',
                imagePath: '',
                imageType: ''
            }
        },
        beforeMount() {
            document.title = process.env.MIX_APP_NAME + " - Show Customer";
        },
        mounted() {
            this.payment_show = true;
            this.success = false;
            var date = new Date();
            var currentDate = date.toISOString().slice(0, 10);
            this.form.date_paid = currentDate;
            if (this.params) {
                if (this.params.hasOwnProperty('payment_table')) {
                    this.paymentParams = this.params;
                } else {
                    let params = Object.keys(this.params);
                    for (let i of params) {
                        Object.assign(this.query, {[i]: this.params[i]});
                    }
                }
            }
        },
        methods: {
            imageZoom(path, type) {
                this.imagePath = path;
                this.imageType = type
            },
            resetQuery() {
                this.query = {}
                this.loadData()
            },
            loadedData(id) {
                if (this.$inertia.page.props.errorBags) {
                    this.$inertia.page.props.errorBags.default = {}
                }
                this.form.customer_id = id;
            },
            submit() {
                var obj = this;
                this.form.post('/payments').then((response) => {
                    if (Object.keys(this.$inertia.page.props.errors).length === 0) {
                        $('#modal-hide').trigger('click');
                        this.show_payment = true;
                        this.success = true
                        this.message = 'Payment Created successfully';
                        this.type = 'success';

                        setTimeout(function () {
                            obj.success = false;
                        }, 5100)
                    }
                });
            },
            formatDate(date) {
                return moment(date).format('DD/MM/YYYY')
            },
            stopPropagation(e) {
                e.stopPropagation();
            },

            showTooltip(id) {
                if (this.id == null) {
                    this.id = id;
                    $("[data-toggle=" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-content-' + id).html();
                        }
                    });
                    $("[data-toggle=" + id + "]").popover('show')
                } else if (this.id == id) {
                    $("[data-toggle=" + this.id + "]").popover('dispose');
                    this.id = null;
                } else {
                    $("[data-toggle=" + this.id + "]").popover('dispose');
                    this.id = id;
                    $("[data-toggle=" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-content-' + id).html();
                        }
                    });
                    $("[data-toggle=" + id + "]").popover('show')
                }
            },
            hideTooltip(id) {
                $("[data-toggle=" + this.id + "]").popover('dispose');
                $("[data-toggle=receiver" + this.receiver_id + "]").popover('dispose');
                $("[data-toggle=pins" + this.pins + "]").popover('dispose');
                this.receiver_id = null;
                this.pins = null;
                this.id = null;
            },

            showPinToolTip(id){
                if (this.pins == null) {
                    this.pins = id;
                    $("[data-toggle=pins" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-pins-content-' + id).html();
                        }
                    });
                    $("[data-toggle=pins" + id + "]").popover('show')
                } else if (this.pins == id) {
                    $("[data-toggle=" + this.id + "]").popover('dispose');
                    this.pins = null;
                } else {
                    $("[data-toggle=pins" + this.pins + "]").popover('dispose');
                    this.pins = id;
                    $("[data-toggle=pins" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-pins-content-' + id).html();
                        }
                    });
                    $("[data-toggle=pins" + id + "]").popover('show')
                }
            },

            showReceiverTooltip(id) {
                if (this.receiver_id == null) {
                    this.receiver_id = id;
                    $("[data-toggle=receiver" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-receiver-content-' + id).html();
                        }
                    });
                    $("[data-toggle=receiver" + id + "]").popover('show')
                } else if (this.receiver_id == id) {
                    $("[data-toggle=receiver" + this.receiver_id + "]").popover('dispose');
                    this.receiver_id = null;
                } else {
                    $("[data-toggle=receiver" + this.receiver_id + "]").popover('dispose');
                    this.receiver_id = id;
                    $("[data-toggle=receiver" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-receiver-content-' + id).html();
                        }
                    });
                    $("[data-toggle=receiver" + id + "]").popover('show')
                }
            },
            resetSort(e) {
                this.query.id = '';
                this.query.rel_first_name = '';
                this.query.date = '';
                this.query.amount_sent = '';
                this.query.direction = '';
                this.query.page = '';
                this.loadData();
            },
            resetFilter(e) {
                this.query.paid = '';
                this.query.un_paid = '';
                this.query.partially_paid = '';
                this.query.direction = '';
                this.query.page = '';
                this.loadData();
            },
            search() {
                this.loadData()
            },
            filter() {
                this.loadData();
            },
            sumAmountSent(transfer) {
                return (parseFloat(transfer.amount_sent) + parseFloat(transfer.inc_charge ? transfer.inc_charge : 0) + (transfer.nxt_day_charge == null ? 0 : parseFloat(transfer.nxt_day_charge))).toFixed(2);
            },
            sort(direction) {
                this.query.direction = direction;
                this.loadData();
            },
            loadData() {
                let query = {};
                let filter = [];

                if (this.query.query) {
                    Object.assign(query, {'query': this.query.query})
                }
                if (this.query.id) {
                    Object.assign(query, {'id': this.query.id})
                }
                if (this.query.first_name) {
                    Object.assign(query, {'first_name': this.query.first_name})
                }
                if (this.query.date) {
                    Object.assign(query, {'date': this.query.date})
                }
                if (this.query.amount_sent) {
                    Object.assign(query, {'amount_sent': this.query.amount_sent})
                }
                if (this.query.direction) {
                    Object.assign(query, {'direction': this.query.direction})
                }
                if (this.query.paid) {
                    Object.assign(query, {'paid': this.query.paid});
                }
                if (this.query.un_paid) {
                    Object.assign(query, {'un_paid': this.query.un_paid});
                }
                if (this.query.partially_paid) {
                    Object.assign(query, {'partially_paid': this.query.partially_paid});
                }
                if (this.query.page) {
                    Object.assign(query, {'page': this.query.page});
                }
                if (this.query.transfer_request) {
                    Object.assign(query, {'transfer_request': this.query.transfer_request});
                }
                this.$inertia.visit(route('customers.show', this.customer.id), {
                    method: 'get',
                    data: {
                        ...query
                    }
                })
            },
        },
    }
</script>

<style scoped>
    .pinss {
        margin-top: -12px !important;

    }

    .t-header {
        padding-top: 10px !important;
        padding-bottom: 10px !important;
    }

    .bx-download:before {
        content: "\ea86";
    }

    .download-btn {
        font-size: 15px !important;
    }

    .action {
        padding-top: 4px !important;
        padding-bottom: 4px !important;
    }

    .action-transfer {
        padding-top: 10px !important;
        padding-bottom: 10px !important;
    }

    .img {
        border: none !important;
        border-radius: 0px !important;
    }

    .table-font {
        font-size: small !important;
    }

    .card {
        border: 1px solid #d2d6dc;
        border-radius: 0px !important;
        height: auto !important;
    }

    .card-one {
        border: 1px solid #d2d6dc;
        border-bottom: 0px;
    }

    table thead th {
        vertical-align: bottom;
        border-bottom: 1px solid #d2d6dc;
    }

    .container {
        padding: 0px;
    }

    .popover-content h4 {
        color: #00A1FF;
    }

    .popover-content h4 small {
        color: black;
    }

    .popover-content button.btn-primary {
        color: #00A1FF;
        border-color: #00A1FF;
        background: white;
    }

    .popover-content button.btn-default {
        color: gray;
        border-color: gray;
    }

    .custom-dropdown {
        margin-top: 0.5rem !important;
    }

    .input-group-text {
        padding: 0px !important;
        padding-left: 10px !important;
        padding-right: 10px !important;
    }

    .line {
        border-top: 1px dashed #C7CFD6;
        width: 100%;
    }

    .row-bg-color {
        background-color: #F2F4F4;
    }

    tr.spaceUnder > td {
        padding-bottom: 1em;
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

    .pins-tooltip {
        margin-top: 8px !important;
    }

    @media (max-width: 1199px) {
        .text-small {
            font-size: 11px !important;
        }

        .text-document {
            font-size: 8px !important;
        }

        .contact-info {
            padding-left: 14px !important;
        }
    }

    @media (min-width: 1200px) {
        .text-small {
            font-size: 14px !important;
        }
    }

</style>

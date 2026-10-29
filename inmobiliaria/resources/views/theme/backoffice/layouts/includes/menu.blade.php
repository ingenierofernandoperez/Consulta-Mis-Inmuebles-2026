<!-- Menu -->
<aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu flex-grow-0">
    <div class="container-xxl d-flex h-100">
        <ul class="menu-inner">
            <!-- Dashboards -->
            <li class="menu-item active">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                    <div data-i18n="Dashboards">{{__('menu.Dashboards.Dashboards')}}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="dashboards-crm.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-computer-line"></i>
                            <div data-i18n="CRM">{{__('menu.Dashboards.CRM')}}</div>
                        </a>
                    </li>
                    <li class="menu-item active">
                        <a href="index.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-bar-chart-line"></i>
                            <div data-i18n="Analytics">{{__('menu.Dashboards.Analytics')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="app-ecommerce-dashboard.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-shopping-cart-2-line"></i>
                            <div data-i18n="eCommerce">{{__('menu.Dashboards.eCommerce')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="app-logistics-dashboard.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-truck-line"></i>
                            <div data-i18n="Logistics">{{__('menu.Dashboards.Logistics')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="app-academy-dashboard.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-book-open-line"></i>
                            <div data-i18n="Academy">{{__('menu.Dashboards.Academy')}}</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Companies -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ri ri-article-line"></i>
                    <div data-i18n="Companies">{{__('menu.Companies.Companies')}}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('backoffice.agency.index') }}" class="menu-link menu">
                            <i class="menu-icon icon-base ri ri-checkbox-multiple-blank-line"></i>
                            <div data-i18n="Agencies">{{__('menu.Companies.Agencies')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu">
                            <i class="menu-icon icon-base ri ri-checkbox-multiple-blank-line"></i>
                            <div data-i18n="Residentials">{{__('menu.Companies.Residentials')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu">
                            <i class="menu-icon icon-base ri ri-checkbox-multiple-blank-line"></i>
                            <div data-i18n="Builders">{{__('menu.Companies.Builders')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="pages-faq.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-question-line"></i>
                            <div data-i18n="Types">{{__('menu.Companies.Types')}}</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Persons -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ri ri-layout-2-line"></i>
                    <div data-i18n="Persons">{{__('menu.Persons.Persons')}}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="layouts-without-menu.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-layout-4-line"></i>
                            <div data-i18n="Users">{{__('menu.Persons.Users')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="layouts-without-menu.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-layout-4-line"></i>
                            <div data-i18n="Roles">{{__('menu.Persons.Roles')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="../vertical-menu-template/" class="menu-link" target="_blank">
                            <i class="menu-icon icon-base ri ri-layout-left-line"></i>
                            <div data-i18n="Permissions">{{__('menu.Persons.Permissions')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="layouts-fluid.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-layout-top-line"></i>
                            <div data-i18n="Jobs">{{__('menu.Persons.Jobs')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="layouts-container.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-layout-top-2-line"></i>
                            <div data-i18n="Specialities">{{__('menu.Persons.Specialities')}}</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Real State -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ri ri-mail-open-line"></i>
                    <div data-i18n="Real State">{{__('menu.Real State.Real State')}}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon icon-base ri ri-shopping-cart-2-line"></i>
                            <div data-i18n="Properties">{{__('menu.Real State.Properties')}}</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                    <div data-i18n="Attributes">{{__('menu.Real State.Attributes')}}</div>
                                </a>
                                <ul class="menu-sub">
                                    <li class="menu-item">
                                        <a href="app-ecommerce-product-list.html" class="menu-link">
                                            <div data-i18n="Internal">{{__('menu.Real State.Internal')}}</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="app-ecommerce-product-add.html" class="menu-link">
                                            <div data-i18n="External">{{__('menu.Real State.External')}}</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="app-ecommerce-category-list.html" class="menu-link">
                                            <div data-i18n="Sectors">{{__('menu.Real State.Sectors')}}</div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="app-ecommerce-dashboard.html" class="menu-link">
                                <div data-i18n="Categories">{{__('menu.Real State.Categories')}}</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-chat.html" class="menu-link">
                                <div data-i18n="Conditions">{{__('menu.Real State.Conditions')}}</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                    <div data-i18n="Entities">{{__('menu.Real State.Entities')}}</div>
                                </a>
                                <ul class="menu-sub">
                                    <li class="menu-item">
                                        <a href="app-ecommerce-product-list.html" class="menu-link">
                                            <div data-i18n="Types">{{__('menu.Real State.Types')}}</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="app-ecommerce-product-add.html" class="menu-link">
                                            <div data-i18n="Entities">{{__('menu.Real State.Entities')}}</div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="app-chat.html" class="menu-link">
                                <div data-i18n="Tags">{{__('menu.Real State.Tags')}}</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-ecommerce-dashboard.html" class="menu-link">
                                    <div data-i18n="Status">{{__('menu.Real State.Status')}}</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-chat.html" class="menu-link">
                                <div data-i18n="Stratums">{{__('menu.Real State.Stratums')}}</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-calendar.html" class="menu-link">
                                <div data-i18n="Type of Areas">{{__('menu.Real State.Type of Areas')}}</div>
                                </a>
                            </li>


                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="Order">Order</div>
                                </a>
                                <ul class="menu-sub">
                                <li class="menu-item">
                                    <a href="app-ecommerce-order-list.html" class="menu-link">
                                    <div data-i18n="Order List">Order List</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-order-details.html" class="menu-link">
                                    <div data-i18n="Order Details">Order Details</div>
                                    </a>
                                </li>
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="Customer">Customer</div>
                                </a>
                                <ul class="menu-sub">
                                <li class="menu-item">
                                    <a href="app-ecommerce-customer-all.html" class="menu-link">
                                    <div data-i18n="All Customers">All Customers</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                                    <div data-i18n="Customer Details">Customer Details</div>
                                    </a>
                                    <ul class="menu-sub">
                                    <li class="menu-item">
                                        <a href="app-ecommerce-customer-details-overview.html" class="menu-link">
                                        <div data-i18n="Overview">Overview</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="app-ecommerce-customer-details-security.html" class="menu-link">
                                        <div data-i18n="Security">Security</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="app-ecommerce-customer-details-billing.html" class="menu-link">
                                        <div data-i18n="Address & Billing">Address & Billing</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="app-ecommerce-customer-details-notifications.html" class="menu-link">
                                        <div data-i18n="Notifications">Notifications</div>
                                        </a>
                                    </li>
                                    </ul>
                                </li>
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="app-ecommerce-manage-reviews.html" class="menu-link">
                                <div data-i18n="Manage Reviews">Manage Reviews</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-ecommerce-referral.html" class="menu-link">
                                <div data-i18n="Referrals">Referrals</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="Settings">Settings</div>
                                </a>
                                <ul class="menu-sub">
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-detail.html" class="menu-link">
                                    <div data-i18n="Store Details">Store Details</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-payments.html" class="menu-link">
                                    <div data-i18n="Payments">Payments</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-checkout.html" class="menu-link">
                                    <div data-i18n="Checkout">Checkout</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-shipping.html" class="menu-link">
                                    <div data-i18n="Shipping & Delivery">Shipping & Delivery</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-locations.html" class="menu-link">
                                    <div data-i18n="Locations">Locations</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-notifications.html" class="menu-link">
                                    <div data-i18n="Notifications">Notifications</div>
                                    </a>
                                </li>
                                </ul>
                            </li>
                        </ul>

                    </li>
                    <li class="menu-item">
                        <a href="app-kanban.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-drag-drop-line"></i>
                            <div data-i18n="Kanban">Kanban</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon icon-base ri ri-shield-user-line"></i>
                            <div data-i18n="Glossary">{{__('menu.Real State.Glossary')}}</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="app-access-roles.html" class="menu-link">
                                    <div data-i18n="Types">{{__('menu.Real State.Types')}}</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-access-permission.html" class="menu-link">
                                    <div data-i18n="Glossary">{{__('menu.Real State.Glossary')}}</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon icon-base ri ri-shield-user-line"></i>
                            <div data-i18n="Banners">{{__('menu.Real State.Banners')}}</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="app-access-roles.html" class="menu-link">
                                    <div data-i18n="Types">{{__('menu.Real State.Types')}}</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-access-permission.html" class="menu-link">
                                    <div data-i18n="Banners">{{__('menu.Real State.Banners')}}</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon icon-base ri ri-shopping-cart-2-line"></i>
                            <div data-i18n="eCommerce">eCommerce</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="app-ecommerce-dashboard.html" class="menu-link">
                                <div data-i18n="Dashboard">Dashboard</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="Products">Products</div>
                                </a>
                                <ul class="menu-sub">
                                <li class="menu-item">
                                    <a href="app-ecommerce-product-list.html" class="menu-link">
                                    <div data-i18n="Product List">Product List</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-product-add.html" class="menu-link">
                                    <div data-i18n="Add Product">Add Product</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-category-list.html" class="menu-link">
                                    <div data-i18n="Category List">Category List</div>
                                    </a>
                                </li>
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="Order">Order</div>
                                </a>
                                <ul class="menu-sub">
                                <li class="menu-item">
                                    <a href="app-ecommerce-order-list.html" class="menu-link">
                                    <div data-i18n="Order List">Order List</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-order-details.html" class="menu-link">
                                    <div data-i18n="Order Details">Order Details</div>
                                    </a>
                                </li>
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="Customer">Customer</div>
                                </a>
                                <ul class="menu-sub">
                                <li class="menu-item">
                                    <a href="app-ecommerce-customer-all.html" class="menu-link">
                                    <div data-i18n="All Customers">All Customers</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                                    <div data-i18n="Customer Details">Customer Details</div>
                                    </a>
                                    <ul class="menu-sub">
                                    <li class="menu-item">
                                        <a href="app-ecommerce-customer-details-overview.html" class="menu-link">
                                        <div data-i18n="Overview">Overview</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="app-ecommerce-customer-details-security.html" class="menu-link">
                                        <div data-i18n="Security">Security</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="app-ecommerce-customer-details-billing.html" class="menu-link">
                                        <div data-i18n="Address & Billing">Address & Billing</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="app-ecommerce-customer-details-notifications.html" class="menu-link">
                                        <div data-i18n="Notifications">Notifications</div>
                                        </a>
                                    </li>
                                    </ul>
                                </li>
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="app-ecommerce-manage-reviews.html" class="menu-link">
                                <div data-i18n="Manage Reviews">Manage Reviews</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-ecommerce-referral.html" class="menu-link">
                                <div data-i18n="Referrals">Referrals</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="Settings">Settings</div>
                                </a>
                                <ul class="menu-sub">
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-detail.html" class="menu-link">
                                    <div data-i18n="Store Details">Store Details</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-payments.html" class="menu-link">
                                    <div data-i18n="Payments">Payments</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-checkout.html" class="menu-link">
                                    <div data-i18n="Checkout">Checkout</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-shipping.html" class="menu-link">
                                    <div data-i18n="Shipping & Delivery">Shipping & Delivery</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-locations.html" class="menu-link">
                                    <div data-i18n="Locations">Locations</div>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="app-ecommerce-settings-notifications.html" class="menu-link">
                                    <div data-i18n="Notifications">Notifications</div>
                                    </a>
                                </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base ri ri-book-open-line"></i>
                        <div data-i18n="Academy">Academy</div>
                        </a>
                        <ul class="menu-sub">
                        <li class="menu-item">
                            <a href="app-academy-dashboard.html" class="menu-link">
                            <div data-i18n="Dashboard">Dashboard</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="app-academy-course.html" class="menu-link">
                            <div data-i18n="My Course">My Course</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="app-academy-course-details.html" class="menu-link">
                            <div data-i18n="Course Details">Course Details</div>
                            </a>
                        </li>
                        </ul>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base ri ri-truck-line"></i>
                        <div data-i18n="Logistics">Logistics</div>
                        </a>
                        <ul class="menu-sub">
                        <li class="menu-item">
                            <a href="app-logistics-dashboard.html" class="menu-link">
                            <div data-i18n="Dashboard">Dashboard</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="app-logistics-fleet.html" class="menu-link">
                            <div data-i18n="Fleet">Fleet</div>
                            </a>
                        </li>
                        </ul>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base ri ri-article-line"></i>
                        <div data-i18n="Invoice">Invoice</div>
                        </a>
                        <ul class="menu-sub">
                        <li class="menu-item">
                            <a href="app-invoice-list.html" class="menu-link">
                            <div data-i18n="List">List</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="app-invoice-preview.html" class="menu-link">
                            <div data-i18n="Preview">Preview</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="app-invoice-edit.html" class="menu-link">
                            <div data-i18n="Edit">Edit</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="app-invoice-add.html" class="menu-link">
                            <div data-i18n="Add">Add</div>
                            </a>
                        </li>
                        </ul>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base ri ri-user-line"></i>
                        <div data-i18n="Users">Users</div>
                        </a>
                        <ul class="menu-sub">
                        <li class="menu-item">
                            <a href="app-user-list.html" class="menu-link">
                            <div data-i18n="List">List</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <div data-i18n="View">View</div>
                            </a>
                            <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="app-user-view-account.html" class="menu-link">
                                <div data-i18n="Account">Account</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-user-view-security.html" class="menu-link">
                                <div data-i18n="Security">Security</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-user-view-billing.html" class="menu-link">
                                <div data-i18n="Billing & Plans">Billing & Plans</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-user-view-notifications.html" class="menu-link">
                                <div data-i18n="Notifications">Notifications</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="app-user-view-connections.html" class="menu-link">
                                <div data-i18n="Connections">Connections</div>
                                </a>
                            </li>
                            </ul>
                        </li>
                        </ul>
                    </li>
                </ul>
            </li>
            <!-- Services -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ri ri-article-line"></i>
                    <div data-i18n="Services">{{__('menu.Services.Services')}}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu">
                            <i class="menu-icon icon-base ri ri-checkbox-multiple-blank-line"></i>
                            <div data-i18n="Services">{{__('menu.Services.Services')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="pages-faq.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-question-line"></i>
                            <div data-i18n="Types">{{__('menu.Services.Types')}}</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Products -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ri ri-article-line"></i>
                    <div data-i18n="Products">{{__('menu.Products.Products')}}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu">
                            <i class="menu-icon icon-base ri ri-checkbox-multiple-blank-line"></i>
                            <div data-i18n="Products">{{__('menu.Products.Products')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="pages-faq.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-question-line"></i>
                            <div data-i18n="Types">{{__('menu.Products.Types')}}</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- News -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ri ri-article-line"></i>
                    <div data-i18n="News">{{__('menu.News.News')}}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu">
                            <i class="menu-icon icon-base ri ri-checkbox-multiple-blank-line"></i>
                            <div data-i18n="News">{{__('menu.News.News')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="pages-faq.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-question-line"></i>
                            <div data-i18n="Types">{{__('menu.News.Types')}}</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Settings -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ri ri-archive-line"></i>
                    <div data-i18n="Settings">{{__('menu.Settings.Settings')}}</div>
                </a>
                <ul class="menu-sub">
                    <!-- Parameters -->
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon icon-base ri ri-bank-card-2-line"></i>
                            <div data-i18n="Parameters">{{__('menu.Settings.Parameters')}}</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="cards-basic.html" class="menu-link">
                                    <div data-i18n="Locations">{{__('menu.Settings.Locations')}}</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="cards-basic.html" class="menu-link">
                                    <div data-i18n="Variables">{{__('menu.Settings.Variables')}}</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <!-- Connections -->
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon icon-base ri ri-bank-card-2-line"></i>
                            <div data-i18n="Connections">{{__('menu.Connections.Connections')}}</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="cards-basic.html" class="menu-link">
                                    <div data-i18n="APIs">{{__('menu.Connections.APIs')}}</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="cards-basic.html" class="menu-link">
                                    <div data-i18n="Others">{{__('menu.Connections.Others')}}</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
            <!-- Reports -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon icon-base ri ri-article-line"></i>
                    <div data-i18n="Reports">{{__('menu.Reports.Reports')}}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu">
                            <i class="menu-icon icon-base ri ri-checkbox-multiple-blank-line"></i>
                            <div data-i18n="Reports">{{__('menu.Reports.Reports')}}</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="pages-faq.html" class="menu-link">
                            <i class="menu-icon icon-base ri ri-question-line"></i>
                            <div data-i18n="Types">{{__('menu.Reports.Types')}}</div>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</aside>
<!-- / Menu -->
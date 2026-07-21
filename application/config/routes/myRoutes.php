<?php

// Routing Auth Controller
$route['auth'] = 'auth/index';
$route['logout'] = 'auth/logout';
$route['blocked'] = 'auth/blocked';
$route['signup'] = 'auth/auth_signup';

// Routing Admin Controller
$route['admin/dashboard'] = 'admin/dashboard';
$route['admin/tenant'] = 'admin/tenants';
$route['admin/storeTenants'] = 'admin/storeTenants';
$route['admin/updateTenants'] = 'admin/updateTenants';
$route['admin/deleteTenants'] = 'admin/deleteTenants';

// Routing User Controller
$route['admin/user'] = 'admin/users';
$route['admin/storeUsers'] = 'admin/storeUsers';
$route['admin/updateUsers'] = 'admin/updateUsers';
$route['admin/deleteUsers'] = 'admin/deleteUsers';

// Routing Menu Controller
$route['admin/menus'] = 'admin/menus';
$route['admin/storeMenus'] = 'admin/storeMenus';
$route['admin/updateMenus'] = 'admin/updateMenus';
$route['admin/deleteMenus'] = 'admin/deleteMenus';
$route['admin/updateAccessRole'] = 'admin/saveAccessRole';

// Routing Role Controller
$route['admin/roles'] = 'admin/roles';
$route['admin/storeRoles'] = 'admin/storeRoles';
$route['admin/updateRoles'] = 'admin/updateRoles';
$route['admin/deleteRoles'] = 'admin/deleteRoles';

// Routing Tenant Controller
$route['tenant/dashboard'] = 'tenant/index';
$route['tenant/menus'] = 'tenant/listMenus';
$route['tenant/getMenus']['get'] = 'tenant/getMenus';
$route['tenant/storeMenus'] = 'tenant/insertMenus';
$route['tenant/updateMenus/(:any)'] = 'tenant/editMenus/$1';
$route['tenant/deleteMenus'] = 'tenant/deleteMenus';

$route['tenant/orders'] = 'order/ordersIn';
$route['tenant/orders/get_orders_ajax'] = 'order/get_orders_ajax';
$route['tenant/orders/update_status/(:any)/(:any)'] = 'order/update_status/$1/$2';
$route['tenant/orders/history'] = 'order/ordersHistory';
$route['tenant/orders/print_receipt/(:any)'] = 'order/print_receipt/$1';
$route['tenant/orders/update_status/(:any)/(:any)'] = 'order/update_status_ajax/$1/$2';

// Routing Download Report
$route['tenant/orders/export_excel'] = 'order/export_excel';
$route['tenant/orders/export_pdf'] = 'order/export_pdf';

// SSE Routing
$route['tenant/orders_stream'] = 'orders_polling/index';

// Routing Order Controller
$route['ordered/store'] = 'order/orders_store';
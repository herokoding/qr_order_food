<?php

// Routing Auth Controller
$route['auth'] = 'auth/index';
$route['logout'] = 'auth/logout';
$route['blocked'] = 'auth/blocked';
$route['signup'] = 'auth/auth_signup';

// Routing Tenant Controller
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
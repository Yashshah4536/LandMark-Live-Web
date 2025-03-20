<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/*
  |--------------------------------------------------------------------------
  | Display Debug backtrace
  |--------------------------------------------------------------------------
  |
  | If set to TRUE, a backtrace will be displayed along with php errors. If
  | error_reporting is disabled, the backtrace will not display, regardless
  | of this setting
  |
 */
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
  |--------------------------------------------------------------------------
  | File and Directory Modes
  |--------------------------------------------------------------------------
  |
  | These prefs are used when checking and setting modes when working
  | with the file system.  The defaults are fine on servers with proper
  | security, but you may wish (or even need) to change the values in
  | certain environments (Apache running a separate process for each
  | user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
  | always be used to set the mode correctly.
  |
 */
defined('FILE_READ_MODE') OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE') OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE') OR define('DIR_WRITE_MODE', 0755);


define('VENDORS_PATH', 'uploads/vendors/');

/*
  |--------------------------------------------------------------------------
  | File Stream Modes
  |--------------------------------------------------------------------------
  |
  | These modes are used when working with fopen()/popen()
  |
 */
defined('FOPEN_READ') OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE') OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE') OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE') OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE') OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE') OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT') OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT') OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
  |--------------------------------------------------------------------------
  | Exit Status Codes
  |--------------------------------------------------------------------------
  |
  | Used to indicate the conditions under which the script is exit()ing.
  | While there is no universal standard for error codes, there are some
  | broad conventions.  Three such conventions are mentioned below, for
  | those who wish to make use of them.  The CodeIgniter defaults were
  | chosen for the least overlap with these conventions, while still
  | leaving room for others to be defined in future versions and user
  | applications.
  |
  | The three main conventions used for determining exit status codes
  | are as follows:
  |
  |    Standard C/C++ Library (stdlibc):
  |       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
  |       (This link also contains other GNU-specific conventions)
  |    BSD sysexits.h:
  |       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
  |    Bash scripting:
  |       http://tldp.org/LDP/abs/html/exitcodes.html
  |
 */
defined('EXIT_SUCCESS') OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR') OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG') OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE') OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS') OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT') OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE') OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN') OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX') OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code



define('SCHEME', 'http://');
define('SERVER_BASE', SCHEME . 'localhost/rising_landmarklive');

define('SERVER_URL', SERVER_BASE . '/');
define('SITE_URL', SERVER_URL);
define('LOGIN_URL', SERVER_URL . 'login');
define('LOGOUT_URL', SERVER_URL . 'logout');

define('DASHBOARD_URL', SERVER_URL . 'dashboard');

define('CUSTOMERS_IMAGE_URL', SERVER_URL . 'uploads/customers/');
define('CUSTOMERS_IMAGE_PATH', 'uploads/customers/');


define('ADMIN_ASSETS_URL', SERVER_URL . 'assets/');
define('FRONT_ASSETS_URL', SERVER_URL . 'assets/frontend/');

define('CLIENT_NAME', 'Landmark Live');

/* Roles : 0=Read, 1=Write, 2=Delete */
define('ACTION_READ', 1);
define('ACTION_WRITE', 2);
define('ACTION_EDIT', 3);
define('ACTION_DELETE', 4);

/* Permissions */
define('PERMISSION_STAFF', 1);
define('PERMISSION_COMPANY', 2);
define('PERMISSION_COMPANY_USER', 3);
define('PERMISSION_HAMALI', 4);
define('PERMISSION_LOCATION', 5);
define('PERMISSION_MAKE', 6);
define('PERMISSION_PRODUCT', 7);
define('PERMISSION_RATE', 8);
define('PERMISSION_SUPPLIER', 9);
define('PERMISSION_PRODUCT_TYPE', 10);
define('PERMISSION_UNIT', 11);
define('PERMISSION_UNLOADING_CLERK', 12);
define('PERMISSION_VEHICAL', 13);
define('PERMISSION_WAREHOUSE', 14);
define('PERMISSION_CONTRACT_DELIVERY', 15);
define('PERMISSION_CONTRACT_HAMALI', 16);
define('PERMISSION_CONTRACT_STORAGE', 17);
define('PERMISSION_CONTRACT_SUPPLIER', 18);
define('PERMISSION_ORDER', 19);
define('PERMISSION_RECEIPT', 20);


define('FROM_APP', 0);
define('FROM_WEB', 1);

define('SAHYOG_BANK_CHECK_URL', SERVER_URL . 'uploads/bank_checks/');
define('SAHYOG_BANK_CHECK_PATH', 'uploads/bank_checks/');

define('SAHYOG_LOAN_CHECK_URL', SERVER_URL . 'uploads/loan_checks/');
define('SAHYOG_LOAN_CHECK_PATH', 'uploads/loan_checks/');

define('EDUCATION_CHECK_URL', SERVER_URL . 'uploads/education_checks/');
define('EDUCATION_CHECK_PATH', 'uploads/education_checks/');

define('TRADE_CENTER_URL', SERVER_URL . 'uploads/trade_center_category/');
define('TRADE_CENTER_PATH', 'uploads/trade_center_category/');

define('NEWS_URL', SERVER_URL . 'uploads/news/');
define('NEWS_PATH', 'uploads/news/');

define('NON_PFC_USER_URL', SERVER_URL . 'uploads/non_pfc_users/');
define('NON_PFC_USER_PATH', 'uploads/non_pfc_users/');

//MEDICAL_CHECK_PATH


define('MEDICAL_CHECK_URL', SERVER_URL . 'uploads/medical/');
define('MEDICAL_CHECK_PATH', 'uploads/medical/');


define('MEDICAL_FILES_URL', SERVER_URL . 'uploads/medical/');
define('MEDICAL_FILES_PATH', 'uploads/medical/');

/*
define('SCHEME', 'http://');
define('SERVER_BASE', SCHEME . 'localhost/rising_landmarklive');

define('SERVER_URL', SERVER_BASE . '/');
define('SITE_URL', SERVER_URL);
define('LOGIN_URL', SERVER_URL . 'login');
define('LOGOUT_URL', SERVER_URL . 'logout');

define('DASHBOARD_URL', SERVER_URL . 'dashboard');

define('CUSTOMERS_IMAGE_URL', SERVER_URL . 'uploads/customers/');
define('CUSTOMERS_IMAGE_PATH', 'uploads/customers/');


define('ADMIN_ASSETS_URL', SERVER_URL . 'assets/');
define('FRONT_ASSETS_URL', SERVER_URL . 'assets/frontend/');

define('CLIENT_NAME', 'Landmark Live');

define('ACTION_READ', 1);
define('ACTION_WRITE', 2);
define('ACTION_EDIT', 3);
define('ACTION_DELETE', 4);


define('PERMISSION_STAFF', 1);
define('PERMISSION_COMPANY', 2);
define('PERMISSION_COMPANY_USER', 3);
define('PERMISSION_HAMALI', 4);
define('PERMISSION_LOCATION', 5);
define('PERMISSION_MAKE', 6);
define('PERMISSION_PRODUCT', 7);
define('PERMISSION_RATE', 8);
define('PERMISSION_SUPPLIER', 9);
define('PERMISSION_PRODUCT_TYPE', 10);
define('PERMISSION_UNIT', 11);
define('PERMISSION_UNLOADING_CLERK', 12);
define('PERMISSION_VEHICAL', 13);
define('PERMISSION_WAREHOUSE', 14);
define('PERMISSION_CONTRACT_DELIVERY', 15);
define('PERMISSION_CONTRACT_HAMALI', 16);
define('PERMISSION_CONTRACT_STORAGE', 17);
define('PERMISSION_CONTRACT_SUPPLIER', 18);
define('PERMISSION_ORDER', 19);
define('PERMISSION_RECEIPT', 20);


define('FROM_APP', 0);
define('FROM_WEB', 1);

define('NEWS_URL', SERVER_URL . 'uploads/news/');
define('NEWS_PATH', 'uploads/news/');

define('SAHYOG_BANK_CHECK_URL', SERVER_URL . 'uploads/bank_checks/');
define('SAHYOG_BANK_CHECK_PATH', 'uploads/bank_checks/');

define('SAHYOG_LOAN_CHECK_URL', SERVER_URL . 'uploads/loan_checks/');
define('SAHYOG_LOAN_CHECK_PATH', 'uploads/loan_checks/');

define('EDUCATION_CHECK_URL', SERVER_URL . 'uploads/education_checks/');
define('EDUCATION_CHECK_PATH', 'uploads/education_checks/');

define('TRADE_CENTER_URL', SERVER_URL . 'uploads/trade_center_category/');
define('TRADE_CENTER_PATH', 'uploads/trade_center_category/');

define('NON_PFC_USER_URL', SERVER_URL . 'uploads/non_pfc_users/');
define('NON_PFC_USER_PATH', 'uploads/non_pfc_users/');
*/
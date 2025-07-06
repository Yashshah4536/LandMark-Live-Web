<?php

defined('BASEPATH') OR exit('No direct script access allowed');

function __autoload($classname)
{
    if (strpos($classname, 'CI_') !== 0)
    {
        $file = APPPATH . 'libraries/' . $classname . '.php';

        if (file_exists($file) && is_file($file))
        {
            @include_once $file;
        }
    }
}

/*
  | -------------------------------------------------------------------------
  | URI ROUTING
  | -------------------------------------------------------------------------
  | This file lets you re-map URI requests to specific controller functions.
  |
  | Typically there is a one-to-one relationship between a URL string
  | and its corresponding controller class/method. The segments in a
  | URL normally follow this pattern:
  |
  |	example.com/class/method/id/
  |
  | In some instances, however, you may want to remap this relationship
  | so that a different class/function is called than the one
  | corresponding to the URL.
  |
  | Please see the user guide for complete details:
  |
  |	https://codeigniter.com/user_guide/general/routing.html
  |
  | -------------------------------------------------------------------------
  | RESERVED ROUTES
  | -------------------------------------------------------------------------
  |
  | There are three reserved routes:
  |
  |	$route['default_controller'] = 'welcome';
  |
  | This route indicates which controller class should be loaded if the
  | URI contains no data. In the above example, the "welcome" class
  | would be loaded.
  |
  |	$route['404_override'] = 'errors/page_missing';
  |
  | This route will tell the Router which controller/method to use if those
  | provided in the URL cannot be matched to a valid route.
  |
  |	$route['translate_uri_dashes'] = FALSE;
  |
  | This is not exactly a route, but allows you to automatically route
  | controller and method names that contain dashes. '-' isn't a valid
  | class or method name character, so it requires translation.
  | When you set this option to TRUE, it will replace ALL dashes in the
  | controller and method URI segments.
  |
  | Examples:	my-controller/index	-> my_controller/index
  |		my-controller/my-method	-> my_controller/my_method
 */
$route['default_controller'] = 'front';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;
$route['admin/login'] = 'login';
$route['dashboard/(:any)'] = 'dashboard/index/$1';
$route['apis/category'] = 'api_category';
$route['apis/category/(:any)'] = 'api_category/$1';
$route['apis/masters'] = 'api_masters';
$route['apis/masters/(:any)'] = 'api_masters/$1';

$route['apis/dboard'] = 'api_dboard';
$route['apis/dboard/(:any)'] = 'api_dboard/$1';

$route['apis/device'] = 'api_device';
$route['apis/device/(:any)'] = 'api_device/$1';
$route['apis/donation'] = 'api_donation';
$route['apis/donation/(:any)'] = 'api_donation/$1';
$route['apis/event'] = 'api_event';
$route['apis/event/(:any)'] = 'api_event/$1';
$route['apis/news'] = 'api_news';
$route['apis/news/(:any)'] = 'api_news/$1';
$route['apis/registers'] = 'api_registers';
$route['apis/registers/(:any)'] = 'api_registers/$1';
$route['apis/requests/(.+)'] = 'api_requests/$1';
$route['apis/requests'] = 'api_requests';
$route['apis/requests/(:any)'] = 'api_requests/$1';
$route['apis/sahyog'] = 'api_sahyog';
$route['apis/sahyog/(:any)'] = 'api_sahyog/$1';
$route['apis/job'] = 'api_job';
$route['apis/job/(:any)'] = 'api_job/$1';
$route['apis/recruiter'] = 'api_recruiter';
$route['apis/recruiter/(:any)'] = 'api_recruiter/$1';
$route['apis/unity'] = 'api_unity';
$route['apis/unity/(:any)'] = 'api_unity/$1';


$route['apis/marketplace'] = 'api_marketplace';
$route['apis/marketplace/(:any)'] = 'api_marketplace/$1';

$route['apis/get_otp_template'] = 'api_requests/get_otp_template';
$route['demo/apis/requests/get_version'] = 'api_requests/get_version';


$route['apis/medical'] = 'api_medical';
$route['apis/medical/(:any)'] = 'api_medical/$1';

$route['apis/get_module_url/(:any)/(:any)'] = 'api_requests/get_module_url/$1/$2';
$route['apis/clear_app_session'] = 'api_requests/clear_app_session';

/* frontend URLs */

$route['events/(:any)'] = 'front/event/$1';
$route['events/dharmshala/(:any)'] = 'front/dharmshala/$1';
$route['families/(:any)'] = 'front/edit_family/$1';
$route['families/members/(:any)/(:any)'] = 'front/edit_family_member/$1/$2';
$route['front/login'] = 'login/front_login';

$route['social/news'] = "fe_social/news";
$route['social/news_details/(:any)'] = "fe_social/news_details/$1";
$route['social/darshika'] = "fe_social/darshika";
$route['social/vanita'] = "fe_social/vanita";
$route['social/melap'] = "fe_social/melap";

$route['social/lifeline'] = "fe_social/lifeline";
$route['social/lifeline/search/result'] = "fe_social/search_lifeline";

$route['social/directory'] = "fe_social/directory";
$route['social/directory/search/result'] = "fe_social/search_directory";

$route['social/news/post_news_login'] = "fe_news/post_news_login";
$route['social/news/post_news'] = "fe_news/post_news";

$route['social/darshika/search'] = "fe_darshika/index";
$route['social/darshika/search/result'] = "fe_darshika/search";
$route['social/darshika/search/vastipatrak/(:any)'] = "fe_darshika/vastipatrak/$1";

$route['social/darshika/add_family'] = "fe_darshika/add_family";
$route['social/darshika/modification_login'] = "fe_darshika/modification_login";
$route['social/darshika/merge_family_login'] = "fe_darshika/merge_family_login";
$route['social/darshika/split_family_login'] = "fe_darshika/split_family_login";

$route['social/darshika/edit_family'] = "fe_darshika/edit_family";
$route['social/darshika/save_family'] = "fe_darshika/save_family";
$route['social/darshika/add_member/(:any)'] = "fe_darshika/add_member/$1";
$route['social/darshika/edit_member/(:any)/(:any)'] = "fe_darshika/edit_member/$1/$2";
$route['social/darshika/save_member'] = "fe_darshika/save_member";
$route['social/darshika/merge_family'] = "fe_darshika/merge_family";
$route['social/darshika/split_family'] = "fe_darshika/split_family";
$route['social/darshika/add_merge_family/(:any)/(:any)'] = "fe_darshika/add_merge_family/$1/$2";
$route['social/darshika/add_merge_family/(:any)/(:any)/(:any)/(:any)'] = "fe_darshika/add_merge_family/$1/$2/$3/$4";
$route['social/darshika/add_split_family/(:any)/(:any)'] = "fe_darshika/add_split_family/$1/$2";

$route['social/melap/search'] = "fe_melap/search";
$route['social/melap/search/result'] = "fe_melap/search_result";
$route['social/melap/search/result/details/(:any)'] = "fe_melap/search_result_details/$1";
$route['social/melap/modification_login'] = "fe_melap/modification_login";
$route['social/melap/modification_form'] = "fe_melap/modification_form";
$route['social/melap/new_registration'] = "fe_melap/new_registration";

$route['sahyog/request'] = "fe_sahyog/index";
$route['sahyog/request/lists'] = "fe_sahyog/request_lists";

$route['sahyog/education'] = "fe_sahyog/education";
$route['sahyog/education/lists'] = "fe_sahyog/education_lists";

$route['sahyog/hostel'] = "fe_sahyog/hostel";
$route["sahyog/hostel/lists"] = "fe_sahyog/hostel_lists";

$route['sahyog/loan'] = "fe_sahyog/loan";
$route["sahyog/loan/lists"] = "fe_sahyog/loan_lists";

$route['employment'] = "fe_employment/index";
$route['employment/create_profile'] = "fe_employment/profile";
$route['employment/view_resume'] = "fe_employment/view_resume";
$route['employment/view_details/(:any)'] = "fe_employment/view_details/$1";
$route['employment/view_jobs'] = "fe_employment/view_jobs";

$route['trade_center/seller'] = "fe_seller/index";
$route['trade_center/seller/create_profile'] = "fe_seller/profile";

$route['medical'] = "fe_medical/index";
$route["medical/lists"] = "fe_medical/medical_lists";

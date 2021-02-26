<?php defined('DIRECT') OR exit('No direct script access allowed');
/**
 * Routes
 *
 * Turan Karatuğ - <tkaratug@hotmail.com.tr>
 */

return [
	// 'anasayfa'				=> 'frontend/home/index',
	// 'username/([a-zA-Z]+)'	=> 'frontend/home/username/$1',
	// 'userid/(\d+)'			=> 'frontend/home/userid/$1',
	// 'backend'				=> 'backend/dashboard/index',
	'login' 							=> 'login/index',
	'register' 							=> 'login/register',
	'logout' 							=> 'login/logout',
	'index' 							=> 'index/index',
	'dashboard' 						=> 'dashboard/index',
	'deals'								=> 'deals/index',
	'deal-page/(\d+)' 					=> 'dealpage/index/$1',
	'clients' 							=> 'clients/index',
	'clients-company' 					=> 'clientscompany/index',
	'clients-company-page/(\d+)' 		=> 'clientscompanypage/index/$1',
	'company' 							=> 'company/index',
	'company-page/(\d+)' 				=> 'companypage/index',
	'documents' 						=> 'documents/index',
	'document_delete' 					=> 'documents/delete',
	'kontragent-page/(\d+)' 			=> 'kontragentpage/index',
	'kontragenty' 						=> 'kontragenty/index',
	'pages-login' 						=> 'pageslogin/index',
	'transactions/([\d_]*)/([\d_]*)' 	=> 'transactions/index/$1/$2',
	'users' 							=> 'users/index',
	'migrations' 						=> 'migrations/index',
	'dogovor' 							=> 'dogovor/index',
];
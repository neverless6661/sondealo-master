<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

/*
|--------------------------------------------------------------------------
| Supernova - Consideraciónes
|--------------------------------------------------------------------------
|
| Las rutas declaradas deberán expresar el contenido a mostrar y
| deberán de escribirse en el idioma principal de la aplicación
|
 */

Route::get('/', 'LandingController@home');

/*envia correo al registrar desde tablet*/
Route::get('/mail/send/{username}/', 'EmailController@sendEmailRegistroTablet');

Route::get('/mail/cupon-send/{correo}/{sucursal}/{folio?}', 'EmailController@sendCupon');

/* ruta nuevo registro  agregada 29-12-2020*/
Route::post('/registrar-usuario', 'PaymentController@newSubscription')->name('nuevo_usuario');

Route::post('renovar-plan', 'PaymentController@renewplan');

Route::post('subscribirse', 'EmailController@Subscribirse');
Route::post('contactando', 'EmailController@contactando');

Route::get('/plan/{id?}', 'PaymentController@paymentview');
Route::post('/adquirir-plan', 'PaymentController@newplan');

Route::get('/renovar/{id_reg}-{id_plan}-4658767', 'PaymentController@renewview');
Route::get('/dia_corte/{id_reg}', 'PaymentController@getDaysLeft');
Route::get('/datos_de_factura/{id_reg}', 'PaymentController@invoiceDetails');

Route::get("/terminos-y-condiciones", function () {return view('terms');});
Route::get("/cambiar-contrasena", function () {return view('recovery');});

Route::post('/plan-spei', 'PaymentController@speiPay');
Route::post('/plan-oxxo', 'PaymentController@oxxoPay');

Route::get('/ficha-oxxo/{reference}/{monto}', 'PaymentController@oxxoCard');
Route::get('/ficha-spei/{clabe}/{monto}', 'PaymentController@speiCard');
Route::post('/renovar-spei', 'PaymentController@speiRenew');
Route::post('/renovar-oxxo', 'PaymentController@oxxoRenew');

Route::get("/email", function () {
    return view('email_notification', [
        'title'       => 'Cambiar contraseña',
        'messageMail' => 'Para cambiar tu contraseña da click sobre el siguiente link',
        'targetTitle' => 'Nueva Contraseña',
        'targetLink'  => '/cambiar-contrasena-09876543567899087654',
    ]);
});

// Conekta Webhooks
Route::post('/conekta-webhook', 'PaymentController@conektaWebhook');

// Webservice
Route::post("/api/change-user-plan", 'PaymentController@changeUserPlan');
Route::post("/api/cancel-user-plan", 'PaymentController@cancelUserPlan');
Route::get("/bienvenido-{id_plan}", 'PaymentController@wellcomeReg');

Route::post('/api/plan-create', 'Plancontroller@store');
Route::post('/api/plan-update', 'Plancontroller@update');
Route::post('/api/plan-delete/{plan}', 'Plancontroller@destroy');

// Punto de entrada para las rutas correspondientes al administrador las cuales llevarán VUEJS
Route::get('/administrador/{vue_capture?}', function () {return view('templates.dashboard');})->where('vue_capture', '[\/\w\.-]*');

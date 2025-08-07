<?php

namespace App\Http\Controllers;

use App\Factura;
use App\Mail\MailNotification;
use App\Mail\OxxoFile;
use App\Mail\SpeiFile;
use App\Plan;
use App\Registro;
use App\RegistrosPlanes;
use App\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use Session;
use Validator;

require_once app_path() . '/Ext/conekta/Conekta.php';
\Conekta\Conekta::setApiKey("key_5iyDktsrCFd3KMrkZTrfWQ");
\Conekta\Conekta::setApiVersion("2.0.0");
\Conekta\Conekta::setLocale('es');

class PaymentController extends Controller
{
    public function newSubscription(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:50',
            'username' => 'required|string|max:30',
            'email'    => 'required|email|max:100',
            'phone'    => 'required|digits:10',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withInput()->withErrors(['error_msg' => 'No valido']);
        }

        $fullname = $request['fullname'];
        $username = $request['username'];
        $email    = $request['email'];
        $phone    = $request['phone'];
        $password = $request['password'];

        $check_nombre_user = DB::table('registros')->select('id')->where('usuario', $username)->first();
        if ($check_nombre_user) {
            return back()->withInput()->withErrors(['error_msg' => "El usuario \"$username\" ya existe"]);
        }

        //se instancia
        $registro = new Registro();
        //setteo
        $registro->usuario       = mb_strtolower($username, 'UTF-8');
        $registro->contra        = sha1($password);
        $registro->nombre        = $fullname;
        $registro->correo        = $email;
        $registro->telefono      = $phone;
        $registro->activado      = 1;
        $registro->poder         = 1;
        $registro->identificador = DB::table('registros')->orderBy('identificador', 'desc')->limit(1)->get()[0]->identificador + 1;
        $registro->customer_id   = '';
        $registro->facultad1     = 1;
        $registro->facultad2     = 1;
        $registro->facultad3     = 1;
        $registro->facultad4     = 1;
        $registro->facultad5     = 1;
        $registro->facultad6     = 1;
        $registro->facultad7     = 1;
        $registro->facultad8     = 1;
        $registro->facultad9     = 1;
        $registro->inicia        = 1;
        //guardamos en tabla registros

        $registro->save();

        //se instancia
        $usuario                = new Usuario();
        $usuario->usuario       = $username;
        $usuario->nombre        = $fullname;
        $usuario->password1     = $password;
        $usuario->tipousr       = 1;
        $usuario->identificador = $registro->identificador;
        $usuario->sucursal      = 'sucursal';
        $usuario->activado      = 1;
        $usuario->facultad1     = 1;
        $usuario->facultad2     = 1;
        $usuario->facultad3     = 1;
        $usuario->facultad4     = 1;
        $usuario->facultad5     = 1;
        $usuario->facultad6     = 1;
        $usuario->facultad7     = 1;
        $usuario->facultad8     = 1;
        $usuario->facultad9     = 1;
        $usuario->poder         = 1;
        //se guarda en tabla usuarios
        $usuario->save();

        //obtenemos el ultimo id de la tabla registros
        $registroLast = DB::table('registros')->orderBy('id', 'desc')->limit(1)->get()[0]->id;
        //obtenemos la fecha
        $fecha = Carbon::now()->toDateTimeString();
        //instanciamos
        $rp = new RegistrosPlanes();

        $rp->registros_id = $registroLast;
        $rp->planes_id    = 56;
        $rp->fecha_inicio = $fecha;
        $rp->estatus      = 1;
        $rp->save();

        $msgTitle    = "Nuevo Usuario";
        $msgMessage  = "Usuario: " . $fullname . ". Email: " . $email;
        $targetTitle = 'Ir a sitio web';
        $targetLink  = "http://www.sondealo.com";

        //se envia correo interno de nuevo usuario registrado
        Mail::to('sondearegistro@gmail.com')->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

        $msgTitle    = "Bienvenido";
        $msgMessage  = "Tu registro en SONDEALO a sido exitoso, tu nombre de usuario es " . $username . " y tu contraseña es " . $password;
        $targetTitle = 'Ir a sitio web';
        $targetLink  = "http://www.sondealo.com";

        //se envia correo a cliente registrado
        Mail::to($email)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

        Session::flash('msg_success', 'Registrado correctamente!');
        return back();
    }

    // mostrar vista para realizar el pago del plan
    public function paymentview($id = null)
    {
        $id_aux = 0;
        $id_aux = ($id != null && is_numeric($id)) ? $id : 1;
        $plan   = Plan::where('id', $id_aux)->first();
        if (!$plan) {
            return abort(404);
        }
        return view('conektapay', ['plan' => $plan]);
    }

    // Mostrar vista para procesar el pago de renovar membresía
    public function renewview($id_reg, $id_plan)
    {
        $plan = Plan::where('id', $id_plan)->first();
        $plan = ($plan->trial_period_days == 0 && $plan->status == 1) ? $plan : null;
        return view('renew', ['plan' => $plan, 'id_reg' => $id_reg]);
    }

    public function oxxoCard($reference, $monto)
    {
        return view('fichaOxxo', ['reference' => $reference, 'amount' => $monto]);
    }

    public function speiCard($clabe, $monto)
    {
        return view('speiCard', ['clabe' => $clabe, 'monto' => $monto]);
    }

    // adquirir plan
    public function newplan(Request $request)
    {
        $validator = validator::make($request->data, [
            'ano_vencimiento' => 'required|digits:2',
            'codigo'          => 'required|digits:3',
            'mes_vencimiento' => 'required|digits:2',
            'nombre'          => 'required|max:30',
            'numero_tarjeta'  => 'required|numeric',
            'correo'          => 'required',
            'usuario'         => 'required|unique:registros',
            'password'        => 'required',
            'empresa'         => 'required',
            'cp'              => 'required',
            'pais'            => 'required',
            'estado'          => 'required',
            'ciudad'          => 'required',
            'domicilio'       => 'required',
            'nombre_completo' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'msj'    => $validator->errors(),
            ]);
        } else {
            $fullname = $request['data']['nombre_completo'];
            $exist    = DB::table('registros')
                ->where('usuario', $request['data']['usuario'])
                ->first();

            if (!$exist) {

                $customer = $this::createCustomer(
                    $fullname,
                    $request['data']['correo'],
                    $request['token']['id']
                );

                if ($customer['status'] == 200) {

                    $subscription = $this::createSubscription(
                        $customer['data']->id,
                        $request['data']['plan_id']
                    );

                    if ($subscription['data']['status'] == "past_due") {
                        $deleteCustomer = $this::deleteCustomer($customer['data']->id);

                        if ($deleteCustomer['status'] == 200) {
                            return response()->json([
                                'status' => 200,
                                'msj'    => 'No pudo realizarse la suscripción, el motivo puede ser fondos insuficientes o tarjeta no válida',
                            ]);
                        } else {
                            return response()->json([
                                'status' => 401,
                                'msj'    => 'No pudo realizarse la suscripción',
                            ]);
                        }
                    } else {
                        if ($subscription['status'] == 200) {

                            $registro                = new Registro();
                            $registro->usuario       = $request['data']['usuario'];
                            $registro->contra        = sha1($request['data']['password']);
                            $registro->nombre        = $fullname;
                            $registro->correo        = $request['data']['correo'];
                            $registro->empresa       = $request['data']['empresa'];
                            $registro->activado      = 1;
                            $registro->poder         = 1;
                            $registro->identificador = DB::table('registros')->orderBy('id', 'desc')->limit(1)->get()[0]->identificador + 1;
                            $registro->estado        = $request['data']['estado'];
                            $registro->ciudad        = $request['data']['ciudad'];
                            $registro->pais          = $request['data']['pais'];
                            $registro->cp            = $request['data']['cp'];
                            $registro->direccion     = $request['data']['domicilio'];
                            $registro->customer_id   = $customer['data']->id;
                            $registro->facultad1     = 1;
                            $registro->facultad2     = 1;
                            $registro->facultad3     = 1;
                            $registro->facultad4     = 1;
                            $registro->facultad5     = 1;
                            $registro->facultad6     = 1;
                            $registro->facultad7     = 1;
                            $registro->facultad8     = 1;
                            $registro->facultad9     = 1;
                            if ($request['data']['factura_estatus'] == 'true') {
                                $registro->factura = 1;
                            }
                            $registro->save();

                            $usuario                = new Usuario();
                            $usuario->usuario       = $registro->usuario;
                            $usuario->nombre        = $registro->nombre;
                            $usuario->password1     = $request['data']['password'];
                            $usuario->tipousr       = 1;
                            $usuario->identificador = $registro->identificador;
                            $usuario->sucursal      = 'sucursal';
                            $usuario->activado      = 1;
                            $usuario->facultad1     = 1;
                            $usuario->facultad2     = 1;
                            $usuario->facultad3     = 1;
                            $usuario->facultad4     = 1;
                            $usuario->facultad5     = 1;
                            $usuario->facultad6     = 1;
                            $usuario->facultad7     = 1;
                            $usuario->facultad8     = 1;
                            $usuario->facultad9     = 1;
                            $usuario->poder         = 1;
                            $usuario->save();

                            $plan = Plan::where('id_plan', $request['data']['plan_id'])->first();

                            $date_created = Carbon::now();
                            $date_start   = Carbon::now();
                            $date_end     = Carbon::now();

                            if ($request['data']['factura_estatus'] == 'true') {
                                $facturas                   = new Factura();
                                $facturas->rfc              = $request['data']['rfc'];
                                $facturas->domicilio_fiscal = $request['data']['domicilio_fiscal'];
                                $facturas->cp               = $request['data']['cp_factura'];
                                $facturas->razon_social     = $request['data']['razon_social'];
                                $facturas->uso_de_factura   = $request['data']['uso_de_factura'];
                                $facturas->metodo_de_pago   = $request['data']['metodo_de_pago'];
                                $facturas->correo           = $request['data']['correo_factura'];
                                $facturas->registro_id      = $registro->id;
                                $facturas->save();
                            }

                            $susc               = new RegistrosPlanes();
                            $susc->fecha_inicio = $date_created->timestamp($subscription['data']->created_at);
                            $susc->registros_id = $registro->id;
                            $susc->estatus      = 1;
                            $susc->planes_id    = $plan->id;
                            $susc->save();

                            $msgTitle    = "Nuevo Suscriptor";
                            $msgMessage  = "La empresa: " . $registro->empresa . " se ha suscrito bajo el plan con límite de " . $plan->limit . " sucursal(es). Email: " . $registro->correo;
                            $targetTitle = 'Ir a sitio web';
                            $targetLink  = "http://www.sondealo.com";

                            Mail::to('sondearegistro@gmail.com')->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                            $msgTitle    = "Bienvenido";
                            $msgMessage  = "Tu registro en SONDEALO a sido exitoso, tu nombre de usuario es " . $request['data']['usuario'] . " y tu contraseña es " . $request['data']['password'];
                            $targetTitle = 'Ir a sitio web';
                            $targetLink  = "http://www.sondealo.com";

                            Mail::to($registro->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                            return response()->json([
                                'status' => 201,
                                'msj'    => 'Plan adquirido exitosamente',
                                'data'   => [
                                    'registro'    => $registro,
                                    'usuario'     => $usuario,
                                    'suscripcion' => $susc,
                                ],
                            ]);

                        } else {

                            $deleteCustomer = $this::deleteCustomer($customer['data']->id);

                            if ($deleteCustomer['status'] == 200) {
                                return response()->json([
                                    'status' => 200,
                                    'msj'    => 'No pudo realizarse la suscripción',
                                ]);
                            } else {
                                return response()->json([
                                    'status' => 401,
                                    'msj'    => 'No pudo realizarse la suscripción',
                                ]);
                            }

                        }
                    }

                } else {
                    return response()->json([
                        'status' => 401,
                        'msj'    => $customer['data'],
                    ]);
                }

            } else {
                return response()->json([
                    'status' => 401,
                    'msj'    => 'Ya existe un recurso con la misma información, comunicate con nosotros',
                ]);
            }

        }

    }

    // FUNCIONES DE CONEKTA -----------------------------------------
    private function createCustomer($name, $email, $token)
    {
        try {
            $PayCustomer = \Conekta\Customer::create(
                array(
                    "name"            => $name,
                    "email"           => $email,
                    "payment_sources" => array(
                        array(
                            "type"     => "card",
                            "token_id" => $token,
                        ),
                    ),
                )
            );
            return ["status" => 200, "data" => $PayCustomer];

        } catch (\Conekta\ProccessingError $error) {
            return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
        } catch (\Conekta\ParameterValidationError $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
        } catch (\Conekta\Handler $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
        }
    }

    private function createOxxoCustomer($name, $email)
    {
        try {

            $customer = \Conekta\Customer::create(
                array(
                    'name'  => $name,
                    'email' => $email,
                )
            );
            return ["status" => 200, "data" => $customer];

        } catch (\Conekta\ProccessingError $error) {
            return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
        } catch (\Conekta\ParameterValidationError $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
        } catch (\Conekta\Handler $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
        }
    }

    private function createSpeiCustomer($name, $email)
    {
        try {

            $customer = \Conekta\Customer::create(
                array(
                    'name'  => $name,
                    'email' => $email,
                )
            );
            return ["status" => 200, "data" => $customer];

        } catch (\Conekta\ProccessingError $error) {
            return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
        } catch (\Conekta\ParameterValidationError $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
        } catch (\Conekta\Handler $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
        }
    }

    private function createSubscription($customerId, $plan)
    {
        try {
            $customer     = \Conekta\Customer::find($customerId);
            $subscription = $customer->createSubscription(
                array(
                    'plan' => $plan,
                )
            );

            return ["status" => 200, "data" => $subscription];

        } catch (\Conekta\ProccessingError $error) {
            return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
        } catch (\Conekta\ParameterValidationError $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
        } catch (\Conekta\Handler $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
        }
    }

    private function createRenewSpei($id, $info, $plan)
    {
        try {
            $expires_at    = Carbon::now()->addWeeks(1)->timestamp + 120;
            $paymentMethod = array(
                "type"       => "spei",
                "expires_at" => $expires_at,
            );
            $order = \Conekta\Order::create(array(
                'currency'      => 'MXN',
                'customer_info' => array(
                    'customer_id' => $id,
                    "name"        => $info->nombre,
                    "email"       => $info->correo,
                ),
                'line_items'    => array(
                    array(
                        'name'       => 'Suscripción sondealo',
                        'unit_price' => $plan->amount,
                        'quantity'   => 1,
                        'product_id' => $plan->id,
                    ),
                ),
                "charges"       => array(
                    array(
                        "payment_method" => $paymentMethod,
                    ),
                ))
            );

            return ["status" => 200, "data" => $order];

        } catch (\Conekta\ProccessingError $error) {
            return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
        } catch (\Conekta\ParameterValidationError $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
        } catch (\Conekta\Handler $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
        }
    }

    private function createchargeSpei($customer, $info, $plan)
    {
        try {
            $expires_at    = Carbon::now()->addWeeks(1)->timestamp + 120;
            $paymentMethod = array(
                "type"       => "spei",
                "expires_at" => $expires_at,
            );
            $order = \Conekta\Order::create(array(
                'currency'      => 'MXN',
                'customer_info' => array(
                    'customer_id' => $customer->id,
                    "name"        => $info['data']['nombre_completo'],
                    "email"       => $info['data']['correo'],
                ),
                'line_items'    => array(
                    array(
                        'name'       => 'Suscripción sondealo',
                        'unit_price' => $plan->amount,
                        'quantity'   => 1,
                        'product_id' => $plan->id,
                    ),
                ),
                "charges"       => array(
                    array(
                        "payment_method" => $paymentMethod,
                    ),
                ))
            );

            return ["status" => 200, "data" => $order];

        } catch (\Conekta\ProccessingError $error) {
            return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
        } catch (\Conekta\ParameterValidationError $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
        } catch (\Conekta\Handler $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
        }
    }

    private function createRenewOxxo($id, $info, $plan)
    {
        try {
            $expires_at    = Carbon::now()->addWeeks(1)->timestamp + 120;
            $paymentMethod = array(
                "type"       => "oxxo_cash",
                "expires_at" => $expires_at,
            );
            $order = \Conekta\Order::create(array(
                'currency'      => 'MXN',
                'customer_info' => array(
                    'customer_id' => $id,
                    "name"        => $info->nombre,
                    "email"       => $info->correo,
                ),
                'line_items'    => array(
                    array(
                        'name'       => 'Suscripción sondealo',
                        'unit_price' => $plan->amount,
                        'quantity'   => 1,
                        'product_id' => $plan->id,
                    ),
                ),
                "charges"       => array(
                    array(
                        "payment_method" => $paymentMethod,
                    ),
                ))
            );

            return ["status" => 200, "data" => $order];

        } catch (\Conekta\ProccessingError $error) {
            return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
        } catch (\Conekta\ParameterValidationError $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
        } catch (\Conekta\Handler $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
        }
    }

    private function createChargeOxxo($customer, $info, $plan)
    {
        try {
            $expires_at    = Carbon::now()->addWeeks(1)->timestamp + 120;
            $paymentMethod = array(
                "type"       => "oxxo_cash",
                "expires_at" => $expires_at,
            );
            $order = \Conekta\Order::create(array(
                'currency'      => 'MXN',
                'customer_info' => array(
                    'customer_id' => $customer->id,
                    "name"        => $info['data']['nombre_completo'],
                    "email"       => $info['data']['correo'],
                ),
                'line_items'    => array(
                    array(
                        'name'       => 'Suscripción sondealo',
                        'unit_price' => $plan->amount,
                        'quantity'   => 1,
                        'product_id' => $plan->id,
                    ),
                ),
                "charges"       => array(
                    array(
                        "payment_method" => $paymentMethod,
                    ),
                ))
            );

            return ["status" => 200, "data" => $order];

        } catch (\Conekta\ProccessingError $error) {
            return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
        } catch (\Conekta\ParameterValidationError $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
        } catch (\Conekta\Handler $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
        }
    }

    private function deleteCustomer($customerId)
    {
        try {
            $customer = \Conekta\Customer::find($customerId);
            $customer->delete();

            return ["status" => 200, "data" => 'Eliminado correctamente'];

        } catch (\Conekta\ProccessingError $error) {
            return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
        } catch (\Conekta\ParameterValidationError $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
        } catch (\Conekta\Handler $error) {
            return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
        }
    }

    public function changeUserPlan(Request $request)
    {
        // *******************************************************
        // id_reg: id del usuario en la tabla registros
        // id_plan: id del plan al que se quiere cambiar
        // *******************************************************
        $data = $request->all();
        $reg  = Registro::where('id', '=', $data['id_reg'])->first();
        if ($reg) {
            $plan = Plan::where('id', '=', $data['id_plan'])->first();
            if ($plan) {
                try {

                    $date_created = Carbon::now();
                    $date_start   = Carbon::now();
                    $date_end     = Carbon::now();

                    $susc = RegistrosPlanes::where('registros_id', '=', $data['id_reg'])->where('estatus', '=', 1)->first();

                    if ($susc) {
                        $susc->fecha_termino = Carbon::now();
                        $susc->estatus       = 0;
                        $susc->save();
                    }

                    $customer     = \Conekta\Customer::find($reg->customer_id);
                    $subscription = $customer->subscription->update(array(
                        'plan' => $plan->id_plan,
                    ));

                    $suscNew               = new RegistrosPlanes();
                    $suscNew->registros_id = $data['id_reg'];
                    $suscNew->planes_id    = $data['id_plan'];
                    $suscNew->fecha_inicio = $date_created->timestamp($subscription->created_at);
                    $suscNew->save();

                    $msgTitle    = "Cambio de plan";
                    $msgMessage  = "La empresa: " . $reg->empresa . "se ha cambiado al plan con límite de " . $plan->limit . "sucursal(es). Email: " . $reg->correo;
                    $targetTitle = 'Ir a sitio web';
                    $targetLink  = "http://www.sondealo.com";

                    Mail::to('sondearegistro@gmail.com')->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                    return ["status" => 200, "data" => 'Actualizado correctamente'];

                } catch (\Conekta\ProccessingError $error) {
                    return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
                } catch (\Conekta\ParameterValidationError $error) {
                    return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
                } catch (\Conekta\Handler $error) {
                    return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
                }
            } else {
                return ["status" => 404, "data" => "El plan no ha sido encontrado para su asignación"];
            }
        } else {
            return ["status" => 404, "data" => "El cliente no ha sido encontrado para su modificación"];
        }
    }

    public function cancelUserPlan(Request $request)
    {
        // *******************************************************
        // id_reg: id del usuario en la tabla registros
        // *******************************************************
        $data = $request->all();
        $reg  = Registro::where('id', '=', $data['id_reg'])->first();
        if ($reg) {
            try {
                $customer = \Conekta\Customer::find($reg->customer_id);
                $susc     = RegistrosPlanes::where('registros_id', '=', $data['id_reg'])->where('estatus', '=', 1)->first();
                if ($susc) {
                    $subscription        = $customer->subscription->cancel();
                    $susc->fecha_termino = Carbon::now();
                    $susc->estatus       = 0;
                    $susc->save();

                    $msgTitle    = "Suscripción Cancelada";
                    $msgMessage  = "La empresa: " . $reg->empresa . " ha cancelado su suscripción. Email: " . $reg->correo;
                    $targetTitle = 'Ir a sitio web';
                    $targetLink  = "http://www.sondealo.com";

                    Mail::to('sondearegistro@gmail.com')->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                    return ["status" => 200, "data" => 'Suscripción cancelada correctamente'];
                } else {
                    return ["status" => 404, "data" => "El recurso solicitado no tiene suscripciones activas"];
                }

            } catch (\Conekta\ProccessingError $error) {
                return ["status" => 500, "data" => $error->getMesage(), "error" => 'ProccessingError'];
            } catch (\Conekta\ParameterValidationError $error) {
                return ["status" => 500, "data" => $error->getMessage(), "error" => 'ParameterValidationError'];
            } catch (\Conekta\Handler $error) {
                return ["status" => 500, "data" => $error->getMessage(), "error" => 'Handler'];
            }
        } else {
            return ["status" => 404, "data" => "El recurso solicitado no ha sido encontrado"];
        }
    }

    public function conektaWebhook(Request $request)
    {
        $body = @file_get_contents('php://input');
        $data = json_decode($body);
        http_response_code(200); // Return 200 OK
        if ($data->type == 'subscription.payment_failed') {

            // Obtener la información de la empresa afectada
            $register                  = Registro::where("customer_id", "=", $data->data->object->customer_id)->first();
            $membership                = RegistrosPlanes::where('registros_id', '=', $register->id)->where('estatus', '=', 1)->first();
            $membership->estatus       = 0;
            $membership->fecha_termino = Carbon::now();
            $membership->save();

            // Notificar a SONDEALO
            $msgTitle    = "Suscripción Cancelada";
            $msgMessage  = "La membresía de la empresa: " . $register->empresa . " se ha cancelado por causa de fondos insuficientes, revisa el estado del usuario y cancela su suscripción. Email: " . $register->correo;
            $targetTitle = 'Ir a sitio web';
            $targetLink  = "http://www.sondealo.com";

            Mail::to('sondearegistro@gmail.com')->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

            // Notificar a la empresa
            $msgTitle    = "Suscripción SONDEALO Cancelada";
            $msgMessage  = "Tu membresía se ha cancelado por causa de fondos insuficientes. Puedes adquirir una nueva membresía desde tu perfil o comunicate con nosotros.";
            $targetTitle = 'Ir a sitio web';
            $targetLink  = "http://www.sondealo.com";
            Mail::to($register->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));
        }

        if ($data->type == "charge.paid") {
            $susc = RegistrosPlanes::where('charge_id', '=', $data->data->object->id)->first();

            $correo = RegistrosPlanes::where('registros_planes.charge_id', '=', $data->data->object->id)
                ->join('registros', 'registros.id', '=', 'registros_planes.registros_id')
                ->select('registros.id', 'registros.correo', 'registros.empresa')
                ->first();

            $plan = RegistrosPlanes::where('registros_planes.charge_id', '=', $data->data->object->id)
                ->join('planes', 'planes.id', '=', 'registros_planes.planes_id')
                ->select('planes.limit')
                ->first();

            if ($susc->renew == 1) {

                $old_ones = RegistrosPlanes::where('registros_id', '=', $correo->id)->get();

                foreach ($old_ones as $key => $value) {
                    $value->estatus = 0;
                    $value->save();
                }

                $msgTitle    = "Suscriptor Renovado";
                $msgMessage  = "La empresa: " . $correo->empresa . " ha renovado bajo el plan con límite de " . $plan->limit . " sucursal(es). Email: " . $correo->correo;
                $targetTitle = 'Ir a sitio web';
                $targetLink  = "http://www.sondealo.com";

                Mail::to('sondearegistro@gmail.com')->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                $msgTitle    = "Bienvenido";
                $msgMessage  = "Tu pago en SONDEALO ha sido renovada de manera exitosa";
                $targetTitle = 'Ir a sitio web';
                $targetLink  = "http://www.sondealo.com";

                Mail::to($correo->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));
            } else {
                $msgTitle    = "Bienvenido";
                $msgMessage  = "Tu pago en SONDEALO a sido exitoso";
                $targetTitle = 'Ir a sitio web';
                $targetLink  = "http://www.sondealo.com";

                Mail::to($correo->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));
            }

            $susc->fecha_inicio  = Carbon::now();
            $susc->fecha_termino = Carbon::now()->addDays(30);
            $susc->estatus       = 1;
            $susc->save();

        }
    }

    public function wellcomeReg($id_plan)
    {
        $plan = Plan::where('id', $id_plan)->first();
        return view('success_register', ['plan' => $plan]);
    }

    public function speiRenew(Request $request)
    {
        $exist = Registro::where('id', '=', $request['data']['registro'])->first();

        if ($exist) {

            $check_old = RegistrosPlanes::where('registros_id', '=', $request['data']['registro'])->orderBy('fecha_termino', 'desc')->first();
            $date1     = new Carbon($check_old->fecha_termino);
            $date2     = Carbon::now();
            if ($date1->diffInDays($date2) > 2) {
                return response()->json([
                    'status' => 401,
                    'msj'    => 'Lo sentimos tu membresía sigue activa por favor intenta de nuevo cuando se acerque tu fecha de corte',
                ]);
            }

            if ($exist->customer_id == null) {

                $customer = $this::createSpeiCustomer(
                    $exist->nombre,
                    $exist->correo
                );

                if ($customer['status'] == 200) {
                    $exist->customer_id = $customer['data']->id;
                    $exist->save();
                } else {
                    return response()->json([
                        'status' => 401,
                        'msj'    => $customer['data'],
                    ]);
                }
            }

            $plan   = Plan::where('id_plan', $request['data']['plan_id'])->first();
            $charge = $this::createRenewSpei($exist->customer_id, $exist, $plan);
            if ($charge['status'] != 200) {
                $deleteCustomer     = $this::deleteCustomer($exist->customer_id);
                $exist->customer_id = null;
                $exist->save();
                if ($deleteCustomer['status'] == 200) {
                    return response()->json([
                        'status' => 200,
                        'msj'    => 'No se pudo crear la orden',
                    ]);
                } else {
                    return response()->json([
                        'status' => 401,
                        'msj'    => 'No pudo realizarse la orden',
                    ]);
                }
            } else {
                if ($charge['status'] == 200) {

                    $date_created = Carbon::now();
                    $date_start   = Carbon::now();
                    $date_end     = Carbon::now();

                    $susc               = new RegistrosPlanes();
                    $susc->registros_id = $exist->id;
                    $susc->estatus      = 2;
                    $susc->renew        = 1;
                    $susc->planes_id    = $plan->id;
                    $susc->charge_id    = $charge['data']->charges[0]->id;
                    $susc->save();

                    Mail::to($exist->correo)->send(new SpeiFile($charge['data']['charges'][0]['payment_method']['clabe'], ($plan->amount / 100)));

                    return response()->json([
                        'status' => 201,
                        'msj'    => 'Plan renovado exitosamente',
                        'data'   => [
                            'id_reg'  => $request['data']['registro'],
                            'id_plan' => $request['data']['plan_id'],
                            'costo'   => $plan->amount / 100,
                            'clabe'   => $charge['data']['charges'][0]['payment_method']['clabe'],
                        ],
                    ]);

                } else {

                    return response()->json([
                        'status' => 401,
                        'msj'    => 'No se pudo renovar la suscripción',
                    ]);

                }
            }

        } else {
            return response()->json([
                'status' => 401,
                'msj'    => 'El recurso no existe',
            ]);
        }
    }

    public function oxxoRenew(Request $request)
    {
        $exist = Registro::where('id', '=', $request['data']['registro'])->first();

        if ($exist) {

            $check_old = RegistrosPlanes::where('registros_id', '=', $request['data']['registro'])->orderBy('fecha_termino', 'desc')->first();
            $date1     = new Carbon($check_old->fecha_termino);
            $date2     = Carbon::now();
            if ($date1->diffInDays($date2) > 2) {
                return response()->json([
                    'status' => 401,
                    'msj'    => 'Lo sentimos tu membresía sigue activa por favor intenta de nuevo cuando se acerque tu fecha de corte',
                ]);
            }

            if ($exist->customer_id == null) {

                $customer = $this::createOxxoCustomer(
                    $exist->nombre,
                    $exist->correo
                );

                if ($customer['status'] == 200) {
                    $exist->customer_id = $customer['data']->id;
                    $exist->save();
                } else {
                    return response()->json([
                        'status' => 401,
                        'msj'    => $customer['data'],
                    ]);
                }
            }

            $plan   = Plan::where('id_plan', $request['data']['plan_id'])->first();
            $charge = $this::createRenewOxxo($exist->customer_id, $exist, $plan);

            if ($charge['status'] != 200) {
                $deleteCustomer     = $this::deleteCustomer($exist->customer_id);
                $exist->customer_id = null;
                $exist->save();
                if ($deleteCustomer['status'] == 200) {
                    return response()->json([
                        'status' => 200,
                        'msj'    => 'No se pudo crear la orden',
                    ]);
                } else {
                    return response()->json([
                        'status' => 401,
                        'msj'    => 'No pudo realizarse la orden',
                    ]);
                }
            } else {
                if ($charge['status'] == 200) {

                    $date_created = Carbon::now();
                    $date_start   = Carbon::now();
                    $date_end     = Carbon::now();

                    $susc               = new RegistrosPlanes();
                    $susc->registros_id = $exist->id;
                    $susc->estatus      = 2;
                    $susc->renew        = 1;
                    $susc->charge_id    = $charge['data']->charges[0]->id;
                    $susc->planes_id    = $plan->id;
                    $susc->save();

                    return response()->json([
                        'status' => 201,
                        'msj'    => 'Plan renovado exitosamente',
                        'data'   => [
                            'id_reg'    => $request['data']['registro'],
                            'id_plan'   => $request['data']['plan_id'],
                            'costo'     => $plan->amount / 100,
                            'reference' => $charge['data']['charges'][0]['payment_method']['reference'],
                        ],
                    ]);

                } else {

                    return response()->json([
                        'status' => 401,
                        'msj'    => 'No se pudo renovar la suscripción',
                    ]);

                }
            }

        } else {
            return response()->json([
                'status' => 401,
                'msj'    => 'El recurso no existe',
            ]);
        }
    }

    // renovar suscripcion
    public function renewplan(Request $request)
    {
        $validator = validator::make($request->data, [
            'ano_vencimiento' => 'required|digits:2',
            'codigo'          => 'required|digits:3',
            'mes_vencimiento' => 'required|digits:2',
            'nombre'          => 'required|max:30',
            'numero_tarjeta'  => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'msj'    => $validator->errors(),
            ]);
        } else {

            $exist = Registro::where('id', '=', $request['data']['registro'])->first();

            if ($exist) {

                if ($exist->customer_id == null) {

                    $customer = $this::createCustomer(
                        $exist->nombre,
                        $exist->correo,
                        $request['token']['id']
                    );

                    if ($customer['status'] == 200) {
                        $exist->customer_id = $customer['data']->id;
                        $exist->save();
                    } else {
                        return response()->json([
                            'status' => 401,
                            'msj'    => $customer['data'],
                        ]);
                    }
                }

                $conektaCustomer = \Conekta\Customer::find($exist->customer_id);

                if (!$conektaCustomer['payment_sources']) {
                    $conektaCustomer->createPaymentSource(array(
                        'token_id' => $request['token']['id'],
                        'type'     => 'card',
                    ));
                }

                //return response()->json(['status' => 200, 'data' => $conektaCustomer['payment_sources']]);

                $conektaCustomer = \Conekta\Customer::find($exist->customer_id);

                if (!$conektaCustomer['payment_sources']) {
                    $conektaCustomer->createPaymentSource(array(
                        'token_id' => $request['token']['id'],
                        'type'     => 'card',
                    ));
                }

                $subscription = $this::createSubscription(
                    $exist->customer_id,
                    $request['data']['plan_id']
                );

                if ($subscription['data'] == "past_due") {
                    return response()->json([
                        'status' => 200,
                        'msj'    => 'No pudo realizarse la suscripción, el motivo puede ser fondos insuficientes o tarjeta no válida',
                    ]);
                } else {
                    if ($subscription['status'] == 200) {

                        $plan = Plan::where('id_plan', $request['data']['plan_id'])->first();

                        $date_created = Carbon::now();
                        $date_start   = Carbon::now();
                        $date_end     = Carbon::now();

                        $susc               = new RegistrosPlanes();
                        $susc->fecha_inicio = $date_created->timestamp($subscription['data']->created_at);
                        $susc->registros_id = $exist->id;
                        $susc->estatus      = 1;
                        $susc->planes_id    = $plan->id;
                        $susc->save();

                        $msgTitle    = "Suscriptor Renovado";
                        $msgMessage  = "La empresa: " . $exist->empresa . " ha renovado bajo el plan con límite de " . $plan->limit . " sucursal(es). Email: " . $exist->correo;
                        $targetTitle = 'Ir a sitio web';
                        $targetLink  = "http://www.sondealo.com";

                        Mail::to('sondearegistro@gmail.com')->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                        $msgTitle    = "Bienvenido";
                        $msgMessage  = "Tu suscripción en SONDEALO ha sido renovada de manera exitosa";
                        $targetTitle = 'Ir a sitio web';
                        $targetLink  = "http://www.sondealo.com";

                        Mail::to($exist->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                        return response()->json([
                            'status' => 201,
                            'msj'    => 'Plan renovado exitosamente',
                            'data'   => [
                                'id_reg'  => $request['data']['registro'],
                                'id_plan' => $request['data']['plan_id'],
                            ],
                        ]);

                    } else {

                        return response()->json([
                            'status' => 401,
                            'msj'    => 'No se pudo renovar la suscripción',
                        ]);

                    }
                }

            } else {
                return response()->json([
                    'status' => 401,
                    'msj'    => 'El recurso no existe',
                ]);
            }

        }

    }

    public function speiPay(Request $request)
    {
        $validator = validator::make($request->data, [
            'correo'          => 'required',
            'usuario'         => 'required|unique:registros',
            'password'        => 'required',
            'empresa'         => 'required',
            'cp'              => 'required',
            'pais'            => 'required',
            'estado'          => 'required',
            'ciudad'          => 'required',
            'domicilio'       => 'required',
            'nombre_completo' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'msj'    => $validator->errors(),
            ]);
        } else {

            $fullname = $request['data']['nombre_completo'];
            $exist    = DB::table('registros')
                ->where('usuario', $request['data']['usuario'])
                ->first();

            if (!$exist) {

                $customer = $this::createSpeiCustomer(
                    $fullname,
                    $request['data']['correo']
                );

                if ($customer["status"] == 200) {

                    $plan   = Plan::where('id_plan', $request['data']['plan_id'])->first();
                    $charge = $this::createchargeSpei($customer['data'], $request, $plan);

                    if ($charge['status'] != 200) {
                        $deleteCustomer = $this::deleteCustomer($customer['data']->id);

                        if ($deleteCustomer['status'] == 200) {
                            return response()->json([
                                'status' => 200,
                                'msj'    => 'No se pudo crear la orden',
                            ]);
                        } else {
                            return response()->json([
                                'status' => 401,
                                'msj'    => 'No pudo realizarse la orden',
                            ]);
                        }
                    } else {
                        if ($charge['status'] == 200) {

                            $registro                = new Registro();
                            $registro->usuario       = $request['data']['usuario'];
                            $registro->contra        = sha1($request['data']['password']);
                            $registro->nombre        = $fullname;
                            $registro->correo        = $request['data']['correo'];
                            $registro->empresa       = $request['data']['empresa'];
                            $registro->activado      = 1;
                            $registro->poder         = 1;
                            $registro->identificador = DB::table('registros')->orderBy('id', 'desc')->limit(1)->get()[0]->identificador + 1;
                            $registro->estado        = $request['data']['estado'];
                            $registro->ciudad        = $request['data']['ciudad'];
                            $registro->pais          = $request['data']['pais'];
                            $registro->cp            = $request['data']['cp'];
                            $registro->direccion     = $request['data']['domicilio'];
                            $registro->customer_id   = $customer['data']->id;
                            $registro->facultad1     = 1;
                            $registro->facultad2     = 1;
                            $registro->facultad3     = 1;
                            $registro->facultad4     = 1;
                            $registro->facultad5     = 1;
                            $registro->facultad6     = 1;
                            $registro->facultad7     = 1;
                            $registro->facultad8     = 1;
                            $registro->facultad9     = 1;
                            if ($request['data']['factura_estatus'] == 'true') {
                                $registro->factura = 1;
                            }
                            $registro->save();

                            $usuario                = new Usuario();
                            $usuario->usuario       = $registro->usuario;
                            $usuario->nombre        = $registro->nombre;
                            $usuario->password1     = $request['data']['password'];
                            $usuario->tipousr       = 1;
                            $usuario->identificador = $registro->identificador;
                            $usuario->sucursal      = 'sucursal';
                            $usuario->activado      = 1;
                            $usuario->facultad1     = 1;
                            $usuario->facultad2     = 1;
                            $usuario->facultad3     = 1;
                            $usuario->facultad4     = 1;
                            $usuario->facultad5     = 1;
                            $usuario->facultad6     = 1;
                            $usuario->facultad7     = 1;
                            $usuario->facultad8     = 1;
                            $usuario->facultad9     = 1;
                            $usuario->poder         = 1;
                            $usuario->save();

                            $date_created = Carbon::now();
                            $date_start   = Carbon::now();
                            $date_end     = Carbon::now();

                            if ($request['data']['factura_estatus'] == 'true') {
                                $facturas                   = new Factura();
                                $facturas->rfc              = $request['data']['rfc'];
                                $facturas->domicilio_fiscal = $request['data']['domicilio_fiscal'];
                                $facturas->cp               = $request['data']['cp_factura'];
                                $facturas->razon_social     = $request['data']['razon_social'];
                                $facturas->uso_de_factura   = $request['data']['uso_de_factura'];
                                $facturas->metodo_de_pago   = $request['data']['metodo_de_pago'];
                                $facturas->correo           = $request['data']['correo_factura'];
                                $facturas->registro_id      = $registro->id;
                                $facturas->save();
                            }

                            $susc               = new RegistrosPlanes();
                            $susc->registros_id = $registro->id;
                            $susc->estatus      = 2;
                            $susc->planes_id    = $plan->id;
                            $susc->charge_id    = $charge['data']->charges[0]->id;
                            $susc->save();

                            Mail::to($registro->correo)->send(new SpeiFile($charge['data']['charges'][0]['payment_method']['clabe'], ($plan->amount / 100)));

                            $msgTitle    = "Nuevo Suscriptor";
                            $msgMessage  = "La empresa: " . $registro->empresa . " se ha suscrito bajo el plan con límite de " . $plan->limit . " sucursal(es). Email: " . $registro->correo;
                            $targetTitle = 'Ir a sitio web';
                            $targetLink  = "http://www.sondealo.com";

                            Mail::to($registro->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                            $msgTitle    = "Bienvenido";
                            $msgMessage  = "Tu registro en SONDEALO a sido exitoso, tu nombre de usuario es " . $request['data']['usuario'] . " y tu contraseña es " . $request['data']['password'];
                            $targetTitle = 'Ir a sitio web';
                            $targetLink  = "http://www.sondealo.com";

                            Mail::to($registro->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                            return response()->json([
                                'status' => 201,
                                'msj'    => 'Plan adquirido exitosamente',
                                'data'   => [
                                    'charge'      => $charge,
                                    'registro'    => $registro,
                                    'usuario'     => $usuario,
                                    'suscripcion' => $susc,
                                ],
                            ]);

                        } else {

                            $deleteCustomer = $this::deleteCustomer($customer['data']->id);

                            if ($deleteCustomer['status'] == 200) {
                                return response()->json([
                                    'status' => 200,
                                    'msj'    => 'No pudo realizarse la suscripción',
                                ]);
                            } else {
                                return response()->json([
                                    'status' => 401,
                                    'msj'    => 'No pudo realizarse la suscripción',
                                ]);
                            }

                        }
                    }

                } else {
                    return response()->json([
                        'status' => 401,
                        'msj'    => $customer['data'],
                    ]);
                }

            } else {
                return response()->json([
                    'status' => 401,
                    'msj'    => 'Ya existe un recurso con la misma información, comunicate con nosotros',
                ]);
            }

        }
    }

    public function oxxoPay(Request $request)
    {
        $validator = validator::make($request->data, [
            'correo'          => 'required',
            'usuario'         => 'required|unique:registros',
            'password'        => 'required',
            'empresa'         => 'required',
            'cp'              => 'required',
            'pais'            => 'required',
            'estado'          => 'required',
            'ciudad'          => 'required',
            'domicilio'       => 'required',
            'nombre_completo' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'msj'    => $validator->errors(),
            ]);
        } else {

            $fullname = $request['data']['nombre_completo'];
            $exist    = DB::table('registros')
                ->where('usuario', $request['data']['usuario'])
                ->first();

            if (!$exist) {

                $customer = $this::createOxxoCustomer(
                    $fullname,
                    $request['data']['correo']
                );

                if ($customer["status"] == 200) {

                    $plan   = Plan::where('id_plan', $request['data']['plan_id'])->first();
                    $charge = $this::createChargeOxxo($customer['data'], $request, $plan);

                    if ($charge['status'] != 200) {
                        $deleteCustomer = $this::deleteCustomer($customer['data']->id);

                        if ($deleteCustomer['status'] == 200) {
                            return response()->json([
                                'status' => 200,
                                'msj'    => 'No se pudo crear la orden',
                            ]);
                        } else {
                            return response()->json([
                                'status' => 401,
                                'msj'    => 'No pudo realizarse la orden',
                            ]);
                        }
                    } else {
                        if ($charge['status'] == 200) {

                            $registro                = new Registro();
                            $registro->usuario       = $request['data']['usuario'];
                            $registro->contra        = sha1($request['data']['password']);
                            $registro->nombre        = $fullname;
                            $registro->correo        = $request['data']['correo'];
                            $registro->empresa       = $request['data']['empresa'];
                            $registro->activado      = 1;
                            $registro->poder         = 1;
                            $registro->identificador = DB::table('registros')->orderBy('id', 'desc')->limit(1)->get()[0]->identificador + 1;
                            $registro->estado        = $request['data']['estado'];
                            $registro->ciudad        = $request['data']['ciudad'];
                            $registro->pais          = $request['data']['pais'];
                            $registro->cp            = $request['data']['cp'];
                            $registro->direccion     = $request['data']['domicilio'];
                            $registro->customer_id   = $customer['data']->id;
                            $registro->facultad1     = 1;
                            $registro->facultad2     = 1;
                            $registro->facultad3     = 1;
                            $registro->facultad4     = 1;
                            $registro->facultad5     = 1;
                            $registro->facultad6     = 1;
                            $registro->facultad7     = 1;
                            $registro->facultad8     = 1;
                            $registro->facultad9     = 1;
                            if ($request['data']['factura_estatus'] == 'true') {
                                $registro->factura = 1;
                            }
                            $registro->save();

                            $usuario                = new Usuario();
                            $usuario->usuario       = $registro->usuario;
                            $usuario->nombre        = $registro->nombre;
                            $usuario->password1     = $request['data']['password'];
                            $usuario->tipousr       = 1;
                            $usuario->identificador = $registro->identificador;
                            $usuario->sucursal      = 'sucursal';
                            $usuario->activado      = 1;
                            $usuario->facultad1     = 1;
                            $usuario->facultad2     = 1;
                            $usuario->facultad3     = 1;
                            $usuario->facultad4     = 1;
                            $usuario->facultad5     = 1;
                            $usuario->facultad6     = 1;
                            $usuario->facultad7     = 1;
                            $usuario->facultad8     = 1;
                            $usuario->facultad9     = 1;
                            $usuario->poder         = 1;
                            $usuario->save();

                            $date_created = Carbon::now();
                            $date_start   = Carbon::now();
                            $date_end     = Carbon::now();

                            $susc               = new RegistrosPlanes();
                            $susc->registros_id = $registro->id;
                            $susc->estatus      = 2;
                            $susc->planes_id    = $plan->id;
                            $susc->charge_id    = $charge['data']->charges[0]->id;
                            $susc->save();

                            if ($request['data']['factura_estatus'] == 'true') {
                                $facturas                   = new Factura();
                                $facturas->rfc              = $request['data']['rfc'];
                                $facturas->domicilio_fiscal = $request['data']['domicilio_fiscal'];
                                $facturas->cp               = $request['data']['cp_factura'];
                                $facturas->razon_social     = $request['data']['razon_social'];
                                $facturas->uso_de_factura   = $request['data']['uso_de_factura'];
                                $facturas->metodo_de_pago   = $request['data']['metodo_de_pago'];
                                $facturas->correo           = $request['data']['correo_factura'];
                                $facturas->registro_id      = $registro->id;
                                $facturas->save();
                            }

                            $msgTitle    = "Nuevo Suscriptor";
                            $msgMessage  = "La empresa: " . $registro->empresa . " se ha suscrito bajo el plan con límite de " . $plan->limit . " sucursal(es). Email: " . $registro->correo;
                            $targetTitle = 'Ir a sitio web';
                            $targetLink  = "http://www.sondealo.com";

                            Mail::to($registro->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                            Mail::to($registro->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

                            $msgTitle    = "Bienvenido";
                            $msgMessage  = "Tu registro en SONDEALO a sido exitoso, tu nombre de usuario es " . $request['data']['usuario'] . " y tu contraseña es " . $request['data']['password'];
                            $targetTitle = 'Ir a sitio web';
                            $targetLink  = "http://www.sondealo.com";

                            Mail::to($registro->correo)->send(new OxxoFile($charge['data']['charges'][0]['payment_method']['reference'], ($plan->amount / 100)));

                            return response()->json([
                                'status' => 201,
                                'msj'    => 'La orden fue creada con exito',
                                'data'   => [
                                    'charge'      => $charge,
                                    'registro'    => $registro,
                                    'usuario'     => $usuario,
                                    'suscripcion' => $susc,
                                ],
                            ]);

                        } else {

                            $deleteCustomer = $this::deleteCustomer($customer['data']->id);

                            if ($deleteCustomer['status'] == 200) {
                                return response()->json([
                                    'status' => 200,
                                    'msj'    => 'No pudo realizarse la orden',
                                ]);
                            } else {
                                return response()->json([
                                    'status' => 401,
                                    'msj'    => 'No pudo realizarse la orden',
                                ]);
                            }

                        }
                    }

                } else {
                    return response()->json([
                        'status' => 401,
                        'msj'    => $customer['data'],
                    ]);
                }

            } else {
                return response()->json([
                    'status' => 401,
                    'msj'    => 'Ya existe un recurso con la misma información, comunicate con nosotros',
                ]);
            }

        }
    }

    public function getDaysLeft($id_reg)
    {
        try {
            $id         = intval($id_reg);
            $cus        = Registro::where('id', '=', $id)->first();
            $final_date = DB::table('registros_planes')
                ->where('estatus', '=', 1)
                ->where('registros_id', '=', $cus->id)
                ->first();
            return response()->json([
                'fecha de corte' => $final_date->fecha_termino,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 401,
                'msj'    => 'Al parecer hay un error inténtalo mas tarde',
            ]);
        }
    }

    public function invoiceDetails($id_reg)
    {
        try {
            $id      = intval($id_reg);
            $factura = Factura::where('registro_id', '=', $id)->first();
            return response()->json([
                'factura' => $factura,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 401,
                'msj'    => 'Al parecer hay un error inténtalo mas tarde',
            ]);
        }
    }

}

<?php

namespace App\Http\Controllers;

use App\Mail\MailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use Redirect;
use Validator;

class EmailController extends Controller
{
    //
    public function Subscribirse(Request $req)
    {

        Mail::send('subcribirse', $req->all(), function ($msj) {
            $msj->subject('Nuevo intersado SONDEALO');
            $msj->to('sondearegistro@gmail.com');
        });

        return Redirect::to('/');
    }

    public function contactando(Request $req)
    {
        Mail::send('contactar', $req->all(), function ($msj) {
            $msj->subject('Contácto SONDEALO');
            $msj->to('sondearegistro@gmail.com');
        });

        return Redirect::to('/');
    }
    public function sendEmailRegistroTablet(Request $req)
    {
        $username = strtolower($req['username']);

        $registroUser = DB::table('registros')->where('usuario', $username)->get();

        if (count($registroUser) > 0) {

            $fullname = $registroUser[0]->nombre;
            $email    = $registroUser[0]->correo;

            $msgTitle    = "Nuevo Usuario";
            $msgMessage  = "Usuario: " . $fullname . ". Email: " . $email;
            $targetTitle = 'Ir a sitio web';
            $targetLink  = "http://www.sondealo.com";

            //se envia correo interno de nuevo usuario registrado
            Mail::to('sondearegistro@gmail.com')->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));

            $registroTableUsers = DB::table('usuarios')->select('password1')->where('usuario', '=', $username)->first();
            $newPass            = '';
            $password_uncrypt   = $registroTableUsers->password1;

            for ($i = 0; $i < strlen($password_uncrypt); $i++) {
                if ($i + 2 >= strlen($password_uncrypt)) {
                    $newPass .= $password_uncrypt[$i];
                } else {
                    $newPass .= '*';
                }
            }

            $msgTitle    = "Bienvenido";
            $msgMessage  = "Tu registro en SONDEALO ha sido exitoso <br/><span style=\"text-decoration:underline;color:blue;\">Ingresa al sitio Web/App de reportes</span><br/> <strong>Nombre de usuario: </strong> $username<br><strong>Contraseña: </strong> $newPass <br/>";
            $targetTitle = 'Iniciar sesión';
            $targetLink  = "https://www.sondealo.com/sitio/entrar";

            //se envia correo a cliente registrado
            Mail::to($email)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));
            return 1;

        } else {
            return 'no existe el usuario';
        }
    }

    public function sendCupon($correo, $sucursal, $folio = null)
    {

        $validator = Validator::make(['correo' => $correo], ['correo' => 'required|email']);
        if ($validator->fails()) {
            return;
        }

        $info_encuesta = DB::table('calificaciones')->select('mesa', 'mesero')
            ->where(['id' => $folio, 'sucursal' => $sucursal])->first();

        if (!$info_encuesta) {
            return;
        }

        $info_cupones = DB::table('promoimagen')->select('nombre', 'ruta', 'valor2', 'identificador')->where('sucursal', $sucursal)
            ->orderBy('id', 'ASC')->take(5)->get();

        if (count($info_cupones) == 0) {
            return;
        }
        

        $info_cupon = $info_cupones[ \random_int(0, count($info_cupones)-1)  ];

        $identificador     = $info_cupon->identificador;
        $promo_descripcion = $info_cupon->nombre;
        $promo_ruta        = $info_cupon->ruta;

        $arr_promo_ruta = explode('/', $promo_ruta);
        $promo_ruta     = $arr_promo_ruta[count($arr_promo_ruta) - 1];

        $vigencia_str = ($info_cupon->valor2 == 'N/A') ? '' : 'Valido por ' . $info_cupon->valor2 . ' dias';

        $fecha = date('Y-m-d H:i:s');

        $mesa = '';
        if ($info_encuesta->mesa == 'Compartido-Whatsapp') {
            $mesa = 'WsApp';
        } elseif ($info_encuesta->mesa == 'qr-libre') {
            $mesa = 'QR';
        } else {
            $mesa = $info_encuesta->mesa;
        }

        DB::table('promocion')->insert([
            'folio'         => $folio,
            'promocion'     => $promo_descripcion,
            'identificador' => $identificador,
            'fec'           => $fecha,
            'estado'        => 'activo',
            'generado'      => $fecha,
            'meserogenera'  => $info_encuesta->mesero,
            'mesagenera'    => $mesa,
            'ruta'          => 'https://sondealo.com/sitio/images/cupones/' . $promo_ruta,
            'canjeado'      => '0000-00-00 00:00:00',
            'sucursal'      => $sucursal,
        ]);

        $logo_ruta = DB::table('logoimagen')->select('ruta')->where('sucursal', $sucursal)->first()->ruta;

        $body = '<!DOCTYPE html><html lang="es-MX"><head><meta type="utf-8"/><style type="text/css">*{margin:0;padding:0;box-sizing:border-box}body{width:220px;border:1px solid rgba(0,0,0,0.3)}.container{width:100%;padding:5px}header{height:80px;padding:5px;text-align:center;background-color:#0658c9}header img{max-height:60px;max-width:220px}section img{margin:auto;margin-top:10px;display:block;width:100%;max-width:210px}</style></head><body style="width:220px;"> <header><div class="container"><img src="https://sondealo.com/assets/images/logos/logo_h_1900_800_blanco.png"/></div> </header> <section><div class="container"> <img src="https://sondealo.com/' . $promo_ruta . '"/><p>' . $promo_descripcion . '</p></div> <img style="margin-top:5px;width:60px;max-height:60px; border-radius:50%;" src="https://sondealo.com/' . $logo_ruta . '"/><p>Folio: ' . $folio . '</p><small>' . $vigencia_str . '</small> </section></body></html>';

        Mail::send([], [], function ($message) use ($promo_descripcion, $promo_ruta, $body, $correo) {
            $message->to($correo);
            $message->subject($promo_descripcion);
            $message->setBody($body, 'text/html');
        });       
    }

}

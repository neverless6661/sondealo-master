<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use App\Mail\MailNotification;
use Illuminate\Support\Facades\Auth;
use App\Registro;
use App\Usuario;

class UserController extends Controller
{
    public function verify() {
        $verify = User::join('roles', 'users.roles_id', '=', 'roles.id')
                        ->where('users.id', '=', Auth::user()->id)
                        ->where('users.active', '=', 1)
                        ->select('roles.*')
                        ->first();
        return response()->json([
            'status'  => 200,
            'message' => ($verify) ? "Success" : "Forbiden",
            'data'    => ($verify) ? $verify : null
        ]);
    }
        
    public function logoutApi() {
        if (Auth::check()) {
            Auth::user()->AauthAcessToken()->delete();
            return "logout";
        }
        return "no logout";
    }

    public function solicRecovery(Request $request) {
        $data = $request->all();
        $registro = Registro::where('usuario', '=', $data['username'])->first();
        if ($registro) {
            $msgTitle    = "Cambiar contraseña";
            $msgMessage  = "Para cambiar tu contraseña da click sobre el siguiente link";
            $targetTitle = 'Nueva Contraseña';
            $targetLink  = env('APP_URL')."/cambiar-contrasena-user-".$data['username'];
            Mail::to($registro->correo)->send(new MailNotification($msgTitle, $msgMessage, $targetTitle, $targetLink));
            return redirect("http://www.sondealo.com");
        }
        else {
            return view('change_password', ['key' => null]);   
        }
    }

    public function passwordRecovery($key) {
        $reg = Registro::where('usuario', '=', $key)->first();
        if ($reg != "") {
            return view('change_password', ['key' => $key]);
        }
        else {
            return view('change_password', ['key' => null]);
        }
    }
}


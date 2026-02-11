<?php

namespace App\Http\Controllers;

use App\Models\Professionnel;
use App\Models\ProfessionnelPhoneVerify;
use App\Services\SmsSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProSecurityController extends Controller
{
    public function edit()
    {
        
        $pro = Auth::guard('web')->user();

        return view('pro.security', [
            'pro' => $pro,
        ]);
    }

    public function update(Request $request)
    {
        
        $pro = Auth::guard('web')->user();

        $data = $request->validate([
            'telpro' => 'required|string|min:10|max:20',
            'mfa_enabled' => 'nullable', 
        ]);

        $tel = trim($data['telpro']);
        if (preg_match('/^33\d+$/', $tel)) {
            $tel = '+' . $tel;
        }
        $tel = str_replace([' ', '.', '-', '(', ')'], '', $tel);

        if ($pro->telpro !== $tel) {
            $pro->telpro = $tel;
            $pro->telpro_verified_at = null;

            ProfessionnelPhoneVerify::where('idpro', $pro->idpro)->delete();
        }

        $pro->mfa_enabled = $request->has('mfa_enabled');

        $pro->save();

        return back()->with('success', "Paramètres de sécurité mis à jour. Pensez à vérifier votre numéro par SMS.");
    }

    public function sendPhoneCode(Request $request)
    {
        
        $pro = Auth::guard('web')->user();

        if (empty($pro->telpro)) {
            return back()->withErrors(['telpro' => "Veuillez renseigner un numéro de téléphone."]);
        }

        $code = (string) random_int(100000, 999999);

        ProfessionnelPhoneVerify::where('idpro', $pro->idpro)->delete();

        ProfessionnelPhoneVerify::create([
            'idpro' => $pro->idpro,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        app(SmsSender::class)->send($pro->telpro, "Hunimalis - code de vérification téléphone : {$code} (valable 10 min)");

        return back()->with('success', "Code de vérification envoyé par SMS.");
    }

    public function verifyPhoneCode(Request $request)
    {
        
        $pro = Auth::guard('web')->user();

        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $verify = ProfessionnelPhoneVerify::where('idpro', $pro->idpro)->first();

        if (!$verify) {
            return back()->withErrors(['code' => "Aucun code en cours. Cliquez sur “Envoyer un code”."]);
        }

        if (now()->greaterThan($verify->expires_at)) {
            $verify->delete();
            return back()->withErrors(['code' => "Code expiré. Renvoyez un code."]);
        }

        if ($verify->attempts >= 5) {
            $verify->delete();
            return back()->withErrors(['code' => "Trop de tentatives. Renvoyez un code."]);
        }

        $verify->attempts++;
        $verify->save();

        if (!Hash::check($request->input('code'), $verify->code_hash)) {
            return back()->withErrors(['code' => "Code incorrect."]);
        }

        $pro->telpro_verified_at = now();
        $pro->save();

        $verify->delete();

        return back()->with('success', "Numéro vérifié ✅");
    }
}

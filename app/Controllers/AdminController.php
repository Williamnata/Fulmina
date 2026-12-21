<?php
namespace App\Http\Controllers;
use App\Models\Depoimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function form() { return view('admin.login'); }

    public function login(Request $request)
    {
        $c = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($c)) {
            return back()->withErrors(['email' => 'E-mail ou senha incorretos.']);
        }
        $request->session()->regenerate();
        return redirect()->intended(route('admin'));
    }
    public function index()
    {
        return view('admin.painel', ['itens' => Depoimento::orderBy('aprovado')->latest()->get()]);
    }
    public function alternar(Depoimento $depoimento)
    {
        $depoimento->aprovado = ! $depoimento->aprovado;
        $depoimento->save();
        return back();
    }
    public function excluir(Depoimento $depoimento)
    {
        $depoimento->delete();
        return back();
    }
    public function sair(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

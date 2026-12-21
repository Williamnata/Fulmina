<?php
namespace App\Http\Controllers;
use App\Models\Depoimento;
use Illuminate\Http\Request;

class DepoimentoController extends Controller
{
    public function index()
    {
        return view('site', ['depoimentos' => Depoimento::where('aprovado', true)->latest()->take(9)->get()]);
    }
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:80',
            'empresa' => 'required|string|max:100',
            'cargo' => 'nullable|string|max:80',
            'texto' => 'required|string|min:10|max:500',
            'autorizo' => 'accepted',
            'website' => 'prohibited', // armadilha contra robôs
        ], [
            'required' => 'Preencha o campo :attribute.',
            'texto.min' => 'Escreva pelo menos 10 caracteres.',
            'autorizo.accepted' => 'Marque a autorização para publicar.',
        ]);
        Depoimento::create($dados);
        return redirect()->to(route('home').'#depoimentos')->with('ok', 'Obrigado! Seu depoimento será publicado após a aprovação.');
    }
}

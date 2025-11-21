# Componentes Blade

## Estratégia de Abstração

Para evitar repetição de classes utilitárias do Tailwind (ex: `class="block w-full rounded-md border-0 py-1.5..."`) em múltiplos formulários, abstraímos elementos de UI em componentes Blade anônimos.

Isso garante:

1.  **Consistência Visual:** Alterar a cor de focus de um input reflete em toda a aplicação.
2.  **Manutenibilidade:** O HTML das views de negócio foca apenas nos dados (`name`, `value`), não no estilo.

## Catálogo de Componentes

### Input (`x-ui.input`)

Encapsula o label, o campo de entrada e a exibição de erros de validação.

```html
<x-ui.input label="Endereço de Email" name="email" type="email" required />
```

Ótimo. Com os controllers criados, agora vamos dar vida à aplicação.

Nesta etapa, vamos conectar o Front-end (Views com nossos componentes Blade) ao Back-end (Lógica de autenticação nos Controllers).

Vamos seguir a ordem lógica: Interface (View) -> Processamento (Controller) -> Documentação.

1. O Front-end: Telas de Autenticação
   Como decidimos não usar layouts prontos, vamos criar o visual limpo e componentizado. Crie a pasta resources/views/auth.

Login (resources/views/auth/login.blade.php)
Observe como o código fica limpo usando os componentes <x-ui...> que criamos antes. Não há poluição de classes CSS aqui.

HTML

<x-layouts.app title="Entrar no CodeJourney">

<div class="min-h-[80vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-slate-50">
<div class="sm:mx-auto sm:w-full sm:max-w-md">
<h2 class="mt-6 text-center text-3xl font-extrabold text-slate-900">
Bem-vindo de volta
</h2>
<p class="mt-2 text-center text-sm text-slate-600">
Ou <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">crie sua conta grátis</a>
</p>
</div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-slate-200">
                <form class="space-y-6" action="{{ route('login') }}" method="POST">
                    @csrf

                    <x-ui.input label="Email" name="email" type="email" required autocomplete="email" autofocus />

                    <x-ui.input label="Senha" name="password" type="password" required autocomplete="current-password" />

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="remember_me" class="ml-2 block text-sm text-slate-900">Lembrar de mim</label>
                        </div>

                        <div class="text-sm">
                            <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500">
                                Esqueceu a senha?
                            </a>
                        </div>
                    </div>

                    <div>
                        <x-ui.button class="w-full">Entrar</x-ui.button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-layouts.app>
Registro (resources/views/auth/register.blade.php)
HTML

<x-layouts.app title="Criar conta">

<div class="min-h-[80vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-slate-50">
<div class="sm:mx-auto sm:w-full sm:max-w-md">
<h2 class="mt-6 text-center text-3xl font-extrabold text-slate-900">
Comece sua jornada
</h2>
</div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-slate-200">
                <form class="space-y-6" action="{{ route('register') }}" method="POST">
                    @csrf

                    <x-ui.input label="Nome" name="name" required autofocus />

                    <x-ui.input label="Email" name="email" type="email" required />

                    <x-ui.input label="Senha" name="password" type="password" required />

                    <x-ui.input label="Confirmar Senha" name="password_confirmation" type="password" required />

                    <div>
                        <x-ui.button class="w-full">Registrar</x-ui.button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-layouts.app> 2. O Back-end: A Lógica Segura
Agora vamos preencher seus Controllers.

Dica de Especialista: Para um código limpo, a validação deve estar em FormRequests, mas para fins didáticos de "Fluxo de Autenticação", farei a validação no controller. Se preferir, extraímos para LoginRequest depois.

LoginController.php
Aqui está a implementação manual segura que protege contra Session Fixation.

PHP

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        // 1. Validar dados de entrada
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Tentar autenticar (O Laravel hash check é automático aqui)
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            
            // 3. REGENERATE SESSION: Crítico para segurança
            $request->session()->regenerate();

            // 4. Redirecionar para a intenção original ou dashboard
            return redirect()->intended(route('dashboard'));
        }

        // 5. Falha: Retornar erro no campo específico
        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
RegisterController.php
PHP

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // 1. Validação
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'], // 'confirmed' busca pelo campo password_confirmation
        ]);

        // 2. Criação (Eficiência: Hash direto)
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // 3. Login automático pós-registro (UX)
        Auth::login($user);

        // 4. Redirecionamento
        return redirect(route('dashboard'));
    }
}
3. Documentando a Decisão (LaRecipe)
Agora, vamos "Documentar TUDO" conforme seu pedido. Vamos adicionar um arquivo explicando a Estrutura de UI que acabamos de implementar.

Arquivo: resources/docs/1.0/frontend/components.md

Markdown

# Componentes Blade

## Estratégia de Abstração
Para evitar repetição de classes utilitárias do Tailwind (ex: `class="block w-full rounded-md border-0 py-1.5..."`) em múltiplos formulários, abstraímos elementos de UI em componentes Blade anônimos.

Isso garante:
1.  **Consistência Visual:** Alterar a cor de focus de um input reflete em toda a aplicação.
2.  **Manutenibilidade:** O HTML das views de negócio foca apenas nos dados (`name`, `value`), não no estilo.

## Catálogo de Componentes

### Input (`x-ui.input`)
Encapsula o label, o campo de entrada e a exibição de erros de validação.

```html
<x-ui.input 
    label="Endereço de Email" 
    name="email" 
    type="email" 
    required 
/>

### Button (x-ui.button)
Botão com variantes de estilo (Primary, Secondary, Danger).
```html
<x-ui.button variant="primary">Salvar</x-ui.button>
```

---

### Próximo Passo: O "Hello World" do Sistema

Agora que o sistema de login existe, precisamos de um lugar para onde ir. O Dashboard ainda não existe.

**Vamos criar a Controller do Dashboard e a View inicial, ou prefere testar o Login/Registro agora?**

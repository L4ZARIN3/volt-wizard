# Guia de Desenvolvimento — Volt Wizard

Este guia cobre tudo que você precisa para testar, desenvolver e melhorar o pacote localmente.

---

## Índice

1. [Pré-requisitos](#pré-requisitos)
2. [Setup do ambiente de desenvolvimento](#setup-do-ambiente-de-desenvolvimento)
3. [Linkando o pacote num projeto Laravel](#linkando-o-pacote-num-projeto-laravel)
4. [Rodando os testes](#rodando-os-testes)
5. [Testando manualmente no browser](#testando-manualmente-no-browser)
6. [Testando com Octane](#testando-com-octane)
7. [Estrutura do projeto](#estrutura-do-projeto)
8. [Como funciona por dentro](#como-funciona-por-dentro)
9. [Adicionando features novas](#adicionando-features-novas)
10. [Checklist de qualidade](#checklist-de-qualidade)
11. [Roadmap de melhorias](#roadmap-de-melhorias)
12. [Troubleshooting](#troubleshooting)

---

## Pré-requisitos

```
PHP >= 8.2
Composer >= 2.x
Node.js >= 18 (só pro projeto Laravel de teste)
Laravel 11 ou 12
Livewire 3.4+
Volt 1.6+
```

---

## Setup do ambiente de desenvolvimento

### 1. Clone o pacote

```bash
git clone git@github.com:seu-usuario/volt-wizard.git
cd volt-wizard
```

### 2. Instale as dependências do pacote

```bash
composer install
```

### 3. Verifique que tudo funciona

```bash
# Rodar os testes unitários
./vendor/bin/pest --testsuite=Unit

# Rodar todos os testes
./vendor/bin/pest
```

---

## Linkando o pacote num projeto Laravel

Para desenvolver e ver mudanças em tempo real, use o **path repository** do Composer.

### 1. Crie (ou use) um projeto Laravel de teste

```bash
# Se não tem um projeto Laravel ainda:
composer create-project laravel/laravel wizard-testbed
cd wizard-testbed

# Instale Livewire + Volt
composer require livewire/livewire livewire/volt
php artisan volt:install
```

### 2. Adicione o pacote como repositório local

No `composer.json` do **projeto Laravel** (não do pacote), adicione:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../volt-wizard",
            "options": {
                "symlink": true
            }
        }
    ]
}
```

> **`symlink: true`** é o pulo do gato — qualquer alteração no código do pacote reflete imediatamente no projeto, sem precisar rodar `composer update`.

### 3. Require o pacote

```bash
composer require volt-wizard/volt-wizard:@dev
```

### 4. Publique o config (opcional mas recomendado)

```bash
php artisan vendor:publish --tag=volt-wizard-config
```

### 5. Crie um wizard de teste

```bash
php artisan make:wizard wizard/test-setup --volt --steps=info --steps=config --steps=review
```

Ou copie o exemplo completo:

```bash
# Copiar o exemplo do WhatsApp Instance wizard
cp -r ../volt-wizard/examples/views/pages/wizard/* resources/views/pages/wizard/
```

### 6. Configure as rotas do Volt (se ainda não fez)

No `routes/web.php` ou no `VoltServiceProvider`:

```php
// Se estiver usando Volt pages auto-routing:
Volt::route('/wizard/{slug}', 'wizard.{slug}');

// Ou uma rota específica:
Route::get('/wizard/create-instance', function () {
    return view('pages.wizard.create-instance');
});
```

### 7. Rode o projeto

```bash
php artisan serve
# Acesse http://localhost:8000/wizard/create-instance
```

---

## Rodando os testes

### Todos os testes

```bash
cd volt-wizard
./vendor/bin/pest
```

### Só unitários (rápido, sem Laravel)

```bash
./vendor/bin/pest --testsuite=Unit
```

### Só features (com Livewire)

```bash
./vendor/bin/pest --testsuite=Feature
```

### Com cobertura de código

```bash
./vendor/bin/pest --coverage
```

> Requer `pcov` ou `xdebug`. Instale com:
> ```bash
> # pcov (mais rápido)
> pecl install pcov
> # ou adicione no php.ini: extension=pcov
> ```

### Filtrar testes específicos

```bash
# Rodar um teste por nome
./vendor/bin/pest --filter="navigates to next step"

# Rodar um arquivo específico
./vendor/bin/pest tests/Unit/StepTest.php

# Rodar com output detalhado
./vendor/bin/pest -v
```

### Rodar em modo watch (requer pacote extra)

```bash
# Instale o plugin de watch
composer require spatie/pest-plugin-watch --dev

# Rode com watch — re-executa ao salvar
./vendor/bin/pest --watch
```

---

## Testando manualmente no browser

### Cenários essenciais para testar

Abra o wizard no browser e teste cada um:

#### Navegação básica
- [ ] Abre no step 1
- [ ] Avança para step 2 com "Próximo"
- [ ] Volta para step 1 com "Voltar"
- [ ] "Cancelar" reseta tudo pro step 1
- [ ] Botão X (header) reseta tudo

#### Validação
- [ ] Tenta avançar sem preencher → mostra erro
- [ ] Preenche o campo → erro some
- [ ] Avança com dados válidos → funciona

#### Branching (caminho condicional)
- [ ] Seleciona "Emulator" → segue caminho do emulador (config → QR code)
- [ ] Seleciona "Cloud" → segue caminho cloud (config → token → webhook → review)
- [ ] Volta pro step 1, muda de opção → segue novo caminho

#### Progress bar
- [ ] Barra progride corretamente a cada step
- [ ] Dots indicam step atual
- [ ] Percentual muda ao avançar/voltar

#### Tela de conclusão
- [ ] Último step → clica "Finalizar" → mostra tela de sucesso
- [ ] "Criar outro" reseta o wizard

#### Animações
- [ ] Transição slide-in ao avançar
- [ ] Transição slide-out ao voltar
- [ ] Sem glitches visuais

#### Responsivo
- [ ] Funciona em tela de celular (< 560px)
- [ ] Inputs não quebram o layout

#### Temas
- [ ] Mude `wizardTheme()` para `'light'` → visual claro funciona
- [ ] Mude para `'dark'` → visual escuro funciona

---

## Testando com Octane

O pacote foi desenhado para ser Octane-safe, mas é importante testar:

### 1. Instale o Octane no projeto de teste

```bash
composer require laravel/octane
php artisan octane:install --server=frankenphp
# ou: php artisan octane:install --server=swoole
```

### 2. Rode com Octane

```bash
php artisan octane:start --watch
```

### 3. O que verificar

- [ ] **Isolamento de estado:** Abra 2 abas, preencha dados diferentes → cada uma mantém seu estado
- [ ] **Sem memory leak:** Navegue pelo wizard 50+ vezes → memória estável
- [ ] **Sem estado compartilhado:** Faça requests em paralelo com diferentes caminhos → nenhum cruza dados
- [ ] **Reset funciona:** Após completar, "Criar outro" volta ao estado limpo

### 4. Teste de estresse (opcional)

```bash
# Instale o k6 ou Apache Bench
# Faça requests simultâneos ao wizard
ab -n 1000 -c 50 http://localhost:8000/wizard/create-instance
```

O importante é que nenhuma propriedade `static` ou singleton compartilhe estado entre requests.

---

## Estrutura do projeto

```
volt-wizard/
├── src/
│   ├── Step.php                    # Fluent API para definir steps
│   ├── Wizard.php                  # Componente base (extend pra Livewire)
│   ├── VoltWizardServiceProvider.php
│   ├── Concerns/
│   │   ├── HasWizard.php           # Trait para Volt class-based
│   │   ├── ManagesState.php        # CRUD do state do wizard
│   │   ├── ManagesSteps.php        # Resolução de steps, progresso
│   │   └── ManagesNavigation.php   # next/back/cancel, validação, hooks
│   ├── Contracts/
│   │   └── WizardContract.php      # Interface opcional
│   └── Commands/
│       ├── MakeWizardCommand.php    # php artisan make:wizard
│       └── MakeStepViewCommand.php  # php artisan make:wizard-step
├── resources/views/
│   ├── wizard.blade.php            # View principal (orquestra tudo)
│   ├── partials/
│   │   ├── header.blade.php        # Cabeçalho com ícone e título
│   │   ├── progress.blade.php      # Barra de progresso
│   │   ├── step-header.blade.php   # Header interno do step
│   │   ├── footer.blade.php        # Botões de ação
│   │   ├── completed.blade.php     # Tela de conclusão
│   │   ├── styles.blade.php        # CSS (dark + light themes)
│   │   └── debug.blade.php         # Meta bar de debug
│   └── components/
│       ├── option-card.blade.php   # Card selecionável
│       ├── field.blade.php         # Wrapper de campo com erro
│       └── review-row.blade.php    # Linha da tela de review
├── config/
│   └── volt-wizard.php             # Configuração publicável
├── stubs/                          # Templates para os generators
├── examples/                       # Exemplo completo (WhatsApp wizard)
└── tests/
    ├── Pest.php                    # Config do Pest
    ├── TestCase.php                # Base com Testbench
    ├── Unit/StepTest.php           # Testes da classe Step
    ├── Feature/WizardTest.php      # Testes de navegação com Livewire
    ├── Fixtures/                   # Wizards de teste
    └── views/                      # Views mínimas para os testes
```

---

## Como funciona por dentro

### Ciclo de vida de uma navegação

```
Usuário clica "Próximo"
    │
    ├─ Livewire chama nextStep()          [ManagesNavigation]
    │
    ├─ validateCurrentStep()              [ManagesNavigation]
    │   └─ Pega rules do Step atual
    │   └─ Prefixa com "wizardState."
    │   └─ Chama $this->validate()
    │   └─ Se falhar → ValidationException → para aqui
    │
    ├─ step->fireBeforeLeave($state)      [Step]
    │   └─ Se retornar false → para aqui
    │
    ├─ resolveNextStepSlug()              [ManagesSteps]
    │   ├─ 1. Tenta step->resolveNextStep() (resolver dinâmico ou fixo)
    │   ├─ 2. Verifica se o step alvo existe e shouldShow()
    │   └─ 3. Fallback: próximo step ativo na sequência
    │
    ├─ Se nextSlug é null → completeWizard()
    │   ├─ wizardProcessing = true
    │   ├─ onComplete($state)             [hook do usuário]
    │   ├─ wizardCompleted = true
    │   └─ dispatch('wizard-completed')
    │
    └─ Se nextSlug existe → goToStep($slug, 'forward')
        ├─ currentStepSlug = $slug
        ├─ stepHistory[] = $slug
        ├─ step->fireOnEnter($state)
        └─ dispatch('wizard-step-changed')
```

### Como o branching funciona

```php
Step::make('type')
    ->nextStepUsing(fn ($state) => match ($state['type']) {
        'emulator' => 'emulator-config',
        'cloud'    => 'cloud-config',
    })

Step::make('emulator-config')
    ->showWhen(fn ($state) => $state['type'] === 'emulator')

Step::make('cloud-config')
    ->showWhen(fn ($state) => $state['type'] === 'cloud')
```

- `nextStepUsing()` decide **para onde ir** baseado no state
- `showWhen()` decide **quais steps existem** — filtra em `activeSteps()`
- `activeSteps()` recalcula a cada render, então mudar o state muda o caminho
- A progress bar usa `activeSteps()`, então mostra o total correto pro caminho atual

### Por que é Octane-safe

| Padrão perigoso | O que o pacote faz |
|---|---|
| `static $state` | ❌ Não usa. Tudo é `public array $wizardState` |
| Singleton no container | ❌ Não registra nenhum |
| Estado global/session direto | ❌ Livewire serializa tudo via wire |
| Closure em propriedade | ❌ Closures ficam no `Step` que é recriado por `steps()` a cada request |

---

## Adicionando features novas

### Novo campo no Step

1. Adicione a propriedade em `src/Step.php`:
```php
protected ?string $myField = null;

public function myField(string $value): static
{
    $this->myField = $value;
    return $this;
}

public function getMyField(): ?string
{
    return $this->myField;
}
```

2. Adicione o teste em `tests/Unit/StepTest.php`:
```php
it('sets and gets myField', function () {
    $step = Step::make('test')->myField('value');
    expect($step->getMyField())->toBe('value');
});
```

3. Rode os testes: `./vendor/bin/pest`

### Novo partial de view

1. Crie em `resources/views/partials/meu-partial.blade.php`
2. Inclua em `resources/views/wizard.blade.php` com `@include('volt-wizard::partials.meu-partial')`
3. Teste manualmente no browser

### Novo comando Artisan

1. Crie em `src/Commands/`
2. Registre no `VoltWizardServiceProvider::boot()`
3. Teste com: `php artisan sua:command --help`

### Novo hook de lifecycle

1. Adicione o método default em `ManagesNavigation.php`
2. Chame no ponto correto do fluxo
3. Adicione teste em `WizardTest.php`

---

## Checklist de qualidade

Antes de commitar qualquer mudança:

```bash
# 1. Testes passando
./vendor/bin/pest

# 2. Análise estática (se tiver PHPStan)
./vendor/bin/phpstan analyse src --level=5

# 3. Formatação (se tiver Pint)
./vendor/bin/pint

# 4. Sem erros no IDE
# Verifique que seu editor não mostra warnings

# 5. Testou no browser?
# Pelo menos navegação básica + validação + branching
```

### Instalando ferramentas extras (recomendado)

```bash
composer require --dev laravel/pint       # Formatação de código
composer require --dev phpstan/phpstan     # Análise estática
composer require --dev nunomaduro/larastan # PHPStan pro Laravel
```

Crie `phpstan.neon`:
```neon
includes:
    - vendor/nunomaduro/larastan/extension.neon

parameters:
    level: 5
    paths:
        - src
    ignoreErrors: []
```

Crie `pint.json`:
```json
{
    "preset": "laravel",
    "rules": {
        "declare_strict_types": true
    }
}
```

---

## Roadmap de melhorias

### Prioridade alta

- [ ] **Async step completion** — suporte a `onComplete` que retorna `Promise`/Job, com loading state real
- [ ] **wire:model.live** — opção para validação em tempo real (on blur) além de validar só no "Próximo"
- [ ] **Persistência no localStorage** — salvar rascunho do wizard no browser para não perder dados ao recarregar
- [ ] **Acessibilidade (a11y)** — `aria-*`, `role`, foco automático, navegação por teclado
- [ ] **Testes Dusk (E2E)** — testes de browser real pra validar animações e UX

### Prioridade média

- [ ] **Step groups** — agrupar steps em seções (ex: "Dados pessoais" → 3 steps, "Pagamento" → 2 steps)
- [ ] **Skip step** — marcar step como "skipável" com botão "Pular"
- [ ] **Stepper lateral/vertical** — layout alternativo com sidebar mostrando todos os steps
- [ ] **File upload em step** — integração com `wire:model` para upload de arquivos
- [ ] **Dependent selects** — helper para selects que dependem de outro campo
- [ ] **Confirmation modal** — ao cancelar, perguntar "Tem certeza?"
- [ ] **Custom themes** — sistema de temas além de dark/light (ex: registrar via config)
- [ ] **i18n** — suporte a tradução dos labels via `lang/` files

### Prioridade baixa / Nice to have

- [ ] **Step timeline** — componente visual tipo timeline vertical
- [ ] **Analytics hook** — `onStepViewed($slug, $duration)` para medir tempo em cada step
- [ ] **Conditional validation** — rules que dependem de outros campos do state
- [ ] **Step caching** — manter o DOM dos steps visitados (não re-renderizar ao voltar)
- [ ] **Undo/Redo** — navegar pelo histórico de mudanças no state
- [ ] **Export/Import state** — serializar o wizard state para JSON (útil pra debug/support)
- [ ] **Slots via Blade** — além de `->view()`, aceitar slots inline no Blade
- [ ] **Progress persistido** — salvar progresso no banco pra continuar depois (multi-session)
- [ ] **Wizard dentro de modal** — helper pra abrir o wizard num Livewire modal

---

## Troubleshooting

### "Step view not found"

O pacote resolve views nesta ordem:
1. `{stepsViewPrefix()}.{step->view}` → ex: `pages.forms.whatsapp.steps.type`
2. `{step->view}` direto → ex: `type` (sem prefixo)

Verifique:
```bash
# Suas views existem na pasta steps/ co-localizada?
ls resources/views/pages/forms/whatsapp/steps/

# O stepsViewPrefix() do seu wizard está correto?
# Deve apontar para a pasta steps/ ao lado do componente
```

### "Class VoltWizard\Wizard not found"

```bash
# Reconstrua o autoload
composer dump-autoload

# Se o symlink não está funcionando:
composer update volt-wizard/volt-wizard
```

### Validação não funciona

Verifique se os `wire:model` usam o prefixo `wizardState.`:

```blade
{{-- ✅ Correto --}}
<input wire:model="wizardState.name" />

{{-- ❌ Errado --}}
<input wire:model="name" />
```

E que as rules no Step **não** têm o prefixo (o pacote adiciona automaticamente):

```php
// ✅ Correto
->rules(['name' => 'required'])

// ❌ Errado
->rules(['wizardState.name' => 'required'])
```

### Animação travada / conteúdo invisível

Se o conteúdo fica invisível após navegação:

1. Verifique se o Alpine.js está carregado (vem com Livewire)
2. Verifique se o `wire:key` está mudando entre steps — ele deve ser único por step
3. Teste sem animação removendo as classes `vw-content--enter-*` do CSS

### Estado sumindo no Octane

Se o state reseta sozinho entre requests:

1. Confirme que **não** adicionou propriedades `static` no seu wizard
2. Confirme que está usando `$this->wizardState` e não variáveis de sessão
3. Rode `php artisan octane:reload` após mudar código do pacote

### Erro "Cannot use Closure as property"

Closures não são serializáveis pelo Livewire. O pacote evita isso porque as closures ficam dentro dos objetos `Step`, que são recriados por `steps()` a cada render. Se você guardar uma Closure numa propriedade pública do seu componente, vai dar erro:

```php
// ❌ Errado — não funciona com Livewire
public Closure $myCallback;

// ✅ Correto — defina no Step
Step::make('test')->beforeLeave(fn ($state) => ...)
```

---

## Workflow de contribuição

```bash
# 1. Fork + clone
git clone git@github.com:seu-user/volt-wizard.git

# 2. Crie uma branch
git checkout -b feature/minha-feature

# 3. Faça as mudanças + testes
./vendor/bin/pest

# 4. Formate o código
./vendor/bin/pint

# 5. Commit com mensagem clara
git commit -m "feat: add skip step support"

# 6. Push + PR
git push origin feature/minha-feature
```

### Convenção de commits

```
feat: nova feature
fix: correção de bug
docs: mudança na documentação
refactor: refatoração sem mudar comportamento
test: adição/correção de testes
style: formatação, espaços, ponto e vírgula
chore: tasks de build, CI, etc
```

---

## Dicas finais

- **Sempre escreva teste antes de PR.** O pacote tem boa cobertura, mantenha assim.
- **Teste com Octane pelo menos uma vez** antes de um release.
- **Publique views no projeto de teste** (`vendor:publish --tag=volt-wizard-views`) pra poder customizar e ver o que funciona antes de mudar no pacote.
- **Use o debug bar** (`VOLT_WIZARD_DEBUG=true` no `.env`) — ele mostra step atual, path, progresso e histórico em tempo real.

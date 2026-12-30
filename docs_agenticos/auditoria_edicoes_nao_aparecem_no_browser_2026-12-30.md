# Auditoria Técnica: Edições no h1 não aparecem no navegador

**Data:** 2026-12-30  
**Projeto:** skilla_v3 (C:\Users\PASCOAL\Downloads\skilla_v3)  
**Problema reportado:** Usuário editou o título da página inicial trocando "COM TALENTO" por "COM FREELANCE", salvou o ficheiro, mas o navegador continua a mostrar "COM TALENTO ANGOLANO".

---

## 1. Causa Raiz (por ordem de probabilidade)

### 🔴 Causa Principal: **O ficheiro NÃO foi alterado neste repositório**
- **Evidência:** `git status` e `git diff resources/views/home/inicio.blade.php` mostram **zero alterações** no ficheiro.
- **Evidência:** `grep -r "COM FREELANCE"` em **todo o projeto** (incluindo vendor, node_modules, storage, public) retorna **zero resultados**.
- **Evidência:** O ficheiro `resources/views/home/inicio.blade.php` (linha 217) ainda contém:  
  `<span class="text-primary-container italic">COM TALENTO</span> ANGOLANO.`
- **Evidência:** Timestamp do ficheiro: **23/12/2026 14:41** — não foi tocado hoje (30/12/2026).

> **Conclusão:** O usuário **não editou este ficheiro neste repositório**, ou a edição não foi gravada no disco, ou editou noutra cópia do projeto.

---

### 🟡 Causa Contribuinte: **Views do Laravel estão em cache**
- **Evidência:** `php artisan about` → `Views .. CACHED`
- **Evidência:** Ficheiros compilados em `storage/framework/views/` (ex.: `81f4987021502c0447c34e619e93b7c2.php`, modificado hoje às 22:27) contêm o texto antigo "COM TALENTO" na linha 217.
- **Impacto:** Mesmo que o ficheiro fonte fosse editado, o Laravel serviria a versão compilada em cache até que o cache fosse limpo (`php artisan view:clear`).

---

### 🟢 Outras causas descartadas
| Causa | Verificação | Resultado |
|-------|-------------|-----------|
| `public/index.html` estático com prioridade | `dir public/` | Não existe |
| Outra cópia do projeto a ser servida | Busca em `C:\Users\PASCOAL\Downloads\skilla_v2`, `skilla_v2 (3)\skilla_v2`, XAMPP htdocs | Nenhuma cópia tem "COM FREELANCE"; XAMPP não serve este projeto |
| Service Worker / PWA | `grep -r "service-worker\|sw.js\|navigator.serviceWorker"` | Não encontrado |
| Middleware de cache de resposta | `grep -r "Cache::remember\|response.*cache"` | Apenas documentação; middleware `NoCache` existe mas **não está aplicado na rota `/`** |
| JavaScript reescreve o h1 | `grep -r "innerHTML\|textContent\|querySelector.*h1" public/js/inicio.js` | Apenas FAQ accordion |
| Tradução dinâmica (lang/) | `dir resources/lang`, `dir lang` | Pastas não existem |
| OPcache com `validate_timestamps=Off` | `php -i \| findstr opcache.validate_timestamps` | **On** (revalida a cada 2s) |
| Build Vite desatualizado / `public/hot` | `dir public/build`, `dir public/hot` | Build existe (22/12); `public/hot` não existe |

---

## 2. Que ficheiro é realmente servido na página inicial

| Item | Valor |
|------|-------|
| **Rota** | `Route::get('/', fn () => view('home.inicio'))->name('inicio');` (routes/web.php:23) |
| **View fonte** | `resources/views/home/inicio.blade.php` |
| **View compilada (cache)** | `storage/framework/views/81f4987021502c0447c34e619e93b7c2.php` (64 KB, modificado hoje 22:27) |
| **Texto servido (cache atual)** | `POTENCIALIZE <span class="block">O SEU NEGÓCIO</span> <span class="text-primary-container italic">COM TALENTO</span> ANGOLANO.` |
| **Servidor** | `php artisan serve` em `http://localhost:8000` (conforme `php artisan about`) |

> O navegador recebe o HTML da **view compilada em cache**, que espelha o ficheiro fonte **sem a alteração do usuário**.

---

## 3. Tabela de verificações

| Ponto investigado | Resultado | Evidência |
|-------------------|-----------|-----------|
| **1. Strings no projeto** | "COM TALENTO" em 1 ficheiro fonte + 1 view compilada; "COM FREELANCE" em **nenhum** | `grep -r "COM TALENTO"`, `grep -r "COM FREELANCE"` |
| **2. Rota `/` e view** | Rota devolve `view('home.inicio')`; ficheiro fonte = `resources/views/home/inicio.blade.php` | `routes/web.php:23`, leitura do ficheiro |
| **3. Cópias do projeto** | 3 cópias em Downloads (`skilla_v2`, `skilla_v2 (3)\skilla_v2`, `skilla_v3`); nenhuma tem "COM FREELANCE" | `dir Downloads\skilla*`, `grep` em cada |
| **4. Servidor ativo** | `php artisan serve` em `localhost:8000` a partir de `skilla_v3` | `php artisan about` → URL `localhost:8000` |
| **5. `public/index.html`** | Não existe | `dir public/` |
| **6. Views cacheadas** | **SIM** — `Views .. CACHED`; ficheiro compilado tem texto antigo | `php artisan about`, leitura de `storage/framework/views/81f4987021502c0447c34e619e93b7c2.php:217` |
| **7. Route/Config cache** | Não cacheados | `php artisan about` → `Routes .. NOT CACHED`, `Config .. NOT CACHED` |
| **8. OPcache timestamps** | `validate_timestamps = On` (revalida a 2s) | `php -i` |
| **9. Service Worker / PWA** | Não encontrado | `grep -r` sem resultados |
| **10. Middleware de cache** | `NoCache` existe mas **não aplicado na rota `/`** | `app/Http/Middleware/NoCache.php`, `routes/web.php:23` |
| **11. JS reescreve h1** | Não | `public/js/inicio.js` só faz FAQ accordion |
| **12. Traduções (lang/)** | Não existem | Pastas ausentes |
| **13. Build Vite / `public/hot`** | Build em `public/build` (22/12); sem `public/hot` | `dir public/build`, `dir public/hot` |
| **14. Git status/diff** | **Sem alterações** no ficheiro alvo; apenas ficheiro admin renomeado | `git status`, `git diff resources/views/home/inicio.blade.php` |
| **15. Estado do repositório pós-clone** | Ver seção 5 abaixo | — |

---

## 4. Solução passo a passo (comandos exatos para Windows CMD)

```cmd
:: 1. Confirmar que está na pasta correta
cd C:\Users\PASCOAL\Downloads\skilla_v3

:: 2. EDITAR O FICHEIRO FONTE (faça isto no seu editor; o comando abaixo só mostra a linha actual)
type resources\views\home\inicio.blade.php | findstr "COM TALENTO"

:: 3. Após editar e GRAVAR (Ctrl+S) no editor, limpar o cache de views
php artisan view:clear

:: 4. (Opcional) Limpar outros caches se existirem
php artisan cache:clear
php artisan config:clear
php artisan route:clear

:: 5. Recarregar o browser com cache desativado (Ctrl+F5 ou DevTools > Network > Disable cache)
```

> **Importante:** Se o editor estiver aberto noutra cópia do projeto (ex.: `skilla_v2`), a edição não afetará esta instância. Verifique o caminho completo no título da janela do editor.

---

## 5. Outras falhas técnicas encontradas (por gravidade)

| Gravidade | Item | Descrição | Risco |
|-----------|------|-----------|-------|
| **Crítica** | **Storage link não criado** | `php artisan about` → `public/storage .. NOT LINKED` | Uploads/imagens inacessíveis em produção |
| **Alta** | **Rota `/` sem middleware `no-cache`** | Headers de cache não são enviados; browser pode cachear HTML antigo | Usuários veem conteúdo desatualizado |
| **Alta** | **APP_LOCALE = pt_BR** mas conteúdo é pt-AO | `config/app.php` e `.env` usam `pt_BR`; HTML tem `lang="pt-AO"` | Inconsistência de formatação de datas, números, pluralização |
| **Média** | **Views cacheadas em desenvolvimento** | `Views .. CACHED` ativo; exige `view:clear` manual após cada edição | Fluxo de desenvolvimento quebrado |
| **Média** | **Duas definições de middleware `no-cache`** | `bootstrap/app.php` regista o alias duas vezes (linhas 18-22 e 24-30) | Confusão de manutenção; não afeta runtime |
| **Baixa** | **Ficheiro admin duplicado** | `git status`: `tela_admin_redesenhar.html` deletado + `tela_admin_redesenhar.blade.php` untracked | Lixo no repositório |
| **Baixa** | **Tailwind CSS carregado 2x** | `inicio.blade.php:10` e `:11` carregam o mesmo CDN | Desempenho ligeiramente menor |

---

## 6. Como evitar que volte a acontecer

1. **Desative cache de views em desenvolvimento**  
   Adicione ao `.env` ou `config/view.php`:  
   ```env
   VIEW_COMPILE_CACHE=false
   ```
   Ou no `AppServiceProvider::boot()`:
   ```php
   if (app()->environment('local')) {
       \Illuminate\Support\Facades\View::flushCompiledViews();
   }
   ```

2. **Aplique middleware `no-cache` na rota pública**  
   ```php
   // routes/web.php
   Route::get('/', fn () => view('home.inicio'))
       ->middleware('no-cache')
       ->name('inicio');
   ```

3. **Crie o storage link**  
   ```cmd
   php artisan storage:link
   ```

4. **Padronize locale**  
   Altere `.env` e `config/app.php` para `pt_AO` (ou crie `pt_AO` em `lang/` se necessário).

5. **Verifique o caminho do projeto no editor**  
   - No VS Code: `Ctrl+K Ctrl+O` → abra a pasta `skilla_v3` (não `skilla_v2`).
   - No título da janela confirme `skilla_v3`.

6. **Use `git diff` antes de assumir que editou**  
   ```cmd
   git diff resources\views\home\inicio.blade.php
   ```
   Se não mostrar alterações, o ficheiro não foi gravado ou está noutra pasta.

7. **Configure o navegador para não cachear em localhost**  
   DevTools → Network → ☑ "Disable cache" (enquanto DevTools aberto).

---

## Resumo para o utilizador

| Item | Valor |
|------|-------|
| **Caminho do relatório** | `C:\Users\PASCOAL\Downloads\skilla_v3\docs_agenticos\auditoria_edicoes_nao_aparecem_no_browser_2026-12-30.md` |
| **Causa raiz (uma frase)** | O ficheiro `resources/views/home/inicio.blade.php` **não foi alterado neste repositório** (git diff vazio, grep por "COM FREELANCE" = 0 resultados) e as views Laravel estão em cache servindo a versão antiga. |
| **Primeiro comando a correr** | `cd C:\Users\PASCOAL\Downloads\skilla_v3 && php artisan view:clear` (depois de editar e gravar o ficheiro correto no editor) |
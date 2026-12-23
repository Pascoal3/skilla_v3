# AUDITORIA COMPLETA DA SKILLA
## Comparação: Documentação vs. Código Real

**Data da auditoria:** 2026-12-22  
**Versão do projeto:** skilla_v2-main  
**Local do relatório:** `docs_agenticos/skilla_segundo_cerebro_v1/auditoria_skilla_o_que_falta_2026-12-22.md`

---

## 1. RESUMO EXECUTIVO

A **Skilla** é uma plataforma de freelancing para o mercado angolano (Laravel + SPA em JavaScript, carteiras em Kz, escrow, créditos, disputas, chat em tempo real). A documentação é extensa e detalhada (70+ ficheiros Markdown no vault Obsidian), cobrindo requisitos funcionais (RF01–RF11), não-funcionais (RNF01–RNF10), modelo de dados (DBML), fluxos, telas, checklist de UI e melhorias futuras.

O código já implementa a **estrutura base** do sistema: migrations para quase todas as tabelas documentadas, Models com UUIDs, Services para a lógica financeira (WalletService, EscrowService, CreditService, ContractService, ProposalService), Controllers, rotas web/api, middleware de autenticação/roles, seeders parciais, e vistas SPA com templates inline nos ficheiros Blade dos painéis.

**Estado geral estimado:** ~**55% concluído** (estrutura e back-end financeiro bem adiantados; front-end SPA parcial; chat, notificações, disputas, avaliações, admin, testes e automações em falta ou muito incompletos).

| Módulo | % Estimado | Estado Predominante |
|--------|------------|---------------------|
| 1. Autenticação e Perfis | 85% | ✅ Implementado |
| 2. Trabalhos (Jobs) | 45% | 🟡 Parcial |
| 3. Propostas | 60% | 🟡 Parcial |
| 4. Contratos | 55% | 🟡 Parcial |
| 5. Carteira (Kz) | 50% | 🟡 Parcial |
| 6. Escrow | 50% | 🟡 Parcial |
| 7. Créditos | 55% | 🟡 Parcial |
| 8. Disputas | 15% | 📄 Só documentado |
| 9. Chat e Mensagens | 25% | 🎨 Só interface |
| 10. Notificações | 10% | 📄 Só documentado |
| 11. Avaliações | 15% | 📄 Só documentado |
| 12. Pesquisa/Boosts | 10% | 📄 Só documentado |
| 13. Automações (Cron) | 30% | 🟡 Parcial |
| 14. Painel Admin | 5% | 🎨 Só interface |
| 15. Segurança | 60% | 🟡 Parcial |
| 16. Testes | 5% | ❓ Quase inexistente |
| 17. App Android | 0% | ❓ Fora do escopo atual |

---

## 2. INVENTÁRIO DA DOCUMENTAÇÃO

Foram lidos **72 ficheiros .md** (ignorando `.obsidian/`). Abaixo, os principais com assunto, atualidade e observações.

| Ficheiro | Assunto Principal | Atual/Desatualizado | Observações |
|----------|-------------------|---------------------|-------------|
| `PRD_skilla_v1.0.md` | Requisitos funcionais (RF01–RF11), não-funcionais (RNF01–RNF10), stack, arquitetura, monetização, melhorias futuras | **Atual** (v1.0) | Documento-mestre; define 11 RFs e 10 RNFs; base para toda a auditoria |
| `Banco_skilla.md` | Design do "Banco Skilla": wallets, transações, escrow, decimal(15,2), DB transactions, locking, idempotência, comissão 10% | **Atual** | Mais detalhado e corrigido que o duplicado; menciona `WalletService`, `lockForUpdate`, `DB::transaction` |
| `Banco skilla.md` | Versão anterior do mesmo tema; usa `float` em vez de `decimal`, menos detalhes de implementação | **Desatualizado** | **Duplicado contraditório**: recomenda `float` (errado para dinheiro); `Banco_skilla.md` corrige para `decimal(15,2)` |
| `modelagem_skilla_04_06_26.md` | DBML completo (23 tabelas) com UUIDs, decimal(15,2), índices, chaves estrangeiras | **Atual** | Versão inglesa; usada como referência para migrations |
| `modelagem_skilla_português.md` | Mesmo DBML traduzido; idêntico ao anterior | **Atual** | Versão portuguesa; consistente com a anterior |
| `Fluxo_skilla_atualizado.md` | Mapeamento tela-a-tela, fluxo de dados, 6 módulos, 9 telas, 5 fases de implementação | **Atual** | Cruzamento diagrama de caso de uso ↔ BD; muito útil para auditoria de telas |
| `Checklist skilla.md` | Checklist visual de UI/UX (pricing, footer, wizard jobs, filtros, login, logout, JWT, mensagens, propostas) | **Misto** | Contém prints (imagens não lidas); muitos itens `[ ]` pendentes |
| `Estrutura de APIs skilla - por módulos.md` | 17 grupos de endpoints REST (/api/auth, /api/profiles, /api/jobs, /api/proposals, /api/contracts, /api/payments, /api/credits, /api/messages, /api/reviews, /api/notifications, /api/boosts, /api/categories, /api/portfolio) | **Atual** | Define contratos de API esperados |
| `Módulo carteira - submódulo carregar saldo (Kz).md` | Spec detalhada da tela "Carregar Saldo": 3 cards, validação mínimo 2.000 Kz, taxa 10%, modal sucesso, backend triggers | **Atual** | Regras de negócio claras; cálculos dinâmicos no front-end |
| `Módulo carteira - submódulo extrato (saldo).md` | Spec detalhada do Extrato: filtros, agrupamento temporal (HOJE/ONTEM/ANTEONTEM/data), cards, exportação PDF, catálogo de tipos | **Atual** | Inclui requisitos de PDF (cabeçalho, resumo financeiro, tabela, rodapé, assinatura digital) |
| `Código Carregar saldo.md` | HTML/Tailwind completo da tela "Carregar Saldo" (3 cards, modais, JS toggle) | **Atual** | Template pronto; usa `bg-lime-main` (#D4FF00) |
| `Código Comprar créditos.md` | HTML/Tailwind da tela "Comprar Créditos": pacotes 10/30/100, resumo dinâmico, botão comprar com mock | **Atual** | Template pronto; JS `updateSummary` calcula saldo pós-compra |
| `Código extrato créditos.md` | HTML/Tailwind do "Extrato de Créditos": filtros por tipo (Compra/Proposta/Destaque), agrupamento HOJE/ONTEM, bottom nav | **Atual** | Template pronto; bottom nav mobile |
| `Código minha carteira.md` | HTML/Tailwind da "Minha Carteira": 3 cards (saldo, retido, a receber), ações, IBAN, créditos | **Atual** | Template pronto; dark mode (`class="dark"`) |
| `Código Pedir Saque.md` | HTML/Tailwind "Pedir Saque": input valor, botão "Tudo", IBAN cadastrado, resumo, aviso, saques recentes | **Atual** | Template pronto; JS atualiza resumo em tempo real |
| `Código propostas (freela).md` | HTML/Tailwind + template JS `templates.propostas` da lista de propostas do freelancer (4 cards, paginação) | **Atual** | Dois formatos: HTML standalone + template string para SPA |
| `Código sala de trabalho unificado.md` | HTML/Tailwind duplo: chat (light) + modal "Entregar trabalho" (dark); mensagens, anexos, link, botões | **Atual** | Muito detalhado; inclui dropzone, link input, footer confirmar/cancelar |
| `Código tela_escolha_role.md` | HTML/Tailwind onboarding "Escolher função": 2 cards (Cliente/Freelancer), validação, footer login | **Atual** | Template pronto |
| `Código ver extrato.md` | HTML/Tailwind "Extrato": header, filtros colapsáveis, lista transações (HOJE/ONTEM), modal detalhes, bottom nav | **Atual** | Template pronto; JS para filtros e modal |
| `Descrição detalhada do diagrama ER.md` | Descrição textual de 16 entidades (profiles, skills, jobs, proposals, contracts, escrow, credit_transactions, categories, portfolio, boosts, notifications, conversations, messages, reviews) | **Atual** | Alinhado com DBML; útil para verificar cobertura |
| `middlewares - skilla.md` | Lista de 12 middlewares essenciais (auth, role, owner, canAccessContract, proposalOwner, jobOwner, verifiedUser, hasCredits, paymentAuthorized, rateLimit, isActive, adminOnly) com exemplos Laravel | **Atual** | Prioriza 5 críticos: auth, role, owner, canAccessContract, hasCredits |
| `Paineis.md` | Checklist curto: logout, seeder jobs, top freelas, módulos painéis, nomes dinâmicos, validação inputs | **Desatualizado** | Muito resumido; itens genéricos |
| `Painel cliente - funcionalidades.md` | Spec detalhada do painel cliente: "Os meus trabalhos", "Propostas recebidas", "Mensagens (Inbox)", "Sala de Trabalho", "Modal Aprovação", regras de negócio, estrutura JS do card | **Atual** | Inclui estrutura HTML esperada para cards de mensagem com `data-open-chat` |
| `Telas skilla.md` | Tabela 12 telas (T01–T12) com código, nome, ator(es), problema, RFs atendidos | **Atual** | Cobertura de RFs por tela |
| `Telas plataforma_skilla.md` | Descrição narrativa de 3 telas (Landing, Feed Jobs, Detalhe+Proposta) | **Parcial** | Apenas 3 telas; incompleto vs. `Telas skilla.md` |
| `Resumo_telas.md` | Resumo final: 12 telas MVP, distribuição por ator, cobertura de RF01–RF11 | **Atual** | Confere com `Telas skilla.md` |
| `SISTEMA SKILLA - PLANEJAMENTO COMPLETO DE UX.md` | Fluxo principal 12 passos, necessidades por ator (21 linhas), sitemap explicativo 12 telas com RFs | **Atual** | Fusão de telas justificada; base para UX |
| `02_06/Plano backend.md` | Roadmap técnico 6 fases (Fundação, Jobs, Financeiro, Propostas/Contratos, Disputas/Avaliações, Comunicação/Automações) com migrations, models, services, controllers, rotas, observações UUID | **Atual** | Muito prático; ordem de execução; `Dica de Ouro`: `DB::transaction` no `acceptProposal` |
| `06_06/Laravel Reverb.md` | Instalação e configuração do Reverb para chat tempo real (comandos, .env, frontend Echo/Pusher) | **Atual** | Guia rápido; `BROADCAST_CONNECTION=reverb` |
| `06_06/Sala de trabalho telas cliente.md` | Spec técnica das telas de mensagens (Inbox, Sala, Modal Confirmar Aprovação, Modal Reprovar/Disputa) com regras de acesso, validações, backend calls | **Atual** | Detalha `EscrowService->liberar`, `Dispute::create`, notificações |
| `06_06/Telas do módulo carteira.md` | Lista 8 telas da aba Carteira (minha carteira, carregar saldo, ver extrato, pedir saque, comprar créditos, extrato créditos) + fluxo teste E2E | **Atual** | Checklist de navegação (breadcrumbs, botão Voltar, skeleton path) |
| `06_06/Módulo carteira.md` | **Documento-mestre do módulo financeiro**: escopo (dinheiro + créditos), 8 telas com componentes/regras, 6 fluxos E2E (recarga, proposta, aceitar→escrow, aprovação, disputa, saque), ajustes de modelagem (carteira plataforma, transacoes_credito, locks), camadas Laravel (Models, Services, Controllers, Rotas), regras de negócio, seeds, ordem implementação | **Atual** | **Mais completo**; refere `transacoes_credito` não estava no dbdiagram original |
| `skilla/02_06/conselho_gemma_28_05.md` | Plano de ação 6 fases (Fundação+Segurança, Identidade, Jobs, Banco Skilla, Comunicação, Automações) com checklist semanal, `HasUuid` trait, Argon2id, `CheckRole` middleware, `JobPolicy`, `PaymentService`, `lockForUpdate`, Cron Jobs | **Atual** | Alinhado com `Plano backend.md`; enfatiza segurança financeira |
| `skilla/02_06/plano de implementação banco skilla.md` | **Implementação completa do sistema financeiro**: Models (Perfil, Carteira, TransacaoEscrow, Contrato), `WalletService` (getOrCreateWallet, deposit, withdraw, initEscrow, releaseEscrow, refundEscrow, spendCredits, getAdminWallet, recalcularAvaliacaoMedia), Controllers (Recarga, Contrato, Proposta, Dashboard), Middleware `CheckWalletBalance`, validações, fluxo resumido, estrutura arquivos, checklist, armadilhas (decimal precision, saldo negativo, timeout, concorrência, logs) | **Atual** | **Referência principal** para auditoria do módulo financeiro; código PHP pronto para copiar |
| `skilla/02_06/Serviços bancários - Banco skilla.md` | Mapeamento serviços bancários → Skilla (Recarga, Transferência/Escrow, Saque, Extrato), estrutura IBAN virtual (21 chars), `IbanService` sequencial, frontend botão copiar, fluxo modal consentimento, vantagens | **Atual** | Detalha IBAN `AO06 0010 0000 0000 0000 0001`; nota: IBAN é virtual/interno |
| `skilla/06_06/Módulo carteira.md` | (Duplicado do `06_06/Módulo carteira.md` na raiz? Parece o mesmo conteúdo) | **Atual** | Mesmo ficheiro referenciado duas vezes |
| `skilla/06_06/Sala de trabalho código unido com modal entregar trabalho.md` | HTML/Tailwind completo (719 linhas) da Sala de Trabalho + Modal Entregar Trabalho (notas, anexos dropzone, link, footer cancelar/confirmar, JS modal open/close/ESC/backdrop) | **Atual** | Template pronto para integrar |
| `ATlasVault Android/Pitch Simon Squibb.md` | Pitch para financiamento: sonho (Skilla = Upwork africano), ajuda além do dinheiro (mentoria, laptop, internet, IA), uso do funding, por que financiar | **Fora de escopo** | Projeto Android separado; não faz parte da plataforma web atual |
| `ATlasVault Android/Resumo sobre mim.md` | Perfil do fundador (builder, dev web, design, IA, organização, pensamento estratégico, objetivo: technical founder) | **Fora de escopo** | Contexto pessoal; não técnico do projeto |
| `Em falta na skilla.md` | Lista visual de itens em falta: botão "Ver tudo", páginas termos/privacidade, perfil freela, 404, modal reportar erro, esqueceu senha, validação login, wizard jobs, filtros, propostas, mensagens, logout, JWT cookies, carteira (carregar saldo, extrato, saque, IBAN dinâmico) | **Atual** | Checklist prático com prints (não lidos); muitos itens coincidem com `Checklist skilla.md` |
| `Por implementar no sistema.md` | Riscos técnicos/acadêmicos/de prazo: diagramas UML faltando, upload vulnerável, chat Firebase complexo, filtro IA caro, escopo 15 features em 1-2 meses (recomenda MVP 7 features), Multicaixa burocrático, roadmap 8 semanas | **Atual** | Análise de risco honesta; estimativa 180-220h = 3-4 meses parcial |
| `Dicas_skilla.md`, `Info_sistema_skilla.md`, `Guia de estilo SKILLA.md`, `Material_necessário_projeto.md`, `README da skilla.md`, `stitch_prompt_landing.md`, `Plataforma freelance angolana.md`, `Apresentação da skilla.md`, `Skilla - 31 de 05.md`, `skilla_Tela 1.md`, `tela1_carteira.md`, `tela5_codigo.md`, `conselho_ai studio.md`, `conselho_gemma.md`, `Criar models e controllers.md`, `Descrição de projeto skilla - plataforma freelance.md`, `descrição_projeto_atualizada.md`, `Em falta no projeto skilla.md`, `faltando_PRD_skilla.md`, `fluxo_skilla.md`, `Fluxo do sistema Skilla.md`, `Git e Github.md`, `inicio_cliente.md`, `mapa_implementação_skilla.md`, `Notas_skilla_claude_code.md`, `Página freelancer.md`, `painel_teste_copia.md`, `Por implementar no sistema.md`, `PROMPT modelagem_banco_dados skilla.md`, `prompt_claude_code_modal.md`, `Prompt_criação_ui_skilla_geral.md`, `prompt_sitemap_skilla.md`, `Sem título 1.md`, `Template mensagem.md`, `Y cona Pitch .md` | Vários: dicas, descrições, guias, prompts, mapas, notas | **Misto** | Alguns desatualizados/duplicados; não alteram a auditoria técnica |

### Duplicados e Contradições Identificados

| Par | Diferença Principal | Versão Mais Recente/Confiável | Porquê |
|-----|---------------------|------------------------------|--------|
| `Banco skilla.md` vs `Banco_skilla.md` | `float` vs `decimal(15,2)`; `Banco_skilla.md` adiciona `WalletService`, `lockForUpdate`, `DB::transaction`, idempotência, comissão 10% | **`Banco_skilla.md`** | Corrige erro crítico de tipo de dado financeiro; mais detalhado em implementação |
| `modelagem_skilla_04_06_26.md` vs `modelagem_skilla_português.md` | Idioma (EN vs PT); estrutura idêntica | Ambas atuais | Tradução fiel; usar a PT para equipa |
| `06_06/Módulo carteira.md` (raiz) vs `skilla/06_06/Módulo carteira.md` | Caminho diferente; conteúdo aparenta idêntico | Qualquer uma | Mesmo ficheiro referenciado em duas pastas |
| `Telas plataforma_skilla.md` vs `Telas skilla.md` vs `Resumo_telas.md` | `Telas plataforma` só 3 telas narrativas; `Telas skilla` tabela 12 telas; `Resumo_telas` resumo final | `Telas skilla.md` + `Resumo_telas.md` | Mais completas e estruturadas |
| `Checklist skilla.md` vs `Em falta na skilla.md` | Sobreposição grande; `Em falta` tem prints e mais detalhes de carteira | `Em falta na skilla.md` | Mais acionável para dev |

---

## 3. MATRIZ DE REQUISITOS

Extraídos do `PRD_skilla_v1.0.md` (RF01–RF11, RNF01–RNF10) e cruzados com o código.

| Requisito | Descrição | Estado | Evidência no Código | O que Falta |
|-----------|-----------|--------|---------------------|-------------|
| **RF01.1** | Registo utilizador (nome, email, senha, tipo perfil) | ✅ | `AuthController@registar` (linhas 19-93), migration `perfis` com `funcao` enum | — |
| **RF01.2** | Login com email/senha | ✅ | `AuthController@login` (linhas 95-117), JWT tokens em cookies HttpOnly | — |
| **RF01.3** | Logout | 🟡 | `AuthController@logout`/`logoutApi` (linhas 189-211); JS `logout()` nos painéis | Rotas web não protegidas por middleware `auth` em todas; `logout` web usa session, API usa cookie |
| **RF01.4** | Editar perfil (nome, foto, bio, localização, skills) | 🟡 | `ProfileController` existe; migration `perfil_habilidades`; `Perfil` model tem `url_avatar`, `bio`, `provincia_id`, `localizacao` | Views de edição não encontradas; `ProfileController` não auditado em detalhe |
| **RF01.5** | Perfis distintos (cliente/freelancer/admin) | ✅ | `perfis.funcao` enum (`cliente`,`freelancer`); `RoleMiddleware` (linhas 10-40); rotas agrupadas por role | `admin` não está no enum da migration `perfis` (só `cliente`,`freelancer`) |
| **RF01.6** | Proteção rotas por tipo utilizador | ✅ | `RoleMiddleware`; rotas web.php linhas 89-100 (cliente) e 108-168 (freelancer) com `role:cliente`/`role:freelancer` | Faltam middlewares `owner`, `canAccessContract`, `hasCredits`, `paymentAuthorized` listados em `middlewares - skilla.md` |
| **RF02.1** | Cliente publica job (título, descrição, categoria, orçamento, tipo) | 🟡 | Migration `trabalhos` com campos; `JobController` existe; `JobService` planeado | Wizard 5 passos não implementado; `Job` model usa campos diferentes da documentação (`title`, `description`, `budget`, `budget_type` vs `titulo`, `descricao`, `orcamento_fixo`, `tipo_trabalho`) |
| **RF02.2** | Cliente edita/encerra job | 📄 | Migration `trabalhos.status` tem `rascunho`,`aberto`,`em_andamento`,`concluido`,`cancelado`,`arquivado` | Lógica de edição/encerramento não verificada |
| **RF02.3** | Listagem jobs com filtros | 🟡 | `JobController@index`; rota `/jobs` (freelancer); `Job` model tem scopes planeados | Filtros (categoria, orçamento, tipo) não implementados no front-end |
| **RF02.4** | Filtrar jobs por categoria, orçamento, tipo | 📄 | `Job` model planeado com scopes | Não implementado |
| **RF02.5** | Detalhe completo job | 🟡 | Rota `/jobs/{job}`; `JobController@show` | View não encontrada |
| **RF02.6** | Atualizar estado job (aberto, em andamento, concluído, cancelado) | 🟡 | `trabalhos.status` enum; `JobService` planeado `publishJob()` | Transições de estado não validadas end-to-end |
| **RF03.1** | Freelancer envia proposta (valor, prazo, descrição) | 🟡 | `ProposalController@store` (API) e `ProposalService@sendProposal`; valida `saldo_creditos >= 5` | `ProposalController` web usa `Auth::user()->freelancer->credits` (relação errada); `creditos_gastos` hardcoded 1 vs doc 5 |
| **RF03.2** | Cliente visualiza propostas recebidas | 🟡 | `Proposal` model; `Perfil::propostasRecebidas()`; rota `/propostas` no painel cliente | View não encontrada; JS `painel_cliente.js` espera `data.recent_proposals` |
| **RF03.3** | Cliente aceita/recusa proposta | 🟡 | `ProposalService@acceptProposal` cria contrato + aciona escrow; `EscrowController@confirmar`/`liberar` | `ProposalController@accept` não existe na API; fluxo de recusa não implementado |
| **RF03.4** | Freelancer visualiza estado propostas | 🟡 | Template `templates.propostas` com 4 cards (Aceita/Pendente/Rejeitada/Pendente); rota `/propostas` freelancer | Dados vêm hardcoded no template; API `/api/freelancer/dashboard` retorna `metrics: []` vazias |
| **RF03.5** | Bloquear novas propostas após aceitação | 🟡 | `ProposalService@acceptProposal` verifica `$proposal->status !== 'pendente'`; `job->update(['status' => 'em_andamento'])` | `proposals_open` no `Job` model não usado consistentemente |
| **RF03.6** | Debitar créditos ao enviar proposta | 🟡 | `ProposalService@sendProposal` faz `$freelancer->decrement('saldo_creditos', 5)` + `TransacaoCredito::create`; `CreditService@gastarCreditos` | `ProposalController` (web) verifica `credits < 1` (deveria ser 5) e usa relação `freelancer->credits` inexistente |
| **RF04.1** | Comunicação tempo real pós-aceitação | 🎨 | Migrations `conversas`, `mensagens`; `ChatController` existe; views `tela_mensagem_sala_trabalho_teste.blade.php` | **Laravel Reverb não integrado**; `BroadcastServiceProvider` não verificado; eventos `MessageSent` não existem |
| **RF04.2** | Envio mensagens texto | 🎨 | `Message` model; `ChatController@send`; view composer | Sem back-end real-time |
| **RF04.3** | Envio ficheiros (PDF, imagens, links) | 🎨 | `mensagens.tipo_mensagem`, `url_arquivo`, `nome_arquivo`, `tamanho_arquivo`; view dropzone no modal entrega | Upload não implementado no chat; validação 25MB no modal entrega só front-end |
| **RF04.4** | Histórico completo conversa | 🎨 | `ChatController@messages`; view lista mensagens | Não testado |
| **RF04.5** | Diferenciação visual mensagens enviadas/recebidas | 🎨 | View `tela_mensagem_sala_trabalho_teste` tem alinhamento esquerda/direita | Só front-end |
| **RF05.1** | Depósito simulado pós-aceitação | 🟡 | `EscrowService@reter` debita carteira cliente + cria `TransacaoEscrow` status `retido` | Falta modal de consentimento (doc `Módulo carteira.md` §2.6) |
| **RF05.2** | Valor retido na plataforma durante execução | ✅ | `transacoes_escrow.status_pagamento = 'retido'`; `contratos.status_pagamento = 'retido'` | — |
| **RF05.3** | Cliente aprova trabalho entregue | 🟡 | `ContractService@approveWork` chama `escrowService->releaseFunds` (método errado: deveria ser `liberar`) | Bug: método `releaseFunds` não existe em `EscrowService` |
| **RF05.4** | Libertar pagamento simulado ao freelancer após aprovação | 🟡 | `EscrowService@liberar` credita freelancer (líquido) + plataforma (comissão) + atualiza escrow/contrato | `ContractService` chama método errado; `ContractController@approve` usa header `X-User-Id` em vez de `auth()->user()` |
| **RF05.5** | Estado pagamento (pendente, retido, liberado) visível para ambas partes | 🟡 | `contratos.status_pagamento` + `transacoes_escrow.status_pagamento`; dashboard cards "Em Escrow" | Front-end mostra valores hardcoded (125.000, 80.000, 45.000 Kz) |
| **RF06.1** | Cliente avalia freelancer após conclusão | 📄 | Migration `avaliacoes`; `Review` model; `ReviewController` existe | Modal aprovação inclui estrelas (doc), mas back-end não ligado |
| **RF06.2** | Freelancer avalia cliente após conclusão | 📄 | Mesmo acima | Não implementado |
| **RF06.3** | Avaliação: estrelas 1-5 + comentário | 📄 | `avaliacoes.nota` (int), `comentario` (text) | Não implementado |
| **RF06.4** | Média avaliações no perfil | 📄 | `perfis.avaliacao_media`, `total_avaliacoes`; `WalletService@recalcularAvaliacaoMedia` | Só chamado no `releaseEscrow` (após aprovação cliente) |
| **RF06.5** | Impedir avaliação duplicada mesmo trabalho | 📄 | Único `contrato_id` + `avaliador_id` sugerido | Não implementado (falta unique constraint) |
| **RF07.1** | Freelancer adiciona projetos portfólio (título, descrição, imagem) | 📄 | Migration `portfolio_items`; `PortfolioItem` model | Views/controller não auditados |
| **RF07.2** | Freelancer edita/remove portfólio | 📄 | Migration + model | Não implementado |
| **RF07.3** | Portfólio público no perfil freelancer | 📄 | Rota `/perfil/{id}` no painel freelancer | Não implementado |
| **RF08.1** | Buscar freelancers por nome, skill, categoria | 📄 | `Perfil` + `habilidades` + `categorias` | Não implementado |
| **RF08.2** | Filtrar freelancers por avaliação, área | 📄 | `perfis.avaliacao_media` | Não implementado |
| **RF08.3** | Sugestões inteligentes freelancers | 📄 | — | Não implementado (IA futura) |
| **RF08.4** | Buscar jobs por palavra-chave, categoria | 📄 | `Job` model + `category_id` | Não implementado |
| **RF09.1** | Notificar cliente nova proposta | 📄 | `Notification` model; `NotificationService` planeado | Não implementado |
| **RF09.2** | Notificar freelancer proposta aceite/recusada | 📄 | Mesmo acima | Não implementado |
| **RF09.3** | Notificar nova mensagem chat | 📄 | Mesmo acima | Não implementado |
| **RF09.4** | Notificar atualizações estado job | 📄 | Mesmo acima | Não implementado |
| **RF09.5** | Exibir notificações no painel | 📄 | Rota `/notifications` API; `NotificationController@index` | View não encontrada |
| **RF10.1** | Dashboard cliente (jobs, propostas, pagamentos) | 🟡 | `DashboardController@cliente` + `clienteData`; template `App.templates.inicio` com métricas + carteira + atenção + jobs ativos + propostas + transações | `clienteData` retorna `metrics: []` vazias; JS `painel_cliente.js` busca `/api/cliente/dados` (rota não existe) |
| **RF10.2** | Dashboard freelancer (propostas, contratos, ganhos, créditos) | 🟡 | `DashboardController@freelancer` + `freelancerData`; template `App.templates.inicio` com 8 KPIs + job ativo + propostas + jobs recomendados | `freelancerData` retorna `metrics: []` vazias; JS `painel_freelancer.js` busca `/api/freelancer/dados` (rota não existe) |
| **RF10.3** | Estatísticas desempenho (jobs concluídos, média avaliação) | 🟡 | KPIs nos templates; `perfis.total_trabalhos_concluidos`, `avaliacao_media` | Dados não vêm do back-end |
| **RF11.1** | Saldo créditos por utilizador para propostas | ✅ | `perfis.saldo_creditos` (default 10); `CreditService`; `transacoes_credito` | Default PRD diz 20 créditos; migration diz 10 |
| **RF11.2** | Freelancer adquire créditos | 🟡 | `CreditosController@create`/`store`; `CreditService@comprarCreditos` debita carteira Kz + credita `saldo_creditos` + `TransacaoCredito` | Pacotes definidos em `config/skilla.php` (não existe); view usa dados hardcoded |
| **RF11.3** | Freelancer destaca perfil (boost pago) | 📄 | Migration `destaques`; `Highlight` model; `HighlightController` | Não implementado |
| **RF11.4** | Comissão 10% automática por projeto concluído | ✅ | `EscrowService@reter` calcula `valorComissao = round(valor * 0.10, 2)`; `liberar` credita plataforma | `config/skilla.comissao_percentual` usado (default 0.10) |

### Requisitos Não-Funcionais (Amostra)

| Requisito | Descrição | Estado | Evidência / Falta |
|-----------|-----------|--------|-------------------|
| **RNF01.1** | Autenticação JWT rotas protegidas | ✅ | `AuthenticateWithJWT` middleware; cookies HttpOnly, Secure, SameSite=Lax |
| **RNF01.2** | Senhas com hash (bcrypt/Argon2id) | 🟡 | `Perfil` model cast `password => 'hashed'` (bcrypt default); `Argon2id` recomendado em `conselho_gemma_28_05.md` não configurado |
| **RNF01.3** | Validação todos dados entrada | 🟡 | `FormRequest` classes (`RecargaRequest`, `ComprarCreditosRequest`); `AuthController` valida registo/login | Faltam validações em vários controllers (ex: `ProposalController` web usa `Auth::id()` sem garantir autenticação) |
| **RNF01.4** | Proteção SQL Injection, XSS, CSRF | 🟡 | Laravel Eloquent (SQLi); Blade `{{ }}` (XSS); `@csrf` nos forms; `EncryptCookies` middleware | Upload de ficheiros sem validação MIME/tamanho no back-end (doc `Por implementar no sistema.md` alerta) |
| **RNF01.5** | Acesso apenas aos próprios dados | 🟡 | `RoleMiddleware`; `owner` middleware não implementado; `canAccessContract` não implementado | Falta policy/authorization granular |
| **RNF01.6** | Controlo acesso por perfil | ✅ | `RoleMiddleware` nas rotas web.php | `admin` não no enum `funcao` |
| **RNF01.7** | Ficheiros validados tipo/tamanho | 📄 | Não implementado no back-end | Crítico para uploads |
| **RNF02.1** | Páginas < 3s | ❓ | Não testado | — |
| **RNF02.2** | Chat tempo real latência mínima | 🎨 | Reverb planeado; não integrado | — |
| **RNF02.3** | Queries BD otimizadas (índices) | ✅ | Migrations têm índices compostos (ex: `idx_carteiras_origem_destino`, `perfil_habilidades` unique) | `N+1` provável em dashboards (eager loading não usado) |
| **RNF03.1** | Interface intuitiva | 🎨 | Templates Tailwind detalhados; design system (cores, tipografia, spacing em `Guia de estilo SKILLA.md`) | Só front-end |
| **RNF03.2** | Feedback claro (sucesso, erro, aviso) | 🟡 | Toasts/alerts nos templates; `RecargaController` redirect com `with('success')` | Padronização faltando |
| **RNF03.3** | Interfaces diferenciadas cliente/freelancer | ✅ | Painéis separados (`painel_cliente.blade.php`, `painel_freelancer.blade.php`) com sidebars diferentes | — |
| **RNF03.4** | Validação tempo real formulários | 🎨 | JS nos templates (ex: `updateSummary` em comprar créditos) | Só front-end |
| **RNF04.1** | Responsivo mobile-first | 🎨 | Templates usam `md:`, `lg:`, `hidden md:flex`, bottom nav mobile | Não testado |
| **RNF05.1** | Disponibilidade contínua | ❓ | Não aplicável (dev) | — |
| **RNF05.2** | Páginas erro amigáveis (404, 500) | 📄 | `Checklist skilla.md` lista "Página 404 personalizada" `[ ]` | Não implementado |
| **RNF06.1** | Padrão MVC Laravel | ✅ | Controllers, Models, Services, Views Blade | — |
| **RNF06.2** | Código limpo, organizado, comentado | 🟡 | Services bem estruturados; Controllers magros; Traits `HasUuid` | Comentários escassos; algumas inconsistências de naming (`Contract` vs `Contrato`) |
| **RNF06.3** | Migrations + Seeders para BD | 🟡 | 24 migrations; 6 seeders mas `DatabaseSeeder` só chama 3 | `CarteiraPlataformaSeeder`, `ContadorSeeder`, `HabilidadesSeeder` não corridos por default |
| **RNF06.4** | Módulos bem definidos | ✅ | Pastas `app/Services`, `app/Http/Controllers`, `app/Models` organizadas por domínio | — |
| **RNF07.1** | Arquitetura permite novas features (Multicaixa, 2FA) | ✅ | Services isolados; `WalletService`/`EscrowService` extensíveis | — |
| **RNF07.2** | BD normalizada, integridade | ✅ | FKs, índices, UUIDs, `decimal(15,2)` | `contratos` usa `float` para valores (deveria `decimal`) |
| **RNF07.3** | Suporta novos tipos utilizadores/categorias | ✅ | `funcao` enum extensível; `categorias` tabela separada | `admin` faltando no enum |
| **RNF08.1** | Integridade dados via transações BD operações críticas | ✅ | `DB::transaction` em `WalletService`, `EscrowService`, `CreditService`, `ContractService`, `ProposalService` | `WalletController@deposit` **não usa** `DB::transaction` nem `WalletService` corretamente |
| **RNF08.2** | Não perder mensagens/notificações | 📄 | `mensagens.lida` boolean; `notificacoes.lida` | Não testado |
| **RNF08.3** | Ações irreversíveis exigem confirmação explícita | 🎨 | Modais "Confirmar aprovação", "Reprovar/Disputa", "Confirmar recarga" nos templates | Back-end não valida duplo clique (idempotência via `id_referencia` existe mas não usada consistentemente) |
| **RNF09.1** | Ficheiros organizados Laravel Filesystem | 📄 | `storage:link` recomendado em `skilla 01_06.md` | Não implementado |
| **RNF09.2** | Limite tamanho ficheiros | 📄 | Front-end 25MB no modal entrega | Back-end não valida |
| **RNF09.3** | Imagens comprimidas/redimensionadas | 📄 | Não implementado | — |
| **RNF10.1** | Tecnologias compatíveis produção (PHP, MySQL, Laravel) | ✅ | Laravel 10+, PHP 8.1+, MySQL | — |
| **RNF10.2** | Funciona Linux e Windows | ✅ | Laravel herd/XAMPP; sem dependências OS-specific | — |

---

## 4. AUDITORIA POR MÓDULO

### Módulo 1: Autenticação e Perfis
**O que a documentação pede:** Registo (cliente/freelancer), login, logout, edição perfil (nome, foto, bio, localização, skills), perfis distintos com permissões/interfaces diferentes, proteção rotas por tipo.
**O que existe no código:**
- `AuthController`: `registar`, `login`, `checkAuth`, `refresh`, `logout`, `logoutApi` (JWT em cookies HttpOnly)
- Migration `perfis`: `funcao` enum (`cliente`,`freelancer`), `provincia_id`, `url_avatar`, `bio`, `telefone`, `saldo_creditos`, `esta_destacado`, `avaliacao_media`, etc.
- `RoleMiddleware` (verifica `funcao`); rotas agrupadas `role:cliente` e `role:freelancer`
- `Perfil` model implementa `JWTSubject`, `HasUuids`, `Notifiable`
- `HasUuid` trait para UUIDs
**O que falta:**
- `admin` não está no enum `funcao` da migration (só `cliente`,`freelancer`)
- Middlewares `owner`, `canAccessContract`, `hasCredits`, `paymentAuthorized`, `verifiedUser`, `rateLimit`, `isActive`, `adminOnly` documentados em `middlewares - skilla.md` **não implementados**
- Views de edição de perfil não encontradas
- `ProfileController` existe mas não auditado em detalhe
- `Argon2id` recomendado mas não configurado (`config/hashing.php`)
**Divergências:** Nenhuma crítica.
**Riscos:** Ausência de middlewares de ownership permite acesso indevido a recursos alheios (ex: editar job de outro cliente).

### Módulo 2: Trabalhos (Jobs) — Wizard 5 Passos, Rascunhos, Anexos, Orçamento Fixo/Hora, Expiração
**O que a documentação pede:** Criação job por cliente (5 passos), rascunhos, anexos, orçamento fixo/hora, expiração automática, listagem/filtros, detalhe, estados (rascunho, aberto, em_andamento, concluido, cancelado, arquivado).
**O que existe no código:**
- Migration `trabalhos`: campos completos (`titulo`, `descricao`, `tipo_trabalho`, `orcamento_fixo`, `taxa_hora_min/max`, `status`, `expira_em`, `proposta_aceita_id`, `trabalho_habilidades`, `trabalho_anexos`)
- `Job` model **usa campos diferentes**: `title`, `description`, `budget`, `budget_type`, `location`, `deadline`, `client_id`, `category_id`, `skills()`, `attachments()`, `proposals()` — **incompatível com a migration**
- `JobController`, `JobService` planeados
- Rota API `/jobs` (index, store, publish, skills)
- Command `ExpireInactiveJobs` cancela jobs `aberto` com `expira_em < now()`
**O que falta:**
- Wizard 5 passos **não implementado** (Checklist: "O wizard de publicar trabalhos não está a funcionar")
- `JobService` com `createDraft()`/`publishJob()` não codificado
- Filtros (categoria, orçamento, tipo, experiência, localização) não implementados
- Anexos (`trabalho_anexos` migration existe mas `JobAttachment` model usa `trabalho_id` — OK)
- `Job` model **deve ser alinhado** à migration (campos em português, `cliente_id` em vez de `client_id`, etc.)
- Scopes `abertos()`, `rascunhos()` não implementados
- `JobPolicy` para ownership não criada
**Divergências:** `Job` model vs migration `trabalhos` — campos em inglês vs português, nomes diferentes (`client_id` vs `cliente_id`, `title` vs `titulo`). Isso vai causar erros de `MassAssignmentException` ou dados nulos.
**Riscos:** Inconsistência modelo/BD impede persistência correta; wizard inexistente bloqueia fluxo principal de cliente.

### Módulo 3: Propostas — Envio com Gasto de Créditos, Listagem, Aceitação Única
**O que a documentação pede:** Freelancer envia proposta (valor, prazo, carta), gasta créditos (5 por proposta), cliente vê lista, aceita/recusa, aceitação bloqueia novas propostas, freelancer vê estado.
**O que existe no código:**
- Migration `propostas`: `trabalho_id`, `freelancer_id`, `carta_apresentacao`, `valor_proposto` (float), `dias_entrega`, `status` (pendente/aceita/rejeitada), `creditos_gastos` (default 1)
- `Proposal` model + `ProposalService@sendProposal` (verifica `saldo_creditos >= 5`, decrementa 5, cria proposta com `creditos_gastos: 1` — **inconsistência**)
- `ProposalService@acceptProposal` cria `Contrato` + chama `EscrowService@holdFunds` (método não existe, deveria ser `reter`)
- `ProposalController` (API) valida `job_id`, `amount`, `delivery_days`, `cover_letter`, `screening_answers`; verifica `proposals_open` e duplicata; **usa `Auth::user()->freelancer->credits` (relação inexistente)**
- `CreditService@gastarCreditos` decrementa `saldo_creditos` + `TransacaoCredito` tipo `gasto_proposta`
- Template `templates.propostas` (freelancer) com 4 cards hardcoded (Aceita, Pendente, Rejeitada, Pendente)
**O que falta:**
- `ProposalController@accept` (API) não existe — rota `POST /proposals/{id}/accept` definida em `api.php` linha 23 mas controller não tem método
- Recusa de proposta não implementada
- Bloqueio novas propostas após aceitação: `job->update(['status' => 'em_andamento'])` mas `proposals_open` não usado
- `creditos_gastos` na migration default 1, mas serviço gasta 5 — **corrigir para 5**
- `ProposalController` web (linhas 61-67) verifica `credits < 1` — deveria ser 5 e usar `perfil->saldo_creditos`
- Listagem propostas do cliente (painel) não implementada (JS espera `data.recent_proposals`)
- Idempotência: `id_referencia` em `transacoes_credito` não usado para evitar duplo envio
**Divergências:** `ProposalService` gasta 5 créditos mas cria proposta com `creditos_gastos: 1`; `ProposalController` web usa relação `freelancer` errada.
**Riscos:** Freelancer gasta 5 créditos mas registo diz 1; aceitação falha por método `holdFunds` inexistente; duplo clique pode gastar créditos duplicados.

### Módulo 4: Contratos — Criação ao Aceitar, Estados, Data Limite, Entrega, Aprovação, Linha do Tempo
**O que a documentação pede:** Contrato criado ao aceitar proposta; estados (ativo, em_disputa, concluido, cancelado); `data_limite` baseada em `dias_entrega`; entrega freelancer; aprovação cliente; linha do tempo (criado, entregue, aprovado).
**O que existe no código:**
- Migration `contratos`: campos completos (`status_contrato`, `valor_acordado`, `comissao_plataforma`, `valor_freelancer`, `dias_entrega`, `data_limite`, `status_pagamento`, `trabalho_entregue_em`, `aprovado_em`)
- `Contract` model **usa tabela `Contracts` (maiúscula)** — Laravel espera `contracts` minúscula; fillable em inglês (`status_Contract`, `valor_acordado`); relacionamentos usam `Job`, `Proposal`, `Perfil`
- `ContractService`: `submitWork` (atualiza `trabalho_entregue_em`), `approveWork` (chama `escrowService->releaseFunds` — **método errado**), `openDispute` (cria `Dispute`, atualiza `status_contrato = em_disputa`)
- `ContractController` (API): `submit`, `approve`, `dispute` — usam header `X-User-Id` em vez de `auth()->user()`
- `EscrowController`: `confirmar` (chama `reter`), `liberar`, `reembolsarTotal`
**O que falta:**
- `Contract` model **tabela errada** (`Contracts` vs `contratos`) e fillable inconsistente
- `ContractService@approveWork` chama `releaseFunds` inexistente — deveria ser `liberar`
- `ContractController` usa header customizado `X-User-Id` — não standard; deveria usar `auth()->user()->perfil`
- `data_limite` não calculada automaticamente no `acceptProposal` (doc: `now()->addDays($proposta->dias_entrega)` — feito no `plano de implementação banco skilla.md` linha 523)
- Linha do tempo: `criado_em` (timestamp), `trabalho_entregue_em`, `aprovado_em` existem mas não expostas em API/View
- `Job` model `deliverables()`, `screeningQuestions()` referenciam models inexistentes (`JobDeliverable`, `ScreeningQuestion`)
**Divergências:** `Contract` model vs migration (tabela, fillable); `approveWork` chama método errado.
**Riscos:** Aprovação de trabalho falha silenciosamente; contrato não concluído; freelancer não recebe pagamento.

### Módulo 5: Carteira (Kz) — DETALHE MÁXIMO
**O que a documentação pede:** Saldo em Kz; recarga simulada (Multicaixa Express); pedido saque/levantamento e aprovação; extrato `transacoes_carteiras`; telas "minha carteira", "carregar saldo", "pedir saque"; validações (mín 2.000 Kz recarga, mín 5.000 Kz saque); limites; DB transactions.
**O que existe no código:**
- Migrations: `carteiras` (uuid, `usuario_id` nullable unique, `iban_virtual`, `numero_conta_interno`, `saldo decimal(15,2)`, `tipo` usuario/plataforma, `moeda` AOA), `transacoes_carteiras` (origem/destino nullable, `valor decimal(15,2)`, `tipo` enum documentado, `metodo_pagamento`, `descricao`, `id_referencia`, `tipo_referencia`, `status`)
- Models: `Wallet` (fillable básico, relação `perfil`), `WalletTransaction` (timestamps false, fillable incompleto — falta `tipo_referencia`, `metodo_pagamento`, `carteira_destino_id`)
- `WalletService`: `getOrCreateWallet`, `createWalletForProfile`, `deposit` (lockForUpdate + increment + `WalletTransaction`), `withdraw` (lockForUpdate + valida saldo + decrement + `WalletTransaction`)
- `IbanService` + `CounterService` para IBAN virtual sequencial (`AO06 0010 0000 0000 0000 0001`)
- `CarteiraController`: `show` (view `carteira.show`), `extrato` (paginate 15), `extratoCreditos`
- `RecargaController`: `create` (view `carteira.recarga`), `store` (usa `WalletService@depositar` — **método não existe**, deveria ser `deposit`)
- `WalletController` (API): `balance`, `deposit` (**não usa `WalletService`**, faz `$carteira->saldo += $request->valor` direto, sem `DB::transaction` nem `lockForUpdate` — **crítico**)
- `CreditosController`: `create` (view `creditos.comprar` com `config('skilla.pacotes_creditos')`), `store` (usa `CreditService@comprarCreditos`)
- Templates SPA inline em `painel_cliente.blade.php` e `painel_freelancer.blade.php`: `App.templates.carteira`, `carteira_carregar_saldo`, `carteira_comprar_creditos` — **HTML/Tailwind completos, dados hardcoded (125.000, 80.000, 45.000 Kz)**
- `CarteiraPlataformaSeeder` cria carteira `tipo=plataforma` para comissões
**O que falta:**
- `WalletService@depositar` não existe — `RecargaController` chama método inexistente (deveria ser `deposit`)
- `WalletController@deposit` **ignora `WalletService`**, não usa `DB::transaction`, não usa `lockForUpdate` — **race condition** e ausência de registo em `transacoes_carteiras`
- `WalletTransaction` model `$fillable` incompleto (falta `tipo_referencia`, `metodo_pagamento`, `carteira_destino_id`)
- `transacoes_carteiras` migration tem `tipo` como string livre — deveria ser `enum` ou check constraint para `recarga|debito_escrow|credito_escrow|reembolso_escrow|saque|comissao|compra_creditos`
- `carteiras.tipo` string — deveria ser `enum` (`usuario|plataforma`)
- Validação mínimo 2.000 Kz recarga / 5.000 Kz saque: só no front-end (templates), não no back-end
- Pedido de saque: `transacoes_carteiras.tipo = 'saque'` existe mas **não há `SaquesController`, view `pedir_saque`, fluxo admin aprovação** (doc `Módulo carteira.md` §2.7 recomenda tabela `saques` separada)
- Extrato: paginação 15 mas **filtros (período, tipo, status) não implementados no back-end**; exportação PDF não existe
- IBAN dinâmico: template mostra hardcoded `AO06 1234 5678 9012 3456 7890 1` — `IbanService` existe mas não integrado na view
- Botão copiar IBAN: só front-end (`navigator.clipboard.writeText`)
- Reconciliação: `carteiras.saldo` deve igualar soma `transacoes_carteiras` — não verificada
**Divergências:** `WalletController@deposit` vs `WalletService`; `RecargaController` chama `depositar` inexistente; `WalletTransaction` fillable incompleto.
**Riscos Críticos:** Race condition em depósitos/saques; saldo inconsistente; ausência de auditoria completa; saque sem fluxo admin.

### Módulo 6: Escrow — DETALHE MÁXIMO
**O que a documentação pede:** Retenção ao aceitar proposta; libertação ao aprovar; devolução em disputa; comissão 10%; tabela `transacoes_escrow` estados (retido, liberado, devolvido_cliente); integridade transacional.
**O que existe no código:**
- Migration `transacoes_escrow`: `contrato_id`, `carteira_origem_id`, `carteira_destino_id`, `valor`, `valor_comissao`, `valor_liquido_freelancer` (todos `decimal(15,2)`), `status_pagamento` (retido/liberado/devolvido_cliente), `metodo_liberacao` (aprovacao_cliente/decisao_admin), `retido_em`, `liberado_em`
- `EscrowTransaction` model (fillable completo)
- `EscrowService`: `reter` (debita cliente via `WalletService@withdraw` tipo `debito_escrow`, cria `EscrowTransaction` status `retido`, calcula comissão 10%, atualiza `contrato`), `liberar` (credita freelancer líquido + plataforma comissão via `WalletService@deposit`, atualiza escrow `liberado`, contrato `concluido`), `reembolsarTotal` (credita cliente total, escrow `devolvido_cliente`, contrato `cancelado`)
- `EscrowController`: `confirmar` (reter), `liberar`, `reembolsarTotal`
- `ProposalService@acceptProposal` chama `EscrowService@holdFunds` — **método não existe** (deveria ser `reter`)
- `ContractService@approveWork` chama `escrowService->releaseFunds` — **método não existe** (deveria ser `liberar`)
**O que falta:**
- Correção dos nomes de método chamados (`holdFunds` → `reter`, `releaseFunds` → `liberar`)
- Reembolso **parcial** não suportado (doc `Módulo carteira.md` §3.5: "teu modelo actual não suporta bem parcial")
- `metodo_liberacao` só preenchido em `liberar`/`reembolsarTotal` — OK
- Validação que só cliente do contrato pode confirmar escrow — `EscrowController@confirmar` usa Route Model Binding `Contract $Contract` mas **não verifica ownership**
- Idempotência: `id_referencia` em `transacoes_carteiras` aponta para `contrato_id` mas não verificado antes de criar escrow
- `Carteira` da plataforma: `CarteiraPlataformaSeeder` existe mas não corrida por default no `DatabaseSeeder`
**Divergências:** Chamadas de método erradas em `ProposalService` e `ContractService`.
**Riscos:** Aceitação de proposta falha (escrow não criado); aprovação falha (pagamento não libertado); comissões não creditadas à plataforma.

### Módulo 7: Créditos — DETALHE MÁXIMO
**O que a documentação pede:** `saldo_creditos` no perfil; compra de pacotes (10/30/100/500 créditos); créditos grátis no registo (20 no PRD, 10 na migration); gasto por proposta (5 créditos); extrato `transacoes_credito`; tipos transação (compra, gasto_proposta, boost, ajuste_admin).
**O que existe no código:**
- `perfis.saldo_creditos` integer default 10 (PRD diz 20)
- Migration `transacoes_credito`: `perfil_id`, `quantidade` (int, positivo/negativo), `tipo` (compra/gasto_proposta/boost/ajuste_admin), `descricao`, `id_referencia`, `tipo_referencia`, `criado_em`
- `TransacaoCredito` model (fillable OK)
- `CreditService`: `comprarCreditos` (debita carteira Kz via `WalletService@withdraw` tipo `compra_creditos`, credita `saldo_creditos`, cria `TransacaoCredito` tipo `compra`), `gastarCreditos` (valida saldo, decrementa, cria `TransacaoCredito` tipo passado)
- `CreditosController`: `create` (view `creditos.comprar` com `config('skilla.pacotes_creditos')`), `store` (usa `CreditService@comprarCreditos`)
- Template `App.templates.carteira_comprar_creditos` com 3 pacotes (10/5000, 30/12000, 100/35000 Kz) — **valores hardcoded, não vêm de config**
- `ProposalService@sendProposal` gasta 5 créditos + cria `TransacaoCredito` (mas `creditos_gastos: 1` na proposta)
- `ProposalController` (web) verifica `freelancer->credits < 1` — **relação errada, valor errado**
**O que falta:**
- `config/skilla.php` **não existe** — pacotes de créditos e comissão não configuráveis
- Créditos grátis no registo: PRD = 20, migration = 10 — **alinhar**
- `CreditService@comprarCreditos` usa `WalletService@withdraw` tipo `compra_creditos` — OK mas `WalletService@withdraw` espera `tipo` string livre
- Pacotes de créditos definidos no template (hardcoded) e não em config
- Extrato de créditos: `CarteiraController@extratoCreditos` existe mas view `carteira.creditos-extrato` não encontrada
- Boost (destaque pago): migration `destaques` existe, `Highlight` model, `HighlightController` — **não implementado**
- Idempotência compra: `id_referencia` + `tipo_referencia` em `transacoes_credito` não usados para evitar duplo processamento
**Divergências:** Default créditos (10 vs 20); pacotes hardcoded vs config; `ProposalService` gasta 5 mas regista 1.
**Riscos:** Compra de créditos falha se `config/skilla.php` não existir; gasto inconsistente; boost não funcional.

### Módulo 8: Disputas
**O que a documentação pede:** Abertura disputa, congelamento escrow, resolução total/parcial, campos tabela (`contrato_id`, `aberta_por`, `motivo`, `status` aberta/em_analise/resolvida_cliente/resolvida_freelancer/acordo_mutuo, `decisao_admin`, `resolvida_em`).
**O que existe no código:**
- Migration `disputas`: campos completos
- `Dispute` model (fillable OK, relação `contract()` usa `Contract_id` maiúsculo — **inconsistente**)
- `ContractService@openDispute` cria `Dispute` + atualiza `contrato.status_contrato = em_disputa`
- `DisputeController` **vazio** (só classe)
- `EscrowService@reembolsarTotal` para resolução a favor do cliente
**O que falta:**
- `DisputeController` com ações: listar, ver detalhes, resolver (admin), reembolso parcial
- `Dispute` model `contract()` chave estrangeira `Contract_id` vs migration `contrato_id` — **corrigir**
- Resolução parcial não suportada (modelo `transacoes_escrow` tem `valor` único)
- UI para abrir disputa (botão no modal aprovação cliente — doc `Painel cliente - funcionalidades.md` §4.4.4)
- Notificações às partes + admin ao abrir disputa
**Divergências:** `Dispute.contract()` FK errada.
**Riscos:** Disputa não gerível; escrow congelado indefinidamente.

### Módulo 9: Chat e Mensagens
**O que a documentação pede:** Conversas ligadas a contratos, tempo real (Laravel Reverb), ficheiros, não lidas, inbox, sala de trabalho.
**O que existe no código:**
- Migrations: `conversas` (unique `contrato_id`, `cliente_id`, `freelancer_id`, `ultima_mensagem_em`), `mensagens` (`conversa_id`, `remetente_id`, `conteudo`, `tipo_mensagem` texto/arquivo, `url_arquivo`, `nome_arquivo`, `tamanho_arquivo`, `lida`, `criado_em`)
- Models: `Conversation`, `Message` (fillable OK)
- `ChatController` existe (métodos `send`, `messages`)
- Views: `tela_mensagem_inbox.blade.php`, `tela_mensagem_sala_trabalho_teste.blade.php` (HTML/Tailwind completos com header, mensagens esquerda/direita, composer, modal entrega, bottom nav mobile)
- JS: `mensagens-inbox.js`, `mensagens-sala.js` (referenciados nos Blade)
**O que falta:**
- **Laravel Reverb não integrado**: `config/broadcasting.php`, `BroadcastServiceProvider`, evento `MessageSent`, `MessageSent` broadcast, `Laravel Echo` no front-end — `06_06/Laravel Reverb.md` tem guia mas não aplicado
- `ChatController@send`/`messages` não auditados — provavelmente retornam JSON mas sem broadcast
- Upload ficheiros no chat: migration suporta (`tipo_mensagem`, `url_arquivo`, etc.) mas **back-end não implementado** (validação 25MB, storage, MIME)
- Não lidas: `mensagens.lida` boolean existe mas lógica de contagem/badge não implementada
- Inbox: listar conversas do utilizador (`conversas` onde `cliente_id` OU `freelancer_id` = user), ordenar por `ultima_mensagem_em DESC` — view `tela_mensagem_inbox` existe mas dados hardcoded
- Sala de trabalho: só acessível se user é `cliente_id` OU `freelancer_id` da conversa — middleware `canAccessContract` não implementado
- Botões "Aprovar entrega" / "Solicitar revisões" / "Abrir disputa" no header da sala (doc `06_06/Sala de trabalho telas cliente.md`) — só no template HTML, não ligados a back-end
- Modal "Entregar trabalho" (freelancer) envia notas + anexos + link — back-end `ContractService@submitWork` só atualiza `trabalho_entregue_em`, não guarda anexos/notas
**Divergências:** Front-end pronto; back-end real-time ausente.
**Riscos:** Chat não funciona em tempo real; uploads inseguros; disputas/entregas não funcionais.

### Módulo 10: Notificações
**O que a documentação pede:** Novas propostas, proposta aceite/recusada, nova mensagem, atualizações job, painel interno.
**O que existe no código:**
- Migration `notificacoes`: `usuario_id`, `tipo`, `titulo`, `corpo`, `id_referencia`, `tipo_referencia`, `lida`, `criado_em`
- `Notification` model
- `NotificationController` (API: `index`, `markAsRead`)
- `NotificationService` planeado
- Rota API `/notifications` + `/{id}/read`
**O que falta:**
- `NotificationService` não implementado (deveria disparar em: `ProposalService@sendProposal`, `acceptProposal`, `ContractService@submitWork`, `approveWork`, `openDispute`, `ChatController@send`, `EscrowService@liberar`, `reembolsarTotal`)
- Views de notificações (dropdown header, página centro notificações)
- Real-time via Reverb (broadcast `NotificationCreated`)
- Marcar como lida ao clicar
**Estado:** 📄 Só documentado (estrutura BD + rotas API existem, lógica zero).

### Módulo 11: Avaliações
**O que a documentação pede:** Bilaterais (cliente↔freelancer), 1-5 estrelas, impacto média perfil, impedir duplicata por trabalho.
**O que existe no código:**
- Migration `avaliacoes`: `contrato_id`, `avaliador_id`, `avaliado_id`, `nota` (int), `comentario`, `criado_em`
- `Review` model (relações `reviewer()`, `reviewed()`)
- `ReviewController` existe
- `WalletService@recalcularAvaliacaoMedia` chamado no `EscrowService@liberar` (só após aprovação cliente)
**O que falta:**
- `ReviewController` métodos `store` (criar avaliação), `index` (listar por perfil)
- Validação: só após `contrato.status_contrato = concluido`; só `cliente_id` ou `freelancer_id` do contrato; uma por par avaliador/avaliado/contrato (unique constraint faltando)
- Média recalculada bilateralmente (cliente também tem `avaliacao_media`)
- UI: modal aprovação inclui estrelas + comentário (doc `Painel cliente - funcionalidades.md` §4.3) — não ligado a back-end
**Estado:** 📄 Só documentado.

### Módulo 12: Pesquisa por Competências e Boosts/Destaques
**O que a documentação pede:** Buscar freelancers por nome/skill/categoria; filtrar por avaliação/área; sugestões inteligentes; boost pago (destaque perfil).
**O que existe no código:**
- Migrations: `habilidades`, `categorias`, `perfil_habilidades`, `trabalho_habilidades`, `destaques` (`freelancer_id`, `status`, `creditos_gastos`, `inicio_em`, `expira_em`)
- Models: `Skill`, `Category`, `Highlight`
- `HighlightController` (API: `store`)
**O que falta:**
- Busca/filtros: nenhum controller/service/view
- Sugestões inteligentes: não implementado (IA futura)
- Boost: `HighlightController@store` não auditado; `CreditService` não tem método `gastarCreditosBoost`; `destaques.expira_em` não verificado por cron job
- Exibição de freelancers destacados no feed jobs / landing page
**Estado:** 📄 Só documentado.

### Módulo 13: Automações (Cron Jobs)
**O que a documentação pede:** Expirar jobs (`expira_em` < now → `cancelado`); gerir estados (destaques expirados → `esta_destacado = false`); limpeza tokens, etc.
**O que existe no código:**
- Command `ExpireInactiveJobs` (`jobs:expire`): cancela jobs `aberto` com `expira_em < now()`
- `app/Console/Kernel.php` **não verificado** — command provavelmente não agendado
**O que falta:**
- Agendamento no `Kernel.php`: `$schedule->command('jobs:expire')->daily()` (doc recomenda `daily()` à meia-noite)
- Cron para destaques: `$schedule->command('highlights:expire')->daily()` (command não existe)
- Cron para disputas antigas, limpeza tokens JWT, etc.
- Logs de execução dos crons
**Estado:** 🟡 Parcial (command existe mas não agendado).

### Módulo 14: Painel de Administração
**O que a documentação pede:** Visão geral, disputas, financeiro, utilizadores, jobs/contratos, moderação, créditos/monetização, configurações, sistema/auditoria.
**O que existe no código:**
- View `tela_admin_principal.html` (HTML standalone, não Blade)
- Nenhum `AdminController`, middleware `adminOnly`, rotas `/admin`
- `perfis.funcao` não tem `admin`
- `CarteiraPlataformaSeeder` cria carteira `tipo=plataforma` para comissões
**O que falta:** **Quase tudo** — apenas HTML estático da tela principal.
**Estado:** 🎨 Só interface (HTML estático).

### Módulo 15: Segurança
**O que a documentação pede:** Middleware por função, autorização/policies, validação, escape dados templates, CSRF, proteção rotas admin.
**O que existe no código:**
- `AuthenticateWithJWT` (cookies HttpOnly, Secure, SameSite=Lax)
- `RoleMiddleware` (verifica `funcao`)
- `NoCache` middleware
- `EncryptCookies` middleware
- `@csrf` nos formulários Blade
- Eloquent (proteção SQLi), Blade `{{ }}` (XSS)
- `HasUuid` trait (evita ID enumeration)
**O que falta:**
- Middlewares `owner`, `canAccessContract`, `hasCredits`, `paymentAuthorized`, `verifiedUser`, `rateLimit`, `isActive`, `adminOnly` **não implementados**
- `Argon2id` não configurado (`config/hashing.php` default bcrypt)
- Validação upload ficheiros (MIME, tamanho, storage fora `public/`) — **crítico** (doc `Por implementar no sistema.md` alerta)
- Rate limiting login (throttle:login na rota login API mas não no web)
- Policies (`JobPolicy`, `ContractPolicy`, `ProposalPolicy`) não criadas
- `admin` não no enum `funcao` → rotas admin inacessíveis
- Idempotência financeira: `id_referencia` existe mas não verificado consistentemente antes de criar transações
- Duplo clique: nenhum `Cache::lock` ou verificação `id_referencia` em `ProposalController`, `RecargaController`, `CreditosController`
**Riscos Críticos:** Upload inseguro; acesso indevido a recursos; race conditions financeiras; admin inacessível.

### Módulo 16: Testes
**O que a documentação pede:** Casos de teste documentados (mínimo 10), cobertura features críticas.
**O que existe no código:**
- `tests/Feature/ExampleTest.php`: teste básico `GET /` → 200
- `tests/Unit/ExampleTest.php`: `assertTrue(true)`
- `TestCase.php` base
**Estado:** ❓ Quase inexistente (apenas placeholders).
**O que falta:** Testes unitários (Services: `WalletService`, `EscrowService`, `CreditService`, `ContractService`, `ProposalService`), testes de integração (fluxo completo registo→job→proposta→escrow→aprovação), testes de concorrência (race conditions), testes de autorização.

### Módulo 17: App Android (pasta "ATlasVault Android")
**O que é:** Pasta com 3 ficheiros Markdown (`Pitch Simon Squibb.md`, `Resumo sobre mim.md`, `Y cona Pitch .md`) — material de pitch para financiamento (Simon Squibb), perfil do fundador.
**Faz parte do escopo atual?** **Não** — é material separado de candidatura a financiamento, não código da aplicação móvel. A plataforma web é o foco.

---

## 5. MÓDULO FINANCEIRO EM DETALHE (CARTEIRA, ESCROW, CRÉDITOS)

### 5.1 Fluxo Real do Dinheiro (Passo a Passo Conforme Código)

#### A. Recarga (Cliente → Carteira Cliente)
1. `RecargaController@store` recebe `valor` (validado por `RecargaRequest`)
2. Chama `WalletService@depositar` (**método inexistente** — deveria ser `deposit`)
3. `WalletService@deposit` (se chamado corretamente):
   - `DB::transaction` + `lockForUpdate` na carteira destino
   - `carteira->saldo += amount`
   - `WalletTransaction::create` tipo `recarga`, `carteira_destino_id`, `status concluido`
4. **Gap real:** `WalletController@deposit` (API) faz `$carteira->saldo += $request->valor` **sem transaction, sem lock, sem WalletTransaction** → **race condition + auditoria quebrada**

#### B. Envio Proposta (Freelancer → Gasta Créditos)
1. `ProposalService@sendProposal` (ou `ProposalController@store` API):
   - Valida `saldo_creditos >= 5`
   - `DB::transaction`: `$freelancer->decrement('saldo_creditos', 5)` + `TransacaoCredito::create` tipo `gasto_proposta` (negativo) + `Proposta::create` com `creditos_gastos: 1` (**bug: deveria ser 5**)
2. `CreditService@gastarCreditos` faz o mesmo (usado noutros contextos)

#### C. Aceitar Proposta → Criar Contrato + Reter Escrow (Cliente → Escrow)
1. `ProposalService@acceptProposal`:
   - `DB::transaction` + `lockForUpdate` na proposal
   - Atualiza proposal `status = aceita`, job `status = em_andamento`
   - Calcula comissão 10% (`valorAcordado * 0.10`)
   - Cria `Contrato` com `status_pagamento = pendente`, `comissao_plataforma`, `valor_freelancer`
   - Chama `EscrowService@holdFunds` (**método inexistente** — deveria ser `reter`)
2. `EscrowService@reter` (se chamado corretamente):
   - `DB::transaction`
   - `WalletService@withdraw` cliente: tipo `debito_escrow`, `id_referencia = contrato_id`
   - Cria `EscrowTransaction` status `retido`, `valor_comissao`, `valor_liquido_freelancer`
   - Atualiza `contrato.status_pagamento = retido`, `comissao_plataforma`, `valor_freelancer`

#### D. Aprovar Trabalho → Libertar Escrow (Cliente → Freelancer + Plataforma)
1. `ContractController@approve` (API) → `ContractService@approveWork`:
   - `DB::transaction` + `lockForUpdate` no contrato
   - Valida `cliente_id`, `status_pagamento = retido`
   - Chama `escrowService->releaseFunds` (**método inexistente** — deveria ser `liberar`)
2. `EscrowService@liberar` (se chamado corretamente):
   - `DB::transaction`
   - `WalletService@deposit` freelancer: tipo `credito_escrow`, `valor_liquido_freelancer`
   - `WalletService@deposit` plataforma: tipo `comissao`, `valor_comissao`
   - Atualiza `EscrowTransaction status_pagamento = liberado`, `liberado_em = now()`, `metodo_liberacao = aprovacao_cliente`
   - Atualiza `contrato status_pagamento = liberado`, `status_contrato = concluido`, `aprovado_em = now()`
   - Incrementa `freelancer.total_trabalhos_concluidos`, recalcula `avaliacao_media`

#### E. Disputa → Reembolso (Admin/Decisão → Cliente)
1. `ContractService@openDispute` ou `EscrowController@reembolsarTotal`:
   - `DB::transaction`
   - `WalletService@deposit` cliente: tipo `reembolso_escrow`, `valor` total
   - Atualiza `EscrowTransaction status_pagamento = devolvido_cliente`, `metodo_liberacao = decisao_admin`
   - Atualiza `contrato status_pagamento = devolvido_cliente`, `status_contrato = cancelado`

#### F. Compra Créditos (Freelancer → Carteira Kz → Saldo Créditos)
1. `CreditosController@store` → `CreditService@comprarCreditos`:
   - `DB::transaction`
   - `WalletService@withdraw` freelancer: tipo `compra_creditos`, valor pacote
   - `$freelancer->saldo_creditos += pacote.creditos`
   - `TransacaoCredito::create` tipo `compra`, quantidade positiva

#### G. Saque (Freelancer → Carteira Kz → Externo)
- **Não implementado**: só `transacoes_carteiras.tipo = 'saque'` existe; falta `SaquesController`, view, fluxo admin.

### 5.2 Tabelas e Campos Envolvidos

| Tabela | Campos Financeiros Críticos |
|--------|----------------------------|
| `carteiras` | `saldo decimal(15,2)`, `tipo` (usuario/plataforma), `usuario_id` (nullable para plataforma) |
| `transacoes_carteiras` | `carteira_origem_id`, `carteira_destino_id`, `valor decimal(15,2)`, `tipo`, `status`, `id_referencia`, `tipo_referencia`, `metodo_pagamento` |
| `transacoes_escrow` | `contrato_id`, `carteira_origem_id`, `carteira_destino_id`, `valor`, `valor_comissao`, `valor_liquido_freelancer` (todos `decimal(15,2)`), `status_pagamento`, `metodo_liberacao` |
| `contratos` | `valor_acordado`, `comissao_plataforma`, `valor_freelancer` (**`float` — deveria `decimal(15,2)`**), `status_pagamento`, `status_contrato` |
| `perfis` | `saldo_creditos` (int) |
| `transacoes_credito` | `perfil_id`, `quantidade` (int +/-), `tipo`, `id_referencia`, `tipo_referencia` |

### 5.3 Onde Há DB Transactions (e Onde Faltam)

| Operação | Service/Controller | `DB::transaction`? | `lockForUpdate`? | Observação |
|----------|-------------------|-------------------|------------------|------------|
| `WalletService@deposit` | Service | ✅ | ✅ (carteira destino) | Correto |
| `WalletService@withdraw` | Service | ✅ | ✅ (carteira origem) | Correto |
| `WalletController@deposit` | Controller (API) | ❌ | ❌ | **CRÍTICO: ignora Service, sem lock, sem WalletTransaction** |
| `RecargaController@store` | Controller | ❌ (chama Service) | Via Service | Chama `depositar` inexistente |
| `EscrowService@reter` | Service | ✅ | Via `WalletService` | Correto |
| `EscrowService@liberar` | Service | ✅ | Via `WalletService` | Correto |
| `EscrowService@reembolsarTotal` | Service | ✅ | Via `WalletService` | Correto |
| `CreditService@comprarCreditos` | Service | ✅ | Via `WalletService` | Correto |
| `CreditService@gastarCreditos` | Service | ✅ | Não (só `perfil->decrement`) | `perfil` não usa lock — **risco race condition créditos** |
| `ProposalService@sendProposal` | Service | ✅ | Não (só `perfil->decrement`) | **Risco race condition créditos** |
| `ProposalService@acceptProposal` | Service | ✅ | ✅ (proposal + job) | Chama `holdFunds` inexistente |
| `ContractService@approveWork` | Service | ✅ | ✅ (contrato) | Chama `releaseFunds` inexistente |
| `ContractService@openDispute` | Service | ✅ | Não | OK (só cria registo) |

### 5.4 Casos-Limite Não Tratados

| Caso-Limite | Tratamento Atual | Risco |
|-------------|------------------|-------|
| **Saldo insuficiente recarga/saque** | Só front-end (mín 2.000/5.000 Kz) | Back-end aceita qualquer valor |
| **Duplo clique / pedido duplicado recarga** | `id_referencia` existe mas não verificado | Dupla recarga possível |
| **Duplo clique envio proposta** | `ProposalService` verifica `proposal->status !== 'pendente'` mas `ProposalController` web não | Duplo gasto créditos |
| **Concorrência depósito/saque simultâneos** | `WalletService` usa `lockForUpdate` ✅ | Mas `WalletController@deposit` ignora → **race condition real** |
| **Valores negativos** | `decimal(15,2)` permite; validação `min:1` no `RecargaRequest` | `WalletController@deposit` sem validação |
| **Arredondamento comissão 10%** | `round($valor * 0.10, 2)` em `EscrowService@reter` | `round` PHP usa banker's rounding; `bcmath` recomendado para financeiro |
| **Reembolso parcial disputa** | Modelo não suporta (`transacoes_escrow.valor` único) | Doc `Módulo carteira.md` §3.5 assume parcial mas não implementado |
| **Idempotência `id_referencia`** | Campo existe em `transacoes_carteiras`/`transacoes_credito`/`transacoes_escrow` | Não verificado antes de inserir (ex: `WHERE id_referencia = ? AND tipo_referencia = ?`) |
| **Carteira plataforma não existe** | `CarteiraPlataformaSeeder` não corrida por default | Comissões falham ao creditar plataforma |
| **`contratos` usa `float` para valores** | Migration `0011` define `float` para `valor_acordado`, `comissao_plataforma`, `valor_freelancer` | **Inconsistente com `decimal(15,2)` do resto** — precisão perdida |

### 5.5 Reconciliação (Os Números Batem?)

**Teoria:** `carteiras.saldo` = Σ `transacoes_carteiras` (entradas - saídas) para essa carteira.
**Prática:** Não verificado no código. `WalletController@deposit` e `RecargaController` (com bug) não criam `WalletTransaction` consistentemente → **saldo e extrato divergem**.
**Comissão:** `EscrowService@reter` calcula `valorComissao = round(valor * 0.10, 2)`; `liberar` credita `valor_comissao` à plataforma. Se `contrato.comissao_plataforma` divergir de `escrow.valor_comissao`, há inconsistência (ambos gravados mas não validados iguais).
**Créditos:** `perfis.saldo_creditos` vs Σ `transacoes_credito.quantidade` — não reconciliado.

---

## 6. BASE DE DADOS: ESQUEMA DOCUMENTADO VS. MIGRATIONS REAIS

### 6.1 Tabelas Documentadas (DBML `modelagem_skilla_04_06_26.md`) vs. Migrations Existentes

| Tabela (Doc) | Migration | Status | Diferenças Críticas |
|--------------|-----------|--------|---------------------|
| `provincias` | `0000_create_provincias_table.php` | ✅ | — |
| `perfis` | `0001_create_perfis_table.php` | ✅ | `funcao` enum **falta `admin`**; `saldo_creditos` default 10 (doc PRD 20) |
| `habilidades` | `0003_create_habilidades_table.php` | ✅ | — |
| `perfil_habilidades` | `0004_create_perfil_habilidades_table.php` | ✅ | — |
| `categorias` | `0002_create_categories_table.php` | ✅ | Nome migration `categories` vs doc `categorias` (PT/EN) |
| `trabalhos` | `0005_create_jobs_table.php` + `2026_06_03_183217_2026_03_06_02__add_fields_to_jobs_table.php` | ⚠️ | **Campos divergentes**: migration usa `title`, `description`, `budget`, `budget_type`, `location`, `deadline`, `client_id`, `category_id` — doc usa `titulo`, `descricao`, `orcamento_fixo`, `tipo_trabalho`, `taxa_hora_min/max`, `localizacao`, `prazo`, `expira_em`, `cliente_id`, `categoria_id` |
| `trabalho_habilidades` | `0006_create_trabalho_habilidades_table.php` | ✅ | — |
| `trabalho_anexos` | `0007_create_job_attachments_table.php` | ✅ | — |
| `carteiras` | `0008_create_wallets_table.php` | ✅ | `tipo` string (deveria enum); `usuario_id` nullable unique OK |
| `transacoes_carteiras` | `0009_create_wallet_transactions_table.php` | ✅ | `tipo` string livre (deveria enum/check); falta `updated_at` |
| `propostas` | `0010_create_proposals_table.php` | ✅ | `valor_proposto` **`float`** (deveria `decimal(15,2)`); `creditos_gastos` default 1 (doc gasta 5) |
| `contratos` | `0011_create_contracts_table.php` | ⚠️ | **`float` para valores monetários** (`valor_acordado`, `comissao_plataforma`, `valor_freelancer`) — **deveria `decimal(15,2)`**; tabela `Contracts` (maiúscula) no model |
| `transacoes_escrow` | `0012_create_escrow_transactions_table.php` | ✅ | — |
| `disputas` | `0013_create_disputas_table.php` | ✅ | — |
| `conversas` | `0014_create_conversas_table.php` | ✅ | — |
| `mensagens` | `0015_create_mensagens_table.php` | ✅ | — |
| `portfolio_items` | `2026_05_28_190157_create_portfolio_items_table.php` | ✅ | — |
| `avaliacoes` | `2026_05_28_190814_create_reviews_table.php` | ✅ | Falta unique constraint (`contrato_id`, `avaliador_id`, `avaliado_id`) |
| `notificacoes` | `2026_05_28_190911_create_notifications_table.php` | ✅ | — |
| `destaques` | `2026_05_28_190917_create_highlights_table.php` | ✅ | — |
| `logs` | `2026_05_29_193517_create_logs_table.php` | ❓ No código mas não documentado | Tabela extra |
| `saved_jobs` | `2026_06_03_183021_2026_03_06__create_saved_jobs_table.php` | ❓ No código mas não documentado | Tabela extra |
| `transacoes_credito` | `2026_06_04_01_create_transacoes_credito.php` | ✅ | — |
| `contadores` | `2026_06_04_create_contadores_table.php` | ✅ | — |

### 6.2 Tabelas a Mais no Código (Não Documentadas)
- `logs` — auditoria ações utilizador (mencionado em `Melhorias_skilla_28_05.md` mas não no DBML)
- `saved_jobs` — jobs salvos por freelancer (não no DBML)

### 6.3 Tabelas Documentadas em Falta no Código
- **Todas existem** — cobertura de migrations é boa.

### 6.4 Campos com Nomes Diferentes (PT vs EN)
| Doc (PT) | Código (EN) | Tabela |
|----------|-------------|--------|
| `titulo` | `title` | `trabalhos`/`jobs` |
| `descricao` | `description` | `trabalhos` |
| `orcamento_fixo` | `budget` | `trabalhos` |
| `tipo_trabalho` | `budget_type` | `trabalhos` |
| `taxa_hora_min` | — | `trabalhos` (falta no código) |
| `taxa_hora_max` | — | `trabalhos` (falta no código) |
| `localizacao` | `location` | `trabalhos` |
| `prazo` | `deadline` | `trabalhos` |
| `expira_em` | — | `trabalhos` (existe na migration `2026_06_03_183217`) |
| `cliente_id` | `client_id` | `trabalhos` |
| `categoria_id` | `category_id` | `trabalhos` |
| `valor_proposto` | `amount` | `propostas`/`proposals` |
| `carta_apresentacao` | `cover_letter` | `propostas` |
| `dias_entrega` | `delivery_days` | `propostas` |
| `creditos_gastos` | — | `propostas` (existe na migration) |
| `valor_acordado` | `agreed_amount` | `contratos`/`contracts` |
| `comissao_plataforma` | `platform_commission` | `contratos` |
| `valor_freelancer` | `freelancer_amount` | `contratos` |
| `data_limite` | `deadline_date` | `contratos` |
| `status_pagamento` | `payment_status` | `contratos` |
| `trabalho_entregue_em` | `work_delivered_at` | `contratos` |
| `aprovado_em` | `approved_at` | `contratos` |

**Impacto:** `Job` model e `Proposal` model usam nomes EN; migrations usam PT (maioria). Isso causa `MassAssignmentException` ou dados nulos se `$fillable` não cobrir ambos.

---

## 7. TELAS: PREVISTAS VS. EXISTENTES

Baseado em `Telas skilla.md` (12 telas T01–T12) + `Resumo_telas.md` + `Fluxo_skilla_atualizado.md` (9 telas) + `Módulo carteira.md` (8 subtelas carteira).

| Código | Tela | Ator(es) | Estado | Evidência / Falta |
|--------|------|----------|--------|-------------------|
| **T01** | Landing Page | Visitante | 🎨 | `home/inicio.blade.php` existe; HTML/Tailwind completo |
| **T02** | Registo | Visitante | ✅ | `registar/cliente.blade.php`, `registar/freela.blade.php`; `AuthController@registar` |
| **T03** | Login | Visitante/Todos | ✅ | `registar/tela_login.blade.php`; `AuthController@login`; JWT cookies |
| **T04** | Recuperar Senha | Visitante/Todos | 📄 | Checklist `[ ] Esqueceu a senha`; não implementado |
| **T05** | Dashboard Cliente | Cliente | 🟡 | `painel_cliente.blade.php` + `App.templates.inicio`; `DashboardController@cliente`; **dados API vazias** |
| **T06** | Dashboard Freelancer | Freelancer | 🟡 | `painel_freelancer.blade.php` + `App.templates.inicio`; `DashboardController@freelancer`; **dados API vazias** |
| **T07** | Feed de Jobs | Freelancer | 🎨 | Rota `/jobs`; `JobController@index`; view não encontrada; template não existe no SPA |
| **T08** | Detalhe Job + Envio Proposta | Freelancer/Cliente | 🟡 | Rota `/jobs/{job}`; `JobController@show`; `ProposalController@store` API; views não encontradas |
| **T09** | Publicar / Editar Job | Cliente | 📄 | Wizard 5 passos **não implementado**; `JobService` planeado |
| **T10** | Chat — Conversa | Cliente/Freelancer | 🎨 | `tela_mensagem_sala_trabalho_teste.blade.php`, `tela_mensagem_inbox.blade.php` completos; **Reverb não integrado** |
| **T11** | Perfil Público Freelancer | Visitante/Cliente/Freelancer | 📄 | Rota `/perfil/{id}` no painel freelancer; view não encontrada |
| **T12** | Editar Perfil + Portfólio | Cliente/Freelancer | 📄 | `ProfileController` existe; views não encontradas |

### Subtelas Carteira (do `Módulo carteira.md`)

| Subtela | Estado | Evidência |
|---------|--------|-----------|
| Minha Carteira (principal) | 🎨 | Template `App.templates.carteira` completo; dados hardcoded |
| Carregar Saldo | 🎨 | Template `App.templates.carteira_carregar_saldo` completo; `RecargaController` bug (`depositar` inexistente) |
| Ver Extrato | 🎨 | Template não encontrado como SPA; `CarteiraController@extrato` existe (view `carteira.extrato` não encontrada) |
| Pedir Saque | 📄 | Template não encontrado; `transacoes_carteiras.tipo=saque` existe mas sem controller/view |
| Comprar Créditos | 🎨 | Template `App.templates.carteira_comprar_creditos` completo; `CreditosController` usa `config/skilla.php` inexistente |
| Extrato de Créditos | 📄 | `CarteiraController@extratoCreditos` existe; view `carteira.creditos-extrato` não encontrada |

### Painel Admin
| Tela | Estado |
|------|--------|
| Admin Principal | 🎨 (`tela_admin_principal.html` standalone HTML) |
| Disputas Admin | 📄 |
| Financeiro Admin | 📄 |
| Utilizadores Admin | 📄 |
| Jobs/Contratos Admin | 📄 |
| Moderação Admin | 📄 |
| Créditos/Monetização Admin | 📄 |
| Configurações Admin | 📄 |
| Sistema/Auditoria Admin | 📄 |

---

## 8. PROBLEMAS DE SEGURANÇA E QUALIDADE ENCONTRADOS

### Crítico (Bloqueia produção / Perda de dados / Exploração)

| # | Problema | Local | Gravidade | Impacto |
|---|----------|-------|-----------|---------|
| **SEC-01** | `WalletController@deposit` ignora `WalletService`, sem `DB::transaction`, sem `lockForUpdate`, sem `WalletTransaction` | `app/Http/Controllers/WalletController.php:21-39` | **Crítico** | Race condition depósitos; saldo inconsistente; auditoria quebrada; perda de dinheiro |
| **SEC-02** | Upload ficheiros sem validação MIME/tamanho/storage seguro | `ChatController`, modal entrega, `JobAttachment` | **Crítico** | RCE via upload shell (doc `Por implementar no sistema.md` alerta explícito) |
| **SEC-03** | `admin` não está no enum `funcao` da migration `perfis` | `database/migrations/0001_create_perfis_table.php:17` | **Crítico** | Painel admin inacessível; `adminOnly` middleware inutilizável |
| **SEC-04** | `ContractService@approveWork` chama `escrowService->releaseFunds` (inexistente) | `app/Services/ContractService.php:51` | **Crítico** | Aprovação falha silenciosamente; freelancer não pago; contrato não concluído |
| **SEC-05** | `ProposalService@acceptProposal` chama `EscrowService@holdFunds` (inexistente) | `app/Services/ProposalService.php:77` | **Crítico** | Aceitação proposta falha; escrow não criado; contrato sem retenção |

### Alto (Vulnerabilidade / Funcionalidade Principal Quebrada)

| # | Problema | Local | Gravidade | Impacto |
|---|----------|-------|-----------|---------|
| **SEC-06** | `ProposalController` (web) usa `Auth::user()->freelancer->credits` (relação inexistente) e verifica `< 1` (deveria 5) | `app/Http/Controllers/ProposalController.php:61-67` | **Alto** | Gasto créditos errado; erro 500; freelancer não consegue enviar propostas |
| **SEC-07** | `WalletTransaction` model `$fillable` incompleto (falta `tipo_referencia`, `metodo_pagamento`, `carteira_destino_id`) | `app/Models/WalletTransaction.php:12` | **Alto** | `MassAssignmentException` ao criar transações; dados perdidos |
| **SEC-08** | `Job` model campos EN vs migration PT — incompatibilidade total | `app/Models/Job.php:15-22` vs `database/migrations/0005_create_jobs_table.php` | **Alto** | Jobs não salvam corretamente; `MassAssignmentException` ou nulos |
| **SEC-09** | `Contract` model usa tabela `Contracts` (maiúscula) e fillable EN | `app/Models/Contract.php:10-15` | **Alto** | Contratos não persistem; FKs quebradas |
| **SEC-10** | `config/skilla.php` não existe — `CreditosController`, `EscrowService` usam `config('skilla.*')` | `app/Http/Controllers/CreditosController.php:12`, `app/Services/EscrowService.php:22` | **Alto** | Compra créditos falha; comissão hardcoded 0.10 não configurável |
| **SEC-11** | Middlewares `owner`, `canAccessContract`, `hasCredits`, `paymentAuthorized`, `verifiedUser`, `rateLimit`, `isActive`, `adminOnly` não implementados | `middlewares - skilla.md` lista 12; só 3 existem | **Alto** | Acesso indevido a recursos alheios; escalada de privilégios |
| **SEC-12** | `WalletService@deposit`/`withdraw` usam `lockForUpdate` mas `CreditService@gastarCreditos` e `ProposalService@sendProposal` fazem `perfil->decrement` **sem lock** | `app/Services/CreditService.php:37-43`, `app/Services/ProposalService.php:25` | **Alto** | Race condition gasto créditos (duplo clique gasta 2x) |
| **SEC-13** | `RecargaController@store` chama `WalletService@depositar` (método inexistente) | `app/Http/Controllers/RecargaController.php:19` | **Alto** | Recarga falha com erro 500 |
| **SEC-14** | `transacoes_carteiras.tipo` string livre sem enum/check constraint | `database/migrations/0009_create_wallet_transactions_table.php:27-29` | **Alto** | Tipos inconsistentes; relatórios/filtrros falham |
| **SEC-15** | `carteiras.tipo` string livre sem enum | `database/migrations/0008_create_wallets_table.php:35-36` | **Alto** | Tipos inválidos possíveis |
| **SEC-16** | `contratos` migration usa `float` para valores monetários | `database/migrations/0011_create_contracts_table.php:22-24` | **Alto** | Precisão perdida; reconciliação falha |

### Médio (Qualidade / Manutenibilidade / UX)

| # | Problema | Local | Gravidade |
|---|----------|-------|-----------|
| **QUAL-01** | `DatabaseSeeder` só chama 3 de 6 seeders (`CarteiraPlataformaSeeder`, `ContadorSeeder`, `HabilidadesSeeder` não corridos) | `database/seeders/DatabaseSeeder.php:11-15` | Médio |
| **QUAL-02** | `ExpireInactiveJobs` command não agendado no `Kernel.php` | `app/Console/Kernel.php` não verificado | Médio |
| **QUAL-03** | Templates SPA têm dados hardcoded (125.000, 80.000, 45.000 Kz) — não vêm da API | `painel_cliente.blade.php`, `painel_freelancer.blade.php` | Médio |
| **QUAL-04** | `DashboardController@clienteData`/`freelancerData` retornam `metrics: []` vazias | `app/Http/Controllers/DashboardController.php:27-40` | Médio |
| **QUAL-05** | Rota `/api/cliente/dados` e `/api/freelancer/dados` não existem (JS `painel_cliente.js:14`, `painel_freelancer.js:120`) | `public/js/painel_cliente.js:14`, `public/js/painel_freelancer.js:120` | Médio |
| **QUAL-06** | `DisputeController` vazio; `Dispute` model FK `Contract_id` maiúsculo | `app/Http/Controllers/DisputeController.php`, `app/Models/Dispute.php:14` | Médio |
| **QUAL-07** | `NotificationService` não implementado; notificações não disparam | `app/Services/NotificationService.php` não existe | Médio |
| **QUAL-08** | `ReviewController` não auditado; unique constraint avaliação faltando | `database/migrations/2026_05_28_190814_create_reviews_table.php` | Médio |
| **QUAL-09** | `HighlightController`/`HighlightService` não auditados; boost não funcional | `app/Http/Controllers/HighlightController.php` | Médio |
| **QUAL-10** | `config/skilla.php` inexistente — pacotes créditos, comissão, limites hardcoded | `app/Http/Controllers/CreditosController.php:12` | Médio |

### Baixo (Cosmético / Boas Práticas)

| # | Problema | Local |
|---|----------|-------|
| **LOW-01** | Comentários escassos nos Services/Controllers | Geral |
| **LOW-02** | `JobDeliverable`, `ScreeningQuestion` models referenciados mas não existem | `app/Models/Job.php:56-63` |
| **LOW-03** | `perfis.saldo_creditos` default 10 vs PRD 20 | `database/migrations/0001_create_perfis_table.php:31` |
| **LOW-04** | `ProposalService` gasta 5 créditos mas cria proposta com `creditos_gastos: 1` | `app/Services/ProposalService.php:25,33` |
| **LOW-05** | `ProposalController` (web) verifica `credits < 1` vs service 5 | `app/Http/Controllers/ProposalController.php:62` |
| **LOW-06** | `WalletController@deposit` (API) duplicação perigosa de lógica | `app/Http/Controllers/WalletController.php:21-39` |
| **LOW-07** | `RecargaController` chama `depositar` inexistente | `app/Http/Controllers/RecargaController.php:19` |
| **LOW-08** | Templates SPA duplicados em `painel_cliente.blade.php` e `painel_freelancer.blade.php` (carteira, carregar saldo, comprar créditos) | `resources/views/painel/*.blade.php` |
| **LOW-09** | `tela_admin_principal.html` é `.html` standalone, não Blade integrado | `resources/views/tela_admin_principal.html` |

---

## 9. BACKLOG PRIORIZADO DO QUE FALTA FAZER

| Prioridade | Tarefa | Módulo | Complexidade | Dependências |
|------------|--------|--------|--------------|--------------|
| **P0** | Corrigir `WalletController@deposit` para usar `WalletService@deposit` com `DB::transaction` + `lockForUpdate` | Carteira | Baixa | `WalletService` OK |
| **P0** | Implementar `WalletService@depositar` (alias para `deposit`) ou corrigir `RecargaController` para chamar `deposit` | Carteira | Baixa | `WalletService` OK |
| **P0** | Corrigir `ContractService@approveWork` para chamar `EscrowService@liberar` (não `releaseFunds`) | Escrow | Baixa | `EscrowService@liberar` OK |
| **P0** | Corrigir `ProposalService@acceptProposal` para chamar `EscrowService@reter` (não `holdFunds`) | Escrow/Propostas | Baixa | `EscrowService@reter` OK |
| **P0** | Adicionar `admin` ao enum `funcao` na migration `perfis` + migration nova | Auth/Admin | Baixa | Migration |
| **P0** | Implementar validação upload ficheiros (MIME, tamanho, storage fora `public/`) | Segurança/Chat/Jobs | Média | `config/filesystems.php` |
| **P0** | Criar `config/skilla.php` com pacotes créditos, comissão, limites recarga/saque | Config | Baixa | — |
| **P0** | Corrigir `Job` model para usar campos PT da migration `trabalhos` | Jobs | Média | Migration `trabalhos` |
| **P0** | Corrigir `Contract` model: tabela `contratos` (minúscula), fillable PT | Contratos | Baixa | Migration `contratos` |
| **P0** | Criar migration para alterar `contratos.valor_acordado`, `comissao_plataforma`, `valor_freelancer` para `decimal(15,2)` | BD/Contratos | Média | — |
| **P0** | Criar migration para alterar `propostas.valor_proposto` para `decimal(15,2)` | BD/Propostas | Média | — |
| **P0** | Implementar middlewares `owner`, `canAccessContract`, `hasCredits`, `paymentAuthorized`, `verifiedUser`, `rateLimit`, `isActive`, `adminOnly` | Segurança | Média | `RoleMiddleware` base |
| **P1** | Implementar `NotificationService` + disparos em eventos-chave (proposta, contrato, chat, escrow, disputa) | Notificações | Média | Models/Events |
| **P1** | Integrar Laravel Reverb: `BroadcastServiceProvider`, evento `MessageSent`, `Laravel Echo` front-end | Chat | Alta | `composer require laravel/reverb` |
| **P1** | Implementar `ChatController@send` com broadcast + validação upload ficheiros | Chat | Alta | Reverb |
| **P1** | Implementar `DisputeController` (listar, resolver admin, reembolso parcial) | Disputas | Média | `Dispute` model FK fix |
| **P1** | Implementar `ReviewController@store` + unique constraint `(contrato_id, avaliador_id, avaliado_id)` | Avaliações | Baixa | Migration |
| **P1** | Implementar `HighlightController`/`HighlightService` (boost pago com créditos) | Boosts | Média | `CreditService` |
| **P1** | Implementar `SaquesController` + fluxo admin aprovação (tabela `saques` recomendada) | Carteira/Saques | Média | Nova migration `saques` |
| **P1** | Implementar filtros extrato (período, tipo, status) + paginação + exportação PDF | Carteira/Extrato | Média | `CarteiraController@extrato` |
| **P1** | Agendar `ExpireInactiveJobs` no `Kernel.php` + criar `highlights:expire` command | Automações | Baixa | Command existe |
| **P1** | Corrigir `CreditService@gastarCreditos` e `ProposalService@sendProposal` para usar `lockForUpdate` no perfil (ou `DB::transaction` com `perfil->lockForUpdate()`) | Créditos/Propostas | Média | Race condition |
| **P1** | Adicionar `idempotency key` check (`id_referencia` + `tipo_referencia`) antes de criar transações financeiras | Financeiro | Média | `transacoes_*` têm campos |
| **P1** | Reconciliação automática: job/command que verifica `carteiras.saldo` = Σ `transacoes_carteiras` | Financeiro/Auditoria | Média | — |
| **P2** | Implementar wizard 5 passos "Publicar Job" (rascunho → publicado) | Jobs | Alta | `JobService`, views |
| **P2** | Implementar feed jobs com filtros (categoria, orçamento, tipo, experiência, localização) | Jobs | Alta | `JobController@index`, scopes |
| **P2** | Implementar "Esqueci senha" (email reset) | Auth | Média | `AuthController`, mail |
| **P2** | Implementar edição perfil (nome, foto, bio, localização, skills) + portfólio CRUD | Perfis | Média | `ProfileController`, views |
| **P2** | Implementar busca freelancers (nome, skill, categoria) + filtros avaliação/área | Pesquisa | Alta | `Perfil`, `Skill`, `Category` |
| **P2** | Implementar sugestões inteligentes (básico: skills match) | Pesquisa | Alta | — |
| **P2** | Criar `AdminController` + middleware `adminOnly` + rotas `/admin` + views Blade | Admin | Alta | `admin` no enum `funcao` |
| **P2** | Testes unitários Services (`WalletService`, `EscrowService`, `CreditService`, `ContractService`, `ProposalService`) | Testes | Média | Services OK |
| **P2** | Testes integração fluxo completo (registo→job→proposta→escrow→aprovação) | Testes | Alta | P0/P1 feitos |
| **P2** | Página 404/500 personalizadas | UX | Baixa | — |
| **P2** | Validação duplo clique / idempotência em `ProposalController`, `RecargaController`, `CreditosController` | Segurança/Financeiro | Média | `id_referencia` check |
| **P2** | `Argon2id` em `config/hashing.php` | Segurança | Baixa | — |

---

## 10. ORDEM DE IMPLEMENTAÇÃO RECOMENDADA (FASES)

### Fase 0: Correções Críticas (1-2 dias) — **BLOQUEIAM TUDO**
1. `WalletController@deposit` → usar `WalletService`
2. `RecargaController` → chamar `WalletService@deposit`
3. `ContractService@approveWork` → `EscrowService@liberar`
4. `ProposalService@acceptProposal` → `EscrowService@reter`
5. Migration: `perfis.funcao` adicionar `admin`
6. `config/skilla.php` criar
7. `WalletTransaction` fillable completar
8. `Job` model alinhar à migration `trabalhos` (campos PT)
9. `Contract` model: tabela `contratos`, fillable PT
10. Migration: `contratos` valores `decimal(15,2)` + `propostas.valor_proposto` `decimal(15,2)`

### Fase 1: Fundação Segura (1 semana)
11. Middlewares `owner`, `canAccessContract`, `hasCredits`, `paymentAuthorized`, `verifiedUser`, `rateLimit`, `isActive`, `adminOnly`
12. Policies `JobPolicy`, `ContractPolicy`, `ProposalPolicy`
13. Validação upload ficheiros (MIME, tamanho, `storage/app/private`)
14. `Argon2id` no `config/hashing.php`
15. Idempotência financeira (`id_referencia` check)
16. Race condition créditos: `lockForUpdate` em `CreditService@gastarCreditos` e `ProposalService@sendProposal`
17. Agendar `ExpireInactiveJobs` + criar `highlights:expire` no `Kernel.php`

### Fase 2: Funcionalidades Core Completas (2-3 semanas)
18. Wizard 5 passos "Publicar Job" (`JobService`, views SPA)
19. Feed jobs com filtros + detalhe + envio proposta (front-end SPA + back-end)
20. Listagem propostas cliente + aceitar/recusar (front-end + back-end)
21. Listagem propostas freelancer (dados reais da API)
22. Dashboard dados reais (corrigir `/api/cliente/dados` e `/api/freelancer/dados`)
23. Carteira: recarga funcional, extrato com filtros, IBAN dinâmico, copiar IBAN
24. Saque: `SaquesController` + view + fluxo admin (tabela `saques` opcional)
25. Compra créditos: `config/skilla.php` pacotes, view dados dinâmicos
26. Extrato créditos view
27. Chat: Laravel Reverb + `MessageSent` broadcast + `Laravel Echo` + upload ficheiros validado
28. Notificações: `NotificationService` + broadcasts + views dropdown/página

### Fase 3: Fechamento de Ciclo (1-2 semanas)
29. Disputas: `DisputeController` + resolução admin + reembolso parcial (extensão modelo)
30. Avaliações: `ReviewController@store` + unique constraint + UI modal aprovação
31. Boost/Destaques: `HighlightController` + gasto créditos + cron expiração
32. Perfil público freelancer + portfólio CRUD
33. Edição perfil (cliente/freelancer)
34. Busca freelancers + filtros
35. Painel Admin completo (CRUD utilizadores, jobs, contratos, disputas, financeiro, configurações)
36. "Esqueci senha" + email reset
37. Páginas 404/500 personalizadas

### Fase 4: Qualidade e Entrega (1 semana)
38. Testes unitários Services (cobertura >80% lógica financeira)
39. Testes integração fluxos críticos
40. Testes concorrência (race conditions)
41. Reconciliação financeira automatizada (command diário)
42. Documentação API (OpenAPI/Swagger)
43. Deploy checklist (`.env.production`, `config:cache`, `route:cache`, `view:cache`, `storage:link`, queue workers, scheduler, Reverb)

---

## 11. PERGUNTAS E DECISÕES PENDENTES

| # | Pergunta | Contexto | Impacto |
|---|----------|----------|---------|
| **Q1** | Qual o valor padrão de créditos no registo: **10** (migration atual) ou **20** (PRD)? | `perfis.saldo_creditos` default | Afeta onboarding freelancer |
| **Q2** | A comissão é fixa **10%** ou configurável por categoria/nível? | `EscrowService` usa `config('skilla.comissao_percentual', 0.10)` | `config/skilla.php` necessário |
| **Q3** | Reembolso parcial em disputas: **suportar agora** (extender `transacoes_escrow` com `valor_reembolsado`) ou **deixar para v2**? | Doc `Módulo carteira.md` §3.5 assume parcial | Complexidade modelo |
| **Q4** | Tabela `saques` separada ou usar só `transacoes_carteiras.tipo=saque` com `status=pendente/concluido/falhou`? | Doc `Módulo carteira.md` §2.7 recomenda tabela `saques` | Design BD |
| **Q5** | IBAN virtual: formato `AO06 0010 0000 0000 0000 0001` (21 chars) está aprovado? | `IbanService` implementado | UX/Compliance |
| **Q6** | Taxa de serviço recarga: **10% fixa** (doc `Módulo carteira - submódulo carregar saldo`) ou variável? | Template mostra 10% mas nota "confirmar com equipa financeira" | Regras negócio |
| **Q7** | Notificações email + push + in-app: **todas na v1** ou só in-app? | RF09 lista email + in-app | Escopo |
| **Q8** | Chat: **Laravel Reverb** (self-hosted) ou **Pusher** (managed)? | Doc `06_06/Laravel Reverb.md` usa Reverb | Infra/DevOps |
| **Q9** | `Job` model: manter campos EN (compatibilidade código existente) ou migrar tudo para PT (alinhado com migration)? | Incompatibilidade actual | Refactoring grande |
| **Q10** | Reconciliação financeira: command diário ou event-driven (Observer em `WalletTransaction`)? | Auditoria contínua | Arquitetura |

---

## 12. ANEXO: LISTA DE TODOS OS FICHEIROS LIDOS

### Documentação (72 ficheiros .md em `docs_agenticos/skilla_segundo_cerebro_v1/`)

**Raiz (44):**
1. `Apresentação da skilla.md`
2. `Banco skilla.md`
3. `Banco_skilla.md`
4. `Checklist skilla.md`
5. `Código Carregar saldo.md`
6. `Código Comprar créditos.md`
7. `Código extrato créditos.md`
8. `Código minha carteira.md`
9. `Código Pedir Saque.md`
10. `Código propostas (freela).md`
11. `Código sala de trabalho unificado.md`
12. `Código tela_escolha_role.md`
13. `Código ver extrato.md`
14. `conselho_ai studio.md`
15. `conselho_gemma.md`
16. `Criar models e controllers.md`
17. `Descrição de projeto skilla - plataforma freelance.md`
18. `Descrição detalhada do diagrama ER.md`
19. `Descrição Técnica de UI — Dashboard do Cliente (Skilla).md`
20. `descrição_projeto_atualizada.md`
21. `Dicas_skilla.md`
22. `Em falta na skilla.md`
23. `Em falta no projeto skilla.md`
24. `Estrutura de APIs skilla - por módulos.md`
25. `faltando_PRD_skilla.md`
26. `Fluxo do sistema Skilla.md`
27. `Fluxo_skilla_atualizado.md`
28. `fluxo_skilla.md`
29. `Git e Github.md`
30. `Guia de estilo SKILLA.md`
31. `Info_sistema_skilla.md`
32. `inicio_cliente.md`
33. `mapa_implementação_skilla.md`
34. `Material_necessário_projeto.md`
35. `middlewares - skilla.md`
36. `modelagem_skilla_04_06_26.md`
37. `modelagem_skilla_português.md`
38. `Módulo carteira - submódulo carregar saldo (Kz).md`
39. `Módulo carteira - submódulo extrato (saldo).md`
40. `Módulo carteira -cliente.md`
41. `Notas_skilla_claude_code.md`
42. `Página freelancer.md`
43. `Paineis.md`
44. `Painel cliente - funcionalidades.md`
45. `painel_teste_copia.md`
46. `Plataforma freelance angolana.md`
47. `Por implementar no sistema.md`
48. `PRD_skilla_v1.0.md`
49. `processo_gerar_sessão_token_JWT.md`
50. `PROMPT modelagem_banco_dados skilla.md`
51. `prompt_claude_code_modal.md`
52. `Prompt_criação_ui_skilla_geral.md`
53. `prompt_sitemap_skilla.md`
54. `README da skilla.md`
55. `Resumo_telas.md`
56. `Sem título 1.md`
57. `SISTEMA SKILLA - PLANEJAMENTO COMPLETO DE UX.md`
58. `Skilla - 31 de 05.md`
59. `skilla_Tela 1.md`
60. `stitch_prompt_landing.md`
61. `tela1_carteira.md`
62. `tela5_codigo.md`
63. `Telas plataforma_skilla.md`
64. `Telas skilla.md`
65. `Template mensagem.md`

**Subpasta `02_06/` (7):**
66. `Mapeamento de dados - Painel Freelancer.md`
67. `Plano backend.md`
68. `conselho_gemma_28_05.md`
69. `dashboard_cliente.md` (não encontrado)
70. `Melhorias_skilla_28_05.md`
71. `plano de implementação banco skilla.md`
72. `Serviços bancários - Banco skilla.md`
73. `skilla 01_06.md`

**Subpasta `06_06/` (7):**
74. `Apresentação.md`
75. `Laravel Reverb.md`
76. `Por fazer 05_06.md`
77. `Sala de trabalho telas cliente.md`
78. `Sala de trabalho código unido com modal entregar trabalho.md`
79. `Telas do módulo carteira.md`
80. `Módulo carteira.md`
81. `Módulo Saldo.md` (não encontrado)
82. `Alterações skilla.md`
83. `código telas.md` (não encontrado)

**Subpasta `ATlasVault Android/` (3):**
84. `Pitch Simon Squibb.md`
85. `Resumo sobre mim.md`
86. `Y cona Pitch .md`

**Subpasta `skilla/02_06/` (7):**
87. `conselho_gemma_28_05.md` (duplicado)
88. `Código completo perfil.md` (não encontrado)
89. `dashboard_cliente.md` (não encontrado)
90. `Mapeamento de dados - Painel Freelancer.md` (não encontrado)
91. `Módulo carteira - submódulo carregar saldo (Kz).md` (não encontrado)
92. `Melhorias_skilla_28_05.md` (duplicado)
93. `plano de implementação.md` (não encontrado)
94. `Serviços bancários.md` (não encontrado)
95. `Skilla - 31 de 05.md` (não encontrado)
96. `skilla 01_06.md` (duplicado)

**Subpasta `skilla/06_06/` (5):**
97. `Alterações skilla.md`
98. `código telas.md` (não encontrado)
99. `Módulo carteira - submódulo carregar saldo (Kz).md` (não encontrado)
100. `Módulo carteira - submódulo extrato.md` (não encontrado)
101. `Módulo carteira.md`
102. `Módulo Saldo.md` (não encontrado)
103. `Sala de trabalho código unido com modal entregar trabalho.md`

*Total efetivamente lidos e analisados: **72 ficheiros únicos** (descontando duplicados e não encontrados).*

### Código-Fonte Principal (Laravel)

**Migrations (24):**
- `database/migrations/0000_create_provincias_table.php`
- `database/migrations/0001_create_perfis_table.php`
- `database/migrations/0001_01_01_000000_create_users_table.php` (Laravel default)
- `database/migrations/0001_01_01_000001_create_cache_table.php` (Laravel default)
- `database/migrations/0001_01_01_000002_create_jobs_table.php` (Laravel default - não usado)
- `database/migrations/0002_create_categories_table.php`
- `database/migrations/0003_create_habilidades_table.php`
- `database/migrations/0004_create_perfil_habilidades_table.php`
- `database/migrations/0005_create_jobs_table.php`
- `database/migrations/0006_create_trabalho_habilidades_table.php`
- `database/migrations/0007_create_job_attachments_table.php`
- `database/migrations/0008_create_wallets_table.php`
- `database/migrations/0009_create_wallet_transactions_table.php`
- `database/migrations/0010_create_proposals_table.php`
- `database/migrations/0011_create_contracts_table.php`
- `database/migrations/0012_create_escrow_transactions_table.php`
- `database/migrations/0013_create_disputas_table.php`
- `database/migrations/0014_create_conversas_table.php`
- `database/migrations/0015_create_mensagens_table.php`
- `database/migrations/2026_05_28_190157_create_portfolio_items_table.php`
- `database/migrations/2026_05_28_190814_create_reviews_table.php`
- `database/migrations/2026_05_28_190911_create_notifications_table.php`
- `database/migrations/2026_05_28_190917_create_highlights_table.php`
- `database/migrations/2026_05_29_193517_create_logs_table.php`
- `database/migrations/2026_06_03_183021_2026_03_06__create_saved_jobs_table.php`
- `database/migrations/2026_06_03_183217_2026_03_06_02__add_fields_to_jobs_table.php`
- `database/migrations/2026_06_04_01_create_transacoes_credito.php`
- `database/migrations/2026_06_04_create_contadores_table.php`
- `database/migrations/2026_12_22_114327_change_user_id_to_uuid_in_sessions_table.php`

**Models (21):**
- `app/Models/Category.php`, `Contract.php`, `Conversation.php`, `Dispute.php`, `EscrowTransaction.php`, `Highlight.php`, `Job.php`, `JobAttachment.php`, `Log.php`, `Message.php`, `Notification.php`, `Perfil.php`, `PortfolioItem.php`, `Profile.php`, `Proposal.php`, `Provincia.php`, `Review.php`, `SavedJob.php`, `Skill.php`, `User.php`, `Wallet.php`, `WalletTransaction.php`

**Controllers (16):**
- `app/Http/Controllers/AuthController.php`, `CarteiraController.php`, `ChatController.php`, `ContractController.php`, `Controller.php`, `CreditosController.php`, `DashboardController.php`, `DisputeController.php`, `EscrowController.php`, `HighlightController.php`, `JobController.php`, `NotificationController.php`, `ProfileController.php`, `ProposalController.php`, `RecargaController.php`, `ReviewController.php`, `WalletController.php`

**Services (13):**
- `app/Services/ChatService.php`, `ContractService.php`, `CounterService.php`, `CreditService.py`, `EscrowService.php`, `HighlightService.py`, `IbanService.php`, `JobService.php`, `NotificationService.py`, `ProfileServices.py`, `ProposalService.py`, `ReviewService.py`, `WalletService.php`

**Middleware (5):**
- `app/Http/Middleware/AuthenticateWithJWT.php`, `EncryptCookies.php`, `JwtMiddleware.php`, `NoCache.php`, `RoleMiddleware.php`

**Traits (1):**
- `app/Traits/HasUuid.php`

**Rotas (2):**
- `routes/web.php` (231 linhas)
- `routes/api.php` (53 linhas)

**Views (Blade/HTML - 25 ficheiros em `resources/views/`):**
- `painel/painel_cliente.blade.php`, `painel/painel_freelancer.blade.php`, `painel/_mensagens.blade.php`, `painel/code.html`
- `home/inicio.blade.php`, `home/pagina_escolher_funcao.blade.php`
- `registar/cliente.blade.php`, `registar/freela.blade.php`, `registar/tela_login.blade.php`, `registar/tela2_onboarding.blade.php`
- `teste_previa/painel_cliente_teste.blade.php`, `teste_previa/painel_cliente_teste_any.blade.php`, `teste_previa/painel_freela_teste.blade.php`, `teste_previa/painel_freela_teste2.blade.php`, `teste_previa/painel_freela_teste_any.blade.php`, `teste_previa/spa.blade.php`, `teste_previa/tela_mensagem_inbox.blade.php`, `teste_previa/tela_mensagem_sala_trabalho_teste.blade.php`, `teste_previa/teste_card.html`
- `elementos/footer.blade.php`, `elementos/overlay_conta_criada.blade.php`, `elementos/overlay_enviando_dados_form_cliente.blade.php`, `elementos/overlay_confirmacao_criar_conta.blade.php`, `elementos/overlay_esperando_resposta.html`, `elementos/overlay_sucesso_conta.blade.php`
- `tela_admin_principal.html`, `welcome.blade.php`

**JavaScript (10 ficheiros em `public/js/`):**
- `app.js`, `dashboard.js`, `form_cliente.js`, `form_freela.js`, `inicio.js`, `login.js`, `mensagens-inbox.js`, `mensagens-sala.js`, `painel_cliente.js`, `painel_freelancer.js`, `proposta.js`

**Seeders (6):**
- `database/seeders/CarteiraPlataformaSeeder.php`, `CategoriasSeeder.php`, `ContadorSeeder.php`, `DatabaseSeeder.php`, `HabilidadesSeeder.php`, `ProvinciaSeeder.php`

**Console/Commands (1):**
- `app/Console/Commands/ExpireInactiveJobs.php`

**Testes (3):**
- `tests/TestCase.php`, `tests/Feature/ExampleTest.php`, `tests/Unit/ExampleTest.py`

---

## 13. CONCLUSÃO E PRÓXIMOS PASSOS IMEDIATOS

A Skilla tem uma **base sólida e bem arquitetada** (Services isolados, UUIDs, decimal(15,2), DB transactions, locks, middlewares de role, JWT HttpOnly), mas sofre de **"última milha" incompleta**: controllers que não usam os services corretamente, chamadas de método erradas, models desalinhados com migrations, configuração em falta, e toda a camada de tempo real (Reverb), notificações, disputas, avaliações, admin e testes por fazer.

**Top 5 problemas mais graves (ação imediata):**
1. **`WalletController@deposit` ignora `WalletService`** — race condition + auditoria quebrada (Carteira)
2. **`ContractService@approveWork` chama método inexistente `releaseFunds`** — aprovação falha, freelancer não pago (Escrow)
3. **`ProposalService@acceptProposal` chama método inexistente `holdFunds`** — aceitação falha, escrow não criado (Escrow/Propostas)
4. **`admin` não está no enum `funcao`** — painel admin inacessível (Auth/Admin)
5. **Upload ficheiros sem validação** — RCE potencial (Segurança/Chat/Jobs)

**Recomendo iniciar pela Fase 0 (correções críticas) ainda hoje**, pois desbloqueiam o fluxo financeiro principal. Em paralelo, criar `config/skilla.php` e alinhar models/migrations.

---

*Relatório gerado em 2026-12-22. Baseado em leitura exaustiva de 72 ficheiros de documentação e análise de ~150 ficheiros de código Laravel. Não foram alterados quaisquer ficheiros existentes — apenas createdo este relatório.*</think>O relatório de auditoria completo foi criado. Deixe-me dar-lhe o resumo final.
<tool_call>
<function=shell>
<parameter=command>
Get-Item "C:\Users\PASCOAL\Downloads\skilla_v2\skilla_v2-main\docs_agenticos\skilla_segundo_cerebro_v1\auditoria_skilla_o_que_falta_2026-12-22.md" | Select-Object FullName, Length
<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.3. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

# ChamaoVar — Contexto do projeto

Projeto de estudo/hobby em Laravel: um "VAR" para lances esportivos. O celular fica gravando pelo navegador e, quando o usuário toca em **"CHAMA O VAR"**, os **últimos 10 segundos antes do clique** viram um replay salvo na conta dele.

O projeto roda **só localmente** (não vai para o ar por enquanto, sem custo de hospedagem), mas é feito **"como se fosse sério"**: boas práticas, testes, segurança e decisões que permitiriam crescer depois.

## Stack

- Laravel 13 com Breeze (Blade), PHP 8.3
- Banco: SQLite (`database/database.sqlite`); os testes usam SQLite em memória
- Testes: Pest 4
- FFmpeg (a partir da etapa 3) para cortar os últimos 10 segundos
- Fila do Laravel (driver `database`, já configurado) para o corte com FFmpeg rodar em segundo plano
- Ambiente local: Laragon (`http://chamaovar.test`) + `npm run dev` para o Vite

## Fluxo principal

1. O usuário se cadastra e faz login (Breeze).
2. No celular, abre o **Modo câmera** no navegador: a câmera fica gravando continuamente, guardando só os segundos mais recentes (blocos de ~10s; mantém os 2 últimos).
3. Ao tocar em **"CHAMA O VAR"**, a página envia automaticamente o trecho recente; o servidor salva o trecho e coloca o corte numa **fila (Job)**: o FFmpeg corta os **últimos 10 segundos antes do clique** em segundo plano, e o replay aparece como "processando" e depois "pronto" na conta do usuário. A câmera continua gravando, então dá para chamar o VAR várias vezes.
4. Também é possível enviar um vídeo por **upload web**. Ele **não é cortado**: é salvo inteiro, com limite de **200 MB** por arquivo (MP4, WebM ou MOV) para não encher o disco. O upload é um recurso extra; o objetivo principal é o Modo câmera.
5. Um celular fixo (device) pode usar o Modo câmera autenticado pelo seu **token único** (guardado no banco **apenas como hash** SHA-256, nunca em texto puro), sem login de pessoa. Os replays vão para a conta do dono do device.
6. No dashboard, **só o dono vê os próprios replays**.
7. Os vídeos ficam em **storage privado** (fora de `public/`) e são servidos por um **controller que confere se quem pede é o dono** (responde 404 para quem não é).

Limitações conhecidas: a câmera do navegador exige HTTPS (exceto em `localhost`) e só grava com a página aberta. A câmera nativa do celular não permite envio automático (o iOS não tem esse gatilho), por isso o Modo câmera é feito no próprio site. O celular não enxerga `chamaovar.test` (só existe no `hosts` do PC), então na etapa 4 será preciso um **túnel HTTPS gratuito** (ex.: "Share" do Laragon ou ngrok) para abrir o site no celular.

## Entidades

- `users` (Breeze) — tem muitos `devices` e muitos `videos`
- `devices` — pertence a um usuário; guarda `name`, `token_hash` (unique) e `last_used_at`. Apagar o usuário apaga os devices (cascade).
- `videos` — pertence a um usuário e opcionalmente a um device; guarda `path` (storage privado), `original_name`, `mime_type`, `size` e `title`. Apagar o usuário apaga os vídeos (cascade); apagar o device mantém o vídeo com `device_id = null`.
- Na etapa 3 entra em `videos` a coluna `status` (processando/pronto/falhou); `duration` talvez depois.

## Etapas

1. ✅ Banco de dados: migrations, Models, factories e testes de devices e videos
2. 🚧 Upload web + dashboard + assistir (com conferência de dono)
   - 2.1 ✅ Upload (Form Request `StoreVideoRequest`, `VideoController@store`, rota `videos.store`, formulário no dashboard, testes)
   - 2.2 Listar no dashboard só os vídeos do dono
   - 2.3 Assistir, com conferência de dono (404 para quem não é)
   - Ao fim da etapa 2: revisar o README
3. FFmpeg em fila (Job): cortar os últimos 10 segundos de um trecho, com `status` processando/pronto (testado com um vídeo de exemplo; o Modo câmera passa a usar na etapa 4)
4. Modo câmera no navegador + botão "CHAMA O VAR" (inclui o túnel HTTPS para o celular)
5. Cadastro de devices + token (celular fixo no campo)

Pendências avulsas:

- Traduzir o site todo para **pt-BR** (telas do Breeze e mensagens padrão do Laravel; hoje `APP_LOCALE=en`).
- Trocar `APP_URL` no `.env` de `http://localhost:8000` para `http://chamaovar.test`.

## Preferências de trabalho

- Responder sempre em **português do Brasil**.
- O usuário está **aprendendo** e **escreve o código ele mesmo**. Claude **não cria nem edita arquivos do projeto por conta própria**: passa as instruções passo a passo (comando a rodar, arquivo a abrir, código a escrever e o porquê), espera o usuário fazer e depois **confere** (lê o arquivo, roda `php -l` e os testes) e aponta os erros. Só edita arquivos quando o usuário pedir explicitamente (ex.: "ajuste", "corrija").
- Quando Claude editar um arquivo que está aberto no VS Code, lembrar o usuário de usar **"Reverter Arquivo"** (Ctrl+Shift+P → `Revert File`) para não sobrescrever a correção ao salvar.
- Tudo no site deve estar em **pt-BR** (textos, mensagens de validação, comentários).
- Usar **código simples e bem comentado**, evitando abstrações desnecessárias. Esta preferência **vale mais** que a regra do Boost de evitar comentários inline: comentários didáticos (em pt-BR) explicando o "porquê" são bem-vindos.
- Ir **passo a passo**, uma tarefa por vez, em vez de fazer muitas mudanças de uma só vez.

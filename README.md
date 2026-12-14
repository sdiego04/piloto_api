<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Cadastro de alunos

Execute `php artisan migrate` para criar as tabelas de academias, autenticações e alunos.
As migrations não migram dados de tabelas legadas com esses nomes; caso existam,
revise o esquema e os dados antes de aplicá-las.

O primeiro acesso em `POST /api/v1/autenticacao/registrar` cria a academia e seu
primeiro usuário. O corpo recebe `nomeAcademia`, `nomeUsuario`, `email`,
`tipoPessoa` (`fisica` ou `juridica`), `documento` e `senha`. A resposta contém
uma sessão em `dados`; também é possível entrar por
`POST /api/v1/autenticacao/login` com `email` e `senha`.

As rotas `GET`/`POST /api/v1/alunos` e `GET`/`PUT`/`DELETE /api/v1/alunos/{id}`
exigem `Authorization: Bearer <access_token>`. Todos os alunos são isolados pela
academia do usuário autenticado. O vínculo de outros usuários deve ser
administrado separadamente; não há fluxo de convite nesta implementação.

No cadastro e na edição, `cep`, `rua`, `numero` e `cidade` são opcionais. Quando
informado, o CEP deve ter oito dígitos, com ou sem hífen. O preenchimento é
manual; não há consulta externa de CEP.

### Responsáveis e contratos

As migrations adicionam a permissão de administrador ao primeiro usuário (menor
ID) de cada academia; os demais permanecem usuários comuns. O primeiro acesso
de uma academia também cria seu administrador. A configuração simulada de
permissões na interface não altera essa autorização real.

Alunos menores de 18 anos exigem `responsavel` com `nome`, `cpf`, `telefone`,
`email` e `parentesco`, além de `modeloContratoId`. Para maiores, o contrato é
opcional. Dados existentes não são inventados pela migration: menores antigos
precisam desses dados quando forem editados. Responsáveis já cadastrados são
mantidos quando o aluno atinge a maioridade.

`GET /api/v1/modelos-contrato` lista o rascunho padrão e os modelos da academia;
`POST`, `PUT /{id}` e `DELETE /{id}` são exclusivos de administradores. O
rascunho padrão pode ser copiado e editado como modelo da academia. Ele exige
revisão jurídica e não representa um contrato juridicamente validado.

O vínculo armazena cópias do conteúdo do modelo e dos dados do responsável;
editar ou excluir o modelo não altera a cópia. O vínculo não pode ser
substituído pela edição do aluno e não constitui assinatura eletrônica.
`GET /api/v1/alunos/{id}/contrato` consulta a cópia na mesma academia. Caso a
data de nascimento seja corrigida para menoridade e o contrato existente não
tenha responsável, a edição é rejeitada; o fluxo de substituição ou aditivo de
contratos ainda não está disponível. Ao excluir um aluno, seus dados de
responsável e contrato também são excluídos.

## Turmas e presença

Execute `php artisan migrate` para criar turmas, horários recorrentes e registros
de presença. As rotas exigem `Authorization: Bearer <access_token>` e isolam os
dados pela academia autenticada.

`GET /api/v1/turmas` lista as turmas. `POST` e `PUT /api/v1/turmas/{id}` recebem
`nome`, `nivel` (`beginner`, `kids` ou `advanced`), `professor` e `horarios`,
uma lista de itens com `diaSemana` (domingo `0` a sábado `6`), `inicio` e `fim`
em `HH:mm`. `DELETE /api/v1/turmas/{id}` não permite remover turmas que ainda
tenham alunos vinculados.

`GET /api/v1/turmas/semana?inicioSemana=YYYY-MM-DD` recebe a segunda-feira da
semana e retorna as aulas recorrentes, seus alunos e presenças. O vínculo usa o
campo `nomeTurma` do cadastro de aluno; por isso, o nome de uma turma com alunos
não pode ser alterado. `PUT /api/v1/turmas/{id}/presencas` recebe `data`,
`alunoId` (UUID) e `presente` (booleano). O registro é atualizado por turma,
data e aluno, sem duplicar presenças.

### Histórico de graduações

Execute `php artisan migrate` para criar o histórico e importar a faixa atual dos
alunos existentes. A data e o grau dessa graduação inicial são desconhecidos.
O cadastro de novos alunos também cria um registro inicial sem data.

`GET /api/v1/alunos/{id}/graduacoes` lista o histórico e `POST` no mesmo caminho
registra `faixa`, `data` (`YYYY-MM-DD`), `grau` opcional (inteiro não negativo)
e `observacoes` opcionais. As rotas exigem autenticação e respeitam a academia.
Não são permitidas datas futuras nem edição ou exclusão de registros individuais.
Ao excluir um aluno, seu histórico também é excluído.

O registro datado mais recente determina a faixa e o nível atuais; em datas
iguais, prevalece o último registro criado. Registros sem data ficam após os
datados: ao registrar uma graduação datada, ela prevalece sobre a faixa inicial
sem data. As colunas `faixa` e `nivel` de `alunos` são projeções atualizadas na
mesma transação. Alterações de faixa devem usar a rota de graduações, não o PUT
de cadastro. Reverter a migration remove o histórico.

### Dados de exemplo

Somente em ambiente `local` ou `testing`, configure `SEED_SENHA_EXEMPLO` no
`.env` com uma senha de pelo menos oito caracteres e execute `php artisan db:seed`.
O seed cria uma academia, dez usuários com credenciais e 20 alunos com endereço.
Entre com `responsavel.seed@example.com` ou `usuario01.seed@example.com` até
`usuario09.seed@example.com`, usando a senha configurada. A senha é
armazenada como hash e os tokens são gerados apenas ao fazer login.

O nome `Academia Exemplo (Seed)` e esses e-mails, além de `aluno.seed@example.com`
e `aluno01.seed@example.com` até `aluno19.seed@example.com`, são reservados para
esses dados. A reexecução preserva os registros e as senhas
existentes; mudar a variável não redefine senhas. Se houver credenciais a criar,
a senha configurada deve corresponder às credenciais existentes.
Não execute o seed com dados de produção.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

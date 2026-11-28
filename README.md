<div align="center">

# ⚽ FutOnline

**Sistema web completo (PHP + MySQL) para exibir jogos de futebol ao vivo, canais de TV, ligas, times e banners — com painel administrativo robusto.**

[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL%2FMariaDB-InnoDB-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Mantido](https://img.shields.io/badge/Mantido-sim-brightgreen.svg)]()
![PRs welcome](https://img.shields.io/badge/PRs-bem%20vindos-blueviolet.svg)

</div>

---

## 📖 Sobre

O **FutOnline** é um CMS pronto para montar um portal de jogos e canais ao vivo. Interface moderna e responsiva no front, e um painel administrativo completo para gerenciar jogos, times, ligas, canais de TV, streams, banners e configurações do site — tudo sem precisar mexer em código.

Feito para rodar em hospedagem tradicional **Apache + PHP + MySQL** (cPanel, Hostinger, VPS ou XAMPP local).

## 🖼️ Demonstração

<div align="center">

![Página inicial](uploads/prints/homepage.png)
*Página inicial com listagem de jogos e canais em destaque*

![Painel administrativo](uploads/prints/painel.png)
*Painel administrativo completo*

</div>

## ✨ Recursos

**Área pública**
- 🟢 Jogos ao vivo, próximos e passados, com filtro por liga
- 📺 Player de canais de TV e canais em destaque na home
- 🎬 Página de jogo com player e múltiplas opções de stream
- 🔎 Busca por jogo e liga em tempo real
- 🖼️ Banners publicitários (imagem, script e pop-up)
- 🏳️ Cards com cores e escudos dos times
- 📱 Design responsivo + SEO (meta tags, sitemap-friendly)
- 🍪 Banner de consentimento de cookies (LGPD)

**Painel administrativo**
- 🔐 Login com hash **bcrypt** e níveis de acesso (superadmin)
- 🛡️ Proteção **CSRF** em todos os formulários
- ⚽ CRUD de jogos, times, ligas, canais e streams
- 📚 Biblioteca de streams reutilizáveis
- 🧩 Itens em destaque e banners configuráveis
- 🎨 Tema com cores dinâmicas e redes sociais editáveis
- 🚩 Reportes de problemas enviados pelos usuários
- 👥 Monitor de usuários online em tempo real

## 🧰 Tecnologias

`PHP 8+` · `MySQL/MariaDB` · `PDO` (prepared statements) · `Apache + .htaccess` · `HTML` · `CSS` · `JavaScript (vanilla)`

## 🚀 Instalação

### Requisitos
- PHP **8.0+**
- MySQL **5.7+** ou MariaDB **10.3+**
- Apache com `mod_rewrite` e `mod_headers`

### Passo a passo

1. **Clone o projeto**
   ```bash
   git clone https://github.com/XpGameFps/futebol-online.git
   ```

2. **Crie o banco e importe a estrutura**
   ```sql
   CREATE DATABASE futonline CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```
   Importe o arquivo `futonline.sql` (via phpMyAdmin ou linha de comando).

3. **Configure o acesso ao banco** — copie o modelo e preencha:
   ```bash
   cp FutOnline_config/config.example.php FutOnline_config/config.php
   ```
   Edite `FutOnline_config/config.php` **ou** defina variáveis de ambiente:
   ```
   FUTONLINE_DB_HOST=localhost
   FUTONLINE_DB_NAME=futonline
   FUTONLINE_DB_USER=seu_usuario
   FUTONLINE_DB_PASS=sua_senha_forte
   ```

   > ⚠️ **Importante:** em produção, mantenha a pasta `FutOnline_config/` **fora da pasta pública** (`public_html`). O arquivo `config.php` nunca deve ser acessível pela web.

4. **Crie o primeiro administrador.** Gere um hash e insira no banco:
   ```bash
   php -r "echo password_hash('SUA_SENHA_FORTE', PASSWORD_BCRYPT), PHP_EOL;"
   ```
   ```sql
   INSERT INTO admins (username, password_hash, email, is_superadmin)
   VALUES ('seu_usuario', 'COLE_O_HASH_AQUI', 'seu@email.com', 1);
   ```

5. **Acesse o painel** em `https://seudominio.com/admin/` e faça login.

## ⚙️ Configuração recomendada

- **HTTPS obrigatório** — os cookies de sessão já são marcados como `Secure` quando o site roda sob HTTPS.
- **Permissões:** `755` para pastas e `644` para arquivos; a pasta `uploads/` precisa de escrita pelo servidor web.
- **Cron (opcional):** agende `admin/cron_tasks/clear_inactive_sessions.php` para limpar sessões inativas.

## 🔒 Segurança

O FutOnline já traz várias boas práticas aplicadas:

- ✅ **PDO com prepared statements** em todas as consultas (proteção contra SQL Injection)
- ✅ **Tokens CSRF** em todos os formulários do painel
- ✅ **Bcrypt** para senhas de administradores
- ✅ Uploads validados por conteúdo (`getimagesize`) e com execução de scripts **bloqueada** na pasta `uploads/`
- ✅ Credenciais **fora do versionamento** (via `config.example.php` + variáveis de ambiente)
- ✅ Erros de banco registrados em log, **sem vazar detalhes** ao visitante
- ✅ Cores de tema validadas antes de irem para o CSS

Encontrou uma vulnerabilidade? Abra uma *issue* ou fale no Discord (abaixo). Evite divulgar detalhes publicamente antes da correção.

## ⚖️ Uso responsável

O FutOnline é um **software de gerenciamento de conteúdo** — ele não fornece, hospeda nem distribui nenhuma transmissão. Quem opera o site é o único responsável por ter os **direitos ou a autorização** para exibir qualquer conteúdo (jogos, canais, streams) que cadastrar, e por cumprir as leis de direitos autorais e os termos da sua hospedagem. Os autores do projeto não se responsabilizam pelo uso que terceiros fizerem do software.

## 🤝 Contribuindo

Contribuições são bem-vindas!

1. Faça um *fork* do projeto
2. Crie um branch: `git checkout -b minha-melhoria`
3. Commit: `git commit -m "Adiciona minha melhoria"`
4. Push: `git push origin minha-melhoria`
5. Abra um *Pull Request*

Se o FutOnline te ajudou, deixe uma ⭐ no repositório — ajuda muito o projeto a crescer!

## 🌐 Hospedagem recomendada

Precisa de um servidor PHP + MySQL barato para rodar o FutOnline? A **SparkHost** tem planos a partir de **R$ 7,00/mês**, com cPanel, SSL grátis, PHP 8+ e backups automáticos — e o **1º mês grátis** em qualquer plano:

➡️ **[Ver planos da SparkHost (1º mês grátis)](https://cliente.sparkhost.com.br/aff.php?aff=8)**

*Link de afiliado — ajuda a manter o projeto sem custo extra para você.*

## 💖 Apoie o projeto

- **Pix (chave aleatória):** `a04ea8a0-d2d1-4966-9c3d-b04d62e43536`
- **Suporte pago** (instalação, customização, dúvidas) e contato: Discord **`xpgamefps`** — [discord.gg/nX7rnB7](https://discord.gg/nX7rnB7)

## 📄 Licença

Distribuído sob a licença **MIT**. Veja [LICENSE](LICENSE) para mais detalhes.

---

<div align="center">
Feito com ⚽ por <a href="https://github.com/XpGameFps">XpGameFps</a>
</div>

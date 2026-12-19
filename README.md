# My-Web — Página pessoal

Página pessoal em uma única tela (one page), feita em PHP, jQuery e CSS próprio: banner com slider, apresentação, especialidades, depoimentos e serviços.

![PHP](https://img.shields.io/badge/PHP-7.4-777BB4?logo=php&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-3.6-0769AD?logo=jquery&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-próprio-1572B6?logo=css3&logoColor=white)
![Licença](https://img.shields.io/badge/licen%C3%A7a-MIT-green)

> Contexto: projeto desenvolvido entre o fim de 2021 e janeiro de 2022, durante a graduação em Análise e Desenvolvimento de Sistemas (Unimar), para praticar layout responsivo sem framework e roteamento simples em PHP. Os textos de apresentação, depoimentos e serviços são conteúdo de exemplo do exercício. Projeto de estudo mantido como registro de aprendizado.

## Sobre

O site tem um ponto de entrada só, o `index.php`. O `.htaccess` redireciona qualquer URL que não seja um arquivo para `index.php?url=...`, e o PHP decide o que mostrar:

- se existe `pages/<url>.php`, inclui essa página;
- se a URL é `depoimentos` ou `servicos`, carrega a home e marca a seção de destino; o `scripts.js` faz a rolagem animada até ela;
- nos demais casos, mostra a página 404.

O layout é todo em CSS próprio, com classes utilitárias (`w50`, `w33`, `left`, `right`, `clear`) e um menu mobile que abre e fecha com jQuery. O banner é um slider feito à mão (`slider.js`), com troca automática a cada 3 segundos e navegação pelos marcadores.

## Funcionalidades

- Roteamento por URL amigável (`/depoimentos`, `/servicos`) com `.htaccess` + PHP
- Slider de imagens com troca automática e marcadores clicáveis
- Rolagem suave até a seção escolhida no menu
- Menu responsivo para celular
- Página 404 para rotas inexistentes

Os formulários (e-mail no banner e `pages/contato.php`) são apenas visuais: não há envio implementado, e a página de contato não está no menu.

## Demonstração

![Topo da página](docs/screenshots/01-inicio.png)

<details>
<summary>Página completa</summary>

![Página completa](docs/screenshots/02-pagina-completa.png)

</details>

| Página 404 | Celular, com o menu aberto |
|---|---|
| ![404](docs/screenshots/03-404.png) | <img src="docs/screenshots/04-mobile-menu.png" alt="Menu mobile" width="260"> |

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Back-end | PHP 7.4 (roteamento e includes) |
| Servidor | Apache com `mod_rewrite` |
| Front-end | HTML5, CSS3, jQuery 3.6 (CDN), Font Awesome, Google Fonts |

## Estrutura do projeto

```
.htaccess          # envia todas as rotas para o index.php
config.php         # INCLUDE_PATH (caminho base calculado automaticamente)
index.php          # cabeçalho, menu, roteamento e rodapé
pages/
├── home.php       # banner, apresentação, especialidades, depoimentos, serviços
├── contato.php    # formulário (sem envio)
└── 404.php
estilo/style.css
js/
├── scripts.js     # menu mobile e rolagem até a seção
└── slider.js      # slider do banner
images/
```

## Como executar

### Pré-requisitos

- PHP 7.4+ com Apache e `mod_rewrite` habilitado (XAMPP/WAMP servem)

### Rodando

Copie a pasta para o `htdocs` (ou equivalente) e acesse `http://localhost/<pasta>/`. O caminho base é detectado sozinho, então funciona na raiz ou em subpasta.

Com Docker:

```bash
docker run --rm -p 8080:80 -v "$PWD":/var/www/html php:7.4-apache \
  bash -c "a2enmod rewrite && apache2-foreground"
```

Acesse `http://localhost:8080`.

> O servidor embutido (`php -S`) não lê o `.htaccess`: a home abre, mas as rotas `/depoimentos` e `/servicos` não.

## Autor

**Eduardo Lázaro** — [GitHub](https://github.com/EduardoLazaroo) · [LinkedIn](https://www.linkedin.com/in/eduardo-lazaro666/)

## Licença

Distribuído sob a licença MIT. Veja [LICENSE](LICENSE).

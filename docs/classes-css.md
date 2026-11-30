# Classes CSS do tema

Classes que se põem nos blocos em **Editor do Site → bloco → Avançado → Classe(s) CSS adicional(ais)**.

## Header por cima do conteúdo: `gg-below-header`

O header é fixo e transparente no topo (plugin Sticky Header, opção "Transparent at top"), por isso fica **por cima** do primeiro bloco da página.

- **Homepage e páginas de produto:** não fazer nada. O header fica por cima do hero, como pretendido.
- **Outras páginas sem hero** (conta, carrinho, checkout, páginas novas): pôr `gg-below-header` no **primeiro bloco** a seguir ao header.

O bloco desce a altura do header mais um pequeno espaço (`spacing--50`).

Dica: em vez de pôr a classe no título, envolve o título e o texto inicial num **Grupo** com layout "constrained" e põe a classe no Grupo. Assim também ganham as margens laterais do resto da página.

**Como funciona**
- CSS em `assets/css/base.css`, usa a variável `--gg-header-h`.
- `assets/js/custom.js` mede o header real e atualiza a variável quando muda de tamanho (cerca de 71px acima de 1150px, cerca de 50px abaixo).
- Sem JavaScript, o CSS usa 71px / 51px.

## Outras classes

| Classe | Onde se usa | Ficheiro |
|---|---|---|
| `gg-section` | Grupo de secção (padding, fundo branco passa a escuro no dark mode) | `components/sections.css` |
| `gg-eyebrow` | Texto pequeno por cima de um título | `components/sections.css` |
| `gg-info-grid` | Grelha de colunas informativas | `components/sections.css` |
| `gg-link-list` | Lista de links | `components/sections.css` |
| `gg-icon-row` | Linha de ícones | `components/sections.css` |
| `gg-product-cards` | Bloco Product Collection | `components/product-cards.css` |
| `gg-product-cover` | Bloco Cover de produto | `components/product-cover.css` |
| `gg-form-card` | Caixa à volta de um formulário Contact Form 7 | `plugins/contact-form-7.css` |
| `cb-hero-slider` | Carousel Slider (hero em altura total; em mobile só ficam as bolinhas) | `components/hero-slider.css` |

`gg-hover-card` continua no plugin Simple Custom CSS & JS (snippet #268814), não no tema.

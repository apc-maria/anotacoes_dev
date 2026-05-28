
## Estrutura e Sintaxe
Sua anatomia básica possui uma regra, composta por um seletor e um bloco de declaração.
*   O **seletor** indica a quem a regra se aplica, e o **bloco de declaração** contém uma ou mais declarações aplicadas ao elemento selecionado.
Uma **declaração** é composta por uma **propriedade** e um **valor**, exemplo:
```css
seletor {
    propriedade: valor;
}
```

### Seletores CSS
Eles vão à procura de elementos que correspondem ao padrão definido. Existem vários tipos de seletores, mas aqui estão os mais usados:
*   **Tipo:** seleciona elementos pelo nome do elemento, como `p`, `div`, `h1`, etc.
*   **Classe:** seleciona elementos pela classe, usando um ponto `.` seguido do nome da classe.
*   **ID:** seleciona elementos pelo ID, usando uma hashtag `#` seguida do nome do id.

A classe que é definida no arquivo [[HTML]]
#### **Propriedades**
Controlam tudo, desde a cor do texto até o tamanho da borda, passando pela fonte e espaçamento. O CSS possui centenas de propriedades diferentes, o que proporciona um amplo controle sobre a aparência da página web.
#### **Valores e Unidades**

Cada propriedade tem um conjunto específico de valores — alguns são simples como `auto` ou `none`. Outros podem ser números, cores ou mesmo uma string de texto.
*   Valores numéricos são acompanhados por unidades de medida. Por exemplo, é possível definir a largura de uma div em pixels `px`, porcentagem `%`, `em`, `rem` e várias outras — cada uma com suas próprias características e usos.

#### **Unidades**
*   **Medidas Absolutas:** não estão referenciadas a qualquer outra unidade e não dependem de valor de referência. São unidades definidas pela física, como pixel, centímetro, metro, etc.
*   **Medidas Relativas:** são calculadas tendo como base outra unidade de medida definida, como `em` e `rem`. Seu uso é mais apropriado para fazer ajustes em diferentes dispositivos, garantindo um layout consistente e fluido.

### Box Model e Layout
Cada elemento é considerado como uma caixa retangular, dividida em quatro áreas: Conteúdo `content`, Preenchimento `padding`, Borda `border` e Margem `margin`.
*   **margin:** é o espaço ao redor da caixa, que separa o elemento dos outros ao seu redor.
*   **border:** é a linha que envolve o preenchimento e o conteúdo.
*   **padding:** é o espaço entre a borda e o conteúdo — como uma almofada que protege o conteúdo da borda.
    *   Atribuição de valores: funciona como um relógio — o primeiro valor é o topo, o segundo é o lado direito, o terceiro é o bottom e o último é o lado esquerdo.
Existem várias propriedades para controlar o posicionamento dos elementos, por exemplo:
*   `position`, `top`, `right`, `bottom`, `left` e `z-index`
Com elas é possível mover elementos para cima e para baixo, esquerda e direita, e até mesmo controlar o que fica na frente e o que fica atrás.

### Layouts Responsivos
São layouts que se adaptam a diferentes tamanhos de tela e dispositivos. Para isso, utiliza-se o media queries, que permite alterar estilos com base no tamanho da tela, criando uma experiência que se adapta ao dispositivo do usuário.
*   `@media (min-width ou max-width: tamanho da tela em px)`

### Estilização de Texto
*   Temos opções diversas para moldar o texto, como `color` para alterar a cor, `text-decoration` para adicionar ou remover sublinhados (útil quando trabalhamos com links) e `text-transform` que altera a capitalização do texto (`uppercase`, `lowercase`).
*   Podemos também manipular a fonte com propriedades específicas: `font-family` para mudar a fonte, `font-size` para mudar o tamanho da letra em px, `font-weight` para mudar a espessura do texto e `font-style` para mudar para itálico ou oblíquo.
*   Também é possível importar fontes de arquivos externos, como o Google Fonts, que disponibiliza o código do `@font-face` para implementação.
*   Além de efeitos de texto como sombras, espaçamentos e alinhamentos para controlar a distribuição e organização. Exemplos: `text-align`, `line-height`, `letter-spacing` e `word-spacing`.

### Cores
*   Podemos usar nomes de cores predefinidos, ou também códigos hexadecimais `#`, RGB `(0, 0, 0)`, entre outros.
*   Também é possível criar variáveis de cores e nomeá-las no `:root` do `styles.css`. Para utilizá-las, usamos `var(--cor)`.
*   Para um background de cor sólida, usamos `background-color`; caso o background seja um gradiente linear, utilizamos apenas `background`.
Existem vários outros métodos de estilização — caso queira se aprofundar, recomendo consultar a documentação oficial.

## Posicionamento de Elementos
A propriedade `position` permite controlar onde e como os elementos serão posicionados na página. Pode ter os seguintes valores:
*   **static:** é o valor padrão, onde os elementos são posicionados de acordo com o fluxo normal do documento, ou seja, um após o outro.
*   **relative:** o elemento é posicionado em relação à sua posição normal. Por exemplo: se você definir `top: 10px`, o elemento se moverá 10 pixels para baixo de onde estaria.
*   **absolute:** é posicionado em relação ao elemento pai mais próximo que não seja `static`. Caso não exista tal elemento, será posicionado em relação ao documento.
*   **fixed:** posicionado em relação à janela do navegador — significa que sempre permanecerá no mesmo lugar, mesmo que a página seja rolada.
    *   `background-attachment: fixed` utilizado para prender a imagem no fundo (parallax);
*   **sticky:** é um híbrido de `relative` e `fixed`. Comporta-se como `relative` até que a janela do navegador atinja determinado ponto da rolagem, quando passa a se comportar como `fixed`.


**Nota:** é importante lembrar que as propriedades `top`, `right`, `bottom` e `left` só funcionam quando **position** é `relative`, `absolute`, `fixed` ou `sticky`.

## Display
Controla como um elemento é exibido e interage com os elementos ao seu redor.
### display: block
Ocupa toda a largura disponível, formando uma nova linha. Incluem elementos como `div`, `p`, `header`, `footer`, `section`, entre outros. É possível controlar altura e largura dos elementos.
### display: inline
Não começam uma nova linha e ocupam apenas o espaço necessário. Incluem elementos como `span`, `a`, `img`, entre outros. Não é possível definir largura ou altura.
### display: inline-block
São exibidos inline, permitindo que outros elementos fiquem ao lado, e é possível definir largura e altura.
### display: none
Remove completamente o elemento da página — não ocupa espaço, como se o elemento não existisse. Diferente de `visibility: hidden`, que oculta o elemento mas ainda reserva o espaço ocupado na página.
*   Muito utilizado para fazer a adaptação do layout para diferentes telas.
### display: flex
Usado para criar layouts flexíveis, para alinhar e distribuir espaço entre itens em um container, mesmo que seus tamanhos sejam desconhecidos ou dinâmicos.

#### Termos associados ao Flexbox
*   **flex container:** elemento pai que tem o `display: flex` aplicado.
*   **flex items:** os filhos diretos do flex container.

#### Principais propriedades
*   `justify-content` — alinha os itens ao longo do eixo principal.
*   `align-items` — alinha ao longo do eixo transversal.
*   `align-content` — alinha as linhas de flex quando há espaço extra no eixo transversal.
*   `flex` — define a capacidade de um item flex crescer ou encolher para preencher o espaço disponível.
*   `flex-wrap: wrap` — permite que itens flexíveis quebrem para uma nova linha automaticamente quando não há espaço suficiente no container pai.

## Pseudo-classes
Permitem aplicar um estilo a um elemento que sofre alguma ação. Exemplo:
```css
seletor:pseudo-classe {
    propriedade: valor;
}
```
*   `:active` — link que está ativo sendo clicado.
*   `:disabled` — elemento desativado que não pode ser preenchido.
*   `:focus` — elemento recebendo foco ao ser selecionado.
*   `:checked` — detecta se o elemento está marcado/preenchido.
*   `:link` — cor dos links.
*   `:visited` — muda a cor dos links que já foram visitados.
*   `:hover` — pode ser usado para alternar o estilo do elemento quando o mouse passar por ele.
*   `::placeholder` — utilizado para "guiar" o usuário sobre o que deve ser preenchido no campo.

### Combinadores
*   `+` — seleciona elementos que estão logo após o elemento especificado. Ex: `.container + .container__rotulo`
*   `~` — seleciona elementos que estão após, mas não necessariamente em seguida do elemento especificado. Ex: `.container__botao ~ .container__rotulo`
*   `>` — seleciona elementos que estão diretamente dentro do elemento especificado. Ex: `.container__rotulo > .cabecalho__menu-hamburguer`

## Adaptando o Site
*   Layout para Mobile: 428px.
*   Layout para Tablet: 1024px.
*   Layout para Desktop: 1728px.
Geralmente, quando utilizamos mobile-first, usa-se `min-width`. Caso faça desktop-first, começa-se no tamanho da tela do computador e vai diminuindo, usando `max-width`.
*   Também é possível criar media queries mais complexas usando operadores lógicos para incluir argumentos na condição: `not`, `and` e `only`.
    *   Usamos `screen` para especificar o tipo de mídia na declaração das media queries. Caso nenhum valor seja especificado, é utilizado o padrão (`all`).

### Utilizando Swiper para Carrossel
O Swiper é um plug-in e uma biblioteca que podemos importar externamente através das redes de distribuição CDN. Ou seja, é possível importar apenas dois arquivos, ao invés de ter que baixar vários arquivos que constroem o carrossel.
1. O arquivo de estilos é importado através de `<link>`.
2. Os arquivos [[JavaScript]] são importados através de `<script>`.
Ambos os arquivos foram retirados do site oficial do Swiper.js.
*   Usamos dois parâmetros: `speed` e `spaceBetween`.
*   `speed` — é a velocidade de troca do slide (não foi utilizado).
*   `spaceBetween` — é o espaço entre cada slide; para o mobile foi utilizado o valor `10`.

É importante verificar a documentação oficial sobre os plug-ins, pois nela constam todas as informações necessárias para construir o projeto.

### Overlay de propriedades
*   O z-index funciona como uma forma de definirmos a camada do nosso css, utilizando números positivos para mover para frente e números negativos para mover para trás.
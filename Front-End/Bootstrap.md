É utilizado para facilitar a construção de páginas [[html]], pois traz estilos de [[css]] prontos.
*   Para funcionar é necessário importar o link `<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"/>` na head do html.
*   Para chamar os padrões usamos as classes pré-definidas na documentação oficial. É muito importante utilizar essa documentação na construção. 
## Breakpoints
São pontos de quebra que utilizam abreviações no meio da classe utilitária e representam determinadas larguras de tela. 
Essenciais na hora de lidar com responsividade de diferentes dispositivos e tamanhos de viewport. 
*  `sm` ≥ 576px
*  `md` ≥ 768px
*  `lg` ≥ 992px
*  `xl` ≥ 1200px
*  `xxl` ≥ 1400px
## Classes 
*   Para definirmos valores de altura e largura utilizamos `h` para altura e `w`para largura, seus valores podem ser atribuídos somente as porcentagens 25%, 50%, 75%, 100% e auto que usa de referência a altura e largura de onde o item está inserido. 
*   Apenas com bootstrap não é possível definir os valores em pixeis. 
### Componentes
*   `list-group`: para exibir uma série conteúdos, muito bom para utilizar com collapse.
*   `collapse`: para mostrar e ocultar conteúdo, usa botões e âncoras(#) como gatilho.
*   `modal`: são posicionados sobre parte do documento e remove o foco do restante, é possível construir com header, body e footer, pode ser utilizado juntamente com breakpoints
    *   `modal-sm`, `modal-md`, `modal-lg`, `modal-xl`...
    *   `modal-fullscreen-md-down` é recomendado utilizar para celulares 
*   `nav`: para navegações entre páginas, muito utilizado como barra de navegação
    *  ` navbar-brand`: permite que seja colocado a logo da empresa na navbar.
    *   `navbar-expand`: utiliza collapse para um menu hamburguer quando mobile e expande quando a tela for maior.
*   `card`: é um container de conteúdo flexível para combinar diversos tipos de conteúdo como imagens e listas também possui cabeçalhos e rodapés.
*   off-canvas
*   accordion
* 
### Espaçamento
Para aplicar a classe de espaçamento basta seguir a regra do **tipo + direção + valor**.

*   **Tipo**: indica se aquele valor que está sendo aplicado é referente ao margin ou padding. Representados pelas letras `m` e `p`.
*   **Direção**: compõe a classe para qual lado esse espaçamento será aplicado, como por exemplo:
    *   `t`: top é aplicado no topo ou superiormente;
    *   `b`: bottom é aplicado abaixo ou inferiormente;
    *   `s`: left se refere ao inicio (*start*);
    *   `e`: right se refere ao fim (*end*);
    *   `x`: horizontal (eixo x) é aplicado na esquerda e direita;
    *   `y`: vertical (eixo y) é aplicado acima e abaixo;
    *   `blank`: ao deixar vazio/sem direção especifica, aplica em todos os 4 lados.  
*   **Valor**: varia de 0 até 5 e utiliza rem como medida padrão, exemplo:
    *   0 elimina o espaçamento já definido;
    *   1 = 0.25rem
    *   2 = 0.5rem
    *   3 = 1rem
    *   4 = 1.5rem
    *   5 = 3rem
    *   auto: calcula automaticamente o valor para m (margin).
*   Também é possível utilizar a classe gap que deixa um espaço entre os itens, que pode ser utilizada pelo 
    *   `g-(n)` - modificar n para número desejado.

### Cores e Fontes 
Já possui alguns padrões de cores pré-definidos para botões e etc, caso não tenha definida na documentação é só estilizar no css.
*   `bg-color`: para mudar o background da imagem com a cor
*   `text-light`: para deixar a fonte clara para aparecer em fundos escuros. 
*   `btn-close-white`: para botões X em fundo escuro

### Texto e Alinhamento
*   `text-start`: para alinhar o texto a esquerda
*   `text-center`: para alinhar ao centro
*   `text-end`: para alinhar o texto a direita
Também é possível utilizar com os breakpoints, adicionando da seguinte forma, text-md-center.
*   `fs-(n)`: para definir o tamanho do campo, serve para icons também, vai de 1 a 6, sendo 6 a menor fonte disponível.
*   `fw-bold`: para texto em negrito
*   `fw-normal`: para texto normal

### Flexbox 
*   `d-flex` e `d-inline-flex` para criar um container ou linha que transforma os elementos filhos em itens flexíveis.
*   `flex-column` para definir direção vertical.
    *   o padrão de direção no flex é row ou linha e quando aplicado a classe d-flex, a flex-row é aplicada por padrão. 
*  `justify-content` para justificar no eixo principal (eixo x no padrão e eixo y no flex-column), utilize a classe e aplique uma das direções que gostaria de alinhar: start, end, center, between, around ou evenly. 
*  `align-items-` para alinhar no eixo cruzado (eixo y padrão e eixo x no flex-column), aplicamos uma das direções: start, end, center, baseline ou stretch. 
    *   essa propriedade alinha todos os itens de uma vez só.
*   `align-self-` para alinhar apenas um item flexível utilizamos a classe diretamente no elemento.
* `align-content-`: para alinhar o container em si, aplique também uma das direções citadas acima.
*   `flex-grow-` para fazer com que um item possa crescer e preencher o espaço disponível
    *   ex: flex-grow-1, o elemento usa todo o espaço disponível enquanto permite que outros itens flex ocupem o espaço restante.   
*   `flex-shrink-` para fazer com que um item encolha para dar espaço para outro, adicione o valor também.
*   `flex-wrap` para que após os elementos filhos ocupem a largura total do container a linha quebra para baixo.
*   `order-` para alterar ordem visual de itens, leva também uma valor de 0 a 5.
*   Para todos esses é possível adicionar uma abreviação de breakpoint para modificar a estilização de acordo com a responsividade.
    *   Ex: `.align-self-lg-start`.

### Grid
Utiliza uma série de containers, linhas e colunas para organizar o conteúdo.
*   `row` para linha
*   `col` para colunas, é possível definir breakpoints responsivos.
    *   o grid funciona em 12 partes, então para preenchermos a linha inteira precisamos separar essas doze partes por elemento.
*   `col-breakpoint-(n)`: para definir diferentes colunas para cada breakpoint, deve ser utilizado com números.
### Leitores de Tela
*   utiliza aria-label para especificar botões
*   também utilizada com visually-hidden, para que essa parte seja somente "vista" por leitores de tela.
# Elevador - FIFO

Este projeto é um simulador de elevador feito em PHP, utilizando o conceito de fila (FIFO) com a classe SplQueue.
O programa é executado diretamente pelo terminal (linha de comando) e permite simular chamadas de andares e o movimento do elevador em ordem sequencial.

## Requisitos

- PHP 8.0 ou superior
- Acesso ao terminal/linha de comando

## Como executar
### 1. Clone o projeto:
```bash
git clone https://github.com/gabrieloshiro1997/cxp-brasil.git
cd cxp-brasil
```

### 2. Execute o programa:
```bash
php index.php
```

### 3. Siga as instruções exibidas:
```bash
Iniciando simulador de Elevador...
Informe a capacidade máxima do elevador: 5

-----------------------------
Andar atual: 0
Escolha uma opção:
1 - Chamar elevador
2 - Mover elevador
3 - Mostrar chamados pendentes
0 - Sair
-----------------------------
Opção:
```

## Funcionamento

#### Primeiramente, informa a capacidade máxima de pessoas do elevador para exibir as opções.
```bash
Iniciando simulador de Elevador...
Informe a capacidade máxima do elevador: 
```
- Informe a capacidade máxima do elevador.

### Opções

```bash
-----------------------------
Andar atual: 0
Escolha uma opção:
1 - Chamar elevador
2 - Mover elevador
3 - Mostrar chamados pendentes
0 - Sair
-----------------------------
Opção:
```
#### 1. Chamar elevador

- Insira o número do andar para o qual deseja chamar o elevador.

- O andar é adicionado à fila.

#### 2. Mover elevador

- O elevador se move até o próximo andar da fila.

- O andar é removido da fila após o movimento.

#### 3. Mostrar chamados pendentes

- Exibe todos os andares pendentes.

#### 0. Sair

- Encerra o simulador.
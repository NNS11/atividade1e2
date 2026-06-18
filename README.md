# Atividades de Programação Web - PHP

Este repositório contém dois projetos desenvolvidos para consolidar conceitos de manipulação de formulários, processamento de arquivos (upload), lógica de sorteio e estilização para impressão com PHP.

---

## 1. Gerador de Rifas Profissional (`rifa.php`)

Script para automação de sorteios que gera bilhetes prontos para distribuição.

### Destaques Técnicos:
*   **Gerenciamento de Arquivos:** Script com verificação automática da pasta `uploads/`. Caso não exista, o sistema a cria com as permissões necessárias (`mkdir`).
*   **Numeração Dinâmica:** Uso de `str_pad` para garantir que o bilhete 1 apareça como `001`.
*   **CSS para Impressão:** Configuração de `@media print` que remove elementos de interface (botões e formulário) no momento da impressão, deixando apenas os bilhetes na folha.
*   **Segurança:** Tratamento de strings com `htmlspecialchars` para evitar ataques de XSS nos dados inseridos.

### Como usar:
1. Informe os dados da campanha.
2. Defina a quantidade (limite programado de 50 a 500).
3. Após gerar, pressione `Ctrl + P` ou clique no botão de imprimir para salvar em PDF.

---

## 2. Jogo do Jokempô (`jokempo.php`)

Um simulador de "Pedra, Papel e Tesoura" que utiliza lógica de comparação otimizada.

### Destaques Técnicos:
*   **Lógica Funcional:** Em vez de múltiplos `if/else` encadeados, o jogo utiliza um array associativo de "vulnerabilidades" para determinar o vencedor, tornando o código mais limpo e fácil de manter.
*   **Processamento Aleatório:** Uso da função `array_rand()` para simular a escolha da CPU.
*   **Interface Dinâmica:** Mudança de estados visuais (cores e mensagens) baseada no resultado da rodada (vitoria, derrota ou empate).
*   **Persistência Simples:** Interface baseada em requisições POST para manter a experiência na mesma página.

---

## 🛠️ Configuração de Ambiente

Para rodar os projetos localmente:

1.  Certifique-se de ter o **XAMPP**, **WAMP** ou outro servidor PHP instalado.
2.  Clone ou baixe os arquivos para a pasta padrão do servidor (geralmente `htdocs` ou `www`).
3.  **Importante:** Verifique se o PHP tem permissão de escrita na pasta do projeto para que o upload de imagens da rifa funcione corretamente.
4.  Acesse pelo navegador: 
    *   `http://localhost/atividade1e2/rifa.php`
    *   `http://localhost/atividade1e2/jokempo.php`

## 📝 Notas de Desenvolvimento
*   As páginas utilizam **Short Open Tags** do PHP para melhor legibilidade no HTML.
*   O layout foi construído sem dependências externas (Bootstrap ou similares), usando apenas CSS nativo para performance máxima.
*   O upload de imagens suporta os formatos padrão (JPG, PNG) conforme configurado no `php.ini` do seu servidor.
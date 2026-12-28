# Política de Segurança

O **Café ao Ponto** é um projeto **demonstrativo de portfólio** (não é um serviço em produção).
Mesmo assim, levo segurança a sério e agradeço relatos responsáveis.

## Versões com correções

Apenas a versão mais recente da branch principal (`main`) recebe correções.

## Como comunicar uma vulnerabilidade

**Não abra uma issue pública** com detalhes de uma falha de segurança.

Use o recurso de relato privado do GitHub:

1. Abra a aba **Security** do repositório.
2. Clique em **Report a vulnerability** (relato privado de vulnerabilidade).

> **Configuração do repositório:** após a publicação, o mantenedor deverá ativar o recurso de relato privado de vulnerabilidades em Settings → Code security → Private vulnerability reporting.
>
> Enquanto esse recurso não estiver ativo, não publique detalhes de vulnerabilidades em issues públicas.


## O que incluir no relato

- Descrição da falha e do impacto.
- Passos para reproduzir (URL, requisição, versão do PHP/MySQL, navegador).
- Prova de conceito mínima, sem acessar dados de terceiros.

## O que esperar

Trabalho em regime de melhor esforço, sem prazos garantidos (projeto pessoal). Pretendo confirmar
o recebimento, avaliar e, se fizer sentido, corrigir e dar o crédito a quem relatou (se desejar).

## Fora do escopo

- Falhas em serviços de terceiros (OpenStreetMap/Nominatim, OpenFreeMap, Unsplash, Google).
- Ataques que exigem acesso físico ou o servidor já comprometido.
- Textos de exemplo/placeholder (ex.: contatos fictícios) e a ausência de HTTPS em ambiente local (XAMPP).
- Testes de negação de serviço, engenharia social ou spam.

## Boas práticas ao publicar sua própria cópia

Nunca publique o arquivo `.env`, chaves de API ou senhas. Veja o checklist no `README.md`.

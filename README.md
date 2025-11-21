# CodeJourney 🚀

> Uma plataforma de registro de aprendizado (LMS - Learning Management System) focada em Trilhas de Estudo.

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red)](https://laravel.com)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-blue)](https://tailwindcss.com)
[![Status](https://img.shields.io/badge/Status-Em_Desenvolvimento-yellow)]()

## 🎯 Objetivo

Este projeto é uma aplicação "Demo" construída com **Laravel Puro (Blade + Tailwind)**. O objetivo é servir como material educacional, demonstrando:

1.  Implementação de Autenticação Manual (Sem Starter Kits).
2.  Arquitetura Limpa e Componentização com Blade.
3.  Documentação viva integrada ao código (LaRecipe).
4.  Relacionamentos 1-N e CRUDs otimizados.

## 🛠 Stack Tecnológica

-   **Back-end:** PHP 8.3+, Laravel 12
-   **Front-end:** Blade Templates, TailwindCSS, AlpineJS (Mínimo necessário)
-   **Banco de Dados:** MySQL 8 / SQLite (Dev)
-   **Docs:** LaRecipe & Scribe

## 🚀 Como Rodar

1. Clone o repositório.
2. `cp .env.example .env`
3. `./vendor/bin/sail up -d`
4. `./vendor/bin/sail artisan migrate --seed`
5. Acesse: `http://localhost` e a doc em `http://localhost/docs`

## 📄 Licença

MIT

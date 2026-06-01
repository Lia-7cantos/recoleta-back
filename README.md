cd C:/laragon/www/recoleta-api
echo "# Recoleta API

API para gerenciamento de coleta de recicláveis.

## Tecnologias
- Laravel
- SQLite
- Laravel Sanctum

## Como rodar

1. Clone o repositório
2. Copie .env.example para .env
3. Execute:
   \`\`\`bash
   touch database/database.sqlite
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan serve
   \`\`\`
" > README.md

# Adicionar e subir
git add README.md .env.example
git commit -m "docs: add README and update .env.example for SQLite"
git push

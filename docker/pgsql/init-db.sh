#!/bin/bash
# Começo: Executado automaticamente na primeira inicialização do volume PostgreSQL.
# Meio: Executa /var/www/public/script.sql (criando o banco zoosystem) e aplica uma cópia adaptada para zoosystem_testing.
# Fim: Entrega os bancos zoosystem (desenvolvimento) e zoosystem_testing (testes) prontos e populados.

set -e

if [ -f /var/www/public/script.sql ]; then
    echo "Importando /var/www/public/script.sql (banco zoosystem)..."
    psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" -f /var/www/public/script.sql

    echo "Criando e populando banco de testes (zoosystem_testing)..."
    sed 's/zoosystem/zoosystem_testing/g' /var/www/public/script.sql | \
        psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "$POSTGRES_DB"
fi

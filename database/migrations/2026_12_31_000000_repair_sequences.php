<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Base restaurée depuis un export (Adminer...) : les compteurs d'identifiants sont en retard,
 * ce qui provoque « duplicate key » à l'ajout. Ils sont replacés après le plus grand id.
 * Doit rester la première migration (la table « migrations » est concernée).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
DO $$
DECLARE r record; maxi bigint; seq text;
BEGIN
  FOR r IN SELECT c.table_name, c.column_default FROM information_schema.columns c
           JOIN information_schema.tables t ON t.table_schema = c.table_schema AND t.table_name = c.table_name AND t.table_type = 'BASE TABLE'
           WHERE c.table_schema = current_schema() AND c.column_name = 'id' LOOP
    seq := COALESCE(substring(r.column_default FROM $re$nextval\('([^']+)'$re$), pg_get_serial_sequence(quote_ident(r.table_name), 'id'));
    CONTINUE WHEN seq IS NULL;
    EXECUTE format('SELECT max(id) FROM %I', r.table_name) INTO maxi;
    IF maxi IS NOT NULL THEN
      PERFORM setval(seq::regclass, GREATEST(maxi, 1));
    END IF;
  END LOOP;
END $$;
SQL);
    }

    public function down(): void
    {
    }
};

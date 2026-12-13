<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait ResetsAutoIncrementWhenEmpty
{
    protected static function bootResetsAutoIncrementWhenEmpty(): void
    {
        static::deleted(function (Model $model): void {
            if ($model->newQuery()->exists()) {
                return;
            }

            $table = $model->getTable();
            $driver = DB::getDriverName();

            if ($driver === 'mysql') {
                DB::statement(sprintf('ALTER TABLE `%s` AUTO_INCREMENT = 1', $table));
            } elseif ($driver === 'sqlite') {
                if (Schema::hasTable('sqlite_sequence')) {
                    DB::table('sqlite_sequence')->where('name', $table)->delete();
                }
            } elseif ($driver === 'pgsql') {
                DB::statement(sprintf('ALTER SEQUENCE %s_id_seq RESTART WITH 1', $table));
            }
        });
    }
}

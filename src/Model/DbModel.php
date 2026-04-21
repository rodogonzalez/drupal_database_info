<?php

namespace Drupal\database_info\Model;

//use Drupal\Core\Database\Connection;
use Drupal\Core\Database\Database;

class DbModel
{

  /**
   * DB active connection.
   *
   */
  protected $database;
  protected $db_name;

  /**
   */

  public function __construct()
  {

    $database       = Database::getConnection();
    $this->database = $database;
  }


  public function get_db_name()
  {

    $connection_options = $this->database->getConnectionOptions();

    // Extract the database name.
    $this->db_name = $connection_options['database'] ?? 'Unknown database';


    $query_db_size = "SELECT SUM(data_length + index_length) / 1024 / 1024 AS size_mb
                      FROM information_schema.TABLES
                      WHERE table_schema = :db_name";


    $db_size = $this->database->query($query_db_size, [':db_name' => $this->db_name])->fetchField();

    //dd($db_size);

    // Return the markup to render on the page.
    return ['database_name' => $this->db_name, 'database_size' => $db_size];
  }

  public function get_db_tables()
  {

    $query_tables = "SELECT table_name, (data_length + index_length) / 1024 / 1024 AS size_mb, table_rows FROM information_schema.TABLES WHERE table_schema = '$this->db_name' ORDER BY size_mb DESC";

    $tables = $this->database->query($query_tables)->fetchAll();
    //return $tables;
    $rows = [];

    foreach ($tables as $table) {

      //dd($this->get_table_details($table->TABLE_NAME));
      $table_details =
        $rows[] = [
          'table' => $table->TABLE_NAME,
          'rows'  => $table->TABLE_ROWS,
          'size'  => sprintf("%.2f", $table->size_mb),
        ];
    }

    return $rows;
  }
  public function get_table_details($tableName)
  {

    $query_columns = "describe $tableName";
    //dd($query_columns);
    $columns = $this->database->query($query_columns)->fetchAll();

    $total_rows = $this->database->query('select count(*) as total_rows from ' . $tableName)->fetchAll();
    $rows       = 0;
    foreach ($total_rows as $total) {

      $rows = $total->total_rows;
    }

    $col_rows = [];
    foreach ($columns as $col) {
      $col_rows[] = [
        'name'    => $col->Field,
        'type'    => $col->Type,
        'null'    => $col->Null,
        'key'     => $col->Key === 'PRI' ? 'Primary' : $col->Key,
        'default' => $col->Default ?? 'NULL',
        'extra' => $col->Extra ?? 'NULL',
      ];
    }

    $query_indexes = "SHOW INDEX FROM {$tableName}";
    $indexes       = [];
    try {
      $indexes  = $this->database->query($query_indexes)->fetchAll();
      $idx_rows = [];
      foreach ($indexes as $idx) {
        $idx_rows[] = [
          'name'   => $idx->Key_name,
          'column' => $idx->Column_name,
          'unique' => $idx->Non_unique == 0 ? 'Yes (Unique)' : 'No',
          'type'   => $idx->Index_type
        ];
      }
    } catch (\Exception $e) {
      $this->logger()->warning("Error retrieving the indexes from the table {$tableName}.");
    }
    return ['rows' => $rows, 'columns' => $col_rows, 'indexes' => $idx_rows];
  }
}
